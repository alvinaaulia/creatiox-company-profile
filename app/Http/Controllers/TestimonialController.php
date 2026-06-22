<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('review', [
            'review_name' => 'required|string|max:120',
            'review_rating' => 'required|integer|min:1|max:5',
            'review_comment' => 'required|string|max:800',
        ]);

        Testimonial::create([
            'name' => $data['review_name'],
            'role' => 'Review Pengunjung',
            'rating' => $data['review_rating'],
            'comment' => $data['review_comment'],
            'is_published' => true,
        ]);

        return redirect('/#event')->with('review_success', 'Terima kasih, review anda sudah terkirim.');
    }
}
