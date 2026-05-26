<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PICEK - {{ $buku->judul }}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --green-primary: #337047;
      --green-dark: #256239;
      --green-hero: #2d6341;
      --green-footer: #28543c;
      --white: #ffffff;
      --text-dark: #111111;
      --text-muted: #666666;
      --border: #e2e8e4;
      --card-shadow: 0 10px 28px rgba(18,43,26,0.1);
      --orange: #F08B13;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background: linear-gradient(180deg, #ffffff 0%, #f8faf7 100%);
      color: var(--text-dark);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* ── NAVBAR ── */
    .navbar {
      background: var(--green-primary);
      height: 70px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 40px;
      color: white;
      position: sticky;
      top: 0;
      z-index: 1000;
    }
    .navbar-logo {
      display: flex; align-items: center; gap: 12px;
      font-weight: 800; font-size: 20px; color: white; text-decoration: none;
    }
    .logo-box {
      width: 40px; height: 40px;
      background: rgba(255,255,255,0.2); border-radius: 7px;
      display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .nav-links {
      display: flex; gap: 4px;
      position: absolute; left: 50%; transform: translateX(-50%);
    }
    .nav-links a {
      padding: 8px 16px; border-radius: 6px; font-size: 14px; font-weight: 500;
      color: rgba(255,255,255,0.9); text-decoration: none; transition: 0.2s; white-space: nowrap;
    }
    .nav-links a:hover { background: rgba(255,255,255,0.15); color: white; }
    .nav-links a.nav-active { background: white; color: var(--green-primary); font-weight: 600; }
    .nav-right { display: flex; align-items: center; }
    .nav-avatar-wrap { position: relative; cursor: pointer; display: flex; align-items: center; gap: 8px; }
    .nav-avatar {
      width: 40px; height: 40px; border-radius: 50%; background: #D9D9D9;
      border: 2px solid rgba(255,255,255,0.5);
      display: flex; align-items: center; justify-content: center;
      font-size: 11px; font-weight: 600; color: #666; overflow: hidden;
    }
    .nav-avatar img { width: 100%; height: 100%; object-fit: cover; }
    .nav-chevron { display: flex; align-items: center; }
    .dropdown-menu {
      display: none; position: absolute; top: 52px; right: 0;
      background: white; border-radius: 8px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.15); min-width: 180px; overflow: hidden; z-index: 999;
    }
    .nav-avatar-wrap.open .dropdown-menu { display: block; }
    .dropdown-menu a, .dropdown-menu button {
      display: flex; align-items: center; gap: 10px; width: 100%;
      padding: 12px 18px; font-size: 14px; color: #333; text-decoration: none;
      transition: 0.15s; border: none; background: white; cursor: pointer;
      text-align: left; font-family: 'Plus Jakarta Sans', sans-serif;
    }
    .dropdown-menu a:hover, .dropdown-menu button:hover { background: #f0f8f3; color: var(--green-primary); }
    .dropdown-menu .danger { color: #e53935; }
    .dropdown-menu .danger:hover { background: #fff5f5; color: #e53935; }
    .dropdown-divider { height: 1px; background: #e2e8e4; margin: 4px 0; }

    /* ── HERO ── */
    .hero {
      background: linear-gradient(135deg, var(--green-primary) 0%, var(--green-hero) 60%, #1e4d2e 100%);
      padding: 48px 40px 0;
      position: relative;
      overflow: hidden;
    }
    .hero::before {
      content: '';
      position: absolute;
      top: -60px; right: -60px;
      width: 300px; height: 300px;
      background: rgba(255,255,255,0.04);
      border-radius: 50%;
    }
    .hero::after {
      content: '';
      position: absolute;
      bottom: 40px; left: -40px;
      width: 200px; height: 200px;
      background: rgba(255,255,255,0.03);
      border-radius: 50%;
    }
    .hero-inner {
      max-width: 1200px;
      margin: 0 auto;
      display: flex;
      gap: 48px;
      align-items: flex-end;
      position: relative;
      z-index: 1;
    }

    /* Cover menonjol ke atas dari hero */
    .hero-cover {
      flex-shrink: 0;
      width: 220px;
      margin-bottom: -40px;
    }
    .hero-cover .cover-box {
      width: 220px; height: 310px;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 20px 50px rgba(0,0,0,0.35);
      background: #c8d9c8;
      display: flex; align-items: center; justify-content: center;
    }
    .hero-cover .cover-box img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .cover-placeholder { font-size: 48px; }

    /* Info di hero */
    .hero-info {
      flex: 1;
      padding-bottom: 36px;
      color: white;
    }
    .hero-breadcrumb {
      display: flex; align-items: center; gap: 6px;
      font-size: 13px; opacity: 0.7; margin-bottom: 16px;
    }
    .hero-breadcrumb a { color: white; text-decoration: none; }
    .hero-breadcrumb a:hover { opacity: 1; text-decoration: underline; }
    .hero-badge {
      display: inline-block;
      background: rgba(255,255,255,0.2);
      border: 1px solid rgba(255,255,255,0.3);
      color: white;
      padding: 4px 14px;
      border-radius: 20px;
      font-size: 12px; font-weight: 600;
      margin-bottom: 14px;
      letter-spacing: 0.04em;
    }
    .hero-info h1 {
      font-size: 34px; font-weight: 800;
      line-height: 1.2; margin-bottom: 8px;
    }
    .hero-author {
      font-size: 16px; opacity: 0.8; margin-bottom: 24px;
    }
    .hero-meta {
      display: flex; gap: 32px; flex-wrap: wrap;
    }
    .hero-meta-item { display: flex; flex-direction: column; gap: 3px; }
    .hero-meta-item .lbl {
      font-size: 11px; font-weight: 700; opacity: 0.6;
      text-transform: uppercase; letter-spacing: 0.08em;
    }
    .hero-meta-item .val { font-size: 14px; font-weight: 600; }

    /* ── BODY CONTENT ── */
    .content-wrap {
      max-width: 1200px;
      margin: 64px auto 80px;
      padding: 0 40px;
      display: grid;
      grid-template-columns: 1fr 300px;
      gap: 40px;
    }

    /* Kiri: deskripsi, tagline, sinopsis */
    .content-main { display: flex; flex-direction: column; gap: 28px; }

    .section-block {
      background: var(--white);
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 28px 32px;
      box-shadow: var(--card-shadow);
    }
    .section-block h3 {
      font-size: 13px; font-weight: 700; color: var(--green-primary);
      text-transform: uppercase; letter-spacing: 0.08em;
      margin-bottom: 14px;
    }
    .section-block p {
      font-size: 15px; line-height: 1.85; color: #444;
    }

    .tagline-block {
      background: #f0f7f3;
      border: 1px solid #c8e6d4;
      border-left: 4px solid var(--orange);
      border-radius: 0 14px 14px 0;
      padding: 20px 28px;
    }
    .tagline-block p {
      font-size: 17px; font-style: italic;
      color: var(--green-dark); line-height: 1.7;
    }
    .tagline-block p::before { content: '"'; font-size: 28px; line-height: 0; vertical-align: -10px; margin-right: 4px; color: var(--orange); }
    .tagline-block p::after  { content: '"'; font-size: 28px; line-height: 0; vertical-align: -10px; margin-left: 4px; color: var(--orange); }

    /* Kanan: sidebar aksi */
    .content-sidebar { display: flex; flex-direction: column; gap: 16px; }

    .sidebar-card {
      background: var(--white);
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 24px;
      box-shadow: var(--card-shadow);
    }
    .sidebar-card h4 {
      font-size: 13px; font-weight: 700; color: var(--green-primary);
      text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 16px;
    }

    .btn-pinjam {
      display: block; width: 100%; padding: 13px;
      background: var(--green-primary); color: white;
      border: none; border-radius: 8px;
      font-size: 14px; font-weight: 700; font-family: inherit;
      text-align: center; text-decoration: none;
      cursor: pointer; transition: 0.2s; margin-bottom: 10px;
    }
    .btn-pinjam:hover { background: var(--green-dark); transform: translateY(-1px); }

    .btn-ulasan {
      display: block; width: 100%; padding: 13px;
      background: none; color: var(--green-primary);
      border: 1.5px solid var(--green-primary); border-radius: 8px;
      font-size: 14px; font-weight: 600; font-family: inherit;
      text-align: center; text-decoration: none;
      cursor: pointer; transition: 0.2s;
    }
    .btn-ulasan:hover { background: #f0f7f3; }

    .meta-list { display: flex; flex-direction: column; gap: 12px; }
    .meta-row { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; }
    .meta-row .k { font-size: 12px; color: var(--text-muted); font-weight: 500; flex-shrink: 0; }
    .meta-row .v { font-size: 13px; color: var(--text-dark); font-weight: 600; text-align: right; }

    .btn-back {
      display: inline-flex; align-items: center; gap: 8px;
      color: var(--green-primary); font-size: 14px; font-weight: 600;
      text-decoration: none; transition: 0.2s; padding: 10px 0;
    }
    .btn-back:hover { gap: 12px; }

    /* ── TENTANG ── */
    .tentang-section { background: #416251; padding: 80px 40px; color: white; }
    .tentang-inner { max-width: 1100px; margin: 0 auto; display: flex; gap: 60px; align-items: center; flex-wrap: wrap; }
    .tentang-text { flex: 1; min-width: 300px; }
    .tentang-text h2 { font-size: 32px; font-weight: 800; margin-bottom: 20px; }
    .tentang-text p { font-size: 16px; line-height: 1.8; opacity: 0.9; }
    .tentang-img { width: 340px; height: 340px; background: rgba(255,255,255,0.1); border-radius: 20px; display: flex; align-items: center; justify-content: center; border: 1px dashed rgba(255,255,255,0.3); font-size: 14px; opacity: 0.7; }

    /* ── FOOTER ── */
    .footer { background: var(--green-footer); color: white; padding: 48px 40px 24px; }
    .footer-inner { max-width: 1100px; margin: 0 auto; }
    .footer-col h4 { font-size: 15px; font-weight: 700; margin-bottom: 14px; }
    .footer-col p, .footer-col a { font-size: 13px; opacity: 0.8; line-height: 1.6; display: block; margin-bottom: 6px; color: white; text-decoration: none; }
    .footer-socials { display: flex; gap: 12px; margin-top: 16px; }
    .social-icon { width: 34px; height: 34px; background: rgba(255,255,255,0.15); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 600; cursor: pointer; transition: 0.2s; }
    .social-icon:hover { background: rgba(255,255,255,0.25); }
    .footer-bottom { border-top: 1px solid rgba(255,255,255,0.15); padding-top: 20px; font-size: 13px; opacity: 0.6; text-align: center; margin-top: 32px; }

    @media (max-width: 900px) {
      .nav-links { position: static; transform: none; }
      .content-wrap { grid-template-columns: 1fr; }
      .content-sidebar { order: -1; }
    }
    @media (max-width: 720px) {
      .navbar { padding: 0 20px; }
      .nav-links { display: none; }
      .hero { padding: 32px 20px 0; }
      .hero-inner { flex-direction: column; align-items: center; gap: 24px; }
      .hero-cover { margin-bottom: -30px; }
      .hero-info { text-align: center; padding-bottom: 50px; }
      .hero-meta { justify-content: center; }
      .hero-info h1 { font-size: 24px; }
      .content-wrap { padding: 0 20px; margin-top: 48px; }
      .section-block { padding: 20px; }
    }
        .logo-img {
  height: 80px;        
  width: auto;        
  display: block;
}
  </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
   <div class="navbar-logo">
  <img src="{{ asset('images/logo-picek.png') }}" alt="Logo PICEK" class="logo-img">
  </div>
  <div class="nav-links">
    <a href="{{ route('beranda') }}">Beranda</a>
    <a href="{{ route('ulasan') }}">Ulasan</a>
    <a href="{{ route('buku') }}" class="nav-active">Buku</a>
    <a href="#tentang">Tentang Kami</a>
    <a href="#kontak">Kontak</a>
  </div>

  <div class="nav-right">
    <div class="nav-avatar-wrap" id="avatarWrap">
      <div class="nav-avatar" onclick="toggleProfileDropdown(event)">
        @if(auth()->check() && auth()->user()->photo)
          <img src="{{ asset('storage/'.auth()->user()->photo) }}" alt="Foto">
        @else
          <span>FOTO</span>
        @endif
      </div>
      <div class="nav-chevron" onclick="toggleProfileDropdown(event)">
        <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
          <path d="M2 4L6 8L10 4" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div>
      <div class="dropdown-menu">
        <a href="{{ url('profile') }}">Profil Saya</a>
        <button type="button" onclick="window.location.href='{{ url('profile') }}'">Edit Profil</button>
        <a href="{{ url('profilenotif') }}">Notifikasi</a>
        <div class="dropdown-divider"></div>
        <button type="button" class="danger" onclick="document.getElementById('logout-form').submit()">Keluar</button>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
      </div>
    </div>
  </div>
</nav>

<!-- HERO -->
<div class="hero">
  <div class="hero-inner">
    <div class="hero-cover">
      <div class="cover-box">
        @if($buku->cover)
          <img src="{{ asset('storage/'.$buku->cover) }}" alt="{{ $buku->judul }}">
        @else
          <span class="cover-placeholder">📖</span>
        @endif
      </div>
    </div>
    <div class="hero-info">
      <div class="hero-breadcrumb">
        <a href="{{ route('buku') }}">Buku</a>
        <span>›</span>
        <span>{{ $buku->kategori ?? 'Detail' }}</span>
      </div>
      <span class="hero-badge">{{ $buku->genre ?? $buku->kategori ?? 'Umum' }}</span>
      <h1>{{ $buku->judul }}</h1>
      <p class="hero-author">oleh {{ $buku->penulis ?? 'Tidak diketahui' }}</p>
      <div class="hero-meta">
        <div class="hero-meta-item">
          <span class="lbl">Kategori</span>
          <span class="val">{{ $buku->kategori ?? '-' }}</span>
        </div>
        <div class="hero-meta-item">
          <span class="lbl">Penerbit</span>
          <span class="val">{{ $buku->penerbit ?? '-' }}</span>
        </div>
        <div class="hero-meta-item">
          <span class="lbl">Tahun Terbit</span>
          <span class="val">
            {{ $buku->tanggal_terbit ? \Carbon\Carbon::parse($buku->tanggal_terbit)->format('Y') : '-' }}
          </span>
        </div>
        <div class="hero-meta-item">
  <span class="lbl">ISBN</span>
  <span class="val">{{ $buku->isbn ?? '-' }}</span>
</div>
      </div>
    </div>
  </div>
</div>

<!-- CONTENT -->
<div class="content-wrap">

  <!-- KIRI: deskripsi & sinopsis -->
  <div class="content-main">

    <a href="{{ url()->previous() }}" class="btn-back">← Kembali</a>

    @if($buku->deskripsi_singkat)
    <div class="section-block">
      <h3>Deskripsi</h3>
      <p>{{ $buku->deskripsi_singkat }}</p>
    </div>
    @endif

    @if($buku->tagline)
    <div class="tagline-block">
      <p>{{ $buku->tagline }}</p>
    </div>
    @endif

    @if($buku->isi)
    <div class="section-block">
      <h3>Sinopsis Lengkap</h3>
      <p>{{ $buku->isi }}</p>
    </div>
    @endif

  </div>

  <!-- KANAN: sidebar -->
  <div class="content-sidebar">

    <div class="sidebar-card">
      <h4>Aksi</h4>
     <a href="{{ route('peminjaman.create', $buku->id) }}" class="btn-pinjam">Pinjam Buku</a> 
      <a href="{{ route('ulasanketik', $buku->id) }}" class="btn-ulasan">Tulis Ulasan</a>
    </div>

    <div class="sidebar-card">
      <h4>Informasi Buku</h4>
      <div class="meta-list">
        <div class="meta-row">
          <span class="k">Penulis</span>
          <span class="v">{{ $buku->penulis ?? '-' }}</span>
        </div>
        <div class="meta-row">
          <span class="k">Penerbit</span>
          <span class="v">{{ $buku->penerbit ?? '-' }}</span>
        </div>
        <div class="meta-row">
          <span class="k">Tahun Terbit</span>
          <span class="v">{{ $buku->tanggal_terbit ? \Carbon\Carbon::parse($buku->tanggal_terbit)->format('Y') : '-' }}</span>
        </div>
        <div class="meta-row">
  <span class="k">ISBN</span>
  <span class="v">{{ $buku->isbn ?? '-' }}</span>
</div>
        <div class="meta-row">
          <span class="k">Genre</span>
          <span class="v">{{ $buku->genre ?? '-' }}</span>
        </div>
        <div class="meta-row">
          <span class="k">Kategori</span>
          <span class="v">{{ $buku->kategori ?? '-' }}</span>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- TENTANG KAMI -->
<section class="tentang-section" id="tentang">
  <div class="tentang-inner">
    <div class="tentang-text">
      <h2>Tentang PICEK</h2>
      <p>PICEK (Perpustakaan Indonesia dan Cek Eksistensi Karya) adalah platform literasi yang membantu masyarakat menemukan, mengeksplorasi, dan mengakses berbagai buku dengan lebih mudah. Kami menghadirkan informasi buku, ulasan dari pembaca, serta layanan peminjaman dalam satu sistem yang terintegrasi.</p>
    </div>
  
  </div>
</section>

<!-- FOOTER -->
<footer class="footer" id="kontak">
  <div class="footer-inner">
    <div class="footer-col">
      <h4>Kontak Kami</h4>
      <p>6238392738264817391</p>
      <a href="mailto:ndajhuwahuewan@gmail.com">ndajhuwahuewan@gmail.com</a>
      <p>Gedung Literasi Nusantara, Lantai 5, Jl. Jenderal Sudirman Kav. 21-22, Jakarta Selatan, 12920</p>
      <div class="footer-socials">
        <div class="social-icon">IG</div>
        <div class="social-icon">YT</div>
        <div class="social-icon">TW</div>
        <div class="social-icon">FB</div>
      </div>
    </div>
    <div class="footer-bottom">Hak Cipta Dilindungi Undang-undang ©2026</div>
  </div>
</footer>

<script>
  function toggleProfileDropdown(event) {
    event.stopPropagation();
    document.getElementById('avatarWrap').classList.toggle('open');
  }
  document.addEventListener('click', function(e) {
    const wrap = document.getElementById('avatarWrap');
    if (wrap && !wrap.contains(e.target)) wrap.classList.remove('open');
  });
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') document.getElementById('avatarWrap')?.classList.remove('open');
  });
</script>

</body>
</html>