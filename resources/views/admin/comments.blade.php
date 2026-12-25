@php
  $when = fn ($iso) => \Illuminate\Support\Carbon::parse($iso)->timezone('Asia/Jakarta')->locale('id')->translatedFormat('j M Y, H.i');
  $sections = [
      'pending' => ['Menunggu persetujuan', 'Draf dari AI. Edit bila perlu, lalu kirim atau abaikan.'],
      'unprocessed' => ['Belum diproses', 'Komentar lama atau yang gagal dinilai AI.'],
      'spam' => ['Ditandai spam', 'Tidak dibalas. Hapus lewat Supabase → Table Editor bila perlu.'],
      'done' => ['Selesai', 'Sudah dibalas (otomatis atau olehmu) atau diabaikan.'],
  ];
  $statusLabel = ['auto' => 'Dibalas otomatis', 'sent' => 'Dibalas', 'ignored' => 'Diabaikan'];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  @include('admin._style')
  <title>Komentar | Admin Rudianto</title>
  <style>
    .top { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 26px; }
    .top-right { display: flex; gap: 8px; }
    h1 { color: var(--ink); font-size: clamp(24px, 4vw, 30px); margin: 6px 0 4px; letter-spacing: -.02em; }
    .lead { color: var(--muted); font-size: 14px; margin-bottom: 22px; }
    .stats { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 26px; }
    .stat { padding: 6px 12px; border-radius: 99px; border: 1px solid var(--line-2); font-size: 13px; color: var(--muted); text-decoration: none; }
    .stat b { color: var(--ink); } .stat.hot { border-color: rgba(var(--accent-rgb), .55); color: var(--accent); } .stat.hot b { color: var(--accent); }
    section { margin-bottom: 34px; }
    section > h2 { color: var(--ink); font-size: 18px; display: flex; align-items: center; gap: 10px; }
    section > h2 small { font: 500 11px var(--mono); color: var(--muted); }
    section > p { color: var(--muted); font-size: 13px; margin: 2px 0 14px; }
    .item { padding: 16px; margin-bottom: 12px; }
    .item-head { display: flex; justify-content: space-between; gap: 10px; align-items: baseline; flex-wrap: wrap; }
    .item-head strong { color: var(--ink); }
    .item-head time, .tag { font: 11px var(--mono); color: var(--muted); }
    .tag { padding: 2px 8px; border-radius: 99px; border: 1px solid var(--line-2); }
    .tag.gold { color: var(--accent); border-color: rgba(var(--accent-rgb), .45); }
    .msg { margin: 8px 0 12px; padding: 9px 12px; border-radius: 4px 10px 10px 10px; background: #131313; box-shadow: inset 2px 0 0 rgba(var(--accent-rgb), .55);
      color: #e2e2e2; white-space: pre-wrap; overflow-wrap: anywhere; }
    .reply { margin: 8px 0 0 14px; padding-left: 12px; border-left: 2px solid rgba(var(--accent-rgb), .45); font-size: 14px; color: var(--text); white-space: pre-wrap; overflow-wrap: anywhere; }
    .reply b { color: var(--accent); font-weight: 600; }
    .actions { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 10px; }
    .actions form { display: inline; }
    .label { display: block; font: 500 10px var(--mono); letter-spacing: .14em; text-transform: uppercase; color: var(--muted); margin-bottom: 6px; }
    .empty { padding: 18px; text-align: center; color: var(--muted); font-size: 14px; border: 1px dashed var(--line-2); border-radius: 12px; }
    .note { margin-bottom: 20px; }
    @media (max-width: 520px) { .top { flex-direction: column; align-items: flex-start; } .actions .btn { flex: 1; } }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="top">
      <a class="logo" href="{{ route('home') }}">Rudayy<span>.</span></a>
      <div class="top-right">
        <a class="btn" href="{{ route('home') }}#comments">Lihat website</a>
        <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="btn" type="submit">Keluar</button></form>
      </div>
    </div>

    <span class="eyebrow">Admin</span>
    <h1>Balasan Komentar</h1>
    <p class="lead">Komentar ringan dibalas otomatis. Pertanyaan, permintaan, dan kritik menunggu persetujuanmu di sini.</p>

    @if (session('status'))<div class="note ok" role="status">{{ session('status') }}</div>@endif
    @if ($error)<div class="note err" role="alert">{{ $error }}</div>@endif

    @unless ($error)
      <div class="stats">
        @foreach ($sections as $key => [$title])
          <a class="stat {{ $key === 'pending' && count($groups[$key] ?? []) ? 'hot' : '' }}" href="#{{ $key }}"><b>{{ count($groups[$key] ?? []) }}</b> {{ $title }}</a>
        @endforeach
      </div>

      @foreach ($sections as $key => [$title, $desc])
        <section id="{{ $key }}">
          <h2>{{ $title }} <small>{{ count($groups[$key] ?? []) }}</small></h2>
          <p>{{ $desc }}</p>

          @forelse ($groups[$key] ?? [] as $c)
            @php $d = $c['draft_row']; @endphp
            <article class="card item">
              <div class="item-head">
                <strong>{{ $c['name'] }}</strong>
                <span>
                  @if ($d && $key === 'done')<span class="tag {{ $d['status'] === 'auto' ? 'gold' : '' }}">{{ $statusLabel[$d['status']] ?? $d['status'] }}</span>@endif
                  @if ($d && $d['category'] === 'error')<span class="tag">AI gagal</span>@endif
                  <time datetime="{{ $c['created_at'] }}">{{ $when($c['created_at']) }}</time>
                </span>
              </div>
              <div class="msg">{{ $c['message'] }}</div>

              @foreach ($c['replies'] as $r)
                <div class="reply"><b>{{ $r['name'] }}:</b> {{ $r['message'] }}</div>
              @endforeach

              @if ($key === 'pending')
                <form method="POST" action="{{ route('admin.comments.approve', $c['id']) }}" class="js-once">
                  @csrf
                  <label class="label" for="reply-{{ $c['id'] }}">Draf balasan (bisa diedit)</label>
                  <textarea id="reply-{{ $c['id'] }}" name="reply" required minlength="2" maxlength="500">{{ old('reply', $d['draft'] ?? '') }}</textarea>
                  <div class="actions">
                    <button class="btn btn-primary" type="submit">Kirim balasan</button>
                  </div>
                </form>
                <div class="actions">
                  <form method="POST" action="{{ route('admin.comments.ignore', $c['id']) }}" class="js-once">@csrf<button class="btn" type="submit">Abaikan</button></form>
                  <form method="POST" action="{{ route('admin.comments.retry', $c['id']) }}" class="js-once">@csrf<button class="btn" type="submit">Buat draf baru</button></form>
                </div>
              @elseif ($key === 'unprocessed' || $key === 'spam')
                <div class="actions">
                  <form method="POST" action="{{ route('admin.comments.retry', $c['id']) }}" class="js-once">@csrf<button class="btn" type="submit">{{ $key === 'spam' ? 'Nilai ulang' : 'Proses dengan AI' }}</button></form>
                  @if ($key === 'spam')
                    <form method="POST" action="{{ route('admin.comments.ignore', $c['id']) }}" class="js-once">@csrf<button class="btn" type="submit">Tandai selesai</button></form>
                  @endif
                </div>
              @endif
            </article>
          @empty
            <div class="empty">Tidak ada komentar di sini.</div>
          @endforelse
        </section>
      @endforeach
    @endunless
  </div>
  <script>
    // cegah klik ganda: tombol dinonaktifkan selama permintaan berjalan (AI butuh beberapa detik)
    document.querySelectorAll('form.js-once').forEach(f => f.addEventListener('submit', () => {
      f.querySelectorAll('button').forEach(b => { b.disabled = true; b.textContent = 'Memproses…'; });
    }));
  </script>
</body>
</html>
