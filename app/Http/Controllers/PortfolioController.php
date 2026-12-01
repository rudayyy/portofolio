<?php

namespace App\Http\Controllers;

/**
 * Semua data diambil dari config/portfolio.php (tanpa database),
 * supaya bisa di-deploy ke Vercel tanpa server database.
 * Komentar disimpan di Supabase dan dimuat langsung dari browser.
 */
class PortfolioController extends Controller
{
    public function home(\App\Services\PortfolioAssistant $assistant)
    {
        $supabaseUrl = config('services.supabase.url');
        $supabaseKey = config('services.supabase.anon_key');

        return view('home', [
            'profil'     => collect(config('portfolio.profil'))->pluck('value', 'key')->all(),
            'contact'    => config('portfolio.contact'),
            'hobi'       => config('portfolio.hobi'),
            'skills'     => config('portfolio.skills'),
            'experiences' => config('portfolio.experiences', []),
            'educations' => config('portfolio.educations'),
            'courses'    => config('portfolio.courses'),
            'projects'   => config('portfolio.projects'),
            'supabase'   => $supabaseUrl && $supabaseKey
                ? ['url' => rtrim($supabaseUrl, '/'), 'key' => $supabaseKey]
                : null,
            // widget AI tampil kalau key Gemini sudah diisi (di laptop selalu tampil untuk dicoba)
            'assistant'  => $assistant->enabled() || app()->isLocal(),
        ]);
    }
}
