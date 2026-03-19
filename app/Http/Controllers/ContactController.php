<?php

namespace App\Http\Controllers;

use App\Mail\ContactFormMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

        if ($contactRecipient === '') {
            return back()
                ->withInput()
                ->withErrors([
                    'contact' => 'Email tujuan kontak belum diatur. Hubungi admin untuk melengkapi CONTACT_TO_EMAIL.',
                ]);
        }

        try {
            $mailable = (new ContactFormMail($data))
                ->replyTo($data['email'], $data['name']);

            Mail::to($contactRecipient)->send($mailable);
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->withErrors([
                    'contact' => 'Pesan belum dapat dikirim saat ini. Silakan coba beberapa saat lagi.',
                ]);
        }

        return back()->with('success', 'Pesan berhasil dikirim. Kami akan segera menghubungi Anda.');
    }
}
