<?php

namespace App\Http\Controllers;

use App\Services\CommentReplier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Throwable;

/**
 * Dipanggil browser sesaat setelah pengunjung mengirim komentar.
 * Tidak memercayai browser: server sendiri yang mengambil komentar dari Supabase,
 * dan hanya memproses komentar yang baru (≤ 10 menit) dan belum pernah diproses.
 */
class CommentReplyController extends Controller
{
    public function process(Request $request, int $id, CommentReplier $replier): JsonResponse
    {
        if (! $replier->enabled()) {
            return response()->json(['status' => 'disabled']);
        }

        $key = 'comment-reply:'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 10)) {
            return response()->json(['status' => 'busy'], 429);
        }
        RateLimiter::hit($key, 60);

        try {
            $comment = $replier->findComment($id);
            if (! $comment) {
                return response()->json(['status' => 'not_found'], 404);
            }
            // komentar lama hanya boleh diproses dari halaman admin
            if (Carbon::parse($comment['created_at'])->lt(now()->subMinutes(10))) {
                return response()->json(['status' => 'skipped']);
            }

            return response()->json(['status' => $replier->process($id)]);
        } catch (Throwable $e) {
            Log::warning('Balasan komentar gagal: '.$e->getMessage());

            return response()->json(['status' => 'error'], 502);
        }
    }
}
