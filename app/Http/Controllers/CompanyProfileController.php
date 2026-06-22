<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Contracts\View\View;
use Throwable;

class CompanyProfileController extends Controller
{
    public function index(): View
    {
        try {
            $testimonials = Testimonial::query()
                ->where('is_published', true)
                ->latest()
                ->take(9)
                ->get();
        } catch (Throwable) {
            $testimonials = collect();
        }

        return view('company-profile', [
            'testimonials' => $testimonials,
        ]);
    }
}
