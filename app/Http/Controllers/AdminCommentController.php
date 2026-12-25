<?php

namespace App\Http\Controllers;

use App\Services\CommentReplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;
use Throwable;

/**
 * Halaman /admin/komentar: menyetujui, mengedit, atau mengabaikan draf balasan AI.
 * Login hanya dengan satu password (hash bcrypt di ADMIN_PASSWORD_HASH).
 */
class AdminCommentController extends Controller
{
    public function loginForm(): View|RedirectResponse
    {
        return session('is_admin') ? redirect()->route('admin.comments') : view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate(['password' => ['required', 'string', 'max:200']]);

        $key = 'admin-login:'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors(['password' => 'Terlalu banyak percobaan. Coba lagi '.RateLimiter::availableIn($key).' detik lagi.']);
        }

        $hash = (string) config('services.admin.password_hash');
        if ($hash === '' || ! Hash::check($request->input('password'), $hash)) {
            RateLimiter::hit($key, 60);

            return back()->withErrors(['password' => $hash === '' ? 'Password admin belum diatur (ADMIN_PASSWORD_HASH).' : 'Password salah.']);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();
        $request->session()->put('is_admin', true);

        return redirect()->route('admin.comments');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('is_admin');
        $request->session()->regenerate();

        return redirect()->route('admin.login');
    }

    public function index(CommentReplier $replier): View
    {
        $rows = [];
        $error = null;
        if (! $replier->enabled()) {
            $error = 'Fitur balasan belum aktif: isi SUPABASE_SECRET_KEY dan GEMINI_API_KEY.';
        } else {
            try {
                $rows = $replier->adminOverview();
            } catch (Throwable $e) {
                Log::warning('Admin komentar gagal memuat: '.$e->getMessage());
                $error = 'Gagal memuat data dari Supabase. Pastikan database/supabase/replies.sql sudah dijalankan.';
            }
        }

        $groups = collect($rows)->groupBy(function ($c) {
            $d = $c['draft_row'];

            return match (true) {
                $d === null => 'unprocessed',
                $d['status'] === 'pending' && $d['category'] === 'spam' => 'spam',
                $d['status'] === 'pending' => 'pending',
                default => 'done',
            };
        });

        return view('admin.comments', ['groups' => $groups, 'error' => $error]);
    }

    public function approve(Request $request, int $id, CommentReplier $replier): RedirectResponse
    {
        $data = $request->validate(['reply' => ['required', 'string', 'min:2', 'max:500']]);

        return $this->run(fn () => $replier->approve($id, $data['reply']), 'Balasan terkirim.');
    }

    public function ignore(int $id, CommentReplier $replier): RedirectResponse
    {
        return $this->run(fn () => $replier->ignore($id), 'Komentar diabaikan.');
    }

    public function retry(int $id, CommentReplier $replier): RedirectResponse
    {
        $labels = ['replied' => 'Dibalas otomatis.', 'queued' => 'Draf dibuat, menunggu persetujuan.', 'spam' => 'Ditandai sebagai spam.',
            'skipped' => 'Komentar ini tidak perlu dibalas.', 'error' => 'AI sedang tidak bisa menilai. Coba lagi nanti.'];

        return $this->run(fn () => $labels[$replier->retry($id)] ?? 'Selesai.');
    }

    private function run(callable $action, ?string $ok = null): RedirectResponse
    {
        try {
            $result = $action();

            return back()->with('status', $ok ?? $result);
        } catch (Throwable $e) {
            Log::warning('Aksi admin komentar gagal: '.$e->getMessage());

            return back()->with('status', 'Gagal: Supabase atau AI tidak merespons. Coba lagi.');
        }
    }
}
