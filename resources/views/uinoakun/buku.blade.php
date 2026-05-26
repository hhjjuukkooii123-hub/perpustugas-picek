<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PICEK - Buku</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    /* =========================================== */
    /* CSS LENGKAP (sama seperti sebelumnya, ditambah btn-detail) */
    /* =========================================== */
    :root {
      --green-primary: #337047;
      --green-dark: #256239;
      --green-footer: #28543c;
      --green-soft: rgba(255, 255, 255, 0.15);
      --green-hero: #337047;
      --white: #ffffff;
      --text-dark: #111111;
      --text-muted: #666666;
      --text-light: rgba(255, 255, 255, 0.78);
      --border: #e2e8e4;
      --card-shadow: 0 10px 28px rgba(18, 43, 26, 0.1);
    }

    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: "Plus Jakarta Sans", system-ui, sans-serif;
      background: linear-gradient(180deg, #ffffff 0%, #f8faf7 100%);
      color: var(--text-dark);
    }

    a, button { font-family: inherit; }

    .page-shell { min-height: 100vh; display: flex; flex-direction: column; }

    /* Navbar */
    .navbar {
      background: #337047;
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
      display: flex;
      align-items: center;
      gap: 12px;
      font-weight: bold;
      font-size: 20px;
    }

    .navbar-logo .logo-placeholder {
      width: 40px;
      height: 40px;
      background: rgba(255,255,255,0.2);
      border-radius: 6px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 10px;
    }


    .nav-links {
      display: flex;
      gap: 8px;
    }

    .nav-links a {
      cursor: pointer;
      padding: 8px 16px;
      border-radius: 6px;
      transition: 0.2s;
      font-size: 14px;
      color: white;
      text-decoration: none;
    }

    .nav-links a:hover {
      background: rgba(255,255,255,0.1);
    }

    .nav-links a.active {
      background: white;
      color: #337047;
      font-weight: 600;
    }

    .nav-right {
      display: flex;
      gap: 12px;
    }

    .btn-daftar {
      padding: 8px 20px;
      border: 1px solid white;
      border-radius: 6px;
      color: white;
      background: none;
      cursor: pointer;
    }

    .btn-masuk {
      padding: 8px 20px;
      border: none;
      border-radius: 6px;
      color: #337047;
      background: white;
      cursor: pointer;
      font-weight: 600;
    }

    /* Hero */
    .hero {
      background: linear-gradient(180deg, var(--green-hero) 0%, #3c7b52 100%);
      padding: 36px 24px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .kategori-wrap { display: flex; gap: 10px; flex-wrap: wrap; justify-content: center; max-width: 920px; }
    .kategori-wrap button {
      padding: 10px 24px;
      border: none;
      background: rgba(255,255,255,0.18);
      color: var(--white);
      font-size: 13px;
      font-weight: 600;
      min-height: 42px;
      cursor: pointer;
      border-radius: 30px;
      transition: 0.2s;
    }
    .kategori-wrap button:hover { background: rgba(255,255,255,0.3); }
    .kategori-wrap button.active { background: var(--white); color: var(--green-primary); }

    /* Books section */
    .section-books {
      width: min(1200px, 100%);
      margin: 0 auto;
      padding: 64px 60px 88px;
      flex: 1;
    }

    .section-head { text-align: center; margin-bottom: 34px; }
    .section-label {
      font-size: 13px;
      font-weight: 700;
      color: var(--green-primary);
      letter-spacing: 0.08em;
      text-transform: uppercase;
      margin-bottom: 8px;
    }
    .section-title { font-size: 26px; font-weight: 800; color: var(--text-dark); }

    .book-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 280px));
      justify-content: center;
      gap: 28px;
      width: 100%;
    }

    .book-card {
      background: var(--white);
      border: 1px solid var(--border);
      border-radius: 14px;
      box-shadow: var(--card-shadow);
      padding: 22px 18px 20px;
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      min-height: 100%;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .book-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 14px 34px rgba(51,112,71,0.16);
    }

    .book-cover {
      width: 150px;
      height: 220px;
      border-radius: 8px;
      box-shadow: 2px 4px 14px rgba(0,0,0,0.16);
      background: #d9d9d9;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 11px;
      color: #8e8e8e;
      overflow: hidden;
      flex-shrink: 0;
    }
    .book-cover img { width: 100%; height: 100%; object-fit: cover; display: block; }

    .book-meta {
      margin-top: 16px;
      width: 100%;
      display: flex;
      flex-direction: column;
      align-items: center;
      flex: 1;
    }

    .book-author {
      min-height: 30px;
      font-size: 10px;
      color: var(--text-muted);
      font-weight: 500;
      margin-bottom: 8px;
      line-height: 1.5;
      word-break: break-word;
      width: 100%;
    }

    .book-title {
      min-height: 58px;
      font-size: 14px;
      font-weight: 700;
      color: var(--text-dark);
      line-height: 1.45;
      margin-bottom: 18px;
      width: 100%;
    }

    /* Tombol Detail (baru) */
    .btn-detail {
      width: 100%;
      padding: 8px 0;
      margin-bottom: 10px;
      background: white;
      color: var(--green-primary);
      border: 1px solid var(--green-primary);
      font-size: 13px;
      font-weight: 600;
      text-decoration: none;
      display: block;
      text-align: center;
      border-radius: 8px;
      cursor: pointer;
      transition: 0.2s;
    }
    .btn-detail:hover {
      background: var(--green-primary);
      color: white;
    }

    .btn-pinjam {
      width: 100%;
      padding: 10px 0;
      margin-top: auto;
      background: var(--green-primary);
      color: var(--white);
      border: none;
      font-size: 13px;
      font-weight: 700;
      text-decoration: none;
      display: block;
      text-align: center;
      border-radius: 8px;
      cursor: pointer;
    }
    .btn-pinjam:hover { background: var(--green-dark); }

    /* Tentang & Footer */
    .tentang-section { background: #416251; padding: 80px 40px; color: white; }
    .tentang-inner {
      max-width: 1100px;
      margin: 0 auto;
      display: flex;
      gap: 60px;
      align-items: center;
      flex-wrap: wrap;
    }
    .tentang-text { flex: 1; min-width: 300px; }
    .tentang-text h2 { font-size: 32px; margin-bottom: 20px; }
    .tentang-text p { font-size: 16px; line-height: 1.8; opacity: 0.9; }
    .tentang-img {
      width: 340px; height: 340px;
      background: rgba(255,255,255,0.1);
      border-radius: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      border: 1px dashed rgba(255,255,255,0.3);
    }

    .footer { background: var(--green-footer); color: var(--white); padding: 48px 40px 24px; }
    .footer-inner { max-width: 1100px; margin: 0 auto; }
    .footer-main { margin-bottom: 32px; }
    .footer-col h4 { font-size: 15px; font-weight: 700; margin-bottom: 14px; color: var(--white); }
    .footer-contact { display: block; max-width: 100%; }
    .footer-contact p, .footer-contact a {
      font-size: 13px;
      color: var(--text-light);
      line-height: 1.6;
      text-decoration: none;
      display: block;
      margin-bottom: 8px;
    }
    .footer-contact a:hover { color: var(--white); }
    .footer-socials { display: flex; gap: 12px; margin-top: 20px; flex-wrap: wrap; }
    .social-icon {
      width: 38px; height: 38px;
      background: var(--green-soft);
      border-radius: 8px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 11px;
      font-weight: 600;
      color: var(--white);
      text-decoration: none;
      transition: background 0.18s ease;
    }
    .social-icon:hover { background: rgba(255,255,255,0.25); }
    .footer-bottom {
      border-top: 1px solid rgba(255,255,255,0.15);
      padding-top: 20px;
      font-size: 13px;
      color: rgba(255,255,255,0.6);
      text-align: center;
    }

    /* Responsive */
    @media (max-width: 1100px) {
      .navbar { padding: 18px 28px; height: auto; flex-wrap: wrap; justify-content: center; }
      .section-books { padding-inline: 28px; }
      .book-grid { grid-template-columns: repeat(2, minmax(0, 280px)); }
      .footer { padding: 48px 28px 24px; }
    }

    @media (max-width: 720px) {
      .hero { padding: 28px 16px; }
      .section-books { padding: 48px 16px 72px; }
      .section-title { font-size: 22px; }
      .book-grid { grid-template-columns: minmax(0, 320px); }
      .book-card { padding: 20px 16px 18px; }
      .footer { padding: 40px 16px 22px; }
    }

    /* Avatar dropdown */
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
    }
    .nav-chevron svg { stroke: white; }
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
    .nav-avatar-wrap.open .dropdown-menu { display: block; }
    .dropdown-menu a, .dropdown-menu button {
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
    .dropdown-menu a:hover, .dropdown-menu button:hover {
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
        .logo-img {
  height: 80px;        
  width: auto;        
  display: block;
}
  </style>
</head>
<body>
<div class="page-shell">

  <!-- ========== NAVBAR ========== -->
  <header class="navbar">
    <div class="navbar-logo">
  <img src="{{ asset('images/logo-picek.png') }}" alt="Logo PICEK" class="logo-img">
  </div>
    <nav class="nav-links">
      <a href="{{ url('beranda') }}">Beranda</a>
      <a href="{{ url('ulasan') }}">Ulasan</a>
      <a href="#" class="active">Buku</a>
      <a href="#tentang">Tentang Kami</a>
      <a href="#kontak">Kontak</a>
    </nav>
    <div class="nav-right">
      <div class="nav-avatar-wrap" id="avatarWrap">
        <div class="nav-avatar" onclick="toggleProfileDropdown(event)">
          @auth
            @if(auth()->user()->photo)
              <img src="{{ asset('storage/'.auth()->user()->photo) }}" style="width:100%;height:100%;object-fit:cover;">
            @else
              <span class="nav-avatar-text">FOTO</span>
            @endif
          @else
            <span class="nav-avatar-text">FOTO</span>
          @endauth
        </div>
        <div class="nav-chevron" onclick="toggleProfileDropdown(event)">
          <svg width="12" height="12" viewBox="0 0 12 12"><path d="M2 4L6 8L10 4" stroke="white" stroke-width="1.8"/></svg>
        </div>
        <div class="dropdown-menu" id="profileDropdown">
          <a href="{{ route('profile') }}">Profil Saya</a>
          <button onclick="openEditProfileModal()">Edit Profil</button>
          <a href="{{ route('profilenotif') }}">Notifikasi</a>
          <button class="danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Keluar</button>
          <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
        </div>
      </div>
    </div>
  </header>

  <!-- ========== HERO / KATEGORI ========== -->
  <section class="hero">
    <div class="kategori-wrap" id="kategori-wrap">
      @if(isset($kategoris) && count($kategoris) > 0)
        @foreach($kategoris as $kat)
          <button type="button" data-kategori="{{ $kat->nama }}">{{ $kat->nama }}</button>
        @endforeach
      @else
        <p style="color:white;">Belum ada kategori</p>
      @endif
    </div>
  </section>

  <!-- ========== DAFTAR BUKU ========== -->
  <main class="section-books">
    <div class="section-head">
      <p class="section-label">Koleksi Buku</p>
      <p class="section-title" id="judul-kategori">Memuat...</p>
    </div>
    <div class="book-grid" id="book-grid">
      <div style="text-align:center; width:100%;">Pilih kategori untuk melihat buku</div>
    </div>
  </main>

  <!-- MODAL KONFIRMASI PINJAM -->
  <div id="modal-pinjam" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.45); z-index:9999; align-items:center; justify-content:center;">
    <div style="background:white; border-radius:14px; padding:32px 28px; max-width:380px; width:90%; text-align:center; box-shadow:0 20px 60px rgba(0,0,0,0.2);">
      <h3 style="font-size:18px; font-weight:800; color:#111; margin-bottom:8px;">Pinjam Buku?</h3>
      <p style="font-size:14px; color:#666; margin-bottom:6px;" id="modal-judul-buku">—</p>
      <p style="font-size:13px; color:#888; margin-bottom:24px;">Kamu akan diarahkan ke formulir peminjaman.</p>
      <div style="display:flex; gap:10px;">
        <button onclick="tutupModal()" style="flex:1; padding:10px; border:1px solid #ddd; border-radius:8px; background:white; cursor:pointer;">Batal</button>
        <a id="modal-link-pinjam" href="#" style="flex:1; padding:10px; background:#337047; color:white; border-radius:8px; text-decoration:none; text-align:center;">Ya, Pinjam</a>
      </div>
    </div>
  </div>

  <!-- ========== TENTANG KAMI ========== -->
  <section class="tentang-section" id="tentang">
    <div class="tentang-inner">
      <div class="tentang-text">
        <h2>Tentang PICEK</h2>
        <p>PICEK (Perpustakaan Indonesia dan Cek Eksistensi Karya) adalah platform literasi yang membantu masyarakat menemukan, mengeksplorasi, dan mengakses berbagai buku dengan lebih mudah. Kami menghadirkan informasi buku, ulasan dari pembaca, serta layanan peminjaman dalam satu sistem yang terintegrasi.</p>
      </div>
   
    </div>
  </section>

  <!-- ========== FOOTER ========== -->
  <div class="footer" id="kontak">
    <div class="footer-inner">
      <div class="footer-main">
        <div class="footer-col">
          <h4>Kontak Kami</h4>
          <div class="footer-contact">
            <p>6238392738264817391</p>
            <a href="mailto:ndajhuwahuewan@gmail.com">ndajhuwahuewan@gmail.com</a>
            <p>Kantor pusat PICEK berlokasi di Gedung Literasi Nusantara, Lantai 5, Unit 502, Jl. Jenderal Sudirman Kav. 21-22, Kelurahan Karet, Kecamatan Setiabudi, Jakarta Selatan, DKI Jakarta, 12920</p>
          </div>
          <div class="footer-socials">
            <a class="social-icon" href="#">IG</a>
            <a class="social-icon" href="#">YT</a>
            <a class="social-icon" href="#">TW</a>
            <a class="social-icon" href="#">FB</a>
          </div>
        </div>
      </div>
      <div class="footer-bottom">Hak Cipta Dilindungi Undang-undang ©2026</div>
    </div>
  </div>

</div>

<script>
  // ========== AMBIL DATA BUKU VIA AJAX ==========
  const kategoriButtons = document.querySelectorAll('#kategori-wrap button');
  const judulKategori = document.getElementById('judul-kategori');
  const bookGrid = document.getElementById('book-grid');

  function loadBooks(kategoriNama) {
    judulKategori.textContent = kategoriNama;
    bookGrid.innerHTML = '<div style="text-align:center; width:100%;">Memuat buku...</div>';

    fetch(`/buku/api/kategori/${encodeURIComponent(kategoriNama)}`, {
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => {
      if (!res.ok) throw new Error('Gagal memuat');
      return res.json();
    })
    .then(data => {
      if (!data.buku.length) {
        bookGrid.innerHTML = '<p style="text-align:center; width:100%;">Belum ada buku di kategori ini.</p>';
        return;
      }
      // Tambahkan tombol Detail di atas Pinjam
      bookGrid.innerHTML = data.buku.map(b => `
        <article class="book-card">
          <div class="book-cover">
            ${b.cover ? `<img src="${b.cover}" alt="Cover" onerror="this.parentElement.innerHTML='Cover Buku'">` : 'Cover Buku'}
          </div>
          <div class="book-meta">
            <p class="book-author">${escapeHtml(b.penulis)}</p>
            <p class="book-title">${escapeHtml(b.judul)}</p>
<button class="btn-detail" onclick="window.location.href='{{ url('/buku/detail') }}/${b.id}'">Detail</button>
            <button class="btn-pinjam" data-id="${b.id}" data-judul="${escapeHtml(b.judul).replace(/"/g, '&quot;')}" onclick="bukaPinjam(this)">Pinjam Buku</button>
          </div>
        </article>
      `).join('');
    })
    .catch(err => {
      console.error(err);
      bookGrid.innerHTML = '<p style="color:red; text-align:center;">Gagal memuat buku. Silakan coba lagi.</p>';
    });
  }

  function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/[&<>]/g, function(m) {
      if (m === '&') return '&amp;';
      if (m === '<') return '&lt;';
      if (m === '>') return '&gt;';
      return m;
    });
  }

  function bukaPinjam(el) {
    const id = el.dataset.id;
    const judul = el.dataset.judul;
    document.getElementById('modal-judul-buku').textContent = judul;
    document.getElementById('modal-link-pinjam').href = '/peminjaman/create/' + id;
    document.getElementById('modal-pinjam').style.display = 'flex';
  }

  function tutupModal() {
    document.getElementById('modal-pinjam').style.display = 'none';
  }

  document.getElementById('modal-pinjam').addEventListener('click', function(e) {
    if (e.target === this) tutupModal();
  });

  // Event listener kategori
  kategoriButtons.forEach(btn => {
    btn.addEventListener('click', function() {
      kategoriButtons.forEach(b => b.classList.remove('active'));
      this.classList.add('active');
      loadBooks(this.dataset.kategori);
    });
  });

  // Load kategori pertama jika ada
  if (kategoriButtons.length) {
    kategoriButtons[0].classList.add('active');
    loadBooks(kategoriButtons[0].dataset.kategori);
  } else {
    judulKategori.textContent = 'Tidak ada kategori';
    bookGrid.innerHTML = '<p>Belum ada kategori buku.</p>';
  }

  // Dropdown profile
  function toggleProfileDropdown(event) {
    event.stopPropagation();
    const avatarWrap = document.getElementById('avatarWrap');
    if (avatarWrap) avatarWrap.classList.toggle('open');
  }

  function openEditProfileModal() {
    window.location.href = "{{ route('profile') }}";
  }

  document.addEventListener('click', function(event) {
    const avatarWrap = document.getElementById('avatarWrap');
    if (avatarWrap && !avatarWrap.contains(event.target)) {
      avatarWrap.classList.remove('open');
    }
  });
</script>

<!-- MODAL BLOKIR -->
<div id="modal-blokir" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.45); z-index:9999; align-items:center; justify-content:center;">
  <div style="background:white; border-radius:14px; padding:36px 32px; max-width:400px; width:90%; text-align:center;">
    <h3 style="font-size:18px; font-weight:800; margin-bottom:10px;">Tidak Dapat Meminjam</h3>
    <p style="font-size:14px; color:#666; margin-bottom:24px;" id="modal-blokir-pesan"></p>
    <button onclick="document.getElementById('modal-blokir').style.display='none'" style="padding:10px 32px; background:#337047; color:white; border:none; border-radius:8px; cursor:pointer;">Mengerti</button>
  </div>
</div>

@if(session('error'))
<script>
  window.addEventListener('DOMContentLoaded', function() {
    document.getElementById('modal-blokir-pesan').textContent = @json(session('error'));
    document.getElementById('modal-blokir').style.display = 'flex';
  });
</script>
@endif

</body>
</html>