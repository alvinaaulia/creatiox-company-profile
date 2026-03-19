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

        try {
            Mail::mailer('failover')
                ->to('creatiox.indonesia@gmail.com')
                ->send(new ContactFormMail($data));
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
