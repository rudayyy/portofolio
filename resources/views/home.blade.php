@php
  $name     = $profil['Nama Lengkap'] ?? 'Rudianto';
  $prodi    = $profil['Prodi'] ?? 'Teknik Informatika';
  $pad      = fn ($n) => str_pad((string) $n, 2, '0', STR_PAD_LEFT);
  $hasLink  = fn ($l) => $l !== '' && $l !== '#';
  $years    = max(1, (int) date('Y') - (int) ($profil['Angkatan'] ?? date('Y')));
  $catLabel = ['web' => 'Web', 'desktop' => 'Desktop', 'mobile' => 'Mobile', 'desain' => 'Desain', 'other' => 'Lainnya'];
  $cats     = collect($projects)->pluck('cat')->unique()->values();
  $devicon  = 'https://cdn.jsdelivr.net/gh/devicons/devicon@v2.16.0/icons/';
  $email    = $contact['email'] ?? '';
  $socials  = array_filter([
      'instagram' => $contact['instagram'] ?? '',
      'tiktok'    => $contact['tiktok'] ?? '',
      'github'    => $contact['github'] ?? '',
      'linkedin'  => $contact['linkedin'] ?? '',
      'whatsapp'  => !empty($contact['whatsapp']) ? 'https://wa.me/' . $contact['whatsapp'] : '',
      'email'     => $email ? 'mailto:' . $email : '',
  ]);
  $icons = [
      'instagram' => '<rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".6" fill="currentColor"/>',
      'tiktok'    => '<path d="M21 7.9v4a9.9 9.9 0 0 1-5-1.9v4.5a6.5 6.5 0 1 1-8-6.3v4.3a2.5 2.5 0 1 0 4 2V3h4.1A6 6 0 0 0 21 7.9z"/>',
      'github'    => '<path d="M9 19c-4.3 1.4-4.3-2.5-6-3m12 5v-3.5c0-1 .1-1.4-.5-2 2.8-.3 5.5-1.4 5.5-6a4.6 4.6 0 0 0-1.3-3.2 4.2 4.2 0 0 0-.1-3.2s-1.1-.3-3.5 1.3a12.3 12.3 0 0 0-6.2 0C6.5 2.8 5.4 3.1 5.4 3.1a4.2 4.2 0 0 0-.1 3.2A4.6 4.6 0 0 0 4 9.5c0 4.6 2.7 5.7 5.5 6-.6.6-.6 1.2-.5 2V21"/>',
      'linkedin'  => '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/>',
      'whatsapp'  => '<path d="M21 11.5a8.4 8.4 0 0 1-12.4 7.4L3 21l2.1-5.4A8.4 8.4 0 1 1 21 11.5z"/>',
      'email'     => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 6-10 7L2 6"/>',
      'pin'       => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/>',
  ];
  $svg = fn ($k, $s = 18) => '<svg width="'.$s.'" height="'.$s.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$icons[$k].'</svg>';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $name }} | Web Developer</title>
  <meta name="description" content="Portofolio {{ $name }}, mahasiswa {{ $prodi }} Universitas Muhammadiyah Cirebon, web developer.">
  <meta name="theme-color" content="#141414">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="icon" href="{{ asset('favicon.svg') }}?v=4" type="image/svg+xml">
  <link rel="icon" href="{{ asset('favicon.ico') }}?v=4" sizes="any">
  <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}?v=4">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="preload" as="image" href="{{ asset('images/rudi-cutout.webp') }}" type="image/webp">

  <style>
    :root {
      --bg: #141414;
      --bg-2: #181818;
      --card: #1c1c1c;
      --card-2: #212121;
      --line: #2a2a2a;
      --line-2: #353535;
      --ink: #f2f2f2;
      --text: #c9c9c9;
      --muted: #8d8d8d;
      --soft: #a6a6a6;   /* teks sekunder yang tetap terbaca (tag, label, instansi) */
      --accent: #e2a93b;   /* emas hangat — selaras dengan kancing & lambang almamater */
      --accent-2: #f0c063;
      --accent-rgb: 226, 169, 59;
      --accent-soft: rgba(var(--accent-rgb), .12);
      --on-accent: #1b1406;   /* teks gelap di atas latar emas (putih tidak terbaca) */
      --sans: 'Outfit', system-ui, sans-serif;
      --mono: 'JetBrains Mono', ui-monospace, monospace;
      --wrap: 1180px;
      --gut: clamp(20px, 5vw, 48px);
      --radius: 14px;
    }
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; scroll-padding-top: 80px; }
    body {
      background: var(--bg);
      background-image:
        linear-gradient(rgba(255,255,255,.022) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,.022) 1px, transparent 1px);
      background-size: 56px 56px;
      color: var(--text);
      font-family: var(--sans);
      font-size: 16px;
      line-height: 1.65;
      -webkit-font-smoothing: antialiased;
      overflow-x: hidden;
    }
    a { color: inherit; text-decoration: none; }
    img, svg { display: block; }
    button, input, textarea { font: inherit; color: inherit; }
    ::selection { background: var(--accent); color: var(--on-accent); }
    .wrap { max-width: var(--wrap); margin: 0 auto; padding: 0 var(--gut); }
    .mono { font-family: var(--mono); }
    .accent { color: var(--accent); }

    /* ───────── HEADER ───────── */
    .header { position: fixed; inset: 0 0 auto; z-index: 50; transition: background .3s, border-color .3s; border-bottom: 1px solid transparent; }
    .header.scrolled { background: rgba(20,20,20,.92); border-color: var(--line); }
    .header .wrap { height: 76px; display: flex; align-items: center; justify-content: space-between; gap: 24px; }
    .logo { font-weight: 700; font-size: 22px; color: var(--ink); letter-spacing: -.02em; }
    .logo span { color: var(--accent); }
    .nav { display: flex; gap: 4px; }
    .nav a { padding: 8px 16px; border-radius: 8px; font-size: 15px; color: var(--muted); transition: color .2s, background .2s; }
    .nav a:hover { color: var(--ink); }
    .nav a.on { color: var(--ink); background: var(--card-2); }
    .head-cta { display: inline-flex; align-items: center; gap: 8px; padding: 9px 16px; border: 1px solid var(--line-2); border-radius: 10px; font-size: 14px; font-weight: 500; color: var(--ink); transition: border-color .2s, background .2s; }
    .head-cta:hover { border-color: var(--accent); background: var(--accent-soft); }
    .burger { display: none; width: 42px; height: 42px; border: 1px solid var(--line-2); border-radius: 10px; background: none; cursor: pointer; align-items: center; justify-content: center; flex-direction: column; gap: 5px; }
    .burger span { width: 18px; height: 1.5px; background: var(--ink); transition: transform .3s, opacity .3s; }
    .menu-open .burger span:nth-child(1) { transform: translateY(6.5px) rotate(45deg); }
    .menu-open .burger span:nth-child(2) { opacity: 0; }
    .menu-open .burger span:nth-child(3) { transform: translateY(-6.5px) rotate(-45deg); }
    @media (max-width: 860px) {
      .nav { position: fixed; inset: 76px 0 auto; flex-direction: column; padding: 12px var(--gut) 20px; background: rgba(20,20,20,.98); border-bottom: 1px solid var(--line); transform: translateY(-8px); opacity: 0; visibility: hidden; transition: .25s; }
      .menu-open .nav { transform: none; opacity: 1; visibility: visible; }
      .nav a { padding: 12px 14px; font-size: 16px; }
      .head-cta { display: none; }
      .burger { display: flex; }
    }

    /* ───────── BUTTONS ───────── */
    .btn { display: inline-flex; align-items: center; justify-content: center; gap: 12px; padding: 15px 26px; border-radius: 10px; font-weight: 600; font-size: 15px; border: 1px solid transparent; cursor: pointer; transition: transform .2s, background .2s, border-color .2s, box-shadow .2s; }
    .btn:hover { transform: translateY(-2px); }
    .btn-primary { background: var(--accent); color: var(--on-accent); box-shadow: 0 10px 30px -10px rgba(var(--accent-rgb),.6); }
    .btn-primary:hover { background: var(--accent-2); box-shadow: 0 14px 36px -10px rgba(var(--accent-rgb),.75); }
    .btn-ghost { border-color: var(--accent); color: var(--ink); background: transparent; }
    .btn-ghost:hover { background: var(--accent-soft); }
    .btn-soft { border-color: var(--line-2); color: var(--ink); background: var(--card); padding: 12px 20px; font-size: 14px; }
    .btn-soft:hover { border-color: var(--accent); }
    .btn[disabled] { opacity: .45; cursor: not-allowed; transform: none; }

    /* ───────── HERO ───────── */
    .hero { position: relative; min-height: 100vh; min-height: 100svh; display: flex; align-items: center; padding: 110px 0 70px; overflow: hidden; }
    .hero::before { content: ''; position: absolute; width: 760px; height: 760px; right: -160px; top: 50%; transform: translateY(-50%); background: radial-gradient(circle, rgba(var(--accent-rgb),.16), transparent 62%); pointer-events: none; }
    .hero .wrap { display: grid; grid-template-columns: 1.1fr .9fr; gap: 40px; align-items: center; width: 100%; position: relative; }
    .hello { font-family: var(--mono); font-size: 14px; letter-spacing: .25em; color: var(--accent); margin-bottom: 14px; }
    /* RUDIANTO dalam satu baris: RUDI solid + ANTO bergaris */
    .name { font-weight: 900; line-height: 1; letter-spacing: -.03em; text-transform: uppercase; white-space: nowrap; font-size: clamp(3rem, min(7.3vw, 14vh), 6.6rem); }
    .name .solid { color: var(--ink); }
    .name .outline { color: transparent; -webkit-text-stroke: 1.5px #8a8a8a; }
    @media (max-width: 900px) { .name { font-size: 15vw; } .name .outline { -webkit-text-stroke-width: 1.2px; } }
    .role { font-size: clamp(1.6rem, 3vw, 2.5rem); font-weight: 300; color: var(--ink); line-height: 1.2; margin: 26px 0 16px; }
    .role b { font-weight: 400; color: var(--accent); }
    .lead { max-width: 540px; font-size: 17px; color: var(--muted); }
    .hero-actions { display: flex; flex-wrap: wrap; gap: 14px; margin: 30px 0 26px; }
    .socials { display: flex; gap: 12px; }
    .socials a { width: 46px; height: 46px; border-radius: 50%; border: 1px solid var(--line-2); display: grid; place-items: center; color: var(--text); transition: border-color .2s, color .2s, transform .2s; }
    .socials a:hover { border-color: var(--accent); color: var(--accent); transform: translateY(-2px); }

    .portrait { position: relative; justify-self: center; width: min(430px, 82vw); aspect-ratio: 1; margin-top: 60px; }
    .portrait .ring { position: absolute; inset: -14px; border-radius: 50%; border: 1px solid rgba(var(--accent-rgb),.35); box-shadow: 0 0 60px rgba(var(--accent-rgb),.18); }
    .portrait .disc { position: absolute; inset: 0; border-radius: 50%; background: radial-gradient(circle at 50% 35%, #3a2c12 0%, #241a0a 55%, #160f06 100%); overflow: hidden; }
    .portrait .disc::after { content: ''; position: absolute; inset: 0; background: linear-gradient(rgba(255,255,255,.04) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.04) 1px, transparent 1px); background-size: 28px 28px; }
    .portrait .clip { position: absolute; left: 0; right: 0; bottom: 0; top: -26%; border-radius: 0 0 50% 50% / 0 0 39.7% 39.7%; overflow: hidden; }
    .portrait img { position: absolute; left: 50%; bottom: -2%; height: 104%; width: auto; max-width: none; transform: translateX(-50%); }
    .badge { position: absolute; right: -18px; top: 12%; display: flex; align-items: center; gap: 10px; padding: 10px 14px; background: rgba(24,24,24,.94); border: 1px solid var(--line-2); border-radius: 8px; font-family: var(--mono); font-size: 11px; letter-spacing: .12em; text-transform: uppercase; color: var(--ink); white-space: nowrap; }
    .badge i { width: 16px; height: 16px; border-radius: 50%; border: 1.5px solid var(--accent); display: grid; place-items: center; }
    .badge i::after { content: ''; width: 6px; height: 6px; border-radius: 50%; background: var(--accent); animation: pulse 1.8s infinite; }
    @keyframes pulse { 50% { opacity: .35; } }
    .code-chip { position: absolute; left: -60px; bottom: 8%; padding: 14px 20px; background: rgba(24,24,24,.96); border: 1px solid var(--line-2); border-left: 2px solid var(--accent); border-radius: 0 8px 8px 0; font-family: var(--mono); font-size: 13px; line-height: 1.8; color: var(--muted); }
    .code-chip b { color: var(--ink); font-weight: 500; }

    @media (max-width: 900px) {
      .hero .wrap { grid-template-columns: 1fr; gap: 20px; }
      .portrait { order: -1; width: min(320px, 76vw); margin: 40px auto 10px; }
      .code-chip { left: -12px; font-size: 11px; padding: 10px 14px; }
      .badge { right: -8px; font-size: 10px; }
    }

    /* ───────── SECTION HEADING ───────── */
    .section { padding: 110px 0; position: relative; }
    .sec-head { text-align: center; margin-bottom: 64px; }
    .kicker { font-family: var(--mono); font-size: 12px; letter-spacing: .3em; color: var(--accent); text-transform: uppercase; }
    .kicker::before { content: '✦ '; }
    .sec-head h2 { font-size: clamp(2.4rem, 5vw, 3.6rem); font-weight: 800; letter-spacing: -.03em; color: var(--ink); margin: 14px 0 10px; line-height: 1.05; }
    .sec-head h2 span { color: var(--accent); }
    .sec-head .bar { width: 64px; height: 2px; margin: 18px auto; background: linear-gradient(90deg, transparent, var(--accent), transparent); position: relative; }
    .sec-head .bar::after { content: ''; position: absolute; left: 50%; top: 50%; width: 6px; height: 6px; margin: -3px 0 0 -3px; border-radius: 50%; background: var(--accent); }
    .sec-head p { color: var(--muted); }

    .card { background: var(--card); border: 1px solid var(--line); border-radius: var(--radius); }

    /* ───────── ABOUT ───────── */
    .about-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 48px; align-items: center; }
    .editor { overflow: hidden; }
    .editor-top { display: flex; align-items: center; gap: 8px; padding: 14px 18px; border-bottom: 1px solid var(--line); }
    .editor-top i { width: 11px; height: 11px; border-radius: 50%; background: #3a3a3a; }
    .editor-top i:first-child { background: var(--accent); }
    .editor-top span { margin-left: auto; font-family: var(--mono); font-size: 12px; color: var(--muted); }
    .editor pre { padding: 20px 0; font-family: var(--mono); font-size: 14px; line-height: 2; overflow-x: auto; }
    .editor .ln { display: inline-block; width: 46px; text-align: right; padding-right: 18px; color: #4d4d4d; user-select: none; }
    .tk-k { color: #ff8a97; } .tk-s { color: #e8c48a; } .tk-p { color: var(--ink); } .tk-c { color: #5e5e5e; }
    .about-text p { margin-bottom: 16px; }
    .about-text p strong { color: var(--ink); }
    .about-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 26px; }

    /* statistik berdiri sendiri seperti lamzdev: tanpa latar kartu, garis tipis, jarak lebih jauh */
    .stats { display: grid; grid-template-columns: repeat(3, 1fr); margin-top: 96px; border: 1px solid var(--line); border-radius: var(--radius); }
    .stat { padding: 34px 20px; text-align: center; border-right: 1px solid var(--line); }
    .stat b { font-variant-numeric: tabular-nums; }
    .stat:last-child { border-right: 0; }
    .stat b { display: block; font-size: 2.6rem; font-weight: 700; color: var(--accent); line-height: 1; }
    .stat span { display: block; margin-top: 10px; font-size: 14px; color: var(--muted); }

    .sub-title { text-align: center; font-size: 1.4rem; font-weight: 600; color: var(--ink); margin: 76px 0 26px; }
    .skills { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
    .skill { display: flex; align-items: center; gap: 16px; padding: 18px 20px; transition: border-color .2s, transform .2s; }
    .skill:hover { border-color: rgba(var(--accent-rgb),.5); transform: translateY(-3px); }
    .skill-ico { width: 46px; height: 46px; flex: none; border-radius: 10px; background: var(--card-2); border: 1px solid var(--line); display: grid; place-items: center; }
    .skill-ico img { width: 26px; height: 26px; }
    .skill-ico img.lift { filter: brightness(2.4) saturate(.8); } /* ikon berwarna gelap (mis. MySQL) */
    .skill-ico b { font-size: 14px; color: var(--ink); }
    .skill-body { flex: 1; min-width: 0; }
    .skill-top { display: flex; justify-content: space-between; gap: 10px; }
    .skill-top strong { color: var(--ink); font-weight: 600; font-size: 15px; }
    .skill-cat { font-size: 13px; color: var(--muted); }

    .exp-list { display: grid; gap: 16px; }
    .exp { display: grid; grid-template-columns: 180px 1fr; gap: 28px; padding: 28px; border-left: 2px solid var(--accent); }
    .exp-side { display: flex; flex-direction: column; align-items: flex-start; gap: 10px; }
    .now-pill { border-color: rgba(var(--accent-rgb),.5); color: var(--accent); }
    .exp-period { font-family: var(--mono); font-size: 13px; color: var(--muted); }
    .exp h4 { color: var(--ink); font-size: 1.2rem; font-weight: 700; line-height: 1.25; }
    .exp-org { color: var(--soft); font-size: 15px; margin: 2px 0 10px; }
    .exp p { font-size: 14.5px; color: var(--muted); }
    .exp ul { list-style: none; margin-top: 14px; display: grid; gap: 9px; }
    .exp li { position: relative; padding-left: 22px; font-size: 14.5px; color: var(--text); }
    .exp li::before { content: '▹'; position: absolute; left: 0; color: var(--muted); }
    @media (max-width: 700px) { .exp { grid-template-columns: 1fr; gap: 14px; padding: 22px; } .exp-side { flex-direction: row; align-items: center; } }
    .edu-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .timeline { padding: 28px 28px 10px; }
    .tl-item { position: relative; padding: 0 0 26px 40px; }
    .tl-item::before { content: ''; position: absolute; left: 10px; top: 26px; bottom: 0; width: 1px; background: var(--line-2); }
    .tl-item:last-child::before { display: none; }
    .tl-dot { position: absolute; left: 0; top: 2px; width: 21px; height: 21px; border-radius: 50%; border: 1px solid var(--line-2); background: var(--card); font-family: var(--mono); font-size: 10px; display: grid; place-items: center; color: var(--muted); }
    .tl-item.now .tl-dot { background: var(--accent); border-color: var(--accent); color: var(--on-accent); box-shadow: 0 0 0 5px var(--accent-soft); }
    .tl-head { display: flex; justify-content: space-between; align-items: baseline; gap: 12px; flex-wrap: wrap; }
    .tl-head strong { color: var(--ink); font-weight: 600; font-size: 17px; }
    .pill { font-family: var(--mono); font-size: 11px; padding: 3px 10px; border: 1px solid var(--line-2); border-radius: 99px; color: var(--muted); white-space: nowrap; }
    .tl-item.now .pill { border-color: rgba(var(--accent-rgb),.5); color: var(--accent); }
    .tl-major { font-size: 14px; color: var(--soft); margin: 2px 0 6px; }
    .tl-item p { font-size: 14px; color: var(--muted); }
    .courses { padding: 28px; }
    .courses h3 { color: var(--ink); font-size: 17px; font-weight: 600; margin-bottom: 4px; }
    .courses > p { font-size: 13px; color: var(--muted); margin-bottom: 14px; }
    .courses li { list-style: none; display: flex; align-items: center; gap: 12px; padding: 11px 0; border-bottom: 1px dashed var(--line-2); font-size: 14px; }
    .courses ul { display: grid; grid-template-columns: 1fr 1fr; column-gap: 28px; }
    .courses li:last-child, .courses li:nth-last-child(2):nth-child(odd) { border-bottom: 0; }
    @media (max-width: 560px) { .courses ul { grid-template-columns: 1fr; } .courses li:nth-last-child(2):nth-child(odd) { border-bottom: 1px dashed var(--line-2); } }
    .courses li span { flex: 1; color: var(--text); }
    .courses li small { font-family: var(--mono); font-size: 11px; color: var(--muted); }
    .grade { width: 32px; height: 26px; border-radius: 6px; display: grid; place-items: center; font-family: var(--mono); font-weight: 600; font-size: 12px; background: var(--card-2); border: 1px solid var(--line-2); color: var(--ink); }
    .grade.a { background: var(--accent-soft); border-color: rgba(var(--accent-rgb),.45); color: var(--accent-2); }
    .hobi-wrap { margin-top: 40px; text-align: center; }
    .hobi { display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; margin-top: 14px; }
    .hobi span { padding: 7px 16px; border: 1px solid var(--line-2); border-radius: 99px; font-size: 14px; color: var(--text); }

    @media (max-width: 900px) {
      .about-grid, .edu-grid { grid-template-columns: 1fr; }
      .skills { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 560px) {
      .skills { grid-template-columns: 1fr; }
      .stats { grid-template-columns: 1fr; }
      .stat { border-right: 0; border-bottom: 1px solid var(--line); }
      .stat:last-child { border-bottom: 0; }
    }

    /* ───────── PROJECTS ───────── */
    .filters { display: flex; justify-content: center; flex-wrap: wrap; gap: 8px; margin: -26px 0 40px; }
    .filters button { padding: 9px 18px; border-radius: 99px; border: 1px solid var(--line-2); background: transparent; font-size: 14px; color: var(--muted); cursor: pointer; transition: .2s; }
    .filters button:hover { color: var(--ink); }
    .filters button.on { background: var(--accent); border-color: var(--accent); color: var(--on-accent); }
    .wrap-wide { max-width: calc(1180px + 2 * var(--gut)); } /* isi 1180px, sama seperti lamzdev */
    .projects { display: grid; grid-template-columns: repeat(2, 1fr); gap: 22px; }
    .project { overflow: hidden; display: flex; flex-direction: column; transition: border-color .25s, transform .25s; }
    .project.hide { display: none; }
    /* proyek tambahan disembunyikan sampai "Lihat Semua" diklik (kecuali saat filter aktif) */
    .projects:not(.expanded):not(.filtered) .project.extra { display: none; }
    .projects.expanded .project.extra { animation: rise .6s cubic-bezier(.2,.8,.2,1) both; }
    .more-wrap { display: flex; justify-content: center; margin-top: 40px; }
    .more-wrap.gone { display: none; }
    .more-btn i { font-style: normal; display: inline-block; transition: transform .3s; }
    .more-btn[aria-expanded="true"] i { transform: rotate(180deg); }
    /* gambar pipih seperti lamzdev (±577×270); bagian yang tampil bisa diatur lewat 'focus' di config */
    .shot { position: relative; aspect-ratio: 15 / 7; background: #101010; border-bottom: 1px solid var(--line); overflow: hidden; }
    .shot > img { width: 100%; height: 100%; object-fit: cover; object-position: center top; transition: transform .6s; }
    .project:hover .shot > img { transform: scale(1.04); }
    .shot .num { position: absolute; right: 12px; top: 12px; z-index: 2; padding: 5px 9px; border-radius: 20px; background: rgba(16,16,16,.8); box-shadow: 0 2px 12px rgba(0,0,0,.5); font-family: var(--mono); font-size: 12px; line-height: 1.2; color: var(--ink); }

    /* placeholder ilustrasi (dipakai selama belum ada screenshot) */
    .ph { position: absolute; inset: 0; display: grid; place-items: center; background: radial-gradient(circle at 70% 20%, rgba(var(--accent-rgb),.22), transparent 55%), linear-gradient(160deg, #1d1d1d, #121212); }
    .ph::before { content: ''; position: absolute; inset: 0; background: linear-gradient(rgba(255,255,255,.03) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.03) 1px, transparent 1px); background-size: 22px 22px; }
    .ph-frame { position: relative; background: #191919; border: 1px solid #333; border-radius: 10px; box-shadow: 0 24px 48px -18px rgba(0,0,0,.7); overflow: hidden; transition: transform .5s; }
    .project:hover .ph-frame { transform: translateY(-6px); }
    .ph-web { width: 74%; height: 72%; margin-top: 12%; border-radius: 10px 10px 0 0; border-bottom: 0; }
    .ph-bar { display: flex; align-items: center; gap: 5px; height: 26px; padding: 0 10px; border-bottom: 1px solid #2c2c2c; background: #1f1f1f; }
    .ph-bar i { width: 7px; height: 7px; border-radius: 50%; background: #3c3c3c; }
    .ph-bar i:first-child { background: var(--accent); }
    .ph-bar span { margin-left: 8px; flex: 1; height: 12px; border-radius: 6px; background: #2a2a2a; font-family: var(--mono); font-size: 8px; line-height: 12px; padding-left: 8px; color: #777; overflow: hidden; white-space: nowrap; }
    .ph-body { padding: 14px; display: grid; gap: 8px; }
    .ph-title { font-weight: 800; font-size: clamp(14px, 2vw, 20px); color: var(--ink); line-height: 1.1; letter-spacing: -.02em; }
    .ph-title em { font-style: normal; color: var(--accent); }
    .ph-line { height: 7px; border-radius: 4px; background: #2b2b2b; }
    .ph-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 7px; margin-top: 4px; }
    .ph-row div { height: 34px; border-radius: 6px; background: #232323; border: 1px solid #2d2d2d; }
    .ph-row div:first-child { background: var(--accent-soft); border-color: rgba(var(--accent-rgb),.35); }
    .ph-phone { width: 30%; height: 84%; margin-top: 18%; border-radius: 18px; padding: 16px 10px; display: grid; align-content: start; gap: 8px; }
    .ph-phone::before { content: ''; justify-self: center; width: 34%; height: 5px; border-radius: 3px; background: #2e2e2e; margin-bottom: 4px; }
    .ph-phone .ph-title { font-size: clamp(11px, 1.4vw, 14px); }
    .ph-chip { height: 22px; border-radius: 6px; background: #242424; display: flex; align-items: center; gap: 6px; padding: 0 7px; }
    .ph-chip::before { content: ''; width: 8px; height: 8px; border-radius: 50%; background: var(--accent); }
    .ph-chip:nth-child(2n)::before { background: #555; }
    .ph-board { width: 68%; height: 64%; padding: 14px; display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    .ph-board .ph-title { grid-column: 1 / -1; }
    .ph-sw { display: flex; gap: 6px; grid-column: 1 / -1; }
    .ph-sw i { flex: 1; height: 22px; border-radius: 5px; }
    .ph-term { width: 72%; height: 62%; font-family: var(--mono); font-size: clamp(9px, 1.1vw, 11px); }
    .ph-term .ph-body { color: #8a8a8a; line-height: 1.7; gap: 0; }
    .ph-term .ph-body b { color: var(--accent); font-weight: 500; }

    .project-body { padding: 26px; display: flex; flex-direction: column; flex: 1; background: #1f1f1f; }
    .stack { font-family: var(--mono); font-size: 12px; color: var(--soft); margin-bottom: 12px; }
    .project h3 { font-size: 1.55rem; font-weight: 700; color: var(--ink); line-height: 1.2; letter-spacing: -.01em; margin-bottom: 10px; }
    .project p { font-size: 15px; color: var(--soft); }
    .project-foot { margin-top: auto; padding-top: 18px; display: flex; align-items: center; justify-content: space-between; gap: 12px; font-size: 13px; color: var(--muted); }
    .ctx { display: inline-flex; align-items: center; gap: 10px; font-family: var(--mono); font-size: 11.5px; letter-spacing: .04em; color: var(--muted); }
    .ctx em { font-style: normal; color: var(--accent); }
    .ctx em::before { content: '·'; color: var(--line-2); margin-right: 10px; }
    .project-foot a { color: var(--ink); font-weight: 500; display: inline-flex; align-items: center; gap: 6px; }
    .project-foot a:hover { color: var(--accent); }
    @media (max-width: 760px) { .projects { grid-template-columns: 1fr; } }

    /* ───────── CONTACT ───────── */
    .contact-grid { display: grid; grid-template-columns: .9fr 1.1fr; gap: 22px; }
    .contact-info { padding: 32px; background: linear-gradient(160deg, rgba(var(--accent-rgb),.09), transparent 45%), var(--card); }
    .mini-label { font-family: var(--mono); font-size: 11px; letter-spacing: .2em; text-transform: uppercase; color: var(--muted); }
    .c-item:hover .c-ico, .form-head .c-ico { color: var(--accent); background: var(--accent-soft); border-color: transparent; }
    .contact-info h3 { font-size: 1.9rem; font-weight: 800; color: var(--ink); line-height: 1.1; margin: 14px 0 12px; letter-spacing: -.02em; }
    .contact-info h3 span { color: var(--accent); }
    .contact-info > p { color: var(--muted); font-size: 15px; margin-bottom: 24px; }
    .c-item { display: flex; align-items: center; gap: 14px; padding: 14px 16px; border: 1px solid var(--line); border-radius: 10px; background: var(--bg-2); margin-bottom: 10px; transition: border-color .2s; }
    a.c-item:hover { border-color: rgba(var(--accent-rgb),.5); }
    .c-ico { width: 38px; height: 38px; border-radius: 8px; background: var(--card-2); border: 1px solid var(--line); color: var(--soft); transition: color .2s, background .2s; display: grid; place-items: center; flex: none; }
    .c-item small { display: block; font-family: var(--mono); font-size: 10px; letter-spacing: .14em; text-transform: uppercase; color: var(--muted); }
    .c-item strong { display: block; color: var(--ink); font-weight: 500; font-size: 14.5px; word-break: break-all; }
    .avail { display: flex; align-items: center; gap: 12px; margin-top: 22px; font-size: 14px; color: var(--ink); }
    .avail i { width: 9px; height: 9px; border-radius: 50%; background: #2ecc71; box-shadow: 0 0 0 4px rgba(46,204,113,.15); }
    .avail small { display: block; color: var(--muted); font-size: 12px; }

    .form { padding: 32px; }
    .form-head { display: flex; align-items: center; gap: 14px; margin-bottom: 24px; }
    .form-head .c-ico { width: 44px; height: 44px; }
    .form-head strong { display: block; color: var(--ink); font-size: 18px; font-weight: 600; }
    .fields { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .field { display: grid; gap: 8px; }
    .field.full { grid-column: 1 / -1; }
    .field label { font-family: var(--mono); font-size: 11px; letter-spacing: .14em; text-transform: uppercase; color: var(--muted); }
    .field input, .field textarea { width: 100%; padding: 13px 15px; background: var(--bg-2); border: 1px solid var(--line-2); border-radius: 9px; outline: none; transition: border-color .2s, box-shadow .2s; color: var(--ink); }
    .field textarea { min-height: 130px; resize: vertical; }
    .field input:focus, .field textarea:focus { border-color: var(--accent); box-shadow: 0 0 0 3px var(--accent-soft); }
    .field input::placeholder, .field textarea::placeholder { color: #858585; } /* kontras ±4,8:1 */
    .form .btn { width: 100%; margin-top: 20px; justify-content: space-between; }
    .form-note { margin-top: 12px; text-align: center; font-size: 12px; color: var(--muted); }
    .hp { position: absolute; left: -9999px; width: 1px; height: 1px; opacity: 0; }
    @media (max-width: 860px) { .contact-grid { grid-template-columns: 1fr; } }
    @media (max-width: 520px) { .fields { grid-template-columns: 1fr; } .form, .contact-info { padding: 24px; } }

    /* ───────── COMMENTS (gaya lamzdev, aksen emas) ───────── */
    .comments { position: relative; display: grid; grid-template-columns: .92fr 1.08fr; overflow: hidden; border-radius: 22px; background: #151515;
      border-color: rgba(255,255,255,.08); box-shadow: 0 35px 100px rgba(0,0,0,.5); }
    /* garis tepi bercahaya (gradasi emas di dua sudut) */
    .comments::before { content: ''; position: absolute; inset: 0; z-index: 2; pointer-events: none; border-radius: inherit; padding: 1px;
      background: linear-gradient(135deg, rgba(var(--accent-rgb),.38), transparent 20%, transparent 78%, rgba(var(--accent-rgb),.16));
      -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0); -webkit-mask-composite: xor; mask-composite: exclude; }
    .c-form { position: relative; z-index: 1; padding: 40px; background: radial-gradient(circle at 0 0, rgba(var(--accent-rgb),.12), transparent 38%), linear-gradient(145deg, #202020, #181818); }
    .c-form::after { content: ''; position: absolute; inset: 0; z-index: -1; opacity: .08; pointer-events: none; background-image: radial-gradient(#fff .6px, transparent .7px); background-size: 8px 8px;
      -webkit-mask-image: linear-gradient(135deg, #000, transparent 68%); mask-image: linear-gradient(135deg, #000, transparent 68%); }
    .c-form-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 18px; margin-bottom: 28px; }
    .c-eyebrow { display: flex; align-items: center; gap: 9px; margin-bottom: 10px; font: 600 10px/1 var(--mono); letter-spacing: .24em; text-transform: uppercase; color: var(--accent); }
    .c-eyebrow::before { content: ''; width: 18px; height: 1px; background: var(--accent); box-shadow: 0 0 8px var(--accent); }
    .c-form-head h3 { color: var(--ink); font-size: clamp(24px, 2.3vw, 30px); font-weight: 700; letter-spacing: -.02em; line-height: 1.15; }
    .c-pill { display: inline-flex; align-items: center; gap: 6px; height: 30px; padding: 0 12px; border-radius: 99px; white-space: nowrap; flex: none;
      border: 1px solid rgba(var(--accent-rgb),.42); background: rgba(var(--accent-rgb),.1); color: var(--accent); box-shadow: 0 0 20px rgba(var(--accent-rgb),.1); font: 700 13px/1 var(--sans); }
    .c-pill small { font: 500 9px/1 var(--sans); letter-spacing: .08em; text-transform: uppercase; color: #a6a29a; }
    .c-pill.bump { animation: cBump .5s cubic-bezier(.2,.8,.2,1); }
    @keyframes cBump { 40% { transform: scale(1.18); box-shadow: 0 0 26px rgba(var(--accent-rgb),.45); } }
    .comments .field input, .comments .field textarea { background: #101010; border-color: rgba(255,255,255,.08); border-radius: 10px; transition: border-color .25s, box-shadow .25s, background .25s, transform .25s; }
    .comments .field input:hover, .comments .field textarea:hover { border-color: rgba(255,255,255,.15); }
    .comments .field input:focus, .comments .field textarea:focus { transform: translateY(-1px); border-color: rgba(var(--accent-rgb),.8); box-shadow: 0 0 0 4px rgba(var(--accent-rgb),.1), 0 12px 30px rgba(0,0,0,.27); }
    .c-ideas { display: flex; flex-wrap: wrap; gap: 7px; }
    .c-ideas button { padding: 6px 11px; border-radius: 99px; border: 1px solid rgba(255,255,255,.1); background: #161616; color: var(--text); font: 500 12px/1.2 var(--sans); cursor: pointer;
      transition: border-color .2s, color .2s, background .2s, transform .2s; }
    .c-ideas button:hover { border-color: rgba(var(--accent-rgb),.55); color: var(--ink); background: rgba(var(--accent-rgb),.08); transform: translateY(-1px); }
    .c-ideas button.on { border-color: var(--accent); color: var(--accent); background: rgba(var(--accent-rgb),.12); }
    .c-counter { justify-self: end; margin-top: -2px; font: 10px var(--mono); color: #6f6f6f; transition: color .2s; }
    .c-counter.warn { color: var(--accent); }
    .c-submit { margin-top: 18px; padding-top: 18px; border-top: 1px solid rgba(255,255,255,.05); }
    .comments .form .btn { margin-top: 0; }
    .c-send i { width: 26px; height: 26px; border-radius: 50%; display: grid; place-items: center; font-style: normal; background: rgba(27,20,6,.14); transition: transform .3s; }
    .c-send:hover i { transform: translateX(3px); }
    .c-msg { margin-top: 12px; font-size: 13px; text-align: center; min-height: 18px; }
    .c-msg.ok { color: #2ecc71; } .c-msg.err { color: #f0a9a0; }

    .c-list-wrap { position: relative; padding: 40px; display: flex; flex-direction: column; min-height: 500px; border-left: 1px solid rgba(255,255,255,.06);
      background: radial-gradient(circle at 100% 0, rgba(var(--accent-rgb),.07), transparent 34%), #171717; }
    .c-list-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding-bottom: 20px; margin-bottom: 18px; border-bottom: 1px solid rgba(255,255,255,.06); }
    .c-list-head h3 { display: flex; align-items: center; gap: 10px; color: var(--ink); font-size: 18px; font-weight: 700; }
    .c-list-head h3::before { content: '✦'; color: var(--accent); font-size: 13px; }
    .c-live { display: flex; align-items: center; gap: 7px; font: 10px var(--mono); letter-spacing: .15em; color: #777; font-style: normal; }
    .c-live::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: var(--accent); box-shadow: 0 0 10px var(--accent); animation: pulse 1.8s infinite; }
    .c-list { list-style: none; display: grid; gap: 12px; align-content: start; max-height: 560px; overflow-y: auto; padding: 4px 8px 8px 2px; margin: -4px -8px 0 -2px;
      scrollbar-width: thin; scrollbar-color: #3b3b3b #111; }
    .c-list::-webkit-scrollbar { width: 6px; } .c-list::-webkit-scrollbar-track { background: #111; border-radius: 20px; }
    .c-list::-webkit-scrollbar-thumb { background: #3b3b3b; border-radius: 20px; } .c-list::-webkit-scrollbar-thumb:hover { background: var(--accent); }

    .cm { position: relative; display: flex; gap: 11px; padding: 13px 14px 13px 13px; border-radius: 14px; border: 1px solid rgba(255,255,255,.08);
      background: linear-gradient(145deg, #222, #1b1b1b); box-shadow: 0 12px 32px rgba(0,0,0,.13); transition: border-color .3s, transform .3s, background .3s, box-shadow .3s; }
    .cm::before { content: ''; position: absolute; left: -1px; top: 13px; width: 3px; height: 34px; border-radius: 0 4px 4px 0;
      background: linear-gradient(var(--accent), rgba(var(--accent-rgb),.25)); box-shadow: 0 0 14px rgba(var(--accent-rgb),.45); }
    .cm:hover { transform: translateY(-2px); border-color: rgba(var(--accent-rgb),.34); background: linear-gradient(145deg, #262318, #1b1b1b); box-shadow: 0 18px 38px rgba(0,0,0,.27); }
    .cm.admin { border-color: rgba(var(--accent-rgb),.42); background: linear-gradient(145deg, #25221a, #1b1b1b); }
    .avatar { position: relative; width: 36px; height: 36px; flex: none; border-radius: 50%; display: grid; place-items: center; font: 700 11px/1 var(--sans); letter-spacing: .04em; color: #fff;
      background-image: linear-gradient(145deg, rgba(255,255,255,.22), rgba(0,0,0,.15)); border: 1px solid rgba(255,255,255,.14); box-shadow: 0 0 0 2px rgba(17,17,17,.6), 0 0 0 4px rgba(var(--accent-rgb),.06); }
    .cm-body { flex: 1; min-width: 0; }
    .cm-top { display: flex; align-items: center; gap: 7px; min-height: 24px; padding-bottom: 6px; }
    .cm-top strong { min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; color: #fff; font-weight: 650; font-size: 13.5px; }
    .cm-badge { display: inline-flex; align-items: center; gap: 4px; padding: 3px 7px; border-radius: 99px; flex: none; border: 1px solid rgba(var(--accent-rgb),.45); background: rgba(var(--accent-rgb),.12);
      color: var(--accent); font: 700 8.5px/1 var(--sans); letter-spacing: .07em; }
    .cm-badge i { width: 13px; height: 13px; border-radius: 50%; display: grid; place-items: center; background: var(--accent); color: var(--on-accent); font: 800 8px/1 var(--sans); font-style: normal; }
    .cm-top time { margin-left: auto; flex: none; white-space: nowrap; font: 10px/1.2 var(--mono); color: #858585; }
    .cm p { margin: 0; padding: 8px 11px; border-radius: 3px 9px 9px 9px; background: #131313; box-shadow: inset 2px 0 0 rgba(var(--accent-rgb),.55);
      color: #e2e2e2; font-size: 13.5px; line-height: 1.65; white-space: pre-wrap; overflow-wrap: anywhere; }

    /* animasi: muncul bergiliran saat bagian ini terlihat; komentar baru meluncur + kilau emas */
    .c-list:not(.seen) .cm { opacity: 0; }
    .c-list.seen .cm.enter { animation: cmIn .6s cubic-bezier(.2,.8,.2,1) both; animation-delay: calc(var(--i, 0) * 70ms); }
    @keyframes cmIn { from { opacity: 0; filter: blur(4px); transform: translateX(22px); } }
    .cm.fresh { animation: cmNew 1.6s cubic-bezier(.2,.8,.2,1) both; }
    @keyframes cmNew {
      0% { opacity: 0; transform: translateY(-14px) scale(.97); box-shadow: 0 0 0 0 rgba(var(--accent-rgb),0); }
      25% { opacity: 1; transform: none; border-color: rgba(var(--accent-rgb),.9); box-shadow: 0 0 0 4px rgba(var(--accent-rgb),.18), 0 0 34px rgba(var(--accent-rgb),.35); }
      100% { box-shadow: 0 12px 32px rgba(0,0,0,.13); } }

    .c-empty { margin: auto; display: grid; justify-items: center; text-align: center; color: #888; font-size: 13px; max-width: 290px; line-height: 1.6; }
    .c-empty-ico { position: relative; width: 58px; height: 58px; margin-bottom: 16px; border-radius: 50%; display: grid; place-items: center; font-size: 22px; color: var(--accent);
      border: 1px solid rgba(var(--accent-rgb),.25); background: rgba(var(--accent-rgb),.06); box-shadow: 0 0 45px rgba(var(--accent-rgb),.1); }
    .c-empty-ico::after { content: ''; position: absolute; inset: -1px; border-radius: 50%; border: 1px solid rgba(var(--accent-rgb),.4); animation: signal 2.4s ease-out infinite; }
    /* balasan menempel menjorok di bawah komentar yang dibalas */
    .cm-replies { list-style: none; display: grid; gap: 8px; margin-top: 10px; }
    .cm.reply { padding: 10px 11px; gap: 9px; border-radius: 12px; background: #191919; box-shadow: none; border-color: rgba(var(--accent-rgb),.22); }
    .cm.reply::before { top: 10px; height: 24px; }
    .cm.reply:hover { transform: none; }
    .cm.reply .avatar { width: 28px; height: 28px; font-size: 9px; }
    .cm.reply p { font-size: 13px; }
    .c-empty[hidden] { display: none; }
    .c-empty b { display: block; color: var(--ink); font-size: 16px; margin-bottom: 6px; }
    @media (max-width: 860px) { .comments { grid-template-columns: 1fr; } .c-list-wrap { border-left: 0; border-top: 1px solid rgba(255,255,255,.06); min-height: 380px; } }
    @media (max-width: 520px) { .c-form, .c-list-wrap { padding: 26px 18px; } .cm p { font-size: 13px; } .c-form-head { flex-direction: column; } .c-form-head .c-pill, .c-live { display: none; } }
    @media (prefers-reduced-motion: reduce) { .c-list .cm { animation: none !important; opacity: 1 !important; } }

    /* ───────── FOOTER ───────── */
    .footer { border-top: 1px solid var(--line); padding: 34px 0; }
    .footer .wrap { display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
    .footer .logo { font-size: 18px; text-transform: uppercase; }
    .footer small { font-family: var(--mono); font-size: 11px; letter-spacing: .14em; color: var(--muted); text-transform: uppercase; }
    .footer a.top { font-family: var(--mono); font-size: 11px; letter-spacing: .14em; color: var(--muted); text-transform: uppercase; }
    .footer a.top:hover { color: var(--accent); }

    .fab { position: fixed; right: 22px; bottom: 22px; z-index: 40; width: 52px; height: 52px; border-radius: 14px; background: var(--card); border: 1px solid rgba(var(--accent-rgb),.5); display: grid; place-items: center; font-weight: 800; color: var(--ink); box-shadow: 0 10px 30px -8px rgba(var(--accent-rgb),.45); opacity: 0; transform: translateY(10px); pointer-events: none; transition: opacity .3s, transform .3s, border-color .2s; }
    .fab.show { opacity: 1; transform: none; pointer-events: auto; }
    .fab:hover { border-color: var(--accent); }
    .fab::after { content: ''; position: absolute; right: -3px; top: -3px; width: 10px; height: 10px; border-radius: 50%; background: var(--accent); border: 2px solid var(--bg); }

    /* ───────── ANIMASI (ala LamzDev, versi ringan) ───────── */

    /* 1. muncul saat di-scroll: naik + blur → tajam, bergiliran (--delay diisi JS) */
    .reveal { opacity: 0; filter: blur(5px); transform: translateY(34px);
      transition: opacity .75s ease var(--delay, 0s), transform .75s cubic-bezier(.2,.8,.2,1) var(--delay, 0s), filter .75s ease var(--delay, 0s); }
    .reveal.in { opacity: 1; filter: none; transform: none; }
    .rise { animation: rise .9s cubic-bezier(.2,.8,.2,1) both; }
    .d1 { animation-delay: .08s; } .d2 { animation-delay: .16s; } .d3 { animation-delay: .24s; } .d4 { animation-delay: .32s; } .d5 { animation-delay: .4s; }
    @keyframes rise { from { opacity: 0; filter: blur(5px); transform: translateY(30px); } }

    /* 2. cahaya mengikuti kursor */
    .cursor-glow { position: fixed; left: 0; top: 0; z-index: 0; width: 520px; height: 520px; margin: -260px 0 0 -260px; border-radius: 50%;
      background: radial-gradient(circle, rgba(var(--accent-rgb),.11) 0, transparent 66%); pointer-events: none; opacity: 0; transition: opacity .4s; will-change: transform; }
    .cursor-glow.on { opacity: 1; }
    main, .footer { position: relative; z-index: 1; }

    /* 3. foto bergeser mengikuti mouse (parallax) */
    .portrait .px { position: absolute; inset: 0; transition: transform .2s linear; will-change: transform; }

    /* 4. bentuk melayang + bola cahaya bergerak pelan */
    .portrait .ring { border-radius: 48% 52% 44% 56%; animation: float 6s ease-in-out infinite; }
    @keyframes float { 50% { transform: rotate(2deg) translateY(-12px); } }
    .orb { position: absolute; border-radius: 50%; filter: blur(90px); background: rgba(var(--accent-rgb),.14); pointer-events: none; will-change: transform; animation: drift 9s ease-in-out infinite alternate; }
    .orb { z-index: 0; } .hero .wrap { z-index: 1; }
    .orb.a { width: 420px; height: 420px; right: 6%; top: 18%; }
    .orb.b { width: 300px; height: 300px; left: -80px; bottom: 4%; background: rgba(var(--accent-rgb),.08); animation-duration: 11s; }
    @keyframes drift { to { transform: translate(25px, -18px) scale(1.08); } }

    /* 5. kilau melintas di nama */
    .name { position: relative; overflow: hidden; padding-right: .06em; }
    .name::after { content: ''; position: absolute; inset: -12% -8%; pointer-events: none;
      background: linear-gradient(115deg, transparent 35%, rgba(255,255,255,.1) 48%, transparent 61%);
      transform: translateX(-120%); animation: heroShine 6s ease-in-out infinite; }
    @keyframes heroShine { 0%, 60% { transform: translateX(-120%); } 85%, 100% { transform: translateX(120%); } }

    /* 6. label status melayang + gelombang sinyal */
    .badge { animation: statusFloat 3.4s ease-in-out infinite; }
    @keyframes statusFloat { 50% { transform: translateY(-7px); } }
    .badge i { position: relative; }
    .badge i::before { content: ''; position: absolute; inset: -1.5px; border-radius: 50%; border: 1.5px solid var(--accent); animation: signal 1.8s ease-out infinite; }
    @keyframes signal { to { opacity: 0; transform: scale(2.4); } }

    /* 7. hover kartu proyek (persis gaya lamzdev): kartu TIDAK naik; gambar yang redup jadi terang + membesar,
          garis tepi & cahaya pojok tipis, bayangan lembut, kilau menyapu */
    .project { position: relative; transition: opacity .75s ease var(--delay, 0s), transform .75s cubic-bezier(.2,.8,.2,1) var(--delay, 0s), filter .75s ease var(--delay, 0s), border-color .4s, box-shadow .4s; }
    .project:hover { transform: none; border-color: rgba(var(--accent-rgb),.32); box-shadow: 0 24px 55px rgba(0,0,0,.33); }
    .project::before { content: ''; position: absolute; inset: 0; z-index: 2; pointer-events: none; opacity: 0;
      background: radial-gradient(circle at 70% 25%, rgba(var(--accent-rgb),.08), transparent 45%); transition: opacity .45s; }
    .project::after, .skill::after { content: ''; position: absolute; inset: 0; z-index: 3; pointer-events: none;
      background: linear-gradient(125deg, transparent 30%, rgba(255,255,255,.05) 48%, transparent 66%);
      transform: translateX(-120%); transition: transform .8s; }
    .project:hover::before { opacity: 1; }
    .project:hover::after, .skill:hover::after { transform: translateX(120%); }
    .shot > img { filter: saturate(.88) brightness(.82); transition: transform .7s cubic-bezier(.2,.8,.2,1), filter .5s; }
    .project:hover .shot > img { transform: scale(1.045); filter: saturate(1) brightness(.95); }

    /* 8. kilau di tombol utama */
    .btn-primary { position: relative; overflow: hidden; isolation: isolate; }
    .btn-primary::before { content: ''; position: absolute; inset: -2px; z-index: -1; pointer-events: none;
      background: linear-gradient(110deg, transparent 25%, rgba(255,255,255,.45) 48%, transparent 70%); transform: translateX(-130%); }
    .btn-primary:hover::before { animation: buttonShine .75s; }
    @keyframes buttonShine { to { transform: translateX(130%); } }
    .btn i, .btn span[aria-hidden] { display: inline-block; transition: transform .3s; }
    .btn:hover span[aria-hidden] { transform: translateX(4px); }

    /* 9. ikon sosial naik + miring */
    .socials a { transition: transform .3s, border-color .3s, color .3s, background .3s; }
    .socials a:hover { transform: translateY(-4px) rotate(4deg); background: rgba(var(--accent-rgb),.08); }

    /* 10. kartu skill: ikon membesar & miring */
    .skill { position: relative; overflow: hidden; transition: border-color .25s, transform .25s; }
    .skill-ico { transition: transform .35s cubic-bezier(.2,.8,.2,1), background .35s, box-shadow .35s; }
    .skill:hover .skill-ico { transform: scale(1.12) rotate(-5deg); background: rgba(var(--accent-rgb), .1); box-shadow: 0 7px 22px rgba(var(--accent-rgb),.15); }

    /* 11. jendela kode: garis scan + hover */
    .editor { position: relative; transition: transform .45s cubic-bezier(.2,.8,.2,1), border-color .4s, box-shadow .4s; }
    .editor::after { content: ''; position: absolute; left: 0; right: 0; top: 0; height: 100%; pointer-events: none;
      background: linear-gradient(transparent, rgba(var(--accent-rgb),.08), transparent) top / 100% 70px no-repeat;
      animation: scan 5s linear infinite; }
    @keyframes scan { from { transform: translateY(-70px); } to { transform: translateY(100%); } }
    .editor:hover { transform: translateY(-5px); border-color: rgba(var(--accent-rgb),.35); box-shadow: 15px 20px 45px rgba(0,0,0,.4); }

    /* 12. garis progres scroll */
    .scroll-progress { position: fixed; top: 0; left: 0; z-index: 100; width: 100%; height: 2px; transform-origin: 0 50%; transform: scaleX(0);
      background: linear-gradient(90deg, var(--accent), var(--accent-2)); box-shadow: 0 0 12px rgba(var(--accent-rgb),.7); will-change: transform; pointer-events: none; }

    /* 13. link kontak bergeser */
    .c-item { transition: border-color .35s, background .35s, transform .35s; }
    a.c-item:hover { transform: translateX(5px); background: rgba(var(--accent-rgb),.06); }

    @media (max-width: 900px), (pointer: coarse) {
      .cursor-glow { display: none; }
      .portrait .px { transform: none !important; }
      .orb.b { display: none; }
    }
    @media (prefers-reduced-motion: reduce) {
      html { scroll-behavior: auto; }
      .reveal { opacity: 1; filter: none; transform: none; }
      .rise, .badge, .badge i::before, .badge i::after, .portrait .ring, .orb, .name::after, .editor::after { animation: none; }
      .cursor-glow { display: none; }
      .portrait .px { transform: none !important; }
    }

    /* ───────── ASISTEN AI (Rudayy AI) ───────── */
    /* tombol pembuka = kotak logo "R" seperti lamzdev; titik hijau = online; label muncul saat hover */
    .ai-launcher { position: fixed; right: 22px; bottom: 22px; z-index: 46; width: 52px; height: 52px; border-radius: 14px; display: grid; place-items: center;
      background: var(--card); border: 1px solid rgba(var(--accent-rgb),.5); color: var(--ink); font: 800 18px/1 var(--sans); cursor: pointer;
      box-shadow: 0 10px 30px -8px rgba(var(--accent-rgb),.45); transition: border-color .25s, transform .25s, box-shadow .25s; }
    .ai-launcher:hover { border-color: var(--accent); transform: translateY(-2px); box-shadow: 0 14px 34px -8px rgba(var(--accent-rgb),.6); }
    .ai-launcher::after { content: ''; position: absolute; right: -3px; top: -3px; width: 11px; height: 11px; border-radius: 50%; background: #2ecc71; border: 2px solid var(--bg); }
    .ai-launcher .ai-r span { color: var(--accent); }
    .ai-launcher .ai-tip { position: absolute; right: calc(100% + 12px); top: 50%; transform: translate(6px, -50%); white-space: nowrap; padding: 7px 12px; border-radius: 10px;
      background: rgba(22,22,22,.96); border: 1px solid var(--line-2); font: 500 12.5px/1.3 var(--sans); color: var(--ink); opacity: 0; pointer-events: none; transition: opacity .2s, transform .2s; }
    .ai-launcher .ai-tip small { display: block; margin-top: 2px; font-size: 11px; color: var(--muted); }
    .ai-launcher:hover .ai-tip, .ai-launcher:focus-visible .ai-tip { opacity: 1; transform: translate(0, -50%); }
    .ai-status::before { content: ''; width: 7px; height: 7px; border-radius: 50%; background: #2ecc71; box-shadow: 0 0 0 3px rgba(46,204,113,.15); }
    .ai-launcher .ai-x { display: none; font-size: 20px; }
    .ai.open .ai-launcher .ai-r, .ai.open .ai-launcher .ai-tip, .ai.open .ai-launcher::after { display: none; }
    .ai.open .ai-launcher .ai-x { display: block; }

    .ai-panel { position: fixed; right: 22px; bottom: 86px; z-index: 70; width: 384px; height: min(600px, calc(100vh - 120px)); display: flex; flex-direction: column;
      background: #161616; border: 1px solid var(--line-2); border-radius: 18px; overflow: hidden; box-shadow: 0 30px 80px -20px rgba(0,0,0,.8);
      opacity: 0; visibility: hidden; transform: translateY(14px) scale(.98); transform-origin: bottom right; transition: opacity .25s, transform .3s cubic-bezier(.2,.8,.2,1), visibility .3s; }
    .ai.open .ai-panel { opacity: 1; visibility: visible; transform: none; }
    .ai-head { display: flex; align-items: center; gap: 12px; padding: 14px 14px 12px 16px; border-bottom: 1px solid var(--line);
      background: linear-gradient(160deg, rgba(var(--accent-rgb),.10), transparent 70%); }
    .ai-avatar { width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; background: var(--card-2); border: 1px solid var(--line-2); flex: none; }
    .ai-avatar img { width: 26px; height: 26px; }
    .ai-head strong { display: block; color: var(--ink); font-size: 15px; font-weight: 600; line-height: 1.2; }
    .ai-status { display: flex; align-items: center; gap: 6px; font-size: 11.5px; color: var(--muted); }
    .ai-head .ai-tools { margin-left: auto; display: flex; gap: 6px; }
    .ai-head button { width: 32px; height: 32px; border-radius: 9px; border: 1px solid var(--line-2); background: transparent; color: var(--muted); cursor: pointer; display: grid; place-items: center; font-size: 15px; transition: color .2s, border-color .2s; }
    .ai-head button:hover { color: var(--ink); border-color: var(--accent); }
    .ai-label { padding: 9px 16px; font-family: var(--mono); font-size: 10px; letter-spacing: .22em; text-transform: uppercase; color: var(--accent); border-bottom: 1px solid var(--line); }
    .ai-msgs { flex: 1; overflow-y: auto; padding: 16px; display: flex; flex-direction: column; gap: 14px; overscroll-behavior: contain; scrollbar-width: thin; scrollbar-color: #333 transparent; }
    .ai-msg { display: flex; gap: 9px; max-width: 92%; animation: rise .35s cubic-bezier(.2,.8,.2,1) both; }
    .ai-msg .ai-avatar { width: 28px; height: 28px; border-radius: 8px; }
    .ai-msg .ai-avatar img { width: 18px; height: 18px; }
    .ai-bubble { padding: 10px 13px; border-radius: 4px 14px 14px 14px; background: #1f1f1f; border: 1px solid var(--line); color: var(--text); font-size: 14px; line-height: 1.6; overflow-wrap: anywhere; }
    .ai-bubble p + p, .ai-bubble ul { margin-top: 6px; }
    .ai-bubble ul { padding-left: 18px; }
    .ai-bubble li { margin: 2px 0; }
    .ai-bubble strong { color: var(--ink); }
    .ai-bubble a { color: var(--accent); text-decoration: underline; text-underline-offset: 2px; }
    .ai-time { display: block; margin-top: 4px; font-family: var(--mono); font-size: 10px; color: #6a6a6a; text-align: right; }
    .ai-msg.user { align-self: flex-end; }
    .ai-msg.user .ai-bubble { border-radius: 14px 4px 14px 14px; background: rgba(var(--accent-rgb),.13); border-color: rgba(var(--accent-rgb),.32); color: var(--ink); }
    .ai-msg.err .ai-bubble { border-color: rgba(231,76,60,.4); color: #f0a9a0; }
    .ai-typing { display: inline-flex; gap: 4px; padding: 4px 2px; }
    .ai-typing i { width: 6px; height: 6px; border-radius: 50%; background: var(--muted); animation: aiDot 1s infinite ease-in-out; }
    .ai-typing i:nth-child(2) { animation-delay: .15s; } .ai-typing i:nth-child(3) { animation-delay: .3s; }
    @keyframes aiDot { 0%, 80%, 100% { opacity: .3; transform: translateY(0); } 40% { opacity: 1; transform: translateY(-3px); } }
    .ai-chips { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; padding: 0 16px 12px; }
    .ai-chips button { display: flex; justify-content: space-between; align-items: center; gap: 8px; padding: 9px 11px; border-radius: 10px; border: 1px solid var(--line-2); background: #1a1a1a;
      color: var(--text); font-size: 12px; line-height: 1.35; text-align: left; cursor: pointer; transition: border-color .2s, color .2s; }
    .ai-chips button::after { content: '↗'; color: var(--muted); font-size: 11px; }
    .ai-chips button:hover { border-color: rgba(var(--accent-rgb),.6); color: var(--ink); }
    .ai.chatted .ai-chips { display: none; }
    .ai-form { display: flex; gap: 8px; align-items: center; margin: 0 16px; padding: 6px 6px 6px 14px; border: 1px solid var(--line-2); border-radius: 13px; background: #1a1a1a; transition: border-color .2s, box-shadow .2s; }
    .ai-form:focus-within { border-color: rgba(var(--accent-rgb),.7); box-shadow: 0 0 0 3px var(--accent-soft); }
    .ai-form input { flex: 1; min-width: 0; border: 0; outline: 0; background: transparent; color: var(--ink); font-size: 14px; padding: 8px 0; }
    .ai-form input::placeholder { color: #858585; }
    .ai-form button { width: 38px; height: 38px; flex: none; border: 0; border-radius: 10px; background: var(--accent); color: var(--on-accent); cursor: pointer; display: grid; place-items: center; transition: background .2s, opacity .2s; }
    .ai-form button:hover { background: var(--accent-2); }
    .ai-form button:disabled { opacity: .45; cursor: not-allowed; }
    .ai-hp { position: absolute; left: -9999px; width: 1px; height: 1px; opacity: 0; }
    .ai-foot { display: flex; justify-content: space-between; gap: 10px; padding: 9px 16px 12px; font-family: var(--mono); font-size: 10px; color: #6f6f6f; white-space: nowrap; }
    .ai-foot a { color: var(--muted); } .ai-foot a:hover { color: var(--accent); }
    @media (max-width: 560px) {
      .ai-launcher { z-index: 71; right: 16px; bottom: 16px; }
      .ai-launcher .ai-tip { display: none; }
      .ai-panel { left: 10px; right: 10px; top: 10px; bottom: 78px; width: auto; height: auto; }
    }
  </style>
</head>
<body class="{{ $assistant ? 'has-ai' : '' }}">
  <div class="scroll-progress" id="scrollProgress" aria-hidden="true"></div>
  <div class="cursor-glow" id="cursorGlow" aria-hidden="true"></div>

  {{-- ───────── HEADER ───────── --}}
  <header class="header" id="header">
    <div class="wrap">
      <a href="#home" class="logo">Rudayy<span>.</span></a>
      <nav class="nav" id="nav" aria-label="Navigasi utama">
        <a href="#home" data-sec="home">Beranda</a>
        <a href="#about" data-sec="about">Tentang</a>
        <a href="#projects" data-sec="projects">Proyek</a>
        <a href="#contact" data-sec="contact">Kontak</a>
        <a href="#comments" data-sec="comments">Komentar</a>
      </nav>
      <div style="display:flex; gap:10px; align-items:center">
        @if ($email)
          <a class="head-cta" href="mailto:{{ $email }}">Hubungi ↗</a>
        @endif
        <button class="burger" id="burger" aria-label="Buka menu" aria-expanded="false"><span></span><span></span><span></span></button>
      </div>
    </div>
  </header>

  <main>
    {{-- ───────── HERO ───────── --}}
    <section class="hero" id="home">
      <div class="wrap">
        <div>
          <p class="hello rise">Halo, Saya</p>
          <h1 class="name rise d1" aria-label="{{ $name }}"><span class="solid">{{ mb_substr($name, 0, 4) }}</span><span class="outline">{{ mb_substr($name, 4) }}</span></h1>
          <h2 class="role rise d2">Mahasiswa <b>{{ $prodi }}</b><br>&amp; Web Developer</h2>
          <p class="lead rise d3">Saya merancang dan membangun aplikasi web dengan Laravel, dari database hingga antarmuka, yang rapi, teruji, dan mudah dipakai.</p>
          <div class="hero-actions rise d4">
            <a href="#projects" class="btn btn-primary">Lihat Proyek <span aria-hidden="true">→</span></a>
            <a href="#contact" class="btn btn-ghost">Kontak Saya</a>
          </div>
          @if ($socials)
            <div class="socials rise d5">
              @foreach ($socials as $k => $url)
                <a href="{{ $url }}" @if ($k !== 'email') target="_blank" rel="noopener" @endif aria-label="{{ ['tiktok' => 'TikTok', 'github' => 'GitHub', 'linkedin' => 'LinkedIn', 'whatsapp' => 'WhatsApp'][$k] ?? ucfirst($k) }}">{!! $svg($k) !!}</a>
              @endforeach
            </div>
          @endif
        </div>

        <div class="portrait rise d2">
          <div class="px" id="parallax">
            <div class="ring"></div>
            <div class="disc"></div>
            <div class="clip">
              <img src="{{ asset('images/rudi-cutout.webp') }}" alt="Foto {{ $name }}" width="1023" height="1790" fetchpriority="high">
            </div>
            <div class="badge"><i></i> Open to work</div>
            <div class="code-chip">
              &lt;web-developer&gt;<br>
              <b>build(ideas).ship()</b><br>
              &lt;/web-developer&gt;
            </div>
          </div>
        </div>
      </div>
      <span class="orb a" aria-hidden="true"></span>
      <span class="orb b" aria-hidden="true"></span>
    </section>

    {{-- ───────── ABOUT ───────── --}}
    <section class="section" id="about">
      <div class="wrap">
        <div class="sec-head reveal">
          <span class="kicker">Portfolio</span>
          <h2>Tentang <span>Saya</span></h2>
          <div class="bar"></div>
          <p>Dulu panel listrik, kini aplikasi web.</p>
        </div>

        <div class="about-grid">
          <div class="card editor reveal">
            <div class="editor-top"><i></i><i></i><i></i><span>developer.js</span></div>
<pre><span class="ln">01</span><span class="tk-k">const</span> <span class="tk-p">developer</span> = {
<span class="ln">02</span>  name: <span class="tk-s">'{{ $name }}'</span>,
<span class="ln">03</span>  role: <span class="tk-s">'Web Developer'</span>,
<span class="ln">04</span>  major: <span class="tk-s">'{{ $prodi }}'</span>,
<span class="ln">05</span>  university: <span class="tk-s">'Universitas Muhammadiyah Cirebon'</span>,
<span class="ln">06</span>  stack: [<span class="tk-s">'Laravel'</span>, <span class="tk-s">'Livewire'</span>, <span class="tk-s">'MySQL'</span>],
<span class="ln">07</span>};</pre>
          </div>

          <div class="about-text reveal">
            <p>Saya <strong>{{ $name }}</strong>, mahasiswa aktif {{ $prodi }} di Universitas Muhammadiyah Cirebon yang berfokus pada pengembangan web. Saya menikmati proses membangun aplikasi dari awal, mulai dari merancang database, menyusun backend, hingga menata tampilan. Dasar berpikir sistematis saya terbentuk di SMK jurusan Teknik Instalasi Tenaga Listrik.</p>
            <p>Saya terbiasa bekerja dengan PHP, Laravel, Livewire, Tailwind CSS, dan MySQL. Bagi saya, aplikasi yang dipakai orang lain harus teruji, aman, dan mudah dipahami sejak awal, demi kenyamanan dan kepercayaan penggunanya.</p>
            <div class="about-actions">
              @if (!empty($contact['cv']))
                <a class="btn btn-soft" href="{{ asset($contact['cv']) }}" download>Unduh CV ↓</a>
              @endif
              <a class="btn btn-soft" href="#projects">Lihat Proyek →</a>
            </div>
          </div>
        </div>

        <div class="stats">
          @foreach ([[$years, 'Tahun Belajar Coding'], [config('portfolio.project_total', count($projects)), 'Proyek Dikerjakan'], [count($experiences), 'Pengalaman PKL']] as [$num, $label])
            <div class="stat reveal" data-step="140"><b data-count="{{ $num }}">{{ $num }}+</b><span>{{ $label }}</span></div>
          @endforeach
        </div>

        <h3 class="sub-title reveal">Skills &amp; Technologies</h3>
        <div class="skills">
          @foreach ($skills as $i => $s)
            <div class="card skill reveal" style="transition-delay: {{ $i * .05 }}s">
              <div class="skill-ico">
                @if (!empty($s['icon']))
                  <img src="{{ $devicon . $s['icon'] }}.svg" alt="" loading="lazy" width="26" height="26" @class(['lift' => \Illuminate\Support\Str::startsWith($s['icon'], ['mysql', 'alpinejs'])])
                       onerror="this.replaceWith(Object.assign(document.createElement('b'), { textContent: '{{ mb_substr($s['name'], 0, 2) }}' }))">
                @else
                  <b>{{ mb_substr($s['name'], 0, 2) }}</b>
                @endif
              </div>
              <div class="skill-body">
                <div class="skill-top"><strong>{{ $s['name'] }}</strong></div>
                <div class="skill-cat">{{ $s['cat'] ?? '' }}</div>
              </div>
            </div>
          @endforeach
        </div>

        @if (!empty($experiences))
          <h3 class="sub-title reveal">Pengalaman</h3>
          <div class="exp-list">
            @foreach ($experiences as $x)
              <article class="card exp reveal">
                <div class="exp-side">
                  <span class="pill now-pill">{{ $x['type'] }}</span>
                  <span class="exp-period">{{ $x['period'] }}</span>
                </div>
                <div class="exp-main">
                  <h4>{{ $x['role'] }}</h4>
                  <div class="exp-org">{{ $x['org'] }}</div>
                  @if (!empty($x['desc']))<p>{{ $x['desc'] }}</p>@endif
                  @if (!empty($x['points']))
                    <ul>
                      @foreach ($x['points'] as $pt)<li>{{ $pt }}</li>@endforeach
                    </ul>
                  @endif
                  @if (!empty($x['tags']))<div class="stack" style="margin:16px 0 0">{{ implode(' • ', $x['tags']) }}</div>@endif
                </div>
              </article>
            @endforeach
          </div>
        @endif

        <h3 class="sub-title reveal">Pendidikan</h3>
        <div class="edu-grid">
          <div class="card timeline reveal">
            @foreach ($educations as $i => $e)
              <div class="tl-item {{ $e['current'] ? 'now' : '' }}">
                <span class="tl-dot">{{ $i + 1 }}</span>
                <div class="tl-head"><strong>{{ $e['school'] }}</strong><span class="pill">{{ $e['year'] }}</span></div>
                <div class="tl-major">{{ $e['major'] }}</div>
                @if (!empty($e['desc']))<p>{{ $e['desc'] }}</p>@endif
              </div>
            @endforeach
          </div>
          <div class="card courses reveal">
            <h3>Mata Kuliah Relevan</h3>
            <p>Yang paling berkaitan dengan pekerjaan saya</p>
            <ul>
              @foreach ($courses as $c)
                <li><span>{{ $c['name'] }}</span>@if (!empty($c['grade']))<b class="grade {{ str_starts_with($c['grade'], 'A') ? 'a' : '' }}">{{ $c['grade'] }}</b>@endif</li>
              @endforeach
            </ul>
          </div>
        </div>

        @if (!empty($hobi))
          <div class="hobi-wrap reveal">
            <span class="mini-label">Beyond the code</span>
            <div class="hobi">
              @foreach ($hobi as $h)<span>{{ $h }}</span>@endforeach
            </div>
          </div>
        @endif
      </div>
    </section>

    {{-- ───────── PROJECTS ───────── --}}
    <section class="section" id="projects">
      <div class="wrap wrap-wide">
        <div class="sec-head reveal">
          <span class="kicker">Portfolio</span>
          <h2>Proyek <span>Terpilih</span></h2>
          <div class="bar"></div>
          <p>Beberapa karya yang pernah saya kerjakan selama kuliah.</p>
        </div>

        @if ($cats->count() > 1)
          <div class="filters reveal" role="tablist" aria-label="Filter proyek">
            <button class="on" data-filter="all">Semua</button>
            @foreach ($cats as $c)
              <button data-filter="{{ $c }}">{{ $catLabel[$c] ?? ucfirst($c) }}</button>
            @endforeach
          </div>
        @endif

        @php $initial = 4; $hidden = max(0, count($projects) - $initial); @endphp
        <div class="projects" id="projectGrid">
          @foreach ($projects as $i => $p)
            @php
              [$first, $rest] = array_pad(explode(' ', $p['title'], 2), 2, '');
              $slug = \Illuminate\Support\Str::slug($p['title']);
            @endphp
            <article @class(['card', 'project', 'reveal', 'extra' => $i >= $initial]) data-cat="{{ $p['cat'] }}">
              <div class="shot">
                <span class="num">{{ $pad($i + 1) }}</span>
                @if (!empty($p['image']))
                  <img src="{{ asset($p['image']) }}" alt="Tampilan {{ $p['title'] }}" loading="lazy"@if (!empty($p['focus'])) style="object-position: {{ $p['focus'] }}"@endif>
                @else
                  <div class="ph" aria-hidden="true">
                    @switch($p['cat'])
                      @case('mobile')
                        <div class="ph-frame ph-phone">
                          <div class="ph-title">{{ $first }} <em>{{ $rest }}</em></div>
                          <div class="ph-chip"></div><div class="ph-chip"></div><div class="ph-chip"></div><div class="ph-chip"></div>
                        </div>
                        @break
                      @case('desain')
                        <div class="ph-frame ph-board">
                          <div class="ph-title">{{ $first }} <em>{{ $rest }}</em></div>
                          <div class="ph-sw"><i style="background:#e2a93b"></i><i style="background:#f2f2f2"></i><i style="background:#3a3a3a"></i><i style="background:#f0c063"></i></div>
                          <div class="ph-row" style="grid-column:1/-1"><div></div><div></div><div></div></div>
                        </div>
                        @break
                      @case('other')
                        <div class="ph-frame ph-term">
                          <div class="ph-bar"><i></i><i></i><i></i><span>terminal</span></div>
                          <div class="ph-body">
                            <span><b>$</b> python {{ $slug }}.py</span>
                            <span>→ membaca data.csv ...</span>
                            <span>→ memproses 1.240 baris</span>
                            <span><b>✓</b> laporan.xlsx dibuat</span>
                          </div>
                        </div>
                        @break
                      @default
                        <div class="ph-frame ph-web">
                          <div class="ph-bar"><i></i><i></i><i></i><span>{{ $slug }}.test</span></div>
                          <div class="ph-body">
                            <div class="ph-title">{{ $first }} <em>{{ $rest }}</em></div>
                            <div class="ph-line" style="width:80%"></div>
                            <div class="ph-line" style="width:55%"></div>
                            <div class="ph-row"><div></div><div></div><div></div></div>
                          </div>
                        </div>
                    @endswitch
                  </div>
                @endif
              </div>
              <div class="project-body">
                <div class="stack">{{ implode(' • ', $p['tags']) }}</div>
                <h3>{{ $p['title'] }}</h3>
                <p>{{ $p['desc'] }}</p>
                <div class="project-foot">
                  <span class="ctx">{{ $p['context'] ?? ($catLabel[$p['cat']] ?? ucfirst($p['cat'])) }}<em>{{ $p['year'] }}</em></span>
                  @if ($hasLink($p['link']))
                    <a href="{{ $p['link'] }}" target="_blank" rel="noopener">Lihat Proyek ↗</a>
                  @endif
                </div>
              </div>
            </article>
          @endforeach
        </div>

        @if ($hidden > 0)
          <div class="more-wrap reveal">
            <button type="button" class="btn btn-ghost more-btn" id="moreBtn" aria-controls="projectGrid" aria-expanded="false"
                    data-more="Lihat Semua Proyek" data-less="Tampilkan Lebih Sedikit">
              <span>Lihat Semua Proyek</span> <i aria-hidden="true">↓</i>
            </button>
          </div>
        @endif
      </div>
    </section>

    {{-- ───────── CONTACT ───────── --}}
    <section class="section" id="contact">
      <div class="wrap">
        <div class="sec-head reveal">
          <span class="kicker">Portfolio</span>
          <h2>Mari <span>Terhubung</span></h2>
          <div class="bar"></div>
          <p>Terbuka untuk magang, kolaborasi, atau sekadar diskusi soal web.</p>
        </div>

        <div class="contact-grid">
          <div class="card contact-info reveal">
            <span class="mini-label">Say hello</span>
            <h3>Kontak Saya<br><span>Langsung ke inbox.</span></h3>
            <p>Pilih kanal yang paling nyaman. Biasanya saya membalas dalam 1×24 jam.</p>
            @if ($email)
              <a class="c-item" href="mailto:{{ $email }}"><span class="c-ico">{!! $svg('email') !!}</span><span><small>Email</small><strong>{{ $email }}</strong></span></a>
            @endif
            @if (!empty($contact['instagram']))
              <a class="c-item" href="{{ $contact['instagram'] }}" target="_blank" rel="noopener"><span class="c-ico">{!! $svg('instagram') !!}</span><span><small>Instagram</small><strong>@ {{ trim(parse_url($contact['instagram'], PHP_URL_PATH), '/') }}</strong></span></a>
            @endif
            @if (!empty($contact['tiktok']))
              <a class="c-item" href="{{ $contact['tiktok'] }}" target="_blank" rel="noopener"><span class="c-ico">{!! $svg('tiktok') !!}</span><span><small>TikTok</small><strong>@ {{ ltrim(trim(parse_url($contact['tiktok'], PHP_URL_PATH), '/'), '@') }}</strong></span></a>
            @endif
            @if (!empty($contact['linkedin']))
              <a class="c-item" href="{{ $contact['linkedin'] }}" target="_blank" rel="noopener"><span class="c-ico">{!! $svg('linkedin') !!}</span><span><small>LinkedIn</small><strong>{{ preg_replace('#^https?://(www\.)?#', '', $contact['linkedin']) }}</strong></span></a>
            @endif
            @if (!empty($contact['location']))
              <div class="c-item"><span class="c-ico">{!! $svg('pin') !!}</span><span><small>Lokasi</small><strong>{{ $contact['location'] }}</strong></span></div>
            @endif
            <div class="avail"><i></i><span>Tersedia untuk kerja &amp; magang<small>Semester {{ $profil['Semester'] ?? '' }} · {{ $prodi }}</small></span></div>
          </div>

          <form class="card form reveal" id="mailForm" data-email="{{ $email }}">
            <div class="form-head">
              <span class="c-ico">{!! $svg('email', 20) !!}</span>
              <span><span class="mini-label">Write a message</span><strong>Tulis Pesan</strong></span>
            </div>
            <div class="fields">
              <div class="field"><label for="m-name">Nama</label><input id="m-name" name="name" required maxlength="60" placeholder="Nama kamu"></div>
              <div class="field"><label for="m-subject">Subjek</label><input id="m-subject" name="subject" maxlength="80" placeholder="Tawaran kerja atau magang"></div>
              <div class="field full"><label for="m-msg">Pesan</label><textarea id="m-msg" name="message" required maxlength="2000" placeholder="Ceritakan kebutuhan atau ide kamu"></textarea></div>
            </div>
            <button class="btn btn-primary" type="submit" @disabled(!$email)>Kirim Pesan <span aria-hidden="true">→</span></button>
            <p class="form-note">Pesan akan terbuka di aplikasi email kamu, siap dikirim.</p>
          </form>
        </div>
      </div>
    </section>

    {{-- ───────── COMMENTS ───────── --}}
    <section class="section" id="comments">
      <div class="wrap">
        <div class="sec-head reveal">
          <span class="kicker">Portfolio</span>
          <h2>Kolom <span>Komentar</span></h2>
          <div class="bar"></div>
          <p>Mampir sebentar? Tinggalkan kesan, pertanyaan, atau saran. Setiap komentar saya baca.</p>
        </div>

        <div class="card comments reveal">
          <form class="form c-form" id="commentForm" autocomplete="off">
            <div class="c-form-head">
              <div>
                <span class="c-eyebrow">Leave a note</span>
                <h3>Tulis Komentar</h3>
              </div>
              <span class="c-pill" data-count-pill><b class="js-count">0</b><small>komentar</small></span>
            </div>
            <div class="fields">
              <div class="field full"><label for="c-name">Nama</label><input id="c-name" name="name" required minlength="2" maxlength="40" placeholder="Nama kamu"></div>
              <div class="field full"><label for="c-msg">Komentar</label>
                {{-- ide komentar: sekali klik mengisi kalimat pembuka, supaya pengunjung tidak bingung mulai dari mana --}}
                <div class="c-ideas" id="cIdeas" aria-label="Ide komentar">
                  <button type="button" data-start="Kesan pertama saya: ">Kesan pertama</button>
                  <button type="button" data-start="Proyek favorit saya adalah ">Proyek favorit</button>
                  <button type="button" data-start="Saran saya: ">Saran</button>
                  <button type="button" data-start="Halo Rudi, saya tertarik untuk ">Ajak kolaborasi</button>
                </div>
                <textarea id="c-msg" name="message" required minlength="2" maxlength="500" placeholder="Tulis kesan atau pertanyaanmu…"></textarea>
                <span class="c-counter" id="cCounter" aria-hidden="true">0/500</span></div>
              <input class="hp" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
            </div>
            <div class="c-submit">
              <button class="btn btn-primary c-send" type="submit" @disabled(!$supabase)><span>Kirim Komentar</span><i aria-hidden="true">→</i></button>
            </div>
            <p class="c-msg" id="cMsg" role="status"></p>
          </form>

          <div class="c-list-wrap">
            <div class="c-list-head">
              <h3>Komentar <span class="c-pill" data-count-pill><b class="js-count" id="cCount">0</b><small>komentar</small></span></h3>
              <i class="c-live">TERBARU</i>
            </div>
            <ul class="c-list" id="cList"></ul>
            <div class="c-empty" id="cEmpty">
              <span class="c-empty-ico" aria-hidden="true">✎</span>
              @if ($supabase)
                <b>Memuat komentar…</b>
              @else
                {{-- Aktifkan dengan mengisi SUPABASE_URL & SUPABASE_ANON_KEY (lihat database/supabase/comments.sql) --}}
                <b>Kolom komentar segera hadir</b>
                Sementara itu, sapa saya lewat bagian Kontak di atas.
              @endif
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="wrap">
      <a href="#home" class="logo">{{ $name }}<span>.</span></a>
      <small>© {{ date('Y') }} · Crafted with code &amp; coffee</small>
      <a href="#home" class="top">Back to top ↑</a>
    </div>
  </footer>

  {{-- tombol "R": kalau asisten AI aktif, kotak R di pojok menjadi tombol AI (lihat di bawah) --}}
  @unless ($assistant)<a href="#home" class="fab" id="fab" aria-label="Kembali ke atas">R</a>@endunless

  @if ($assistant)
    {{-- Asisten AI: jawaban dari Gemini lewat POST /chat (lihat App\Services\PortfolioAssistant) --}}
    <div class="ai" id="ai">
      <section class="ai-panel" id="aiPanel" role="dialog" aria-modal="false" aria-labelledby="aiTitle" aria-hidden="true">
        <div class="ai-head">
          <span class="ai-avatar"><img src="{{ asset('favicon.svg') }}?v=4" alt=""></span>
          <div>
            <strong id="aiTitle">Rudayy AI</strong>
            <span class="ai-status">Siap membantu</span>
          </div>
          <div class="ai-tools">
            <button type="button" id="aiReset" title="Mulai percakapan baru" aria-label="Mulai percakapan baru">↺</button>
            <button type="button" id="aiClose" title="Tutup" aria-label="Tutup asisten">✕</button>
          </div>
        </div>
        <div class="ai-label">AI portfolio assistant</div>
        <div class="ai-msgs" id="aiMsgs" aria-live="polite"></div>
        <div class="ai-chips" id="aiChips">
          <button type="button">Siapa Rudianto?</button>
          <button type="button">Proyek unggulan apa saja?</button>
          <button type="button">Teknologi apa yang dikuasai?</button>
          <button type="button">Bagaimana cara menghubunginya?</button>
        </div>
        <form class="ai-form" id="aiForm" autocomplete="off">
          <input id="aiInput" name="message" maxlength="500" placeholder="Tanyakan proyek atau keahlian…" aria-label="Pertanyaan untuk asisten">
          <input class="ai-hp" name="website" tabindex="-1" aria-hidden="true">
          <button type="submit" id="aiSend" aria-label="Kirim">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2 11 13"/><path d="M22 2 15 22l-4-9-9-4 20-7z"/></svg>
          </button>
        </form>
        <div class="ai-foot">
          <span>Dari data portofolio · bisa keliru</span>
          @if ($email)<a href="mailto:{{ $email }}">Email ↗</a>@endif
        </div>
      </section>
      <button type="button" class="ai-launcher" id="aiLauncher" aria-controls="aiPanel" aria-expanded="false" aria-label="Tanya Rudayy AI">
        <span class="ai-r" aria-hidden="true">R<span>.</span></span>
        <span class="ai-tip" aria-hidden="true">Tanya Rudayy AI<small>Online · respons cepat</small></span>
        <span class="ai-x" aria-hidden="true">✕</span>
      </button>
    </div>

    <script>
    (() => {
      const $ = id => document.getElementById(id);
      const root = $('ai'), panel = $('aiPanel'), launcher = $('aiLauncher'), msgs = $('aiMsgs');
      const form = $('aiForm'), input = $('aiInput'), send = $('aiSend');
      const KEY = 'rudayy-ai', WELCOME = 'Halo! Saya **Rudayy AI**, asisten portofolio Rudianto. Tanyakan apa saja tentang proyek, keahlian, pengalaman, atau cara menghubunginya.';
      const csrf = document.querySelector('meta[name="csrf-token"]').content;
      const icon = @json(asset('favicon.svg') . '?v=4');
      let history = [], busy = false;

      try { history = JSON.parse(sessionStorage.getItem(KEY) || '[]'); } catch (e) { history = []; }
      const save = () => { try { sessionStorage.setItem(KEY, JSON.stringify(history.slice(-20))); } catch (e) {} };

      // teks aman: escape dulu, baru ubah **tebal**, daftar "- ", tautan & email
      const esc = s => s.replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
      function format(text) {
        const inline = s => esc(s)
          // [teks](url) -> tautan (hanya http/https/mailto)
          .replace(/\[([^\]]+)\]\(((?:https?:\/\/|mailto:)[^\s)]+)\)/g, '<a href="$2" target="_blank" rel="noopener">$1</a>')
          .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
          .replace(/(^|[^*\w])\*([^*\n]+?)\*(?!\*)/g, '$1<em>$2</em>')
          // URL & email polos (lewati yang sudah ada di dalam tautan)
          .replace(/(?<![="'>\w])(https?:\/\/[^\s<"]+[^\s<".,;:!?)])/g, '<a href="$1" target="_blank" rel="noopener">$1</a>')
          .replace(/(?<![\w.+\-:/="'>])([\w.+-]+@[\w-]+\.[\w.-]+\w)/g, '<a href="mailto:$1">$1</a>');
        let html = '', list = false;
        for (const raw of text.split('\n')) {
          const line = raw.trim();
          const li = line.match(/^(?:[-*•]|\d+\.)\s+(.*)/);
          if (li) { if (!list) { html += '<ul>'; list = true; } html += '<li>' + inline(li[1]) + '</li>'; continue; }
          if (list) { html += '</ul>'; list = false; }
          if (line) html += '<p>' + inline(line) + '</p>';
        }
        return html + (list ? '</ul>' : '');
      }
      const now = () => new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });

      function bubble(role, text, extra = '') {
        const el = document.createElement('div');
        el.className = 'ai-msg ' + (role === 'user' ? 'user' : 'bot') + (extra ? ' ' + extra : '');
        el.innerHTML = (role === 'user' ? '' : `<span class="ai-avatar"><img src="${icon}" alt=""></span>`)
          + `<div><div class="ai-bubble">${role === 'user' ? '<p>' + esc(text) + '</p>' : format(text)}</div><span class="ai-time">${now()}</span></div>`;
        msgs.appendChild(el);
        msgs.scrollTop = msgs.scrollHeight;
        return el;
      }
      function render() {
        msgs.innerHTML = '';
        bubble('assistant', WELCOME);
        history.forEach(m => bubble(m.role, m.content));
        root.classList.toggle('chatted', history.length > 0);
      }

      function setOpen(open) {
        root.classList.toggle('open', open);
        panel.setAttribute('aria-hidden', String(!open));
        launcher.setAttribute('aria-expanded', String(open));
        launcher.setAttribute('aria-label', open ? 'Tutup asisten AI' : 'Tanya Rudayy AI');
        if (open) setTimeout(() => input.focus(), 200);
      }
      launcher.addEventListener('click', () => setOpen(!root.classList.contains('open')));
      $('aiClose').addEventListener('click', () => setOpen(false));
      addEventListener('keydown', e => { if (e.key === 'Escape' && root.classList.contains('open')) setOpen(false); });
      $('aiReset').addEventListener('click', () => { history = []; save(); render(); input.focus(); });

      async function ask(text) {
        text = text.trim();
        if (!text || busy) return;
        busy = true; send.disabled = true; input.value = '';
        root.classList.add('chatted');
        bubble('user', text);
        const typing = document.createElement('div');
        typing.className = 'ai-msg bot';
        typing.innerHTML = `<span class="ai-avatar"><img src="${icon}" alt=""></span><div class="ai-bubble"><span class="ai-typing"><i></i><i></i><i></i></span></div>`;
        msgs.appendChild(typing); msgs.scrollTop = msgs.scrollHeight;
        try {
          const res = await fetch(@json(route('chat')), {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify({ message: text, history: history.slice(-8), website: form.website.value })
          });
          const data = await res.json().catch(() => ({}));
          typing.remove();
          if (res.ok && data.reply) {
            history.push({ role: 'user', content: text }, { role: 'assistant', content: data.reply });
            save();
            bubble('assistant', data.reply);
          } else {
            const msg = data.error || (data.errors ? Object.values(data.errors)[0][0] : '')
              || (res.status === 419 ? 'Sesi kedaluwarsa. Muat ulang halaman, lalu coba lagi.' : 'Maaf, terjadi kesalahan. Coba lagi nanti.');
            bubble('assistant', msg, 'err');
          }
        } catch (e) {
          typing.remove();
          bubble('assistant', 'Koneksi terputus. Periksa internet kamu, lalu coba lagi.', 'err');
        } finally {
          busy = false; send.disabled = false; input.focus();
        }
      }
      form.addEventListener('submit', e => { e.preventDefault(); ask(input.value); });
      $('aiChips').addEventListener('click', e => { const b = e.target.closest('button'); if (b) ask(b.textContent); });

      render();
    })();
    </script>
  @endif

  <script>
  (() => {
    const $ = (s, el = document) => el.querySelector(s);
    const $$ = (s, el = document) => [...el.querySelectorAll(s)];

    /* header, nav aktif, tombol ke atas */
    const header = $('#header'), fab = $('#fab');
    const links = $$('[data-sec]');
    const sections = links.map(a => $('#' + a.dataset.sec));
    const progress = $('#scrollProgress');
    let ticking = false;
    function onScroll() {
      ticking = false;
      const y = scrollY;
      const max = document.documentElement.scrollHeight - innerHeight;
      progress.style.transform = `scaleX(${max > 0 ? Math.min(1, y / max) : 0})`;
      header.classList.toggle('scrolled', y > 20);
      if (fab) fab.classList.toggle('show', y > innerHeight);
      let cur = 'home';
      for (const s of sections) if (s.getBoundingClientRect().top < innerHeight * .4) cur = s.id;
      links.forEach(a => a.classList.toggle('on', a.dataset.sec === cur));
    }
    addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(onScroll); } }, { passive: true });
    onScroll();

    /* menu mobile */
    const burger = $('#burger');
    const setMenu = open => { document.body.classList.toggle('menu-open', open); burger.setAttribute('aria-expanded', open); };
    burger.addEventListener('click', () => setMenu(!document.body.classList.contains('menu-open')));
    $$('#nav a').forEach(a => a.addEventListener('click', () => setMenu(false)));

    /* animasi muncul: bergiliran 55ms per elemen dalam satu kelompok */
    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const io = new IntersectionObserver(es => es.forEach(e => {
      if (!e.isIntersecting) return;
      const el = e.target;
      el.classList.add('in');
      io.unobserve(el);
      const cnt = el.querySelector('[data-count]');
      if (cnt) countUp(cnt, parseFloat(el.style.getPropertyValue('--delay')) || 0);
      // setelah selesai muncul, lepas transisi reveal supaya efek hover kembali cepat
      setTimeout(() => {
        el.classList.remove('reveal');
        el.style.removeProperty('--delay');
        el.style.removeProperty('transition-delay');
      }, 900 + (parseFloat(el.style.getPropertyValue('--delay')) || 0));
    }), { threshold: .08, rootMargin: '0px 0px -10% 0px' });
    /* angka statistik menghitung naik dari 0 (mulai bersamaan dengan munculnya kartu) */
    function countUp(b, delay) {
      const end = +b.dataset.count, dur = 1300;
      b.textContent = '0+';
      setTimeout(() => {
        const t0 = performance.now();
        const tick = now => {
          const p = Math.min((now - t0) / dur, 1);
          b.textContent = Math.round(end * (1 - Math.pow(1 - p, 3))) + '+';
          if (p < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
      }, delay);
    }
    $$('.reveal').forEach(el => {
      const group = [...el.parentElement.children].filter(c => c.classList.contains('reveal'));
      const step = +(el.dataset.step || 55);
      el.style.setProperty('--delay', `${Math.min(group.indexOf(el) % 6, 5) * step}ms`);
      el.style.removeProperty('transition-delay');
      if (reduce) el.classList.add('in'); else io.observe(el);
    });

    /* cahaya mengikuti kursor + parallax foto */
    const glow = $('#cursorGlow'), px = $('#parallax');
    if (!reduce && matchMedia('(pointer: fine) and (min-width: 901px)').matches) {
      let raf = 0, mx = 0, my = 0;
      addEventListener('pointermove', e => {
        mx = e.clientX; my = e.clientY;
        if (raf) return;
        raf = requestAnimationFrame(() => {
          raf = 0;
          glow.style.transform = `translate3d(${mx}px, ${my}px, 0)`;
          glow.classList.add('on');
          if (scrollY < innerHeight) {
            px.style.transform = `translate3d(${(mx / innerWidth - .5) * 14}px, ${(my / innerHeight - .5) * 14}px, 0)`;
          }
        });
      }, { passive: true });
      document.addEventListener('pointerleave', () => glow.classList.remove('on'));
    }

    /* filter proyek */
    $$('[data-filter]').forEach(btn => btn.addEventListener('click', () => {
      $$('[data-filter]').forEach(b => b.classList.toggle('on', b === btn));
      const f = btn.dataset.filter;
      $('#projectGrid').classList.toggle('filtered', f !== 'all');
      $('.more-wrap')?.classList.toggle('gone', f !== 'all');
      $$('.project').forEach(p => {
        const show = f === 'all' || p.dataset.cat === f;
        p.classList.toggle('hide', !show);
        if (show) p.classList.add('in');
      });
    }));

    /* lihat semua / tampilkan lebih sedikit */
    const moreBtn = $('#moreBtn');
    if (moreBtn) {
      moreBtn.addEventListener('click', () => {
        const grid = $('#projectGrid');
        const open = !grid.classList.contains('expanded');
        grid.classList.toggle('expanded', open);
        moreBtn.setAttribute('aria-expanded', open);
        $('span', moreBtn).textContent = open ? moreBtn.dataset.less : moreBtn.dataset.more;
        $$('.project.extra').forEach(p => p.classList.add('in'));
        if (!open) $('#projects').scrollIntoView({ behavior: 'smooth' });
      });
    }

    /* form kontak → buka aplikasi email */
    const mailForm = $('#mailForm');
    mailForm.addEventListener('submit', e => {
      e.preventDefault();
      const to = mailForm.dataset.email;
      if (!to) return;
      const d = new FormData(mailForm);
      const subject = d.get('subject') || 'Halo dari portofolio';
      const body = `${d.get('message')}\n\nSalam,\n${d.get('name')}`;
      location.href = `mailto:${to}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
    });

    /* ── komentar (Supabase REST) ── */
    const SB = @json($supabase);
    const list = $('#cList'), empty = $('#cEmpty'), msg = $('#cMsg'), cForm = $('#commentForm');
    const counts = $$('.js-count'), pills = $$('[data-count-pill]');
    const colors = ['#b7791f', '#c2410c', '#7c3aed', '#0e7490', '#15803d', '#b45309', '#be185d'];
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    let shown = 0, firstRender = true;

    // < 7 hari: "5 menit lalu"; selebihnya tanggal lengkap "13 Jul 2026, 23.39"
    function when(iso) {
      const d = new Date(iso), s = Math.max(1, (Date.now() - d) / 1000);
      if (s < 604800) {
        for (const [sec, label] of [[86400, 'hari'], [3600, 'jam'], [60, 'menit']]) if (s >= sec) return Math.floor(s / sec) + ' ' + label + ' lalu';
        return 'baru saja';
      }
      const hh = String(d.getHours()).padStart(2, '0'), mm = String(d.getMinutes()).padStart(2, '0');
      return `${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()}, ${hh}.${mm}`;
    }
    const initials = n => n.trim().split(/\s+/).slice(0, 2).map(w => [...w][0] || '').join('').toUpperCase() || '?';
    function setEmpty(title, text) {
      empty.hidden = false;
      empty.replaceChildren();
      const ico = document.createElement('span'); ico.className = 'c-empty-ico'; ico.textContent = '✎'; ico.setAttribute('aria-hidden', 'true');
      const b = document.createElement('b'); b.textContent = title;
      empty.append(ico, b, document.createTextNode(text));
    }
    function setCount(n) {
      counts.forEach(c => c.textContent = n);
      if (n > shown && !firstRender) pills.forEach(p => { p.classList.remove('bump'); void p.offsetWidth; p.classList.add('bump'); });
      shown = n;
    }
    // freshId = komentar yang baru dikirim; freshParent = komentar yang baru saja mendapat balasan
    function render(rows, freshId, freshParent) {
      list.replaceChildren();
      const replies = {};
      rows.filter(r => r.reply_to).forEach(r => (replies[r.reply_to] ||= []).push(r));
      Object.values(replies).forEach(a => a.sort((x, y) => new Date(x.created_at) - new Date(y.created_at)));
      // komentar admin tingkat atas tetap disematkan paling atas, sisanya terbaru dulu
      const tops = rows.filter(r => !r.reply_to).sort((x, y) => (y.is_admin - x.is_admin) || (new Date(y.created_at) - new Date(x.created_at)));
      setCount(tops.length);
      empty.hidden = tops.length > 0;
      if (!tops.length) setEmpty('Belum ada komentar', 'Jadilah yang pertama menulis komentar.');
      tops.forEach((r, i) => {
        const li = item(r, 'cm' + (r.is_admin ? ' admin' : '') + (r.id === freshId ? ' fresh' : firstRender ? ' enter' : ''));
        li.style.setProperty('--i', Math.min(i, 8));
        if (replies[r.id]) {
          const ul = document.createElement('ul'); ul.className = 'cm-replies';
          replies[r.id].forEach(x => ul.append(item(x, 'cm reply' + (x.is_admin ? ' admin' : '') + (r.id === freshParent ? ' fresh' : ''))));
          li.querySelector('.cm-body').append(ul);
        }
        list.append(li);
      });
      firstRender = false;
    }
    function item(r, cls) {
        // semua teks dimasukkan lewat textContent (aman dari XSS)
        const li = document.createElement('li');
        li.className = cls;
        const av = document.createElement('span');
        av.className = 'avatar';
        av.textContent = initials(r.name);
        av.style.backgroundColor = colors[[...r.name].reduce((a, c) => a + c.charCodeAt(0), 0) % colors.length];
        const body = document.createElement('div'); body.className = 'cm-body';
        const top = document.createElement('div'); top.className = 'cm-top';
        const nm = document.createElement('strong'); nm.textContent = r.name;
        top.append(nm);
        if (r.is_admin) {
          const t = document.createElement('span'); t.className = 'cm-badge';
          const ck = document.createElement('i'); ck.textContent = '✓';
          t.append(ck, 'ADMIN'); top.append(t);
        }
        const tm = document.createElement('time');
        tm.dateTime = r.created_at; tm.textContent = when(r.created_at);
        tm.title = new Date(r.created_at).toLocaleString('id-ID', { dateStyle: 'long', timeStyle: 'short' });
        top.append(tm);
        const p = document.createElement('p'); p.textContent = r.message;
        body.append(top, p);
        li.append(av, body);
        return li;
    }
    // komentar muncul bergiliran ketika daftar mulai terlihat di layar
    new IntersectionObserver((es, o) => es.forEach(e => { if (e.isIntersecting) { list.classList.add('seen'); o.disconnect(); } }), { threshold: .15 }).observe(list);

    // penghitung karakter komentar
    const ta = $('#c-msg'), counter = $('#cCounter'), nameIn = $('#c-name');

    // ide komentar: isi kalimat pembuka lalu taruh kursor di ujungnya
    $('#cIdeas').addEventListener('click', e => {
      const b = e.target.closest('button'); if (!b) return;
      $$('#cIdeas button').forEach(x => x.classList.toggle('on', x === b));
      ta.value = b.dataset.start; ta.focus(); ta.setSelectionRange(ta.value.length, ta.value.length); updCounter();
    });

    // contoh komentar berganti-ganti di kolom isian (berhenti saat pengunjung mulai mengetik)
    const examples = ['Tulis kesan atau pertanyaanmu…', 'Contoh: Desainnya rapi, suka animasinya!', 'Contoh: Proyek Pelacak SPJ keren, pakai Livewire ya?',
      'Contoh: Semangat terus kuliahnya, Rudi!', 'Contoh: Boleh tanya soal Laravel?'];
    let ex = 0;
    setInterval(() => { if (!ta.value && document.activeElement !== ta) ta.placeholder = examples[ex = (ex + 1) % examples.length]; }, 3500);

    // nama diingat untuk kunjungan berikutnya (hanya di browser pengunjung)
    try { const n = localStorage.getItem('cm_name'); if (n) nameIn.value = n; } catch (_) {}
    const updCounter = () => { const n = ta.value.length; counter.textContent = n + '/500'; counter.classList.toggle('warn', n > 450); };
    ta.addEventListener('input', updCounter);

    // Key lama (anon, berbentuk JWT "eyJ…") boleh dikirim sebagai Bearer; key baru
    // ("sb_publishable_…") cukup lewat header apikey.
    const headers = SB ? { apikey: SB.key, 'Content-Type': 'application/json', ...(SB.key.startsWith('eyJ') ? { Authorization: 'Bearer ' + SB.key } : {}) } : null;
    async function load(freshId, freshParent) {
      try {
        const q = cols => fetch(`${SB.url}/rest/v1/comments?select=${cols}&order=created_at.desc&limit=300`, { headers });
        let res = await q('id,name,message,is_admin,created_at,reply_to');
        // kolom reply_to belum ada (replies.sql belum dijalankan) → tetap tampil tanpa balasan
        if (res.status === 400) res = await q('id,name,message,is_admin,created_at');
        if (!res.ok) throw new Error(res.status);
        render(await res.json(), freshId, freshParent);
      } catch (err) {
        setEmpty('Gagal memuat komentar', 'Coba muat ulang halaman beberapa saat lagi.');
      }
    }
    // minta server menilai komentar baru; komentar ringan langsung dibalas dan ditampilkan
    async function requestReply(id) {
      try {
        const res = await fetch(`${@json(url('/komentar'))}/${id}/proses`, {
          method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
        });
        const data = await res.json().catch(() => ({}));
        if (data.status === 'replied') await load(null, id);
      } catch (_) { /* gagal diam-diam: komentar tetap tampil, admin bisa memproses ulang */ }
    }
    const getLast = () => { try { return +localStorage.getItem('cm_last') || 0; } catch (_) { return 0; } };
    if (SB) {
      load();
      cForm.addEventListener('submit', async e => {
        e.preventDefault();
        const d = new FormData(cForm);
        if (d.get('website')) return; // honeypot: bot mengisi kolom tersembunyi
        if (Date.now() - getLast() < 60000) { msg.className = 'c-msg err'; msg.textContent = 'Tunggu sebentar sebelum mengirim komentar lagi.'; return; }
        const payload = { name: String(d.get('name')).trim(), message: String(d.get('message')).trim() };
        if (payload.name.length < 2 || payload.message.length < 2) return;
        const btn = $('button[type=submit]', cForm), label = $('span', btn);
        btn.disabled = true; label.textContent = 'Mengirim…'; msg.className = 'c-msg'; msg.textContent = '';
        try {
          // return=representation -> dapat id komentar baru untuk disorot
          const res = await fetch(`${SB.url}/rest/v1/comments?select=id`, { method: 'POST', headers: { ...headers, Prefer: 'return=representation' }, body: JSON.stringify(payload) });
          if (!res.ok) {
            // pesan dari pengaman database (anti-spam) ditampilkan apa adanya
            const err = await res.json().catch(() => ({}));
            throw new Error(err.code === 'P0001' && err.message ? err.message : 'Gagal mengirim komentar. Coba lagi nanti.');
          }
          const [row] = await res.json().catch(() => [{}]);
          try { localStorage.setItem('cm_last', Date.now()); } catch (_) {}
          try { localStorage.setItem('cm_name', payload.name); } catch (_) {}
          cForm.reset(); nameIn.value = payload.name; updCounter();
          $$('#cIdeas button').forEach(x => x.classList.remove('on'));
          label.textContent = 'Terkirim ✓';
          msg.className = 'c-msg ok'; msg.textContent = `Makasih, ${payload.name.split(/\s+/)[0]}! Komentarmu sudah tampil.`;
          await load(row && row.id);
          list.scrollTo({ top: 0, behavior: 'smooth' });
          if (row && row.id) requestReply(row.id);
          setTimeout(() => { label.textContent = 'Kirim Komentar'; }, 2200);
        } catch (err) {
          label.textContent = 'Kirim Komentar';
          msg.className = 'c-msg err';
          msg.textContent = err instanceof TypeError ? 'Koneksi terputus. Coba lagi nanti.' : (err.message || 'Gagal mengirim komentar. Coba lagi nanti.');
        } finally { btn.disabled = false; }
      });
    } else {
      cForm.addEventListener('submit', e => e.preventDefault());
    }
  })();
  </script>
</body>
</html>
