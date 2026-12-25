<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    // Kolom komentar portofolio. Anon key memang publik (dipakai di browser);
    // keamanannya diatur lewat Row Level Security di database/supabase/comments.sql
    'supabase' => [
        'url' => env('SUPABASE_URL'),
        'anon_key' => env('SUPABASE_ANON_KEY'),
        // RAHASIA (sb_secret_…): hanya dipakai server untuk menulis balasan admin.
        // Jangan pernah dikirim ke browser atau di-commit.
        'secret_key' => env('SUPABASE_SECRET_KEY'),
    ],

    // Halaman /admin/komentar. Yang disimpan hanya hash bcrypt, bukan password-nya.
    'admin' => [
        'name' => env('ADMIN_NAME', 'Rudianto'),
        'password_hash' => env('ADMIN_PASSWORD_HASH'),
    ],

    // Asisten AI "Rudayy AI". Key RAHASIA: hanya di .env / Environment Variables Vercel,
    // jangan pernah ditaruh di kode atau dikirim ke browser.
    'gemini' => [
        'key' => env('GEMINI_API_KEY'),
        // gemini-2.5-* sudah ditutup untuk pengguna baru (Des 2026); flash-lite = cepat & kuota gratis longgar
        'model' => env('GEMINI_MODEL', 'gemini-3.5-flash-lite'),
    ],

];
