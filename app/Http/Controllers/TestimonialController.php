<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class TestimonialController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('review', [
            'review_name' => 'required|string|max:120',
            'review_rating' => 'required|integer|min:1|max:5',
            'review_comment' => 'required|string|max:800',
        ]);

        try {
            Testimonial::create([
                'name' => $data['review_name'],
                'role' => 'Review Pengunjung',
                'rating' => $data['review_rating'],
                'comment' => $data['review_comment'],
                'is_published' => true,
            ]);
        } catch (Throwable $exception) {
            Log::error('Failed to store testimonial.', [
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
                'database_url_source' => env('DATABASE_URL_UNPOOLED') ? 'DATABASE_URL_UNPOOLED' : (env('DATABASE_URL') ? 'DATABASE_URL' : 'missing'),
            ]);

            return back()
                ->withInput()
                ->withErrors([
                    'review' => 'Review belum bisa dikirim karena koneksi database sedang bermasalah.',
                ]);
        }

        return redirect('/#event')->with('review_success', 'Terima kasih, review anda sudah terkirim.');
    }
}
