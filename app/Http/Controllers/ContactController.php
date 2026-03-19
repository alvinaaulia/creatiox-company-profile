<?php

namespace App\Http\Controllers;

use App\Mail\ContactFormMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    public function send(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:2000',
        ]);

        $defaultMailer = (string) config('mail.default');
        $contactRecipient = (string) config('mail.contact_to');
        $fromAddress = (string) config('mail.from.address');
        $smtpUsername = (string) config('mail.mailers.smtp.username');
        $smtpPassword = (string) config('mail.mailers.smtp.password');
        $resendApiKey = (string) config('services.resend.key');

        if (in_array($defaultMailer, ['log', 'array'], true)) {
            return back()
                ->withInput()
                ->withErrors([
                    'contact' => 'Konfigurasi email belum aktif. Hubungi admin untuk mengatur MAIL_MAILER di server.',
                ]);
        }

        if ($defaultMailer === 'smtp' && ($smtpUsername === '' || $smtpPassword === '')) {
            return back()
                ->withInput()
                ->withErrors([
                    'contact' => 'Konfigurasi SMTP belum lengkap. Hubungi admin untuk melengkapi MAIL_USERNAME dan MAIL_PASSWORD.',
                ]);
        }

        if ($defaultMailer === 'resend' && $resendApiKey === '') {
            return back()
                ->withInput()
                ->withErrors([
                    'contact' => 'Konfigurasi Resend belum lengkap. Hubungi admin untuk melengkapi RESEND_API_KEY.',
                ]);
        }

        if ($defaultMailer === 'resend' && ! str_starts_with($resendApiKey, 're_')) {
            return back()
                ->withInput()
                ->withErrors([
                    'contact' => 'RESEND_API_KEY tidak valid. Pastikan nilainya dimulai dengan "re_".',
                ]);
        }

        if ($defaultMailer === 'resend' && str_ends_with(strtolower($fromAddress), '@gmail.com')) {
            return back()
                ->withInput()
                ->withErrors([
                    'contact' => 'MAIL_FROM_ADDRESS untuk Resend tidak boleh Gmail. Gunakan onboarding@resend.dev atau domain yang sudah diverifikasi.',
                ]);
        }

        if ($defaultMailer === 'resend' && str_ends_with(strtolower($fromAddress), '@resend.dev')) {
            return back()
                ->withInput()
                ->withErrors([
                    'contact' => 'MAIL_FROM_ADDRESS masih testing (resend.dev). Ganti ke email domain terverifikasi, misalnya no-reply@mail.creatiox.my.id.',
                ]);
        }

        if (! filter_var($fromAddress, FILTER_VALIDATE_EMAIL)) {
            return back()
                ->withInput()
                ->withErrors([
                    'contact' => 'MAIL_FROM_ADDRESS tidak valid. Periksa format email pengirim di server.',
                ]);
        }

        if ($contactRecipient === '') {
            return back()
                ->withInput()
                ->withErrors([
                    'contact' => 'Email tujuan kontak belum diatur. Hubungi admin untuk melengkapi CONTACT_TO_EMAIL.',
                ]);
        }

        if (! filter_var($contactRecipient, FILTER_VALIDATE_EMAIL)) {
            return back()
                ->withInput()
                ->withErrors([
                    'contact' => 'CONTACT_TO_EMAIL tidak valid. Pastikan formatnya benar, contoh: creatiox.indonesia@gmail.com (tanpa titik sebelum @).',
                ]);
        }

        try {
            $mailable = (new ContactFormMail($data))
                ->replyTo($data['email'], $data['name']);

            Mail::to($contactRecipient)->send($mailable);
        } catch (Throwable $exception) {
            $errorMessage = $exception->getMessage();

            Log::error('Contact email delivery failed', [
                'mailer' => $defaultMailer,
                'from' => $fromAddress,
                'to' => $contactRecipient,
                'error_class' => $exception::class,
                'error_message' => $errorMessage,
            ]);

            if ($defaultMailer === 'resend' && str_contains($errorMessage, 'only send testing emails to your own email address')) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'contact' => 'Resend masih mode testing. Verifikasi domain di Resend lalu ganti MAIL_FROM_ADDRESS ke email domain terverifikasi agar bisa kirim ke email tujuan lain.',
                    ]);
            }

            if (
                $defaultMailer === 'resend'
                && (
                    str_contains(strtolower($errorMessage), 'verify a domain')
                    || str_contains(strtolower($errorMessage), 'from address')
                    || str_contains(strtolower($errorMessage), 'testing emails')
                )
            ) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'contact' => 'Konfigurasi Resend belum cocok. Pastikan MAIL_FROM_ADDRESS menggunakan domain terverifikasi (contoh: no-reply@mail.creatiox.my.id).',
                    ]);
            }

            return back()
                ->withInput()
                ->withErrors([
                    'contact' => 'Pesan belum dapat dikirim. Periksa konfigurasi email di server (lihat Function Logs).',
                ]);
        }

        return back()->with('success', 'Pesan berhasil dikirim. Kami akan segera menghubungi Anda.');
    }
}
