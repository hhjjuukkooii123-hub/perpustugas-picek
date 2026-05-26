<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PICEK - Detail Ulasan</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: system-ui; }
    body { background: #fff; }

    .navbar { background: #337047; height: 70px; display: flex; align-items: center; justify-content: space-between; padding: 0 40px; color: white; position: sticky; top: 0; z-index: 1000; }
    .navbar-logo { display: flex; align-items: center; gap: 12px; font-weight: bold; font-size: 20px; }
    .navbar-logo .logo-placeholder { width: 40px; height: 40px; background: rgba(255,255,255,0.2); border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 10px; }
    .nav-links { display: flex; gap: 8px; }
    .nav-links a { cursor: pointer; padding: 8px 16px; border-radius: 6px; transition: 0.2s; font-size: 14px; color: white; text-decoration: none; }
    .nav-links a:hover { background: rgba(255,255,255,0.1); }
    .nav-links a.nav-active { background: white; color: #337047; font-weight: 600; }
    .nav-right { display: flex; gap: 12px; }

    .hero { background: #337047; color: white; padding: 60px 40px; }
    .hero h1 { font-size: 28px; margin-bottom: 6px; }
    .hero p { font-size: 14px; opacity: 0.8; margin-bottom: 20px; }
    .search-bar { display: flex; gap: 0; max-width: 500px; }
    .search-bar input { flex: 1; padding: 10px 14px; border: none; border-radius: 8px 0 0 8px; font-size: 14px; outline: none; }
    .search-bar button { padding: 10px 20px; background: orange; color: white; border: none; border-radius: 0 8px 8px 0; cursor: pointer; font-size: 14px; }
    .hero-tags { display: flex; gap: 12px; margin-top: 16px; }
    .hero-tag { background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.3); border-radius: 20px; padding: 6px 16px; font-size: 13px; cursor: pointer; transition: 0.3s; color: white; text-decoration: none; display: inline-block; }
    .container { max-width: 1100px; margin: 0 auto; padding: 40px 40px; }

    .book-section { display: flex; gap: 36px; margin-bottom: 48px; align-items: flex-start; }
    .book-cover { width: 180px; height: 240px; background: #D9D9D9; border-radius: 8px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; font-size: 13px; color: #888; text-align: center; padding: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.15); overflow: hidden; }
    .book-cover img { width: 100%; height: 100%; object-fit: cover; border-radius: 8px; }
    .book-detail { flex: 1; }
    .book-detail h2 { font-size: 26px; margin-bottom: 4px; }
    .book-author { font-size: 15px; color: #555; margin-bottom: 10px; }
    .book-rating { display: flex; align-items: center; gap: 8px; margin-bottom: 16px; }
    .stars { color: gold; font-size: 20px; }
    .rating-text { font-size: 14px; color: #555; }
    .book-meta { display: flex; flex-direction: column; gap: 6px; margin-bottom: 20px; }
    .book-meta p { font-size: 14px; color: #333; }
    .book-meta span { color: #888; }
    .book-actions { display: flex; gap: 12px; }
    .btn-pinjam { padding: 10px 24px; background: #337047; color: white; border: none; border-radius: 7px; cursor: pointer; font-size: 14px; text-decoration: none; display: inline-flex; align-items: center; }
    .btn-ulasan { padding: 10px 24px; background: none; color: #337047; border: 1px solid #337047; border-radius: 7px; cursor: pointer; font-size: 14px; text-decoration: none; display: inline-flex; align-items: center; }

    .divider { border: none; border-top: 1px solid #e0e0e0; margin: 32px 0; }

    .section-title { font-size: 20px; font-weight: 500; margin-bottom: 20px; }
    .ulasan-card { display: flex; gap: 16px; margin-bottom: 28px; }
    .avatar { width: 48px; height: 48px; border-radius: 50%; background: #D9D9D9; flex-shrink: 0; display: flex; align-items: center; justify-content: center; font-size: 18px; font-weight: 600; color: #555; overflow: hidden; }
    .avatar img { width: 100%; height: 100%; object-fit: cover; }
    .ulasan-body { flex: 1; }
    .ulasan-name { font-size: 15px; font-weight: 500; margin-bottom: 4px; }
    .ulasan-stars { color: gold; font-size: 16px; margin-bottom: 6px; }
    .ulasan-text { font-size: 14px; color: #333; line-height: 1.7; text-align: justify; }
    .lihat-semua { font-size: 14px; color: #337047; cursor: pointer; display: inline-flex; align-items: center; gap: 4px; margin-top: 8px; }

    .footer { background: #28543C; color: white; padding: 48px 40px 24px; margin-top: 0; }
    .footer-grid { display: flex; gap: 60px; margin-bottom: 32px; }
    .footer-col h4 { font-size: 15px; margin-bottom: 14px; }
    .footer-col p { font-size: 13px; opacity: 0.8; margin-bottom: 8px; line-height: 1.6; }
    .footer-socials { display: flex; gap: 16px; margin-top: 8px; }
    .social-icon { width: 32px; height: 32px; background: rgba(255,255,255,0.15); border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 10px; cursor: pointer; }
    .footer-bottom { border-top: 1px solid rgba(255,255,255,0.15); padding-top: 20px; font-size: 13px; opacity: 0.7; text-align: center; }

    .tentang-section { background: #416251; padding: 80px 40px; color: white; }
    .tentang-inner { max-width: 1100px; margin: 0 auto; display: flex; gap: 60px; align-items: center; flex-wrap: wrap; }
    .tentang-text { flex: 1; min-width: 300px; }
    .tentang-text h2 { font-size: 32px; margin-bottom: 20px; }
    .tentang-text p { font-size: 16px; line-height: 1.8; opacity: 0.9; }
    .tentang-img { width: 340px; height: 340px; background: rgba(255,255,255,0.1); border-radius: 20px; display: flex; align-items: center; justify-content: center; border: 1px dashed rgba(255,255,255,0.3); }

    .nav-avatar-wrap { position: relative; cursor: pointer; display: flex; align-items: center; gap: 8px; }
    .nav-avatar { width: 40px; height: 40px; border-radius: 50%; background: #D9D9D9; border: 2px solid rgba(255,255,255,0.5); display: flex; align-items: center; justify-content: center; font-size: 15px; font-weight: 600; color: #555; overflow: hidden; }
    .nav-avatar img { width: 100%; height: 100%; object-fit: cover; }
    .nav-chevron { color: white; display: flex; align-items: center; }
    .dropdown-menu { display: none; position: absolute; top: 52px; right: 0; background: white; border-radius: 8px; box-shadow: 0 6px 20px rgba(0,0,0,0.15); min-width: 180px; overflow: hidden; z-index: 999; }
    .nav-avatar-wrap.open .dropdown-menu, .nav-avatar-wrap.active .dropdown-menu { display: block; }
    .dropdown-menu a, .dropdown-menu button { display: flex; align-items: center; gap: 10px; width: 100%; padding: 12px 18px; font-size: 14px; color: #333; text-decoration: none; transition: 0.15s; border: none; background: white; cursor: pointer; text-align: left; }
    .dropdown-menu a:hover, .dropdown-menu button:hover { background: #f0f8f3; color: #337047; }
    .dropdown-menu .danger { color: #e53935; }
    .dropdown-menu .danger:hover { background: #fff5f5; color: #e53935; }
        .logo-img {
  height: 80px;        
  width: auto;        
  display: block;
}
  </style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
  <div class="navbar-logo">
  <img src="{{ asset('images/logo-picek.png') }}" alt="Logo PICEK" class="logo-img">
  </div>

  <div class="nav-links">
    <a href="/beranda">Beranda</a>
    <a href="/ulasan" class="nav-active">Ulasan</a>
    <a href="/buku">Buku</a>
    <a href="#tentang">Tentang Kami</a>
    <a href="#kontak">Kontak</a>
  </div>
  <div class="nav-right">
    <div class="nav-avatar-wrap" id="avatarWrap" onclick="toggleProfileDropdown(event)">
      <div class="nav-avatar">
        @if(auth()->check() && auth()->user()->photo)
          <img src="{{ asset('storage/' . auth()->user()->photo) }}" alt="Foto Profil">
        @else
          {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
        @endif
      </div>
      <div class="nav-chevron">
        <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
          <path d="M2 4L6 8L10 4" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div>
      <div class="dropdown-menu" id="profileDropdown">
        <a href="{{ url('profile') }}">Profil Saya</a>
        <button type="button" onclick="openEditProfileModal(event)">Edit Profil</button>
        <a href="{{ url('profilenotif') }}">Notifikasi</a>
        <button type="button" class="danger" onclick="openLogoutModal(event)">Keluar</button>
      </div>
    </div>
  </div>
</div>

<form id="logoutForm" method="POST" action="{{ route('logout') }}" style="display:none;">
  @csrf
</form>

<!-- HERO -->
<div class="hero">
  <h1>Akses Buku Mudah dan Terjangkau:<br>Masa Depan Bangsa</h1>
  <p>Pusat Informasi Literasi Nasional dan kegiatan literasi</p>
  <div class="search-bar">
    <input type="text" placeholder="Cari informasi dan cek buku...">
    <button>Cari</button>
  </div>
  <div class="hero-tags">
    <a class="hero-tag" href="/beranda">Berita Terkini</a>
  </div>
</div>

<div class="container">

  {{-- INFO BUKU --}}
  <div class="book-section">
    <div class="book-cover">
      @if($ulasan->buku->cover)
        <img src="{{ asset('storage/' . $ulasan->buku->cover) }}" alt="Cover Buku">
      @else
        Cover Buku
      @endif
    </div>
    <div class="book-detail">
      <h2>{{ $ulasan->buku->judul ?? '-' }}</h2>
      <p class="book-author">oleh {{ $ulasan->buku->penulis ?? '-' }}</p>
      <div class="book-rating">
        <span class="stars">
          @for($i = 1; $i <= 5; $i++)
            {{ $i <= $ulasan->rating ? '★' : '☆' }}
          @endfor
        </span>
        <span class="rating-text">{{ $ulasan->rating }}/5</span>
      </div>
      <div class="book-meta">
        <p><span>Penulis: </span>{{ $ulasan->buku->penulis ?? '-' }}</p>
        <p><span>Kategori: </span>{{ $ulasan->buku->Kategori ?? '-' }}</p>
        <p><span>Tahun Terbit: </span>{{ $ulasan->buku->tanggal_terbit ? \Carbon\Carbon::parse($ulasan->buku->tanggal_terbit)->format('Y') : '-' }}</p>
        <p><span>Penerbit: </span>{{ $ulasan->buku->penerbit ?? '-' }}</p>
      </div>
      <div class="book-actions">
        <a href="{{ url('bukupinjam') }}" class="btn-pinjam">Pinjam Buku</a>
        <a href="{{ route('ulasanketik', $ulasan->buku->id) }}" class="btn-ulasan">Tulis Ulasan</a>
      </div>
    </div>
  </div>

  <hr class="divider">

  {{-- ULASAN --}}
  <p class="section-title">Ulasan Pembaca</p>
  <div class="ulasan-card">
    <div class="avatar">
      @if($ulasan->user->photo ?? null)
        <img src="{{ asset('storage/' . $ulasan->user->photo) }}" alt="Foto">
      @else
        {{ strtoupper(substr($ulasan->user->name ?? 'U', 0, 1)) }}
      @endif
    </div>
    <div class="ulasan-body">
      <p class="ulasan-name">{{ $ulasan->user->name ?? 'Anonim' }}</p>
      <div class="ulasan-stars">
        @for($i = 1; $i <= 5; $i++)
          {{ $i <= $ulasan->rating ? '★' : '☆' }}
        @endfor
      </div>
      <p class="ulasan-text">{{ $ulasan->komentar }}</p>
    </div>
  </div>
  <a href="/ulasansemua" class="lihat-semua">Lihat Semua Ulasan →</a>

</div>

<section class="tentang-section" id="tentang">
  <div class="tentang-inner">
    <div class="tentang-text">
      <h2>Tentang PICEK</h2>
      <p>PICEK (Perpustakaan Indonesia dan Cek Eksistensi Karya) adalah platform literasi yang membantu masyarakat menemukan, mengeksplorasi, dan mengakses berbagai buku dengan lebih mudah.</p>
    </div>
  
  </div>
</section>

<div class="footer" id="kontak">
  <div class="footer-grid">
    <div class="footer-col">
      <h4>Kontak Kami</h4>
      <p>6238392738264817391</p>
      <p>ndajhuwahuewan@gmail.com</p>
      <p>Kantor pusat PICEK berlokasi di Gedung Literasi Nusantara, Lantai 5, Unit 502, Jl. Jenderal Sudirman Kav. 21-22, Kelurahan Karet, Kecamatan Setiabudi, Jakarta Selatan, DKI Jakarta, 12920</p>
      <div class="footer-socials">
        <div class="social-icon">IG</div>
        <div class="social-icon">YT</div>
        <div class="social-icon">TW</div>
        <div class="social-icon">FB</div>
      </div>
    </div>
  </div>
  <div class="footer-bottom">Hak Cipta Dilindungi Undang-undang ©2026</div>
</div>

<script>
  function toggleProfileDropdown(event) {
    event.stopPropagation();
    const avatarWrap = document.getElementById('avatarWrap');
    if (avatarWrap) avatarWrap.classList.toggle('open');
  }

  function openEditProfileModal(event) {
    if (event) { event.preventDefault(); event.stopPropagation(); }
    const avatarWrap = document.getElementById('avatarWrap');
    if (avatarWrap) { avatarWrap.classList.remove('open'); avatarWrap.classList.remove('active'); }
    window.location.href = "{{ url('profile') }}";
  }

  function openLogoutModal(event) {
    if (event) { event.preventDefault(); event.stopPropagation(); }
    const avatarWrap = document.getElementById('avatarWrap');
    if (avatarWrap) { avatarWrap.classList.remove('open'); avatarWrap.classList.remove('active'); }
    document.getElementById('logoutForm').submit();
  }

  document.addEventListener('click', function(event) {
    const avatarWrap = document.getElementById('avatarWrap');
    if (avatarWrap && !avatarWrap.contains(event.target)) {
      avatarWrap.classList.remove('open');
      avatarWrap.classList.remove('active');
    }
  });

  document.addEventListener('keydown', function(event) {
    const avatarWrap = document.getElementById('avatarWrap');
    if (event.key === 'Escape' && avatarWrap) {
      avatarWrap.classList.remove('open');
      avatarWrap.classList.remove('active');
    }
  });
</script>
</body>
</html>