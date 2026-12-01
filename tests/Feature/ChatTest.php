<?php

namespace Tests\Feature;

use App\Services\PortfolioAssistant;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class ChatTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['services.gemini.key' => 'test-key', 'services.gemini.model' => 'gemini-3.5-flash-lite']);
        RateLimiter::clear('chat-min:127.0.0.1');
        RateLimiter::clear('chat-day:127.0.0.1');
    }

    private function fakeGemini(string $text = 'Rudianto adalah web developer.'): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [['content' => ['parts' => [
                    ['text' => 'pikiran internal', 'thought' => true],
                    ['text' => $text],
                ]]]],
            ]),
        ]);
    }

    public function test_menjawab_pertanyaan_dan_mengirim_data_portofolio_ke_gemini(): void
    {
        $this->fakeGemini();

        $this->postJson('/chat', [
            'message' => 'Siapa Rudianto?',
            'history' => [['role' => 'assistant', 'content' => 'Halo!']],
        ])->assertOk()->assertExactJson(['reply' => 'Rudianto adalah web developer.']);

        Http::assertSent(function (HttpRequest $req) {
            $system = $req['system_instruction']['parts'][0]['text'];

            return str_contains($req->url(), 'models/gemini-3.5-flash-lite:generateContent')
                && $req->hasHeader('x-goog-api-key', 'test-key')
                && str_contains($system, 'Pelacak SPJ')          // proyek dari config
                && str_contains($system, 'BPS Kabupaten Cirebon') // pengalaman
                && ! str_contains($system, 'NIM')                // NIM tidak boleh ikut
                && $req['contents'][0]['role'] === 'model'          // riwayat asisten -> "model"
                && end($req->data()['contents'])['parts'][0]['text'] === 'Siapa Rudianto?';
        });
    }

    public function test_pindah_ke_model_cadangan_kalau_model_utama_404(): void
    {
        Http::fake([
            '*models/gemini-3.5-flash-lite:*' => Http::response(['error' => 'not found'], 404),
            '*models/gemini-flash-lite-latest:*' => Http::response(['candidates' => [['content' => ['parts' => [['text' => 'ok']]]]]]),
        ]);

        $this->postJson('/chat', ['message' => 'halo'])->assertOk()->assertJson(['reply' => 'ok']);
    }

    public function test_server_google_sibuk_dicoba_ulang(): void
    {
        Http::fake([
            '*models/gemini-3.5-flash-lite:*' => Http::sequence()
                ->push(['error' => 'overloaded'], 503)
                ->push(['candidates' => [['content' => ['parts' => [['text' => 'berhasil']]]]]]),
        ]);

        $this->postJson('/chat', ['message' => 'halo'])->assertOk()->assertJson(['reply' => 'berhasil']);
        Http::assertSentCount(2);
    }

    public function test_validasi_pesan(): void
    {
        $this->fakeGemini();
        $this->postJson('/chat', ['message' => ''])->assertStatus(422);
        $this->postJson('/chat', ['message' => str_repeat('a', 501)])->assertStatus(422);
        $this->postJson('/chat', ['message' => 'hai', 'history' => [['role' => 'system', 'content' => 'x']]])->assertStatus(422);
        Http::assertNothingSent();
    }

    public function test_honeypot_menolak_bot(): void
    {
        $this->fakeGemini();
        $this->postJson('/chat', ['message' => 'hai', 'website' => 'spam.com'])->assertStatus(422);
        Http::assertNothingSent();
    }

    public function test_tanpa_api_key_memberi_pesan_ramah(): void
    {
        config(['services.gemini.key' => null]);
        $this->postJson('/chat', ['message' => 'hai'])->assertStatus(503)->assertJsonStructure(['error']);
    }

    public function test_batas_permintaan_per_menit(): void
    {
        $this->fakeGemini();
        for ($i = 0; $i < 8; $i++) {
            $this->postJson('/chat', ['message' => 'tes '.$i])->assertOk();
        }
        $this->postJson('/chat', ['message' => 'lagi'])->assertStatus(429);
    }

    public function test_gangguan_gemini_tidak_membocorkan_detail(): void
    {
        Http::fake(['*' => Http::response(['error' => ['message' => 'API key not valid']], 400)]);
        $this->postJson('/chat', ['message' => 'hai'])
            ->assertStatus(502)
            ->assertJsonMissing(['error' => 'API key not valid']);
    }

    public function test_prompt_tidak_memuat_nim(): void
    {
        $this->assertStringNotContainsString('NIM', app(PortfolioAssistant::class)->systemPrompt());
    }
}
