@php use Illuminate\Support\Str; @endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PICEK - Beranda</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: system-ui, -apple-system, sans-serif; }
    body { background: #f9f9f9; color: #333; }
    .navbar { background: #337047; height: 70px; display: flex; align-items: center; justify-content: space-between; padding: 0 40px; color: white; position: sticky; top: 0; z-index: 1000; }
    .navbar-logo { display: flex; align-items: center; gap: 12px; font-weight: bold; font-size: 20px; }
    .navbar-logo .logo-placeholder { width: 40px; height: 40px; background: rgba(255,255,255,0.2); border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 10px; }
    .nav-links { display: flex; gap: 8px; }
    .nav-links a { cursor: pointer; padding: 8px 16px; border-radius: 6px; transition: 0.2s; font-size: 14px; color: white; text-decoration: none; }
    .nav-links a:hover { background: rgba(255,255,255,0.1); }
    .nav-links a.nav-active { background: white; color: #337047; font-weight: 600; }
    .nav-right { display: flex; gap: 12px; }
    .btn-daftar { padding: 8px 20px; border: 1px solid white; border-radius: 6px; color: white; background: none; cursor: pointer; }
    .btn-masuk { padding: 8px 20px; border: none; border-radius: 6px; color: #337047; background: white; cursor: pointer; font-weight: 600; }
    .hero { background: #337047; color: white; padding: 80px 40px; }
    .hero h1 { font-size: 36px; margin-bottom: 12px; line-height: 1.2; }
    .hero p { font-size: 16px; opacity: 0.9; margin-bottom: 24px; }
    .search-bar { display: flex; max-width: 500px; margin-bottom: 20px; }
    .search-bar input { flex: 1; padding: 12px 16px; border: none; border-radius: 8px 0 0 8px; outline: none; }
    .search-bar button { padding: 12px 24px; background: #F08B13; color: white; border: none; border-radius: 0 8px 8px 0; cursor: pointer; font-weight: 600; }
    .hero-tags { display: flex; gap: 10px; }
    .hero-tag { background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.3); border-radius: 20px; padding: 6px 16px; font-size: 13px; cursor: pointer; transition: 0.3s; color: white; text-decoration: none; display: inline-block; }
    .hero-tag:hover { background: rgba(255,255,255,0.25); }
    .hero-tag.tag-active { background: white; color: #337047; font-weight: 600; border-color: white; }
    .container { max-width: 1200px; margin: 0 auto; padding: 60px 40px; }
    .section-header { display: flex; align-items: flex-end; justify-content: space-between; margin-bottom: 8px; }
    .section-title { font-size: 28px; font-weight: 700; color: #28543C; }
    .section-subtitle { font-size: 16px; color: #666; margin-bottom: 24px; }
    .carousel-controls { display: flex; gap: 10px; }
    .carousel-btn { width: 40px; height: 40px; border-radius: 50%; border: 2px solid #337047; background: white; color: #337047; font-size: 18px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: 0.2s; flex-shrink: 0; line-height: 1; }
    .carousel-btn:hover { background: #337047; color: white; }
    .carousel-btn:disabled { opacity: 0.3; cursor: default; }
    .carousel-track-container { overflow: hidden; border-radius: 12px; }
    .carousel-track { display: flex; gap: 24px; transition: transform 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94); cursor: grab; user-select: none; }
    .carousel-track.dragging { cursor: grabbing; transition: none; }
    .card { background: white; border-radius: 12px; padding: 0; border: 1px solid #eee; box-shadow: 0 4px 12px rgba(0,0,0,0.05); transition: box-shadow 0.3s, transform 0.3s; cursor: pointer; min-width: 280px; max-width: 280px; flex-shrink: 0; overflow: hidden; }
    .card:hover { transform: translateY(-5px); box-shadow: 0 8px 24px rgba(0,0,0,0.1); }
    .card img { width: 100%; height: 180px; object-fit: cover; display: block; }
    .card-body { padding: 16px 20px 20px; }
    .card small { color: #777; font-size: 12px; }
    .card p { margin-top: 8px; font-size: 15px; font-weight: 500; color: #222; line-height: 1.4; }
    .card p.desc { font-weight: 400; font-size: 13px; color: #555; margin-top: 4px; }
    .carousel-dots { display: flex; gap: 8px; justify-content: center; margin-top: 24px; }
    .dot { width: 8px; height: 8px; border-radius: 50%; background: #ccc; cursor: pointer; transition: 0.3s; }
    .dot.active { background: #337047; width: 24px; border-radius: 4px; }
    .tentang-section { background: #416251; padding: 80px 40px; color: white; }
    .tentang-inner { max-width: 1100px; margin: 0 auto; display: flex; gap: 60px; align-items: center; flex-wrap: wrap; }
    .tentang-text { flex: 1; min-width: 300px; }
    .tentang-text h2 { font-size: 32px; margin-bottom: 20px; }
    .tentang-text p { font-size: 16px; line-height: 1.8; opacity: 0.9; }
    .tentang-img { width: 340px; height: 340px; background: rgba(255,255,255,0.1); border-radius: 20px; display: flex; align-items: center; justify-content: center; border: 1px dashed rgba(255,255,255,0.3); }
    .footer { background: #28543C; color: white; padding: 60px 40px 30px; margin-top: 0; }
    .footer-grid { max-width: 1100px; margin: 0 auto 40px; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 40px; }
    .footer-col h4 { margin-bottom: 20px; font-size: 18px; }
    .footer-col p { font-size: 14px; opacity: 0.8; line-height: 1.6; margin-bottom: 10px; }
    .footer-socials { display: flex; gap: 12px; margin-top: 20px; }
    .social-icon { width: 40px; height: 40px; background: rgba(255,255,255,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: 0.3s; }
    .social-icon:hover { background: #F08B13; }
    .footer-bottom { border-top: 1px solid rgba(255,255,255,0.1); padding-top: 25px; text-align: center; font-size: 14px; opacity: 0.6; }

    /* ========== FOTO PROFIL & DROPDOWN ========== */
    .nav-avatar-wrap {
      position: relative;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .nav-avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: #D9D9D9;
      border: 2px solid rgba(255,255,255,0.5);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 11px;
      color: #888;
      overflow: hidden;
      position: relative;
      cursor: pointer;
    }
    .nav-avatar img#navAvatar {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 50%;
    }
    .nav-avatar .nav-avatar-text {
      position: relative;
      z-index: 1;
    }
    .nav-chevron {
      color: white;
      display: flex;
      align-items: center;
    }
    .dropdown-menu {
      display: none;
      position: absolute;
      top: 52px;
      right: 0;
      background: white;
      border-radius: 8px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.15);
      min-width: 180px;
      overflow: hidden;
      z-index: 999;
    }
    .nav-avatar-wrap.open .dropdown-menu {
      display: block;
    }
    .dropdown-menu a,
    .dropdown-menu button {
      display: flex;
      align-items: center;
      gap: 10px;
      width: 100%;
      padding: 12px 18px;
      font-size: 14px;
      color: #333;
      text-decoration: none;
      transition: 0.15s;
      border: none;
      background: white;
      cursor: pointer;
      text-align: left;
    }
    .dropdown-menu a:hover,
    .dropdown-menu button:hover {
      background: #f0f8f3;
      color: #337047;
    }
    .dropdown-menu .danger {
      color: #e53935;
    }
    .dropdown-menu .danger:hover {
      background: #fff5f5;
      color: #e53935;
    }

    /* ========== EDIT PROFILE MODAL ========== */
    .modal-overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.5);
      z-index: 2000;
      align-items: center;
      justify-content: center;
    }
    .modal-overlay.open {
      display: flex;
    }
    .modal-box {
      background: white;
      border-radius: 12px;
      padding: 32px;
      width: 100%;
      max-width: 480px;
      box-shadow: 0 12px 40px rgba(0,0,0,0.2);
    }
    .modal-box h3 {
      font-size: 20px;
      font-weight: 700;
      color: #28543C;
      margin-bottom: 20px;
    }
    .modal-box .form-group {
      margin-bottom: 16px;
    }
    .modal-box label {
      display: block;
      font-size: 13px;
      font-weight: 600;
      color: #555;
      margin-bottom: 6px;
    }
    .modal-box input[type="text"],
    .modal-box input[type="email"],
    .modal-box input[type="file"] {
      width: 100%;
      padding: 10px 14px;
      border: 1px solid #ddd;
      border-radius: 8px;
      font-size: 14px;
      outline: none;
      transition: border-color 0.2s;
    }
    .modal-box input:focus {
      border-color: #337047;
    }
    .modal-actions {
      display: flex;
      gap: 12px;
      justify-content: flex-end;
      margin-top: 24px;
    }
    .btn-cancel {
      padding: 10px 20px;
      border: 1px solid #ddd;
      border-radius: 8px;
      background: white;
      color: #555;
      cursor: pointer;
      font-size: 14px;
    }
    .btn-save {
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      background: #337047;
      color: white;
      cursor: pointer;
      font-size: 14px;
      font-weight: 600;
    }
    .logo-img {
  height: 80px;        
  width: auto;        
  display: block;
}
    .btn-save:hover { background: #28543C; }
    .btn-cancel:hover { background: #f5f5f5; }
  </style>
</head>
<body>

<nav class="navbar">
  <div class="navbar-logo">
  <img src="{{ asset('images/logo-picek.png') }}" alt="Logo PICEK" class="logo-img">
</div>
  <div class="nav-links">
    <a href="{{ route('beranda') }}" class="nav-active">Beranda</a>
    <a href="{{ route('ulasan') }}">Ulasan</a>
    <a href="{{ route('buku') }}">Buku</a>
    <a href="#tentang">Tentang Kami</a>
    <a href="#kontak">Kontak</a>
  </div>
  <div class="nav-right">
    <div class="nav-avatar-wrap" id="avatarWrap">
      <div class="nav-avatar" onclick="toggleProfileDropdown(event)">
        @if(auth()->check() && auth()->user()->photo)
          <img id="navAvatar" src="{{ asset('storage/' . auth()->user()->photo) }}" alt="" style="display:block;">
          <span class="nav-avatar-text" style="display:none;">FOTO</span>
        @else
          <img id="navAvatar" src="" alt="" style="display:none;">
          <span class="nav-avatar-text">FOTO</span>
        @endif
      </div>
      <div class="nav-chevron" onclick="toggleProfileDropdown(event)" style="cursor:pointer;">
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
    <a href="{{ route('beranda') }}" class="hero-tag tag-active">Berita Terkini</a>
  </div>
</header>

<main class="container">
  <div class="section-header">
    <h2 class="section-title">Berita Terkini</h2>
    <div class="carousel-controls">
      <button class="carousel-btn" id="prevBtnBerita">&#8592;</button>
      <button class="carousel-btn" id="nextBtnBerita">&#8594;</button>
    </div>
  </div>
  <p class="section-subtitle">Update terbaru dunia literasi</p>
  <div class="carousel-wrapper">
    <div class="carousel-track-container">
      <div class="carousel-track" id="carouselTrackBerita">
      @forelse($beritas as $item)
  <div class="card" onclick="window.location='{{ route('berita.show', $item->id) }}'">
    @if($item->gambar)
      <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}">
    @else
      <div style="height:180px; background:#e0e0e0; display:flex; align-items:center; justify-content:center; color:#aaa; font-size:13px;">Tidak ada gambar</div>
    @endif
    <div class="card-body">
      <small>{{ \Carbon\Carbon::parse($item->tanggal_publikasi)->format('d M Y') }}</small>
      <p>{{ Str::limit($item->judul, 60) }}</p>
      <p class="desc">{{ Str::limit($item->deskripsi_singkat, 80) }}</p>
    </div>
  </div>
@empty
  <div class="card">
    <div class="card-body">
      <p>Belum ada berita.</p>
    </div>
  </div>
@endforelse
      </div>
    </div>
    <div class="carousel-dots" id="carouselDotsBerita"></div>
  </div>
</main>

<section class="tentang-section" id="tentang">
  <div class="tentang-inner">
    <div class="tentang-text">
      <h2>Tentang PICEK</h2>
      <p>PICEK (Perpustakaan Indonesia dan Cek Eksistensi Karya) adalah platform literasi yang membantu masyarakat menemukan, mengeksplorasi, dan mengakses berbagai buku dengan lebih mudah. Kami menghadirkan informasi buku, ulasan dari pembaca, serta layanan peminjaman dalam satu sistem yang terintegrasi.</p>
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
  <div class="footer-bottom">Hak Cipta Dilindungi Undang-undang &copy;2026</div>
</div>

{{-- ========== EDIT PROFILE MODAL ========== --}}
<div class="modal-overlay" id="editProfileModal">
  <div class="modal-box">
    <h3>Edit Profil</h3>
    <form method="POST" action="{{ url('profile/update') }}" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <div class="form-group">
        <label for="editName">Nama</label>
        <input type="text" id="editName" name="name" value="{{ auth()->user()->name ?? '' }}" placeholder="Nama lengkap">
      </div>
      <div class="form-group">
        <label for="editEmail">Email</label>
        <input type="email" id="editEmail" name="email" value="{{ auth()->user()->email ?? '' }}" placeholder="Email">
      </div>
      <div class="form-group">
        <label for="editPhoto">Foto Profil</label>
        <input type="file" id="editPhoto" name="photo" accept="image/*">
      </div>
      <div class="modal-actions">
        <button type="button" class="btn-cancel" onclick="closeEditProfileModal()">Batal</button>
        <button type="submit" class="btn-save">Simpan</button>
      </div>
    </form>
  </div>
</div>

<script>
  // ========== CAROUSEL BERITA ==========
  const track = document.getElementById('carouselTrackBerita');
  const dotsContainer = document.getElementById('carouselDotsBerita');
  const prevBtn = document.getElementById('prevBtnBerita');
  const nextBtn = document.getElementById('nextBtnBerita');
  const CARD_WIDTH = 280, GAP = 24, STEP = CARD_WIDTH + GAP;
  let currentIndex = 0, isDragging = false, startX = 0, startTranslate = 0, currentTranslate = 0;
  let totalCards = track ? track.querySelectorAll('.card').length : 0;

  function getVisibleCount() {
    return Math.max(1, Math.floor(track.parentElement.offsetWidth / STEP));
  }
  function maxIndex() { return Math.max(0, totalCards - getVisibleCount()); }

  function buildDots() {
    dotsContainer.innerHTML = '';
    const max = maxIndex();
    for (let i = 0; i <= max; i++) {
      const dot = document.createElement('div');
      dot.className = 'dot' + (i === currentIndex ? ' active' : '');
      dot.addEventListener('click', () => goTo(i));
      dotsContainer.appendChild(dot);
    }
  }
  function updateDots() {
    const dots = dotsContainer.querySelectorAll('.dot');
    dots.forEach((d, i) => d.classList.toggle('active', i === currentIndex));
  }
  function updateButtons() {
    if (prevBtn) prevBtn.disabled = currentIndex === 0;
    if (nextBtn) nextBtn.disabled = currentIndex >= maxIndex();
  }
  function goTo(index) {
    currentIndex = Math.max(0, Math.min(index, maxIndex()));
    currentTranslate = -(currentIndex * STEP);
    track.style.transform = `translateX(${currentTranslate}px)`;
    updateDots();
    updateButtons();
  }
  function slide(dir) { goTo(currentIndex + dir); }

  if (track && totalCards > 0) {
    track.addEventListener('mousedown', (e) => {
      isDragging = true;
      startX = e.clientX;
      startTranslate = currentTranslate;
      track.classList.add('dragging');
    });
    document.addEventListener('mousemove', (e) => {
      if (!isDragging) return;
      track.style.transform = `translateX(${startTranslate + (e.clientX - startX)}px)`;
    });
    document.addEventListener('mouseup', (e) => {
      if (!isDragging) return;
      isDragging = false;
      track.classList.remove('dragging');
      const diff = e.clientX - startX;
      if (Math.abs(diff) > 60) slide(diff < 0 ? 1 : -1);
      else goTo(currentIndex);
    });
    track.addEventListener('touchstart', (e) => {
      startX = e.touches[0].clientX;
      startTranslate = currentTranslate;
      track.classList.add('dragging');
    }, { passive: true });
    track.addEventListener('touchmove', (e) => {
      track.style.transform = `translateX(${startTranslate + (e.touches[0].clientX - startX)}px)`;
    }, { passive: true });
    track.addEventListener('touchend', (e) => {
      track.classList.remove('dragging');
      const diff = e.changedTouches[0].clientX - startX;
      if (Math.abs(diff) > 50) slide(diff < 0 ? 1 : -1);
      else goTo(currentIndex);
    });
    if (prevBtn) prevBtn.addEventListener('click', () => slide(-1));
    if (nextBtn) nextBtn.addEventListener('click', () => slide(1));

    buildDots();
    updateButtons();
    window.addEventListener('resize', () => {
      totalCards = track.querySelectorAll('.card').length;
      buildDots();
      goTo(Math.min(currentIndex, maxIndex()));
    });
  }

  // ========== AVATAR DROPDOWN ==========
  function toggleProfileDropdown(event) {
    event.stopPropagation();
    const avatarWrap = document.getElementById('avatarWrap');
    if (avatarWrap) avatarWrap.classList.toggle('open');
  }

  function openLogoutModal(event) {
    if (event) {
      event.preventDefault();
      event.stopPropagation();
    }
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
      closeEditProfileModal();
    }
  });

  // ========== EDIT PROFILE MODAL ==========
  function openEditProfileModal(event) {
    if (event) {
      event.preventDefault();
      event.stopPropagation();
    }
    const avatarWrap = document.getElementById('avatarWrap');
    if (avatarWrap) avatarWrap.classList.remove('open');
    const modal = document.getElementById('editProfileModal');
    if (modal) modal.classList.add('open');
  }

  function closeEditProfileModal() {
    const modal = document.getElementById('editProfileModal');
    if (modal) modal.classList.remove('open');
  }

  // Tutup modal kalau klik overlay
  document.getElementById('editProfileModal').addEventListener('click', function(e) {
    if (e.target === this) closeEditProfileModal();
  });
</script>
</body>
</html>