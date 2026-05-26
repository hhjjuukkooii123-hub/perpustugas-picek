<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>PICEK - PEPEGE</title> 
<style>
  @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600&display=swap');

  :root {
    --green-dark: #1e4532;
    --green-mid: #2B5740;
    --green-light: #3D7E5C;
    --green-pale: #e8f2ec;
    --accent: #87C957;
    --red: #e03c2a;
    --orange: #FF5C17;
    --lime: #BAFF8C;
    --ln: #dde8e2;
    --mu: #6E7971;
  }

  * { margin: 0; padding: 0; box-sizing: border-box; }
  body { background: #f0f4f1; font-family: 'Plus Jakarta Sans', sans-serif; min-height: 100vh; }
  button { font: inherit; cursor: pointer; border: none; }

  .navbar {
    width: 100%; height: 62px; background: var(--green-mid);
    display: flex; align-items: center; padding: 0 28px; gap: 0;
    box-shadow: 0 2px 12px rgba(0,0,0,.18);
    position: sticky; top: 0; z-index: 100;
  }
  .logo-pill { display: flex; align-items: center; gap: 10px; margin-right: 28px; flex-shrink: 0; }
  .logo-wordmark { font-family: 'Playfair Display', serif; font-size: 19px; color: #fff; }
  .nav-links { display: flex; align-items: center; gap: 2px; flex: 1; justify-content: center; }
  .nav-link {
    color: rgba(255,255,255,.65); font-size: 13px; font-weight: 500;
    text-decoration: none; padding: 7px 13px; border-radius: 8px;
    transition: color .18s, background .18s; white-space: nowrap;
  }
  .nav-link:hover { color: #fff; background: rgba(255,255,255,.08); }
  .nav-link.active { background: #fff; color: var(--green-mid); font-weight: 600; }
  .nav-right { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }

  .av-wrap { position: relative; }
  .av-btn {
    display: flex; align-items: center; gap: 8px;
    background: rgba(255,255,255,.1); border: 1.5px solid rgba(255,255,255,.18);
    border-radius: 100px; padding: 4px 10px 4px 4px; transition: background .15s;
  }
  .av-btn:hover { background: rgba(255,255,255,.2); }
  .av-img {
    width: 32px; height: 32px; border-radius: 50%;
    background: #c8d9cc; color: var(--green-mid);
    display: flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 700; overflow: hidden;
  }
  .av-img img { width: 100%; height: 100%; object-fit: cover; border-radius: 50%; }
  .av-name { font-size: 13px; font-weight: 600; color: #fff; }
  .av-chevron { width: 14px; height: 14px; color: rgba(255,255,255,.7); transition: transform .18s; flex-shrink: 0; }
  .av-wrap.open .av-chevron { transform: rotate(180deg); }
  .profile-menu {
    position: absolute; top: calc(100% + 10px); right: 0;
    width: 190px; background: #fff;
    border: 1px solid var(--ln); border-radius: 12px;
    box-shadow: 0 14px 34px rgba(30,69,50,.18);
    padding: 6px; display: none; z-index: 200;
  }
  .profile-menu::before {
    content: ""; position: absolute; top: -7px; right: 22px;
    width: 12px; height: 12px; background: #fff;
    border-left: 1px solid var(--ln); border-top: 1px solid var(--ln);
    transform: rotate(45deg);
  }
  .av-wrap.open .profile-menu { display: block; }
  .pm-item {
    display: flex; align-items: center; gap: 9px;
    padding: 10px 12px; border-radius: 8px;
    background: transparent; width: 100%; text-align: left;
    font-size: 13px; font-weight: 600; color: #263c30;
    transition: background .12s;
  }
  .pm-item:hover { background: var(--green-pale); color: var(--green-mid); }
  .pm-item svg { width: 16px; height: 16px; flex-shrink: 0; }
  .pm-item.danger { color: #B13326; }
  .pm-item.danger:hover { background: #FFF0EE; color: var(--red); }
  .pm-div { height: 1px; background: #EDF3EF; margin: 4px 0; }

  .lo-overlay {
    position: fixed; inset: 0; background: rgba(10,18,14,.52);
    display: none; align-items: center; justify-content: center;
    z-index: 1000; padding: 20px;
  }
  .lo-overlay.open { display: flex; }
  .lo-modal {
    width: min(380px,100%); background: #fff;
    border-radius: 14px; padding: 26px;
    box-shadow: 0 20px 48px rgba(0,0,0,.22);
    animation: pop .16s ease-out;
  }
  @keyframes pop {
    from { transform: translateY(8px) scale(.97); opacity: 0; }
    to   { transform: none; opacity: 1; }
  }
  .lo-icon {
    width: 44px; height: 44px; border-radius: 50%;
    background: #FFF0EE; color: var(--red);
    display: flex; align-items: center; justify-content: center; margin-bottom: 16px;
  }
  .lo-icon svg { width: 22px; height: 22px; }
  .lo-modal h3 { font-size: 17px; font-weight: 700; color: #17231C; margin-bottom: 7px; }
  .lo-modal p  { font-size: 13.5px; color: #59645E; line-height: 1.55; }
  .lo-actions { display: flex; justify-content: flex-end; gap: 9px; margin-top: 22px; }
  .lo-btn { border-radius: 8px; min-height: 38px; padding: 0 16px; font-size: 13px; font-weight: 700; }
  .lo-cancel  { background: #EEF1EF; color: #344039; }
  .lo-confirm { background: var(--red); color: #fff; }
  .lo-confirm:hover { opacity: .88; }

  .page { padding: 24px 40px 40px; }
  .page-heading { margin-bottom: 20px; }
  .page-heading h1 { font-family: 'Playfair Display', serif; font-size: 28px; color: #1a2e22; }
  .page-heading p { font-size: 13px; color: #6b8878; margin-top: 2px; font-weight: 500; }

  .top-bar { display: flex; gap: 14px; align-items: flex-start; margin-bottom: 20px; flex-wrap: wrap; }
  .stat-mini { border-radius: 10px; padding: 12px 20px 12px 16px; color: white; min-width: 160px; display: flex; flex-direction: column; gap: 4px; box-shadow: 0 2px 8px rgba(43,87,64,0.18); transition: transform 0.16s; }
  .stat-mini:hover { transform: translateY(-2px); }
  .stat-mini.clickable { cursor: pointer; }
  .stat-mini-label { font-size: 11.5px; font-weight: 600; color: rgba(255,255,255,0.7); text-transform: uppercase; letter-spacing: 0.06em; }
  .stat-mini-value { font-size: 26px; font-weight: 700; line-height: 1; }
  .stat-mini.riwayat { 
  background: var(--green-mid); 
  box-shadow: 0 2px 8px rgba(43,87,64,0.18); 
  border: none; 
}
.stat-mini.riwayat .stat-mini-label { color: rgba(255,255,255,0.7); }
.stat-mini.riwayat .stat-mini-value { color: white; }

  .actions-right { margin-left: auto; display: flex; flex-direction: column; gap: 8px; align-items: flex-end; }
  .tambah-pinjam-btn { display: flex; align-items: center; gap: 8px; background: var(--green-mid); border: none; border-radius: 8px; color: white; padding: 11px 18px; font-size: 13px; font-weight: 600; cursor: pointer; font-family: 'Plus Jakarta Sans', sans-serif; transition: background 0.18s; white-space: nowrap; }
  .tambah-pinjam-btn:hover { background: var(--green-dark); }
  .plus-icon { width: 22px; height: 22px; background: var(--accent); border-radius: 5px; display: flex; align-items: center; justify-content: center; color: var(--green-dark); font-size: 16px; font-weight: 700; line-height: 1; flex-shrink: 0; }

  .filter-wrap { position: relative; }
  .filter-btn { display: flex; align-items: center; gap: 8px; background: white; border: 1.5px solid #d0e0d8; border-radius: 8px; color: var(--green-mid); padding: 8px 16px; font-size: 13px; font-weight: 600; cursor: pointer; font-family: 'Plus Jakarta Sans', sans-serif; transition: background 0.18s; }
  .filter-btn:hover { background: var(--green-pale); }
  .filter-btn.has-filter { background: var(--green-mid); color: white; border-color: var(--green-mid); }
  .filter-dropdown { position: absolute; top: calc(100% + 6px); right: 0; background: white; border-radius: 10px; box-shadow: 0 8px 28px rgba(0,0,0,0.14); border: 1px solid #e2e8e4; min-width: 190px; overflow: hidden; z-index: 200; display: none; }
  .filter-wrap.open .filter-dropdown { display: block; }
  .filter-opt { padding: 11px 18px; font-size: 13.5px; color: #2a3a31; font-weight: 500; cursor: pointer; transition: background 0.14s; display: flex; align-items: center; gap: 8px; }
  .filter-opt:hover { background: #f4f8f5; }
  .filter-opt.active { background: var(--green-pale); color: var(--green-mid); font-weight: 700; }
  .filter-opt .check { color: var(--green-light); font-size: 13px; margin-left: auto; opacity: 0; }
  .filter-opt.active .check { opacity: 1; }

  .table-wrap { background: var(--green-mid); border-radius: 12px; overflow: hidden; box-shadow: 0 2px 14px rgba(43,87,64,0.18); }
  table { width: 100%; border-collapse: collapse; }
  thead tr { background: var(--green-dark); }
  th { padding: 13px 16px; text-align: left; font-size: 11.5px; font-weight: 600; color: rgba(255,255,255,0.55); text-transform: uppercase; letter-spacing: 0.07em; white-space: nowrap; }
  tbody tr { border-bottom: 1px solid rgba(255,255,255,0.08); transition: background 0.14s; }
  tbody tr:last-child { border-bottom: none; }
  tbody tr:hover { background: rgba(255,255,255,0.05); }
  td { padding: 15px 16px; font-size: 13.5px; color: white; vertical-align: middle; }
  .date-text { font-size: 13px; color: rgba(255,255,255,0.85); font-variant-numeric: tabular-nums; }

  .status-badge { display: inline-flex; align-items: center; gap: 5px; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; white-space: nowrap; }
  button.status-badge { border-width: 1px; cursor: pointer; font-family: 'Plus Jakarta Sans', sans-serif; }
  .status-badge.belum { background: rgba(186,255,140,0.15); color: var(--lime); border: 1px solid rgba(186,255,140,0.3); }
  .status-badge.telat { background: rgba(255,92,23,0.18); color: #ff7a44; border: 1px solid rgba(255,92,23,0.3); }
  .status-badge.blokir { background: rgba(224,60,42,0.18); color: #ff6b5b; border: 1px solid rgba(224,60,42,0.3); }
  .status-badge.kembali { background: rgba(135,201,87,0.18); color: #87C957; border: 1px solid rgba(135,201,87,0.3); }
  .status-dot { width: 6px; height: 6px; border-radius: 50%; flex-shrink: 0; }
  .belum .status-dot { background: var(--lime); }
  .telat .status-dot { background: #ff7a44; }
  .blokir .status-dot { background: #ff6b5b; }
  .kembali .status-dot { background: #87C957; }

  .nama-cell { display: flex; align-items: center; gap: 10px; }
  .nama-avatar { width: 32px; height: 32px; border-radius: 50%; background: rgba(255,255,255,0.15); border: 1.5px solid rgba(255,255,255,0.25); display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; color: white; flex-shrink: 0; }
  .buku-cell { display: flex; align-items: center; gap: 12px; min-width: 260px; }
  .book-cover { width: 38px; height: 54px; border-radius: 5px; display: flex; align-items: center; justify-content: center; padding: 3px; background: white; box-shadow: 0 6px 14px rgba(0,0,0,0.18); border: 1px solid rgba(255,255,255,0.22); flex-shrink: 0; overflow: hidden; }
  .book-cover img { width: 100%; height: 100%; object-fit: cover; border-radius: 3px; display: block; }
  .book-title { font-size: 13.5px; font-weight: 600; color: white; }
  .penulis-text { font-size: 12px; color: rgba(255,255,255,0.6); margin-top: 2px; }
  .empty-row td { text-align: center; padding: 32px; color: rgba(255,255,255,0.4); font-style: italic; font-size: 14px; }

  .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.55); display: flex; align-items: center; justify-content: center; z-index: 1000; opacity: 0; pointer-events: none; transition: opacity 0.2s; }
  .modal-overlay.open { opacity: 1; pointer-events: all; }
  .modal { background: white; border-radius: 16px; padding: 32px 36px; width: 500px; max-width: 95vw; box-shadow: 0 20px 60px rgba(0,0,0,0.25); transform: translateY(20px); transition: transform 0.25s ease; position: relative; }
  .modal-overlay.open .modal { transform: translateY(0); }
  .modal-title { font-family: 'Playfair Display', serif; font-size: 22px; color: var(--green-dark); margin-bottom: 24px; }
  .modal-close { position: absolute; top: 16px; right: 18px; background: none; border: none; font-size: 20px; color: #8aaa96; cursor: pointer; }
  .modal-close:hover { color: var(--red); }
  .form-group { margin-bottom: 16px; }
  .form-label { display: block; font-size: 12px; font-weight: 700; color: #4a6358; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 6px; }
  .form-input, .form-select { width: 100%; padding: 10px 14px; border: 1.5px solid #d1ddd6; border-radius: 8px; font-size: 14px; font-family: 'Plus Jakarta Sans', sans-serif; color: #1e3828; outline: none; transition: border-color 0.18s; }
  .form-input:focus, .form-select:focus { border-color: var(--green-light); }
  .form-row { display: flex; gap: 14px; }
  .form-row .form-group { flex: 1; }
  .modal-actions { display: flex; gap: 10px; justify-content: flex-end; margin-top: 24px; }
  .btn-cancel { padding: 10px 22px; border-radius: 8px; background: #f0f4f1; border: 1.5px solid #d1ddd6; color: #4a6358; font-size: 14px; font-weight: 600; cursor: pointer; font-family: 'Plus Jakarta Sans', sans-serif; }
  .btn-cancel:hover { background: #e2ece6; }
  .btn-save { padding: 10px 26px; border-radius: 8px; background: var(--green-mid); border: none; color: white; font-size: 14px; font-weight: 600; cursor: pointer; font-family: 'Plus Jakarta Sans', sans-serif; }
  .btn-save:hover { background: var(--green-dark); }

  .modal-box { width: 360px; padding: 26px 28px; border-radius: 14px; background: #fff; box-shadow: 0 12px 40px rgba(0,0,0,.2); }
  .modal-box .modal-title { font-size: 18px; margin-bottom: 16px; }
  .modal-input { width: 100%; padding: 10px 14px; border: 1.5px solid #d0ddd5; border-radius: 8px; font-size: 14px; color: #2a3a31; outline: none; margin-bottom: 10px; }
  .modal-input:focus { border-color: var(--green-light); }
  .modal-btn { padding: 9px 20px; border-radius: 8px; font-size: 13px; font-weight: 600; }
  .modal-cancel { background: #eef2ef; color: #2a3a31; }
  .modal-confirm { background: var(--green-mid); color: #fff; }
  .modal-confirm:hover { background: var(--green-light); }

  .toast { position: fixed; bottom: 28px; right: 28px; z-index: 2000; background: var(--green-dark); color: white; padding: 12px 22px; border-radius: 10px; font-size: 14px; font-weight: 600; box-shadow: 0 8px 24px rgba(0,0,0,0.2); transform: translateY(60px); opacity: 0; transition: all 0.3s ease; display: flex; align-items: center; gap: 8px; }
  .toast.show { transform: translateY(0); opacity: 1; }
</style>
</head>
<body>

<nav class="navbar">
  <div class="logo-pill">
    <span class="logo-wordmark">PICEK</span>
  </div>
  <div class="nav-links">
    <a class="nav-link" href="dashboard">Dashboard</a>
    <a class="nav-link" href="managebuku">Manage Buku</a>
    <a class="nav-link active" href="pepegesatu">PEPEGE</a>
    <a class="nav-link" href="user">User</a>
    <a class="nav-link" href="petugas">Petugas</a>
    <a class="nav-link" href="ulasanih">Ulasan</a>
  </div>
  <div class="nav-right">
    <div class="av-wrap" id="avWrap">
      <button class="av-btn" id="avBtn" type="button">
        <div class="av-img" id="navAvatar">
          @if(auth()->user()->photo)
            <img src="{{ asset('storage/' . auth()->user()->photo) }}" alt="Avatar">
          @else
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
          @endif
        </div>
        <span class="av-name" id="navName">{{ auth()->user()->name }}</span>
        <svg class="av-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg>
      </button>
      <div class="profile-menu">
        <button class="pm-item" type="button" onclick="location.href='profilemin'">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M20 21a8 8 0 0 0-16 0"/><circle cx="12" cy="7" r="4"/></svg>
          Profile Saya
        </button>
        <button class="pm-item" id="btnEditProfile" type="button">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
          Edit Profil
        </button>
        <div class="pm-div"></div>
        <button class="pm-item danger" id="btnLogout" type="button">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
          Keluar
        </button>
      </div>
    </div>
  </div>
</nav>

<div class="page">
  <div class="page-heading">
    <h1>PEPEGE</h1>
    <p>peminjaman dan pengembalian</p>
  </div>

  <div class="top-bar">
    <div class="stat-mini" style="background: var(--green-light);">
      <div class="stat-mini-label">Total Dipinjam</div>
      <div class="stat-mini-value" id="statDipinjam">{{ $totalDipinjam }}</div>
    </div>
    <div class="stat-mini riwayat clickable" onclick="location.href='pepegedua'">
      <div class="stat-mini-label">Riwayat</div>
<div class="stat-mini-value">{{ $totalRiwayat }}</div>
    </div>
    <div class="stat-mini clickable" style="background: var(--green-mid);" onclick="goToPage('pepegetiga')">
      <div class="stat-mini-label">User Diblokir</div>
      <div class="stat-mini-value" id="statBlokir">{{ $totalBlokir }}</div>
    </div>
    <div class="actions-right">
      <button class="tambah-pinjam-btn" onclick="openModal()">
        <div class="plus-icon">+</div>
        Tambah Peminjaman Baru
      </button>
      <div class="filter-wrap" id="filterWrap">
        <button class="filter-btn" id="filterBtn" onclick="toggleFilter()">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <line x1="4" y1="6" x2="20" y2="6"/><line x1="8" y1="12" x2="16" y2="12"/><line x1="11" y1="18" x2="13" y2="18"/>
          </svg>
          <span id="filterLabel">Tanggal Peminjaman ▾</span>
        </button>
        <div class="filter-dropdown" id="filterDropdown">
          <div class="filter-opt active" onclick="setFilter('semua')">Semua <span class="check">✓</span></div>
          <div class="filter-opt" onclick="setFilter('1minggu')">1 Minggu Lalu <span class="check">✓</span></div>
          <div class="filter-opt" onclick="setFilter('2minggu')">2 Minggu Lalu <span class="check">✓</span></div>
          <div class="filter-opt" onclick="setFilter('3minggu')">3 Minggu Lalu <span class="check">✓</span></div>
        </div>
      </div>
    </div>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th style="width:14%">Nama Akun</th>
          <th style="width:30%">Judul Buku</th>
          <th>Tgl Pinjam</th>
          <th>Tgl Kembalikan</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody id="tableBody"></tbody>
    </table>
  </div>
</div>

{{-- Modal Edit Profil --}}
<div class="modal-overlay" id="editProfileModal">
  <div class="modal-box">
    <div class="modal-title">Edit Profil</div>
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px;">
      <div class="av-img" id="profilePreview" style="width:48px;height:48px;font-size:14px;">
        @if(auth()->user()->photo)
          <img src="{{ asset('storage/' . auth()->user()->photo) }}" alt="Preview">
        @else
          {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        @endif
      </div>
      <input type="file" id="editPhotoInput" accept="image/*">
    </div>
    <input class="modal-input" id="editNameInput" placeholder="Nama..." value="{{ auth()->user()->name }}">
    <input class="modal-input" id="editEmailInput" type="email" placeholder="Gmail..." value="{{ auth()->user()->email }}">
    <input class="modal-input" id="editPasswordInput" type="password" placeholder="Password baru...">
    <div class="modal-actions">
      <button class="modal-btn modal-cancel" id="btnEditProfileCancel">Batal</button>
      <button class="modal-btn modal-confirm" id="btnEditProfileSave">Simpan</button>
    </div>
  </div>
</div>

{{-- Modal Tambah Peminjaman --}}
<div class="modal-overlay" id="modalOverlay">
  <div class="modal">
    <button class="modal-close" onclick="closeModal()">✕</button>
    <div class="modal-title">Tambah Peminjaman Baru</div>
    <div class="form-group">
      <label class="form-label">Nama Akun</label>
      <select class="form-select" id="fUserId">
        <option value="">-- Pilih User --</option>
        @foreach($userList as $u)
          <option value="{{ $u->id }}">{{ $u->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="form-group">
      <label class="form-label">Judul Buku</label>
      <select class="form-select" id="fBukuId">
        <option value="">-- Pilih Buku --</option>
        @foreach($bukuList as $b)
          <option value="{{ $b->id }}">{{ $b->judul }} (Stok: {{ $b->stok }})</option>
        @endforeach
      </select>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Tanggal Pinjam</label>
        <input class="form-input" id="fTglPinjam" type="date"/>
      </div>
      <div class="form-group">
        <label class="form-label">Tanggal Kembalikan</label>
        <input class="form-input" id="fTglKembali" type="date"/>
      </div>
    </div>
    <div class="modal-actions">
      <button class="btn-cancel" onclick="closeModal()">Batal</button>
      <button class="btn-save" onclick="saveModal()">Simpan</button>
    </div>
  </div>
</div>

{{-- Logout Modal --}}
<div class="lo-overlay" id="logoutOverlay">
  <div class="lo-modal">
    <div class="lo-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
        <polyline points="16 17 21 12 16 7"/>
        <line x1="21" y1="12" x2="9" y2="12"/>
      </svg>
    </div>
    <h3>Keluar dari akun?</h3>
    <p>Kamu akan keluar dari sesi Admin. Pastikan semua perubahan sudah tersimpan sebelum keluar.</p>
    <div class="lo-actions">
      <button class="lo-btn lo-cancel" id="btnLogoutCancel">Batal</button>
      <button class="lo-btn lo-confirm" id="btnLogoutConfirm">Keluar</button>
    </div>
  </div>
</div>

<div class="toast" id="toast"><span id="toastMsg"></span></div>

<script>
let records = {!! json_encode($peminjaman->map(function($p) {
    $user = $p->user;
    $buku = $p->buku;
    return [
        'id'           => $p->id,
        'user_id'      => $p->user_id,
        'nama'         => $user ? $user->name : 'Unknown',
        'user_status'  => $user ? $user->status : 'aktif',
        'buku_id'      => $p->buku_id,
        'buku_judul'   => $buku ? $buku->judul : 'Unknown',
        'buku_penulis' => $buku ? $buku->penulis : '-',
        'buku_cover'   => $buku && $buku->cover ? asset('storage/' . $buku->cover) : null,
        'tglPinjam'    => $p->tgl_pinjam->format('Y-m-d'),
        'tglKembali'   => $p->tgl_kembali_jadwal->format('Y-m-d'),
        'status'       => $p->status,
    ];
})) !!};
let activeFilter = 'semua';

function escHtml(str) {
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

function fmtDate(dateStr) {
    const d = new Date(dateStr);
    return `${d.getDate()}/${d.getMonth() + 1}/${d.getFullYear()}`;
}

function getFilteredRecords() {
    if (activeFilter === 'semua') return records;
    const today = new Date();
    const cutoffs = { '1minggu': 7, '2minggu': 14, '3minggu': 21 };
    const days = cutoffs[activeFilter];
    const from = new Date(today);
    from.setDate(from.getDate() - (days + 7));
    const to = new Date(today);
    to.setDate(to.getDate() - days);
    return records.filter(r => {
        const pinjam = new Date(r.tglPinjam);
        return pinjam >= from && pinjam <= to;
    });
}

function getStatusDisplay(r) {
    if (r.status === 'dikembalikan') {
        return '<span class="status-badge kembali"><span class="status-dot"></span>Sudah dikembalikan</span>';
    }
    if (r.user_status === 'diblokir') {
        return `<button class="status-badge blokir" onclick="goToPage('pepegetiga')"><span class="status-dot"></span>Diblokir</button>`;
    }
    if (r.status === 'terlambat') {
        return `<button class="status-badge telat" onclick="goToPage('pepegedua')"><span class="status-dot"></span>Telat mengembalikan</button>`;
    }
    return '<span class="status-badge belum"><span class="status-dot"></span>Belum dikembalikan</span>';
}

function goToPage(page) { window.location.href = page; }

function render() {
    const filtered = getFilteredRecords();
    const tbody = document.getElementById('tableBody');
    document.getElementById('statDipinjam').textContent = records.filter(r => r.status !== 'dikembalikan').length;
    document.getElementById('statBlokir').textContent   = records.filter(r => r.user_status === 'diblokir').length;

    if (filtered.length === 0) {
        tbody.innerHTML = '<tr class="empty-row"><td colspan="5">Tidak ada data peminjaman untuk filter ini.</td></tr>';
        return;
    }

    tbody.innerHTML = filtered.map(r => {
        const initial   = r.nama.charAt(0).toUpperCase();
        const coverCell = r.buku_cover ? `<img src="${escHtml(r.buku_cover)}" alt="Cover">` : '';
        return `
            <tr>
                <td><div class="nama-cell"><div class="nama-avatar">${initial}</div>${escHtml(r.nama)}</div></td>
                <td>
                    <div class="buku-cell">
                        <div class="book-cover">${coverCell}</div>
                        <div>
                            <div class="book-title">${escHtml(r.buku_judul)}</div>
                            <div class="penulis-text">${escHtml(r.buku_penulis)}</div>
                        </div>
                    </div>
                </td>
                <td><span class="date-text">${fmtDate(r.tglPinjam)}</span></td>
                <td><span class="date-text">${fmtDate(r.tglKembali)}</span></td>
                <td>${getStatusDisplay(r)}</td>
            </tr>`;
    }).join('');
}

function toggleFilter() { document.getElementById('filterWrap').classList.toggle('open'); }

function setFilter(val) {
    activeFilter = val;
    const labels = { semua: 'Tanggal Peminjaman ▾', '1minggu': '1 Minggu Lalu ▾', '2minggu': '2 Minggu Lalu ▾', '3minggu': '3 Minggu Lalu ▾' };
    document.getElementById('filterLabel').textContent = labels[val];
    const btn = document.getElementById('filterBtn');
    btn.classList.toggle('has-filter', val !== 'semua');
    document.querySelectorAll('.filter-opt').forEach((el, i) => {
        const vals = ['semua','1minggu','2minggu','3minggu'];
        el.classList.toggle('active', vals[i] === val);
    });
    document.getElementById('filterWrap').classList.remove('open');
    render();
}

function openModal() {
    document.getElementById('fUserId').value = '';
    document.getElementById('fBukuId').value = '';
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('fTglPinjam').value = today;
    const def = new Date();
    def.setDate(def.getDate() + 7);
    document.getElementById('fTglKembali').value = def.toISOString().split('T')[0];
    document.getElementById('modalOverlay').classList.add('open');
}

function closeModal() { document.getElementById('modalOverlay').classList.remove('open'); }

async function saveModal() {
    const userId     = document.getElementById('fUserId').value;
    const bukuId     = document.getElementById('fBukuId').value;
    const tglPinjam  = document.getElementById('fTglPinjam').value;
    const tglKembali = document.getElementById('fTglKembali').value;
    if (!userId || !bukuId || !tglPinjam || !tglKembali) { showToast('Mohon isi semua field.'); return; }
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    try {
        const res = await fetch('{{ route("pepegesatu.tambah") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
            body: JSON.stringify({ user_id: userId, buku_id: bukuId, tanggal_pinjam: tglPinjam, tanggal_kembali: tglKembali })
        });
        const data = await res.json();
        if (data.success) { showToast('Peminjaman baru berhasil ditambahkan!'); closeModal(); window.location.reload(); }
        else { showToast(data.message || 'Gagal menambah peminjaman.'); }
    } catch (err) { showToast('Terjadi kesalahan jaringan.'); }
}

function showToast(msg) {
    const t = document.getElementById('toast');
    document.getElementById('toastMsg').textContent = msg;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 2800);
}

const avWrap = document.getElementById('avWrap');
const avBtn  = document.getElementById('avBtn');
avBtn.addEventListener('click', e => { e.stopPropagation(); avWrap.classList.toggle('open'); });
document.addEventListener('click', e => {
    if (!avWrap.contains(e.target)) avWrap.classList.remove('open');
    const fw = document.getElementById('filterWrap');
    if (fw && !fw.contains(e.target)) fw.classList.remove('open');
});

document.getElementById('btnEditProfile').addEventListener('click', () => {
    avWrap.classList.remove('open');
    document.getElementById('editProfileModal').classList.add('open');
    document.getElementById('editNameInput').focus();
});
document.getElementById('btnEditProfileCancel').addEventListener('click', () => {
    document.getElementById('editProfileModal').classList.remove('open');
});
document.getElementById('editProfileModal').addEventListener('click', e => {
    if (e.target === document.getElementById('editProfileModal')) document.getElementById('editProfileModal').classList.remove('open');
});
document.getElementById('editPhotoInput').addEventListener('change', () => {
    const file = document.getElementById('editPhotoInput').files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => { document.getElementById('profilePreview').innerHTML = `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">`; };
    reader.readAsDataURL(file);
});
document.getElementById('btnEditProfileSave').addEventListener('click', async () => {
    const name     = document.getElementById('editNameInput').value.trim();
    const email    = document.getElementById('editEmailInput').value.trim();
    const password = document.getElementById('editPasswordInput').value.trim();
    if (!name) { alert('Nama tidak boleh kosong.'); return; }
    if (!email.includes('@')) { alert('Email tidak valid.'); return; }
    const formData = new FormData();
    formData.append('_method', 'PUT');
    formData.append('name', name);
    formData.append('email', email);
    if (password) formData.append('password', password);
    const photoInput = document.getElementById('editPhotoInput');
    if (photoInput.files[0]) formData.append('photo', photoInput.files[0]);
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    try {
        const res  = await fetch('{{ route("profile.update") }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': token }, body: formData });
        const data = await res.json();
        if (data.success) {
            document.getElementById('navName').textContent = name;
            const navAvatar = document.getElementById('navAvatar');
            if (data.photo_url) { navAvatar.innerHTML = `<img src="${data.photo_url}" alt="Avatar">`; }
            else { navAvatar.textContent = name.charAt(0).toUpperCase(); }
            document.getElementById('editProfileModal').classList.remove('open');
            document.getElementById('editPasswordInput').value = '';
            showToast('Profil berhasil diperbarui!');
        } else { alert(data.message || 'Gagal menyimpan profil'); }
    } catch (err) { alert('Terjadi kesalahan jaringan'); }
});

const logoutOverlay = document.getElementById('logoutOverlay');
document.getElementById('btnLogout').addEventListener('click', () => { avWrap.classList.remove('open'); logoutOverlay.classList.add('open'); });
document.getElementById('btnLogoutCancel').addEventListener('click', () => logoutOverlay.classList.remove('open'));
logoutOverlay.addEventListener('click', e => { if (e.target === logoutOverlay) logoutOverlay.classList.remove('open'); });
document.getElementById('btnLogoutConfirm').addEventListener('click', () => {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("logout") }}';
    form.style.display = 'none';
    const csrf = document.createElement('input');
    csrf.type = 'hidden'; csrf.name = '_token'; csrf.value = '{{ csrf_token() }}';
    form.appendChild(csrf);
    document.body.appendChild(form);
    form.submit();
});

document.getElementById('modalOverlay').addEventListener('click', e => { if (e.target === e.currentTarget) closeModal(); });

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        avWrap.classList.remove('open');
        logoutOverlay.classList.remove('open');
        document.getElementById('editProfileModal').classList.remove('open');
        closeModal();
    }
});

render();
</script>
</body>
</html>