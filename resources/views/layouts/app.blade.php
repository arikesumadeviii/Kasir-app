<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'KasirApp')</title>
  <style>
    :root { --bg:#f3f4f6; --card:#ffffff; --ink:#0f172a; --muted:#475569; --bar:#0b1220; --ring:#e5e7eb;}
    *{box-sizing:border-box}
    body{margin:0;background:var(--bg);color:var(--ink);font:16px/1.5 system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif}
    a{color:inherit;text-decoration:none}
    .bar{background:var(--bar);color:#fff;padding:12px 16px;display:flex;gap:16px;align-items:center}
    .brand{font-weight:700}
    .nav a{opacity:.9;padding:6px 10px;border-radius:8px}
    .nav a.active, .nav a:hover{background:#111827;color:#fff}
    .wrap{max-width:1024px;margin:32px auto;padding:0 16px}
    .card{background:var(--card);border:1px solid var(--ring);border-radius:16px;padding:24px;box-shadow:0 6px 18px rgba(0,0,0,.06)}
    .grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px}
    .tile{border:1px solid var(--ring);border-radius:12px;padding:16px}
    footer{margin-top:32px;background:var(--bar);color:#cbd5e1;padding:14px 16px}
    @media(max-width:800px){.grid{grid-template-columns:1fr}}
  </style>
</head>
<body>
  <header class="bar">
    <div class="brand">KasirApp</div>
    <nav class="nav">
      <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Home</a>
      <a href="{{ url('/kasir') }}" class="{{ request()->is('kasir') ? 'active' : '' }}">Kasir</a>
      <a href="{{ url('/products') }}" class="{{ request()->is('products') ? 'active' : '' }}">Produk</a>
      <a href="{{ url('/categories') }}" class="{{ request()->is('categories') ? 'active' : '' }}">Kategori</a>
      <a href="{{ url('/reports') }}" class="{{ request()->is('reports') ? 'active' : '' }}">Laporan</a>
    </nav>
  </header>

  <div class="wrap">
    @yield('content')
  </div>

  <footer>© {{ now()->year }} KasirApp</footer>
</body>
</html>
