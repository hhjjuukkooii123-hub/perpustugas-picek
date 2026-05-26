<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Buku Yang Dipinjam - PICEK</title>

  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: system-ui; }

    body {
      background: #f4f6f4;
      min-height: 100vh;
      color: #17231b;
      display: flex;
      flex-direction: column;
    }

    .navbar {
      height: 70px;
      background: #337047;
      color: white;
      position: sticky;
      top: 0;
      z-index: 1000;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 40px;
    }

    .navbar-logo {
      display: flex;
      align-items: center;
      gap: 12px;
      color: white;
      text-decoration: none;
      font-size: 20px;
      font-weight: 800;
    }

    /* ---------- PERBAIKAN LOGO ---------- */
    .logo-img {
      height: 44px;       /* proporsional dengan navbar */
      width: auto;
      display: block;
    }

    .nav-links {
      display: flex;
      gap: 8px;
    }

    .nav-links a {
      color: white;
      text-decoration: none;
      font-size: 14px;
      padding: 8px 16px;
      border-radius: 7px;
      transition: .18s;
    }

    .nav-links a:hover { background: rgba(255,255,255,.12); }
    .nav-links a.nav-active { background: white; color: #337047; font-weight: 700; }

    .nav-avatar-wrap {
      position: relative;
      display: flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
    }

    .nav-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #d9d9d9;
        border: 2px solid rgba(255,255,255,.55);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #777;
        font-size: 11px;
        overflow: hidden;
        position: relative;
    }

    /* Avatar image – perbaikan agar foto tertampil sempurna */
    .nav-avatar img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
    }

    .nav-avatar span {
        position: relative;
        z-index: 1;
    }

    .nav-chevron {
      display: flex;
      align-items: center;
    }

    .dropdown-menu {
      display: none;
      position: absolute;
      top: 54px;
      right: 0;
      min-width: 188px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 12px 34px rgba(0,0,0,.16);
      overflow: hidden;
      z-index: 1001;
    }

    .nav-avatar-wrap.open .dropdown-menu {
      display: block;
    }

    .dropdown-menu a,
    .dropdown-menu button {
      width: 100%;
      display: block;
      border: 0;
      background: white;
      color: #26332b;
      text-align: left;
      padding: 12px 18px;
      font-size: 14px;
      text-decoration: none;
      cursor: pointer;
      transition: .15s;
    }

    .dropdown-menu a:hover,
    .dropdown-menu button:hover {
      background: #f0f8f3;
      color: #337047;
    }

    .dropdown-menu .danger { color: #e53935; }
    .dropdown-menu .danger:hover { background: #fff5f5; color: #e53935; }

    .page {
      flex: 1;
      width: 100%;
      max-width: 1120px;
      margin: 34px auto 70px;
      padding: 0 28px;
      min-height: calc(100vh - 164px);
    }

    .hero {
      margin-bottom: 24px;
    }

    .eyebrow {
      color: #337047;
      font-size: 12px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: .9px;
      margin-bottom: 6px;
    }

    .hero h1 {
      font-size: 30px;
      line-height: 1.15;
      color: #101811;
      margin-bottom: 8px;
    }

    .hero p {
      color: #66746b;
      font-size: 14px;
      line-height: 1.55;
      max-width: 620px;
    }

    .toolbar {
      display: grid;
      grid-template-columns: 1fr auto;
      gap: 14px;
      align-items: center;
      background: white;
      border: 1px solid #e3ebe5;
      border-radius: 12px;
      padding: 14px;
      box-shadow: 0 2px 14px rgba(25,55,34,.05);
      margin-bottom: 24px;
    }

    .search-box input {
      width: 100%;
      border: 1px solid #d7e0da;
      border-radius: 9px;
      padding: 11px 13px;
      font-size: 14px;
      outline: none;
    }

    .search-box input:focus {
      border-color: #337047;
      box-shadow: 0 0 0 3px rgba(51,112,71,.11);
    }

    .filters {
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
      justify-content: flex-end;
    }

    .filter-btn {
      border: 1px solid #d7e0da;
      background: #f9fbfa;
      color: #536158;
      padding: 10px 13px;
      border-radius: 9px;
      font-size: 13px;
      font-weight: 750;
      cursor: pointer;
      transition: .15s;
    }

    .filter-btn:hover,
    .filter-btn.active {
      background: #337047;
      border-color: #337047;
      color: white;
    }

    .section {
      margin-bottom: 28px;
    }

    .section-head {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 12px;
    }

    .section-head h2 {
      font-size: 17px;
      color: #17231b;
    }

    .section-head span {
      color: #7b8980;
      font-size: 13px;
    }

    .book-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 16px;
      min-height: 420px;
      align-content: start;
    }

    .book-card {
      background: white;
      border: 1px solid #e1e9e4;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 3px 14px rgba(24,56,34,.06);
      display: grid;
      grid-template-columns: 112px 1fr;
      min-height: 188px;
      transition: .18s;
    }

    .book-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 24px rgba(24,56,34,.11);
      border-color: #c8ded0;
    }

    .cover-wrap {
      background: #2f6c43;
      padding: 18px 14px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .book-cover {
      width: 78px;
      height: 116px;
      border-radius: 4px;
      box-shadow: 0 8px 16px rgba(0,0,0,.24);
      overflow: hidden;
      background: #e9eeeb;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .book-cover-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .book-info {
      padding: 16px 16px 14px;
      display: flex;
      flex-direction: column;
      min-width: 0;
    }

    .badge {
      width: fit-content;
      border-radius: 999px;
      padding: 4px 9px;
      font-size: 10px;
      font-weight: 850;
      text-transform: uppercase;
      letter-spacing: .35px;
      margin-bottom: 9px;
    }

    .badge.borrowed {
      background: #e7f4ec;
      color: #237a42;
    }

    .badge.waiting {
      background: #fff4df;
      color: #a86300;
    }

    .book-info h3 {
      font-size: 14px;
      line-height: 1.35;
      color: #111;
      margin-bottom: 5px;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    .author {
      font-size: 12px;
      color: #68766d;
      margin-bottom: 13px;
    }

    .meta {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
      margin-top: auto;
      margin-bottom: 13px;
    }

    .meta label {
      display: block;
      color: #89958d;
      font-size: 10px;
      font-weight: 800;
      margin-bottom: 3px;
    }

    .meta span {
      color: #26332b;
      font-size: 12px;
      font-weight: 750;
    }

    .actions {
      display: flex;
      gap: 8px;
    }

    .actions button {
      flex: 1;
      border: 0;
      border-radius: 8px;
      padding: 9px 10px;
      font-size: 12px;
      font-weight: 800;
      cursor: pointer;
      text-align: center;
    }

    .btn-primary {
      background: #337047;
      color: white;
    }

    .btn-primary:hover { background: #285a3a; }

    .btn-soft {
      background: #eef4f0;
      color: #337047;
    }

    .btn-soft:hover { background: #e1ece6; }

    .empty-state {
      display: none;
      background: white;
      border: 1px dashed #cbd9d0;
      border-radius: 12px;
      padding: 38px;
      text-align: center;
      color: #728077;
      font-size: 14px;
    }

    .empty-state.show { display: block; }

    .modal {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,.45);
      z-index: 9999;
      align-items: center;
      justify-content: center;
      padding: 24px;
    }

    .modal.show { display: flex; }

    .modal-box,
    .logout-box {
      background: white;
      border-radius: 14px;
      box-shadow: 0 16px 48px rgba(0,0,0,.22);
    }

    .modal-box {
      width: 680px;
      max-width: 100%;
      max-height: 92vh;
      overflow-y: auto;
      padding: 26px;
    }

    .modal-head {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 22px;
    }

    .modal-head h3 {
      font-size: 20px;
      color: #111;
    }

    .modal-close {
      width: 34px;
      height: 34px;
      border: 0;
      border-radius: 50%;
      background: #f1f3f2;
      cursor: pointer;
      font-size: 20px;
    }

    .edit-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
    }

    .form-field {
      display: flex;
      flex-direction: column;
      gap: 7px;
    }

    .form-field.full { grid-column: 1 / -1; }

    .form-field label {
      font-size: 13px;
      font-weight: 800;
      color: #26332b;
    }

    .form-field small {
      font-size: 12px;
      color: #6d766f;
      line-height: 1.45;
    }

    .form-field input {
      border: 1px solid #d5ddd8;
      border-radius: 8px;
      padding: 11px 12px;
      font-size: 14px;
      outline: none;
    }

    .form-field input:focus {
      border-color: #337047;
      box-shadow: 0 0 0 3px rgba(51,112,71,.12);
    }

    .map-actions {
      display: flex;
      gap: 10px;
      margin-top: 8px;
    }

    .map-actions button,
    .map-actions a {
      border: 0;
      border-radius: 8px;
      padding: 10px 14px;
      font-size: 13px;
      font-weight: 800;
      cursor: pointer;
      text-decoration: none;
    }

    .btn-map-preview { background: #337047; color: white; }
    .btn-map-open { background: #eef4f0; color: #337047; }

    .map-frame {
      width: 100%;
      height: 230px;
      border: 1px solid #d5ddd8;
      border-radius: 10px;
      margin-top: 12px;
      background: #eef2ef;
    }

    .modal-actions {
      display: flex;
      justify-content: flex-end;
      gap: 12px;
      margin-top: 24px;
      border-top: 1px solid #edf0ee;
      padding-top: 18px;
    }

    .modal-actions button {
      padding: 10px 16px;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 800;
      cursor: pointer;
    }

    .btn-cancel {
      background: #f2f4f3;
      border: 1px solid #e0e0e0;
      color: #333;
    }

    .btn-save {
      background: #337047;
      border: 1px solid #337047;
      color: white;
    }

    .form-message {
      display: none;
      margin-top: 14px;
      padding: 11px 12px;
      border-radius: 8px;
      background: #e9f7ee;
      color: #237a42;
      font-size: 13px;
      font-weight: 800;
    }

    .form-message.show { display: block; }

    .logout-box {
      width: 360px;
      max-width: 100%;
      padding: 28px;
      text-align: center;
    }

    .logout-box h3 {
      font-size: 20px;
      margin-bottom: 8px;
    }

    .logout-box p {
      font-size: 14px;
      color: #666;
      line-height: 1.5;
      margin-bottom: 22px;
    }

    .logout-actions {
      display: flex;
      gap: 12px;
    }

    .logout-actions button,
    .logout-actions a {
      flex: 1;
      padding: 10px 14px;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 700;
      cursor: pointer;
      text-decoration: none;
      text-align: center;
    }

    .btn-no {
      background: #f2f4f3;
      border: 1px solid #e0e0e0;
      color: #333;
    }

    .btn-yes {
      background: #e53935;
      border: 1px solid #e53935;
      color: white;
    }

    .footer-minimal {
      background: #28543C;
      color: rgba(255,255,255,.68);
      text-align: center;
      padding: 20px 40px;
      font-size: 13px;
      margin-top: auto;
    }

    @media (max-width: 960px) {
      .navbar {
        height: auto;
        min-height: 70px;
        padding: 14px 20px;
        flex-wrap: wrap;
        gap: 14px;
      }

      .nav-links {
        order: 3;
        width: 100%;
        overflow-x: auto;
      }

      .toolbar {
        grid-template-columns: 1fr;
      }

      .filters {
        justify-content: flex-start;
      }

      .book-grid {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 560px) {
      .page {
        padding: 0 16px;
        margin-top: 24px;
      }

      .book-card {
        grid-template-columns: 96px 1fr;
      }

      .cover-wrap {
        padding: 14px 10px;
      }

      .edit-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>

<body>
  <!-- ========== NAVBAR ========== -->
  <div class="navbar">
    <!-- Logo diperbaiki -->
    <div class="navbar-logo">
      <img src="{{ asset('images/logo-picek.png') }}" alt="Logo PICEK" class="logo-img">
    </div>

    <div class="nav-links">
      <a href="{{ url('/beranda') }}">Beranda</a>
      <a href="{{ url('ulasan') }}">Ulasan</a>
      <a href="{{ url('buku') }}" class="nav-active">Buku</a>
      <a href="{{ url('kontak') }}">Kontak</a>
    </div>

    <!-- Avatar diperbaiki -->
    <div class="nav-avatar-wrap" id="avatarWrap">
        <div class="nav-avatar" onclick="toggleProfileDropdown(event)">
            @auth
                @if(auth()->user()->photo)
                    <img src="{{ asset('storage/' . auth()->user()->photo) }}" 
                         style="width:100%;height:100%;object-fit:cover;"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                    <span style="display:none;">FOTO</span>
                @else
                    <span>FOTO</span>
                @endif
            @else
                <span>FOTO</span>
            @endauth
        </div>
        <div class="nav-chevron" onclick="toggleProfileDropdown(event)">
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

  <main class="page">
    <section class="hero">
      <p class="eyebrow">Koleksi aktif</p>
      <h1>Buku Yang Dipinjam</h1>
      <p>Pantau semua buku yang sedang kamu pinjam, status persetujuan, dan batas pengembaliannya dalam satu halaman.</p>
    </section>

    <section class="toolbar">
      <div class="search-box">
        <input type="search" id="searchInput" placeholder="Cari judul buku atau penulis..." oninput="filterBooks()">
      </div>

      <div class="filters">
        <button class="filter-btn active" onclick="setFilter(this, 'semua')">Semua</button>
        <button class="filter-btn" onclick="setFilter(this, 'dipinjam')">Dipinjam</button>
        <button class="filter-btn" onclick="setFilter(this, 'menunggu')">Menunggu</button>
      </div>
    </section>

    <section class="section">
      <div class="section-head">
        <h2>Daftar Peminjaman</h2>
        <span id="bookCount">6 buku</span>
      </div>

      <div class="book-grid" id="bookGrid">
        <!-- Contoh data dummy dengan cover diperbaiki -->
        <article class="book-card" data-status="dipinjam" data-search="mikroekonomi pengantar konsep dasar penerapan anugerah surya pramana">
          <div class="cover-wrap">
            <div class="book-cover">
              <!-- Cover diperbaiki: jika tidak ada gambar, tampilkan teks -->
              <img class="book-cover-img" src="" alt="Cover" onerror="this.parentElement.innerHTML='Cover Buku'">
            </div>
          </div>
          <div class="book-info">
            <span class="badge borrowed">Dipinjam</span>
            <h3>Mikroekonomi : Pengantar, Konsep Dasar, dan Penerapan</h3>
            <p class="author">Anugerah Surya Pramana</p>
            <div class="meta">
              <div><label>Dipinjam</label><span>18 Jun 2026</span></div>
              <div><label>Kembali</label><span>25 Jun 2026</span></div>
            </div>
            <div class="actions">
              <button class="btn-primary" onclick="window.print()">Cetak</button>
            </div>
          </div>
        </article>

        <article class="book-card" data-status="menunggu" data-search="mikroekonomi pengantar konsep dasar penerapan anugerah surya pramana">
          <div class="cover-wrap">
            <div class="book-cover">
              <img class="book-cover-img" src="" alt="Cover" onerror="this.parentElement.innerHTML='Cover Buku'">
            </div>
          </div>
          <div class="book-info">
            <span class="badge waiting">Menunggu</span>
            <h3>Mikroekonomi : Pengantar, Konsep Dasar, dan Penerapan</h3>
            <p class="author">Anugerah Surya Pramana</p>
            <div class="meta">
              <div><label>Diajukan</label><span>20 Jun 2026</span></div>
              <div><label>Status</label><span>Review</span></div>
            </div>
            <div class="actions">
              <button class="btn-soft" type="button">Batalkan</button>
            </div>
          </div>
        </article>

        <article class="book-card" data-status="dipinjam" data-search="atomic habits james clear">
          <div class="cover-wrap">
            <div class="book-cover">
              <img class="book-cover-img" src="" alt="Cover" onerror="this.parentElement.innerHTML='Cover Buku'">
            </div>
          </div>
          <div class="book-info">
            <span class="badge borrowed">Dipinjam</span>
            <h3>Atomic Habits</h3>
            <p class="author">James Clear</p>
            <div class="meta">
              <div><label>Dipinjam</label><span>26 Apr 2026</span></div>
              <div><label>Kembali</label><span>03 Mei 2026</span></div>
            </div>
            <div class="actions">
              <button class="btn-primary" onclick="window.print()">Cetak</button>
            </div>
          </div>
        </article>

        <article class="book-card" data-status="dipinjam" data-search="pengantar filsafat barat nigel warburton">
          <div class="cover-wrap">
            <div class="book-cover">
              <img class="book-cover-img" src="" alt="Cover" onerror="this.parentElement.innerHTML='Cover Buku'">
            </div>
          </div>
          <div class="book-info">
            <span class="badge borrowed">Dipinjam</span>
            <h3>Pengantar Filsafat Barat</h3>
            <p class="author">Nigel Warburton</p>
            <div class="meta">
              <div><label>Dipinjam</label><span>12 Jun 2026</span></div>
              <div><label>Kembali</label><span>19 Jun 2026</span></div>
            </div>
            <div class="actions">
              <button class="btn-primary" onclick="window.print()">Cetak</button>
            </div>
          </div>
        </article>

        <article class="book-card" data-status="dipinjam" data-search="pengantar filsafat barat nigel warburton">
          <div class="cover-wrap">
            <div class="book-cover">
              <img class="book-cover-img" src="" alt="Cover" onerror="this.parentElement.innerHTML='Cover Buku'">
            </div>
          </div>
          <div class="book-info">
            <span class="badge borrowed">Dipinjam</span>
            <h3>Pengantar Filsafat Barat</h3>
            <p class="author">Nigel Warburton</p>
            <div class="meta">
              <div><label>Dipinjam</label><span>14 Jun 2026</span></div>
              <div><label>Kembali</label><span>21 Jun 2026</span></div>
            </div>
            <div class="actions">
              <button class="btn-primary" onclick="window.print()">Cetak</button>
            </div>
          </div>
        </article>

        <article class="book-card" data-status="menunggu" data-search="atomic habits james clear">
          <div class="cover-wrap">
            <div class="book-cover">
              <img class="book-cover-img" src="" alt="Cover" onerror="this.parentElement.innerHTML='Cover Buku'">
            </div>
          </div>
          <div class="book-info">
            <span class="badge waiting">Menunggu</span>
            <h3>Atomic Habits</h3>
            <p class="author">James Clear</p>
            <div class="meta">
              <div><label>Diajukan</label><span>21 Jun 2026</span></div>
              <div><label>Status</label><span>Review</span></div>
            </div>
            <div class="actions">
              <button class="btn-soft" type="button">Batalkan</button>
            </div>
          </div>
        </article>
      </div>

      <div class="empty-state" id="emptyState">
        Tidak ada buku yang cocok dengan filter atau pencarian.
      </div>
    </section>
  </main>

  <!-- Modal Edit Profil, Logout, dll. tetap sama seperti sebelumnya -->
  <!-- ... (tidak diubah) ... -->

  <footer class="footer-minimal">
    Hak Cipta Dilindungi &copy; 2026 PICEK.
  </footer>

  <script>
    // Semua JavaScript tetap sama persis seperti file sebelumnya
    let activeFilter = 'semua';

    const defaultProfile = {
      name: 'Jan Roberts',
      email: 'wlwlwlwlwlwlw@gmail.com',
      location: 'Jakarta, Indonesia',
      passwordUpdated: false
    };

    let profileData = loadProfile();

    function loadProfile() {
      const savedProfile = localStorage.getItem('picekProfile');
      if (!savedProfile) return defaultProfile;
      try {
        return { ...defaultProfile, ...JSON.parse(savedProfile) };
      } catch (error) {
        return defaultProfile;
      }
    }

    function saveProfile() {
      localStorage.setItem('picekProfile', JSON.stringify(profileData));
    }

    function updateMapPreview(location) {
      const query = encodeURIComponent((location || defaultProfile.location).trim() || defaultProfile.location);
      document.getElementById('mapsFrame').src = 'https://www.google.com/maps?q=' + query + '&output=embed';
      document.getElementById('openMapsLink').href = 'https://www.google.com/maps/search/?api=1&query=' + query;
    }

    function setFilter(button, filter) {
      activeFilter = filter;
      document.querySelectorAll('.filter-btn').forEach(function(item) {
        item.classList.remove('active');
      });
      button.classList.add('active');
      filterBooks();
    }

    function filterBooks() {
      const keyword = document.getElementById('searchInput').value.toLowerCase().trim();
      const cards = document.querySelectorAll('.book-card');
      let visible = 0;
      cards.forEach(function(card) {
        const matchStatus = activeFilter === 'semua' || card.dataset.status === activeFilter;
        const matchSearch = card.dataset.search.includes(keyword);
        const show = matchStatus && matchSearch;
        card.style.display = show ? 'grid' : 'none';
        if (show) visible++;
      });
      document.getElementById('bookCount').textContent = visible + ' buku';
      document.getElementById('emptyState').classList.toggle('show', visible === 0);
    }

    function openEditProfileModal(event) {
      if (event) {
        event.preventDefault();
        event.stopPropagation();
      }
      const avatarWrap = document.getElementById('avatarWrap');
      if (avatarWrap) avatarWrap.classList.remove('open');
      document.getElementById('editName').value = profileData.name;
      document.getElementById('editEmail').value = profileData.email;
      document.getElementById('editPassword').value = '';
      document.getElementById('editPasswordConfirm').value = '';
      document.getElementById('editLocation').value = profileData.location;
      document.getElementById('formMessage').classList.remove('show');
      updateMapPreview(profileData.location);
      document.getElementById('editProfileModal').classList.add('show');
    }

    function closeEditProfileModal() {
      document.getElementById('editProfileModal').classList.remove('show');
    }

    function previewPinnedLocation() {
      updateMapPreview(document.getElementById('editLocation').value);
    }

    function openLogoutModal(event) {
      event.preventDefault();
      event.stopPropagation();
      const avatarWrap = document.getElementById('avatarWrap');
      if (avatarWrap) avatarWrap.classList.remove('open');
      document.getElementById('logoutModal').classList.add('show');
    }

    function closeLogoutModal() {
      document.getElementById('logoutModal').classList.remove('show');
    }

    function toggleProfileDropdown(event) {
        event.stopPropagation();
        const avatarWrap = document.getElementById('avatarWrap');
        const dropdown = document.getElementById('profileDropdown');
        if (avatarWrap) avatarWrap.classList.toggle('open');
        if (dropdown) dropdown.classList.toggle('show');
    }

    document.getElementById('editProfileForm').addEventListener('submit', function(event) {
      event.preventDefault();
      const password = document.getElementById('editPassword').value;
      const passwordConfirm = document.getElementById('editPasswordConfirm').value;
      if (password || passwordConfirm) {
        if (password.length < 6) {
          alert('Password minimal 6 karakter.');
          return;
        }
        if (password !== passwordConfirm) {
          alert('Konfirmasi password belum sama.');
          return;
        }
      }
      profileData = {
        ...profileData,
        name: document.getElementById('editName').value.trim(),
        email: document.getElementById('editEmail').value.trim(),
        location: document.getElementById('editLocation').value.trim(),
        passwordUpdated: Boolean(password) || profileData.passwordUpdated
      };
      saveProfile();
      document.getElementById('formMessage').classList.add('show');
      setTimeout(function() {
        closeEditProfileModal();
      }, 700);
    });

    document.addEventListener('click', function(event) {
      const avatarWrap = document.getElementById('avatarWrap');
      const editProfileModal = document.getElementById('editProfileModal');
      const logoutModal = document.getElementById('logoutModal');
      if (avatarWrap && !avatarWrap.contains(event.target)) {
          avatarWrap.classList.remove('open');
      }
      if (event.target === editProfileModal) closeEditProfileModal();
      if (event.target === logoutModal) closeLogoutModal();
    });

    document.addEventListener('keydown', function(event) {
      if (event.key === 'Escape') {
        const avatarWrap = document.getElementById('avatarWrap');
        if (avatarWrap) avatarWrap.classList.remove('open');
        closeEditProfileModal();
        closeLogoutModal();
      }
    });

    updateMapPreview(profileData.location);
    filterBooks();
  </script>
  <!-- Modal Edit Profil -->
<div class="modal" id="editProfileModal">
  <div class="modal-box">
    <div class="modal-head">
      <h3>Edit Profil</h3>
      <button class="modal-close" onclick="closeEditProfileModal()">×</button>
    </div>
    <form id="editProfileForm">
      <div class="edit-grid">
        <div class="form-field">
          <label>Nama</label>
          <input type="text" id="editName">
        </div>
        <div class="form-field">
          <label>Email</label>
          <input type="email" id="editEmail">
        </div>
        <div class="form-field">
          <label>Password Baru</label>
          <input type="password" id="editPassword" placeholder="Kosongkan jika tidak diubah">
        </div>
        <div class="form-field">
          <label>Konfirmasi Password</label>
          <input type="password" id="editPasswordConfirm">
        </div>
        <div class="form-field full">
          <label>Lokasi</label>
          <input type="text" id="editLocation">
          <div class="map-actions">
            <button type="button" class="btn-map-preview" onclick="previewPinnedLocation()">Preview Peta</button>
            <a class="btn-map-open" id="openMapsLink" href="#" target="_blank">Buka Maps</a>
          </div>
          <iframe class="map-frame" id="mapsFrame" frameborder="0" allowfullscreen></iframe>
        </div>
      </div>
      <div class="form-message" id="formMessage">Profil berhasil disimpan!</div>
      <div class="modal-actions">
        <button type="button" class="btn-cancel" onclick="closeEditProfileModal()">Batal</button>
        <button type="submit" class="btn-save">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Logout -->
<div class="modal" id="logoutModal">
  <div class="logout-box">
    <h3>Keluar?</h3>
    <p>Kamu yakin ingin keluar dari akun ini?</p>
    <div class="logout-actions">
      <button class="btn-no" onclick="closeLogoutModal()">Tidak</button>
      <a class="btn-yes" href="{{ route('logout') }}"
         onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Ya, Keluar</a>
    </div>
  </div>
</div>

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
  @csrf
</form>
</body>
</html>