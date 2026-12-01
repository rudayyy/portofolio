<?php

namespace App\Http\Controllers;

use App\Services\PortfolioAssistant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Throwable;

/**
 * Endpoint widget "Tanya Rudayy AI".
 *
 * Pengaman: validasi panjang pesan & riwayat, honeypot `website`, dan batas
 * permintaan per IP. Catatan: di Vercel cache bersifat sementara, jadi batas
 * per-IP hanya berlaku per instance — pengaman utamanya adalah API key Gemini
 * versi gratis (tanpa billing), sehingga penyalahgunaan paling jauh hanya
 * menghabiskan kuota, bukan menimbulkan tagihan.
 */
class ChatController extends Controller
{
    public function send(Request $request, PortfolioAssistant $assistant): JsonResponse
    {
        // honeypot: field tersembunyi yang hanya diisi bot
        if (filled($request->input('website'))) {
            return response()->json(['error' => 'Permintaan ditolak.'], 422);
        }

        $data = $request->validate([
            'message' => ['required', 'string', 'min:1', 'max:500'],
            'history' => ['sometimes', 'array', 'max:10'],
            'history.*.role' => ['required', 'string', 'in:user,assistant'],
            'history.*.content' => ['required', 'string', 'max:1500'],
        ]);

        if (! $assistant->enabled()) {
            return response()->json([
                'error' => 'Asisten AI belum diaktifkan. Sementara itu, hubungi Rudianto lewat bagian Kontak.',
            ], 503);
        }

        $ip = $request->ip();
        foreach ([['chat-min:'.$ip, 8, 60], ['chat-day:'.$ip, 60, 86400]] as [$key, $max, $decay]) {
            if (RateLimiter::tooManyAttempts($key, $max)) {
                return response()->json([
                    'error' => 'Terlalu banyak pertanyaan. Coba lagi sebentar lagi, ya.',
                ], 429);
            }
            RateLimiter::hit($key, $decay);
        }

        try {
            $reply = $assistant->ask(trim($data['message']), $data['history'] ?? []);
        } catch (Throwable $e) {
            Log::warning('Rudayy AI gagal: '.$e->getMessage());
            $busy = $e->getMessage() === 'quota';

            return response()->json([
                'error' => $busy
                    ? 'Asisten sedang ramai. Coba lagi beberapa saat lagi.'
                    : 'Maaf, asisten sedang tidak bisa menjawab. Coba lagi nanti atau hubungi lewat email.',
            ], $busy ? 429 : 502);
        }

        if ($reply === '') {
            $reply = 'Maaf, saya belum bisa menjawab itu. Coba tanyakan tentang proyek, keahlian, atau cara menghubungi Rudianto.';
        }

        return response()->json(['reply' => $reply]);
    }
}
