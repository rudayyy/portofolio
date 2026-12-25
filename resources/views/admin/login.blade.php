<!DOCTYPE html>
<html lang="id">
<head>
  @include('admin._style')
  <title>Masuk Admin | Rudianto</title>
  <style>
    .box { max-width: 380px; margin: 12vh auto 0; padding: 30px 26px; }
    .box h1 { color: var(--ink); font-size: 24px; margin: 8px 0 4px; }
    .box p { color: var(--muted); font-size: 14px; margin-bottom: 20px; }
    .box label { display: block; font: 500 11px var(--mono); letter-spacing: .14em; text-transform: uppercase; color: var(--muted); margin-bottom: 8px; }
    .box .btn { width: 100%; margin-top: 16px; }
    .box .note { margin-top: 14px; }
    .back { display: block; text-align: center; margin-top: 18px; font-size: 13px; color: var(--muted); }
  </style>
</head>
<body>
  <div class="wrap">
    <form class="card box" method="POST" action="{{ route('admin.login.submit') }}">
      @csrf
      <a class="logo" href="{{ route('home') }}">Rudayy<span>.</span></a>
      <h1>Masuk Admin</h1>
      <p>Kelola draf balasan komentar portofolio.</p>
      <label for="password">Password</label>
      <input id="password" type="password" name="password" required autofocus autocomplete="current-password">
      <button class="btn btn-primary" type="submit">Masuk</button>
      @error('password')<div class="note err" role="alert">{{ $message }}</div>@enderror
      <a class="back" href="{{ route('home') }}">← Kembali ke portofolio</a>
    </form>
  </div>
</body>
</html>
