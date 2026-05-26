<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PICEK - Ulasan</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: system-ui, -apple-system, sans-serif; }

    html { scroll-behavior: smooth; scroll-padding-top: 80px; }
    body { background: #f9f9f9; color: #333; }

    .navbar { background: #337047; height: 70px; display: flex; align-items: center; justify-content: space-between; padding: 0 40px; color: white; position: sticky; top: 0; z-index: 1000; }
    .navbar-logo { display: flex; align-items: center; gap: 12px; font-weight: bold; font-size: 20px; }
    .navbar-logo .logo-placeholder { width: 40px; height: 40px; background: rgba(255,255,255,0.2); border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 10px; }
    .nav-links { display: flex; gap: 8px; }
    .nav-links a { cursor: pointer; padding: 8px 16px; border-radius: 6px; transition: 0.2s; font-size: 14px; color: white; text-decoration: none; }
    .nav-links a:hover { background: rgba(255,255,255,0.1); }
    .nav-links a.nav-active { background: white; color: #337047; font-weight: 600; }
    .nav-right { display: flex; gap: 12px; }

    .hero { background: #337047; color: white; padding: 80px 40px; }
    .hero h1 { font-size: 36px; margin-bottom: 12px; }
    .hero p { font-size: 16px; opacity: 0.9; margin-bottom: 24px; }
    .search-bar { display: flex; max-width: 500px; margin-bottom: 20px; }
    .search-bar input { flex: 1; padding: 12px 16px; border: none; border-radius: 8px 0 0 8px; outline: none; }
    .search-bar button { padding: 12px 24px; background: #F08B13; color: white; border: none; border-radius: 0 8px 8px 0; cursor: pointer; font-weight: 600; }
    .hero-tags { display: flex; gap: 10px; }
    .hero-tag { background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.3); border-radius: 20px; padding: 6px 16px; font-size: 13px; cursor: pointer; transition: 0.3s; color: white; text-decoration: none; display: inline-block; }
    .hero-tag:hover { background: rgba(255,255,255,0.25); }

    .container { max-width: 1200px; margin: 0 auto; padding: 60px 40px; }
    .section-title { font-size: 28px; font-weight: 700; color: #28543C; margin-bottom: 8px; }
    .section-subtitle { font-size: 16px; color: #666; margin-bottom: 40px; }

    /* ── CAROUSEL ── */
    .carousel-wrapper { position: relative; }

    .carousel-nav { display: flex; justify-content: flex-end; gap: 10px; margin-bottom: 20px; }

    .carousel-btn { width: 40px; height: 40px; border-radius: 50%; border: 2px solid #337047; background: white; color: #337047; font-size: 18px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: 0.2s; line-height: 1; }
    .carousel-btn:hover { background: #337047; color: white; }
    .carousel-btn:disabled { border-color: #ccc; color: #ccc; cursor: default; background: white; }

    .carousel-viewport { overflow: hidden; }

    .carousel-track { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; transition: opacity 0.35s ease, transform 0.35s ease; }

    .card { background: white; border-radius: 12px; padding: 24px; border: 1px solid #eee; box-shadow: 0 4px 12px rgba(0,0,0,0.05); transition: 0.3s; cursor: pointer; }
    .card:hover { transform: translateY(-5px); box-shadow: 0 8px 24px rgba(0,0,0,0.1); }
    .card-cover { width: 100%; height: 180px; background: #D9D9D9; border-radius: 8px; margin-bottom: 16px; display: flex; align-items: center; justify-content: center; color: #888; overflow: hidden; }
    .card-cover img { width: 100%; height: 100%; object-fit: cover; border-radius: 8px; }
    .card-title { font-size: 18px; font-weight: 600; margin-bottom: 6px; }
    .card-author { font-size: 14px; color: #555; margin-bottom: 10px; }
    .card-stars { color: gold; font-size: 16px; margin-bottom: 8px; }
    .card-desc { font-size: 13px; color: #777; line-height: 1.6; }

    .carousel-dots { display: flex; justify-content: center; gap: 8px; margin-top: 24px; }
    .dot { width: 8px; height: 8px; border-radius: 50%; background: #ccc; cursor: pointer; transition: 0.2s; }
    .dot.active { background: #337047; width: 24px; border-radius: 4px; }

    .tentang-section { background: #416251; padding: 80px 40px; color: white; }
    .tentang-inner { max-width: 1100px; margin: 0 auto; display: flex; gap: 60px; align-items: center; flex-wrap: wrap; }
    .tentang-text { flex: 1; min-width: 300px; }
    .tentang-text h2 { font-size: 32px; margin-bottom: 20px; }
    .tentang-text p { font-size: 16px; line-height: 1.8; opacity: 0.9; }
    .tentang-img { width: 340px; height: 340px; background: rgba(255,255,255,0.1); border-radius: 20px; display: flex; align-items: center; justify-content: center; border: 1px dashed rgba(255,255,255,0.3); }

    .footer { background: #28543C; color: white; padding: 60px 40px 30px; }
    .footer-grid { max-width: 1100px; margin: 0 auto 40px; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 40px; }
    .footer-col h4 { margin-bottom: 20px; font-size: 18px; }
    .footer-col p { font-size: 14px; opacity: 0.8; line-height: 1.6; margin-bottom: 10px; }
    .footer-socials { display: flex; gap: 12px; margin-top: 20px; }
    .social-icon { width: 40px; height: 40px; background: rgba(255,255,255,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: 0.3s; }
    .social-icon:hover { background: #F08B13; }
    .footer-bottom { border-top: 1px solid rgba(255,255,255,0.1); padding-top: 25px; text-align: center; font-size: 14px; opacity: 0.6; }

    .nav-avatar-wrap { position: relative; cursor: pointer; display: flex; align-items: center; gap: 8px; }
    .nav-avatar { width: 40px; height: 40px; border-radius: 50%; background: #D9D9D9; border: 2px solid rgba(255,255,255,0.5); display: flex; align-items: center; justify-content: center; font-size: 11px; color: #888; overflow: hidden; }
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

<nav class="navbar">
 <div class="navbar-logo">
  <img src="{{ asset('images/logo-picek.png') }}" alt="Logo PICEK" class="logo-img">
  </div>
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
</nav>

<form id="logoutForm" method="POST" action="{{ route('logout') }}" style="display:none;">
  @csrf
</form>

<header class="hero">
  <h1>Akses Buku Mudah dan Terjangkau:<br>Masa Depan Bangsa</h1>
  <p>Pusat Informasi Literasi Nasional dan kegiatan literasi</p>
  <div class="search-bar">
    <input type="text" placeholder="Cari informasi dan cek buku...">
    <button>Cari</button>
  </div>
  <div class="hero-tags">
    <a class="hero-tag" href="/beranda">Berita Terkini</a>
  </div>
</header>

<main class="container">
  <h2 class="section-title">Ulasan Pembaca</h2>
  <p class="section-subtitle">Temukan ulasan buku terbaik dari komunitas literasi kami</p>

  @php
    $chunks = $ulasan->chunk(6);
    $totalPages = $chunks->count();
  @endphp

  @if($ulasan->isEmpty())
    <p>Belum ada ulasan.</p>
  @else
    <div class="carousel-wrapper">

      <div class="carousel-nav">
        <button class="carousel-btn" id="btnPrev" onclick="changePage(-1)" disabled>&#8592;</button>
        <button class="carousel-btn" id="btnNext" onclick="changePage(1)" {{ $totalPages <= 1 ? 'disabled' : '' }}>&#8594;</button>
      </div>

      <div class="carousel-viewport">
        <div class="carousel-track" id="carouselTrack"></div>
      </div>

      <div class="carousel-dots" id="carouselDots">
        @for($i = 0; $i < $totalPages; $i++)
          <div class="dot {{ $i === 0 ? 'active' : '' }}" onclick="goToPage({{ $i }})"></div>
        @endfor
      </div>

    </div>

    <script>
      const ulasanData = @json($ulasanJson);
    </script>
  @endif
</main>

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
  // ── CAROUSEL LOGIC ──
  const PER_PAGE = 3;
  let currentPage = 0;
  let isAnimating = false;
  const totalPages = Math.ceil(ulasanData.length / PER_PAGE);

  function renderPage(page) {
    const track = document.getElementById('carouselTrack');
    const start = page * PER_PAGE;
    const items = ulasanData.slice(start, start + PER_PAGE);

    track.innerHTML = items.map(u => `
      <div class="card" onclick="window.location.href='${u.url}'">
        <div class="card-cover">
          ${u.cover
            ? `<img src="${u.cover}" alt="Cover ${u.judul}">`
            : `<span style="color:#aaa;font-size:13px;">Tidak ada cover</span>`
          }
        </div>
        <p class="card-title">${u.judul}</p>
        <p class="card-author">oleh ${u.penulis}</p>
        <div class="card-stars">${'★'.repeat(u.rating)}${'☆'.repeat(5 - u.rating)}</div>
        <p class="card-desc">${u.komentar}</p>
      </div>
    `).join('');
  }

  function updateButtons() {
    document.getElementById('btnPrev').disabled = currentPage === 0;
    document.getElementById('btnNext').disabled = currentPage >= totalPages - 1;
  }

  function updateDots() {
    document.querySelectorAll('.dot').forEach((dot, i) => {
      dot.classList.toggle('active', i === currentPage);
    });
  }

  function changePage(dir) {
    if (isAnimating) return;
    const next = currentPage + dir;
    if (next < 0 || next >= totalPages) return;
    animateTo(next, dir);
  }

  function goToPage(page) {
    if (isAnimating || page === currentPage) return;
    animateTo(page, page > currentPage ? 1 : -1);
  }

  function animateTo(next, dir) {
    isAnimating = true;
    const track = document.getElementById('carouselTrack');

    track.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
    track.style.opacity = '0';
    track.style.transform = dir > 0 ? 'translateX(-40px)' : 'translateX(40px)';

    setTimeout(() => {
      currentPage = next;
      renderPage(currentPage);
      updateButtons();
      updateDots();

      track.style.transition = 'none';
      track.style.opacity = '0';
      track.style.transform = dir > 0 ? 'translateX(40px)' : 'translateX(-40px)';

      track.offsetHeight;

      track.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
      track.style.opacity = '1';
      track.style.transform = 'translateX(0)';

      setTimeout(() => { isAnimating = false; }, 320);
    }, 310);
  }

  // Init
  renderPage(0);
  updateButtons();

  // ── DROPDOWN LOGIC ──
  function toggleProfileDropdown(event) {
    event.stopPropagation();
    const avatarWrap = document.getElementById('avatarWrap');
    if (avatarWrap) avatarWrap.classList.toggle('open');
  }

  function openEditProfileModal(event) {
    if (event) { event.preventDefault(); event.stopPropagation(); }
    const avatarWrap = document.getElementById('avatarWrap');
    if (avatarWrap) avatarWrap.classList.remove('open');
    const modal = document.getElementById('editProfileModal');
    if (modal) {
      modal.classList.add('open');
    } else {
      window.location.href = "{{ url('profile') }}";
    }
  }

  function openLogoutModal(event) {
    if (event) { event.preventDefault(); event.stopPropagation(); }
    const avatarWrap = document.getElementById('avatarWrap');
    if (avatarWrap) avatarWrap.classList.remove('open');
    document.getElementById('logoutForm').submit();
  }

  document.addEventListener('click', function(event) {
    const avatarWrap = document.getElementById('avatarWrap');
    if (avatarWrap && !avatarWrap.contains(event.target)) {
      avatarWrap.classList.remove('open');
    }
  });

  document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
      const avatarWrap = document.getElementById('avatarWrap');
      if (avatarWrap) avatarWrap.classList.remove('open');
    }
  });
</script>
</body>
</html>