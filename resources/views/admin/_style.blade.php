<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<link rel="icon" href="{{ asset('favicon.svg') }}?v=4" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
  :root { --bg: #141414; --card: #1c1c1c; --card-2: #212121; --line: #2a2a2a; --line-2: #353535; --ink: #f2f2f2; --text: #c9c9c9; --muted: #8d8d8d;
    --accent: #e2a93b; --accent-rgb: 226, 169, 59; --on-accent: #1b1406; --sans: 'Outfit', system-ui, sans-serif; --mono: 'JetBrains Mono', ui-monospace, monospace; }
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  body { background: var(--bg); color: var(--text); font: 15px/1.6 var(--sans); -webkit-font-smoothing: antialiased; min-height: 100vh; }
  a { color: inherit; }
  button, input, textarea { font: inherit; color: inherit; }
  .wrap { max-width: 860px; margin: 0 auto; padding: 28px 16px 60px; }
  .logo { color: var(--ink); font-weight: 800; font-size: 20px; text-decoration: none; } .logo span { color: var(--accent); }
  .eyebrow { font: 500 11px var(--mono); letter-spacing: .2em; text-transform: uppercase; color: var(--accent); }
  .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 10px 16px; border-radius: 10px; border: 1px solid var(--line-2);
    background: transparent; color: var(--ink); font-weight: 600; font-size: 14px; cursor: pointer; text-decoration: none; transition: border-color .2s, background .2s; }
  .btn:hover { border-color: var(--accent); }
  .btn-primary { background: var(--accent); border-color: var(--accent); color: var(--on-accent); }
  .btn-primary:hover { background: #f0c063; }
  .btn:disabled { opacity: .5; cursor: wait; }
  input[type=password], textarea { width: 100%; padding: 12px 14px; border-radius: 10px; border: 1px solid var(--line-2); background: #101010; color: var(--ink); outline: none; transition: border-color .2s, box-shadow .2s; }
  input:focus, textarea:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(var(--accent-rgb), .12); }
  textarea { min-height: 84px; resize: vertical; line-height: 1.55; }
  .card { background: var(--card); border: 1px solid var(--line); border-radius: 14px; }
  .note { padding: 12px 14px; border-radius: 10px; font-size: 14px; border: 1px solid var(--line-2); background: #181818; }
  .note.ok { border-color: rgba(46,204,113,.4); color: #8fe3b0; } .note.err { border-color: rgba(231,76,60,.45); color: #f0a9a0; }
</style>
