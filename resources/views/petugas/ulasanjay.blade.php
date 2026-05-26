<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<title>PICEK — Ulasan</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600&display=swap');

  :root {
    --gd:  #143a4a;
    --gm:  #1a5068;
    --gl:  #256e8c;
    --gp:  #e4f2f8;
    --acc: #38c9b0;
    --red: #e03c2a;
    --ln:  #cde4ee;
    --mu:  #637a84;
    --orange: #F08B13;
  }

  * { margin:0; padding:0; box-sizing:border-box; }
  body { background:#eef4f7; font-family:'Plus Jakarta Sans',sans-serif; min-height:100vh; }
  button { font:inherit; cursor:pointer; border:none; }

  /* ── NAVBAR ── */
  .navbar {
    width:100%; height:62px; background:var(--gm);
    display:flex; align-items:center; padding:0 28px;
    box-shadow:0 2px 12px rgba(0,0,0,.18);
    position:sticky; top:0; z-index:100;
  }

  .logo-pill { display:flex; align-items:center; gap:10px; margin-right:28px; flex-shrink:0; }
  .logo-wordmark { font-family:'Playfair Display',serif; font-size:19px; color:#fff; }

  .role-chip {
    background:rgba(56,201,176,.18); border:1px solid rgba(56,201,176,.4);
    color:var(--acc); font-size:10px; font-weight:700;
    border-radius:20px; padding:2px 8px; letter-spacing:.04em; text-transform:uppercase;
  }

  .nav-links { display:flex; align-items:center; gap:2px; flex:1; justify-content:center; }

  .nav-link {
    color:rgba(255,255,255,.65); font-size:13px; font-weight:500;
    text-decoration:none; padding:7px 13px; border-radius:8px;
    transition:color .18s, background .18s; white-space:nowrap;
  }

  .nav-link:hover { color:#fff; background:rgba(255,255,255,.08); }
  .nav-link.active { background:#fff; color:var(--gm); font-weight:600; }

  .nav-right { display:flex; align-items:center; gap:8px; flex-shrink:0; }

  /* ── NOTIF ── */
  .notif-wrap { position:relative; }

  .notif-btn {
    width:36px; height:36px; border-radius:50%;
    background:rgba(255,255,255,.1); border:1.5px solid rgba(255,255,255,.18);
    display:flex; align-items:center; justify-content:center;
    position:relative; transition:background .15s;
  }

  .notif-btn:hover { background:rgba(255,255,255,.2); }
  .notif-btn svg { width:18px; height:18px; color:#fff; }

  .notif-dot {
    position:absolute; top:6px; right:6px;
    width:8px; height:8px; border-radius:50%;
    background:#FBBF24; border:1.5px solid var(--gm);
  }

  .notif-dot.hidden { display:none; }

  .notif-panel {
    position:absolute; top:calc(100% + 10px); right:0;
    width:300px; background:#fff;
    border:1px solid var(--ln); border-radius:12px;
    box-shadow:0 14px 34px rgba(20,58,74,.18);
    overflow:hidden; display:none; z-index:200;
  }

  .notif-panel::before {
    content:""; position:absolute; top:-7px; right:14px;
    width:12px; height:12px; background:#fff;
    border-left:1px solid var(--ln); border-top:1px solid var(--ln);
    transform:rotate(45deg);
  }

  .notif-panel.open { display:block; }

  .notif-head {
    display:flex; align-items:center; justify-content:space-between;
    padding:12px 16px 10px; border-bottom:1px solid #e4f2f8;
  }

  .notif-head-title { font-size:13.5px; font-weight:700; color:#17231C; }
  .notif-clear-btn  { font-size:12px; font-weight:600; color:var(--gm); background:none; }
  .notif-clear-btn:hover { text-decoration:underline; }

  .notif-item {
    display:flex; align-items:flex-start; gap:10px;
    padding:11px 16px; border-bottom:1px solid #eef4f7;
    transition:background .12s;
  }

  .notif-item:last-child { border-bottom:none; }
  .notif-item:hover { background:#f4fafc; }
  .notif-item.unread { background:#F0F7FF; }

  .n-ic {
    width:32px; height:32px; border-radius:50%; flex-shrink:0;
    display:flex; align-items:center; justify-content:center;
  }

  .n-ic svg { width:15px; height:15px; }
  .n-ic.teal { background:#E0F7F3; color:#1a5068; }
  .n-ic.blue { background:#EFF4FF; color:#3B5FC0; }
  .n-ic.red  { background:#FDECEA; color:#E03C31; }

  .n-msg  { font-size:12.5px; color:#2C3A32; line-height:1.45; }
  .n-time { font-size:11px; color:var(--mu); margin-top:2px; }

  /* ── AVATAR ── */
  .av-wrap { position:relative; }

  .av-btn {
    display:flex; align-items:center; gap:8px;
    background:rgba(255,255,255,.1); border:1.5px solid rgba(255,255,255,.18);
    border-radius:100px; padding:4px 10px 4px 4px; transition:background .15s;
  }

  .av-btn:hover { background:rgba(255,255,255,.2); }

  .av-img {
    width:32px; height:32px; border-radius:50%;
    background:rgba(56,201,176,.25); color:var(--acc);
    display:flex; align-items:center; justify-content:center;
    font-size:12px; font-weight:700; border:1.5px solid rgba(56,201,176,.4);
    background-size:cover; background-position:center; flex-shrink:0;
  }

  .av-name { font-size:13px; font-weight:600; color:#fff; }

  .av-chevron {
    width:14px; height:14px; color:rgba(255,255,255,.7);
    transition:transform .18s; flex-shrink:0;
  }

  .av-wrap.open .av-chevron { transform:rotate(180deg); }

  .profile-menu {
    position:absolute; top:calc(100% + 10px); right:0;
    width:200px; background:#fff;
    border:1px solid var(--ln); border-radius:12px;
    box-shadow:0 14px 34px rgba(20,58,74,.18);
    padding:6px; display:none; z-index:200;
  }

  .av-wrap.open .profile-menu { display:block; }

  .profile-menu::before {
    content:""; position:absolute; top:-7px; right:22px;
    width:12px; height:12px; background:#fff;
    border-left:1px solid var(--ln); border-top:1px solid var(--ln);
    transform:rotate(45deg);
  }

  .pm-role-info {
    padding:10px 12px 8px; border-bottom:1px solid #e4f2f8; margin-bottom:4px;
  }

  .pm-role-label { font-size:10px; color:var(--mu); font-weight:600; text-transform:uppercase; letter-spacing:.05em; }
  .pm-role-name  { font-size:13px; font-weight:700; color:var(--gm); margin-top:1px; }
  .pm-role-chip  {
    display:inline-block; margin-top:4px;
    background:var(--gp); color:var(--gm);
    font-size:10px; font-weight:700; border-radius:20px; padding:2px 8px;
  }

  .pm-item {
    display:flex; align-items:center; gap:9px;
    padding:10px 12px; border-radius:8px;
    background:transparent; width:100%; text-align:left;
    font-size:13px; font-weight:600; color:#263c30;
    transition:background .12s; text-decoration:none;
  }

  .pm-item:hover { background:var(--gp); color:var(--gm); }
  .pm-item svg { width:16px; height:16px; flex-shrink:0; }
  .pm-item.danger { color:#B13326; }
  .pm-item.danger:hover { background:#FFF0EE; color:var(--red); }
  .pm-div { height:1px; background:#e4f2f8; margin:4px 0; }

  /* ── PAGE ── */
  .page { padding:24px 40px 40px; }

  .top-row {
    display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;
  }

  .page-title { font-family:'Playfair Display',serif; font-size:22px; color:var(--gd); }

  /* ── FILTER BAR ── */
  .filter-bar {
    display:flex; gap:10px; flex-wrap:wrap; margin-bottom:20px; align-items:center;
  }

  .filter-label { font-size:13px; font-weight:600; color:#4a6358; margin-right:4px; }

  .pill {
    padding:6px 16px; border-radius:32px; font-size:12.5px; font-weight:600;
    transition:opacity .18s, transform .14s, background .2s, color .2s;
  }

  .pill:hover { opacity:.85; transform:scale(1.03); }
  .pill.active { background:var(--acc); color:var(--gd); box-shadow:0 3px 8px rgba(56,201,176,.3); }
  .pill.default { background:#cde4ee; color:var(--gm); }

  /* ── SEARCH ── */
  .search-input {
    border:1.5px solid var(--ln); border-radius:8px;
    padding:9px 14px 9px 38px; font-size:13px; font-family:'Plus Jakarta Sans',sans-serif;
    color:#1e3828; outline:none; width:240px; background:#fff;
    transition:border-color .18s;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23637a84' stroke-width='2' stroke-linecap='round'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cline x1='21' y1='21' x2='16.65' y2='16.65'/%3E%3C/svg%3E");
    background-repeat:no-repeat; background-position:11px center;
  }

  .search-input:focus { border-color:var(--gl); }

  /* ── STAT CARDS ── */
  .stats-row { display:flex; gap:14px; margin-bottom:22px; flex-wrap:wrap; }

  .stat-card {
    background:#fff; border-radius:10px; padding:16px 22px;
    border:1px solid var(--ln); flex:1; min-width:130px;
    display:flex; align-items:center; gap:14px;
  }

  .stat-icon {
    width:38px; height:38px; border-radius:10px; flex-shrink:0;
    display:flex; align-items:center; justify-content:center;
  }

  .stat-icon svg { width:19px; height:19px; }
  .stat-icon.teal { background:#E0F7F3; color:#1a5068; }
  .stat-icon.gold { background:#FFF3CD; color:#b98c00; }
  .stat-icon.red  { background:#FDECEA; color:var(--red); }
  .stat-icon.blue { background:#EFF4FF; color:#3B5FC0; }

  .stat-num  { font-size:22px; font-weight:700; color:var(--gd); line-height:1; }
  .stat-lbl  { font-size:11.5px; color:var(--mu); margin-top:3px; }

  /* ── ULASAN CARDS ── */
  .ulasan-grid { display:flex; flex-direction:column; gap:12px; }

  .ulasan-card {
    background:#fff; border-radius:12px; border:1px solid var(--ln);
    padding:18px 22px; transition:box-shadow .18s;
  }

  .ulasan-card:hover { box-shadow:0 4px 16px rgba(20,58,74,.1); }

  .ulasan-card.flagged { border-left:3px solid var(--red); }
  .ulasan-card.highlighted { border-left:3px solid var(--acc); }

  .card-top {
    display:flex; align-items:flex-start; justify-content:space-between; gap:12px; margin-bottom:10px;
  }

  .user-info { display:flex; align-items:center; gap:10px; }

  .user-avatar {
    width:36px; height:36px; border-radius:50%; flex-shrink:0;
    background:rgba(56,201,176,.2); color:var(--gm);
    display:flex; align-items:center; justify-content:center;
    font-size:12px; font-weight:700;
  }

  .user-name  { font-size:13.5px; font-weight:700; color:#1e3828; }
  .user-meta  { font-size:11.5px; color:var(--mu); margin-top:1px; }

  .card-right { display:flex; align-items:center; gap:8px; flex-shrink:0; }

  .stars { display:flex; gap:2px; }
  .star { width:14px; height:14px; }
  .star.filled { color:#FBBF24; }
  .star.empty  { color:#d1dde3; }

  .rating-num { font-size:12px; font-weight:700; color:var(--gm); }

  .card-book {
    display:inline-flex; align-items:center; gap:6px;
    background:var(--gp); border-radius:6px; padding:4px 10px;
    font-size:12px; font-weight:600; color:var(--gm); margin-bottom:10px;
  }

  .card-book svg { width:12px; height:12px; flex-shrink:0; }

  .card-body { font-size:13.5px; color:#2e4a3e; line-height:1.6; }

  .card-footer {
    display:flex; align-items:center; justify-content:space-between; margin-top:12px;
    padding-top:10px; border-top:1px solid #eef4f7;
  }

  .card-time { font-size:11.5px; color:var(--mu); }

  .card-actions { display:flex; gap:8px; }

  .btn-action {
    display:inline-flex; align-items:center; gap:5px;
    padding:5px 11px; border-radius:7px; font-size:12px; font-weight:600;
    transition:background .15s;
  }

  .btn-action svg { width:13px; height:13px; }

  .btn-flag {
    background:rgba(224,60,42,.08); border:1px solid rgba(224,60,42,.25);
    color:var(--red);
  }

  .btn-flag:hover { background:rgba(224,60,42,.16); }

  .btn-unflag {
    background:rgba(56,201,176,.1); border:1px solid rgba(56,201,176,.3);
    color:#1a5068;
  }

  .btn-unflag:hover { background:rgba(56,201,176,.2); }

  .btn-hapus {
    background:rgba(224,60,42,.06); border:1px solid rgba(224,60,42,.2);
    color:#b03020;
  }

  .btn-hapus:hover { background:rgba(224,60,42,.14); }

  .flagged-badge {
    display:inline-flex; align-items:center; gap:4px;
    background:#FFF0EE; border:1px solid rgba(224,60,42,.25);
    color:var(--red); font-size:11px; font-weight:700;
    border-radius:20px; padding:3px 9px;
  }

  .flagged-badge svg { width:11px; height:11px; }

  .empty-state {
    text-align:center; padding:48px 24px;
    background:#fff; border-radius:12px; border:1px solid var(--ln);
    color:var(--mu); font-size:14px;
  }

  .empty-state svg { width:40px; height:40px; color:#cde4ee; display:block; margin:0 auto 12px; }

  /* ── MODAL HAPUS ── */
  .lo-overlay {
    position:fixed; inset:0; background:rgba(10,18,14,.52);
    display:none; align-items:center; justify-content:center; z-index:2100; padding:20px;
  }

  .lo-overlay.open { display:flex; }

  .lo-modal {
    width:min(380px,100%); background:#fff;
    border-radius:14px; padding:26px;
    box-shadow:0 20px 48px rgba(0,0,0,.22);
  }

  .lo-icon {
    width:44px; height:44px; border-radius:50%;
    background:#FFF0EE; color:var(--red);
    display:flex; align-items:center; justify-content:center; margin-bottom:16px;
  }

  .lo-icon svg { width:22px; height:22px; }
  .lo-modal h3 { font-size:17px; font-weight:700; color:#17231C; margin-bottom:7px; }
  .lo-modal p  { font-size:13.5px; color:#59645E; line-height:1.55; }
  .lo-actions  { display:flex; justify-content:flex-end; gap:9px; margin-top:22px; }
  .lo-btn      { border-radius:8px; min-height:38px; padding:0 16px; font-size:13px; font-weight:700; }
  .lo-cancel   { background:#EEF1EF; color:#344039; }
  .lo-confirm  { background:var(--red); color:#fff; }
  .lo-confirm:hover { opacity:.88; }

  /* ── MODAL LOGOUT ── */
  #logoutOverlay {
    position:fixed; inset:0; background:rgba(10,18,14,.52);
    display:none; align-items:center; justify-content:center; z-index:2100; padding:20px;
  }

  #logoutOverlay.open { display:flex; }

  /* ── MODAL EDIT PROFIL ── */
  .modal-overlay {
    position:fixed; inset:0; background:rgba(0,0,0,.55);
    display:flex; align-items:center; justify-content:center;
    z-index:1000; opacity:0; pointer-events:none; transition:opacity .2s; padding:20px;
  }

  .modal-overlay.show { opacity:1; pointer-events:all; }

  .modal-box {
    width:360px; padding:26px 28px; border-radius:14px;
    background:#fff; box-shadow:0 12px 40px rgba(0,0,0,.2);
  }

  .modal-box .modal-title { font-family:'Playfair Display',serif; font-size:18px; color:var(--gd); margin-bottom:16px; }

  .modal-input {
    width:100%; padding:10px 14px;
    border:1.5px solid #cde4ee; border-radius:8px;
    font-size:14px; color:#2a3a31; outline:none;
    font-family:'Plus Jakarta Sans',sans-serif;
  }

  .modal-input:focus { border-color:var(--gl); }

  .modal-actions { display:flex; gap:10px; margin-top:18px; justify-content:flex-end; }
  .modal-btn { padding:9px 20px; border-radius:8px; font-size:13px; font-weight:600; }
  .modal-cancel  { background:#eef2ef; color:#2a3a31; }
  .modal-confirm { background:var(--gm); color:#fff; }
  .modal-confirm:hover { background:var(--gl); }

  /* ── TOAST ── */
  .toast {
    position:fixed; bottom:28px; right:28px; z-index:2000;
    background:var(--gd); color:#fff;
    padding:12px 22px; border-radius:10px; font-size:14px; font-weight:600;
    box-shadow:0 8px 24px rgba(0,0,0,.2);
    transform:translateY(60px); opacity:0; transition:all .3s ease;
    display:flex; align-items:center; gap:8px;
  }

  .toast.show { transform:translateY(0); opacity:1; }
  .toast-icon svg { width:16px; height:16px; display:block; }

  @media (max-width:900px) {
    .navbar { padding:0 16px; }
    .nav-links { display:none; }
    .page { padding:18px 16px 32px; }
    .top-row { flex-direction:column; align-items:flex-start; gap:10px; }
    .stats-row { flex-wrap:wrap; }
    .stat-card { min-width:calc(50% - 7px); }
    .av-name { display:none; }
  }
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="logo-pill">
    <span class="logo-wordmark">PICEK</span>
    <span class="role-chip">Petugas</span>
  </div>

  <div class="nav-links">
    <a class="nav-link" href="dashboord">Dashboard</a>
    <a class="nav-link" href="peminjaman">Peminjaman</a>
    <a class="nav-link" href="pengembalian">Pengembalian</a>
    <a class="nav-link" href="katalogbuku">Katalog Buku</a>
    <a class="nav-link active" href="ulasanjay">Ulasan</a>
  </div>

  <div class="nav-right">

    <!-- NOTIF -->
    <div class="notif-wrap" id="notifWrap">
      <button class="notif-btn" id="notifBtn" title="Notifikasi">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
          <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
        </svg>
        <span class="notif-dot" id="notifDot"></span>
      </button>

      <div class="notif-panel" id="notifPanel">
        <div class="notif-head">
          <span class="notif-head-title">Notifikasi</span>
          <button class="notif-clear-btn" id="notifClear">Tandai semua dibaca</button>
        </div>
        <div id="notifList">
          <div class="notif-item unread">
            <div class="n-ic teal">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 3h12l1 18H5L6 3z"/><path d="M12 3v10l-3-2-3 2"/></svg>
            </div>
            <div>
              <div class="n-msg">Permintaan peminjaman dari <b>Reza Pratama</b> menunggu konfirmasi.</div>
              <div class="n-time">5 menit lalu</div>
            </div>
          </div>
          <div class="notif-item unread">
            <div class="n-ic red">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            </div>
            <div>
              <div class="n-msg">Stok buku <b>Filsafat Ilmu</b> hampir habis (5 tersisa).</div>
              <div class="n-time">30 menit lalu</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- PROFIL -->
    <div class="av-wrap" id="avWrap">
      <button class="av-btn" id="avBtn" type="button">
        <div class="av-img" id="navAvatar">PT</div>
        <span class="av-name">Petugas</span>
        <svg class="av-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
          <polyline points="6 9 12 15 18 9"/>
        </svg>
      </button>

      <div class="profile-menu">
        <div class="pm-role-info">
          <div class="pm-role-label">Masuk sebagai</div>
          <div class="pm-role-name">Budi Santoso</div>
          <span class="pm-role-chip">Petugas</span>
        </div>

        <button class="pm-item" type="button" onclick="location.href='profile-petugas'">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <path d="M20 21a8 8 0 0 0-16 0"/><circle cx="12" cy="7" r="4"/>
          </svg>
          Profile Saya
        </button>

        <button class="pm-item" id="btnEditProfile" type="button">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
          </svg>
          Edit Profil
        </button>

        <div class="pm-div"></div>

        <button class="pm-item danger" id="btnLogout" type="button">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
            <polyline points="16 17 21 12 16 7"/>
            <line x1="21" y1="12" x2="9" y2="12"/>
          </svg>
          Keluar
        </button>
      </div>
    </div>

  </div>
</nav>

<!-- PAGE -->
<div class="page">
  <div class="top-row">
    <span class="page-title">Ulasan Pengguna</span>
    <input class="search-input" id="searchInput" placeholder="Cari nama atau judul buku…" oninput="renderUlasan()"/>
  </div>

  <!-- STATS -->
  <div class="stats-row" id="statsRow"></div>

  <!-- FILTER -->
  <div class="filter-bar" id="filterBar">
    <span class="filter-label">Filter:</span>
  </div>

  <!-- LIST ULASAN -->
  <div class="ulasan-grid" id="ulasanGrid"></div>
</div>

<!-- MODAL HAPUS -->
<div class="lo-overlay" id="hapusOverlay">
  <div class="lo-modal">
    <div class="lo-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
        <polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/>
      </svg>
    </div>
    <h3>Hapus Ulasan?</h3>
    <p>Ulasan ini akan dihapus permanen dan tidak bisa dikembalikan.</p>
    <div class="lo-actions">
      <button class="lo-btn lo-cancel" id="btnHapusCancel">Batal</button>
      <button class="lo-btn lo-confirm" id="btnHapusConfirm">Ya, Hapus</button>
    </div>
  </div>
</div>

<!-- MODAL LOGOUT -->
<div class="lo-overlay" id="logoutOverlay">
  <div class="lo-modal">
    <div class="lo-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
        <polyline points="16 17 21 12 16 7"/>
        <line x1="21" y1="12" x2="9" y2="12"/>
      </svg>
    </div>
    <h3>Keluar dari Portal Petugas?</h3>
    <p>Sesi Anda akan diakhiri. Pastikan semua data peminjaman sudah disimpan sebelum keluar.</p>
    <div class="lo-actions">
      <button class="lo-btn lo-cancel" id="btnLogoutCancel">Batal</button>
      <button class="lo-btn lo-confirm" id="btnLogoutConfirm">Ya, Keluar</button>
    </div>
  </div>
</div>

<!-- MODAL EDIT PROFIL -->
<div class="modal-overlay" id="editProfileModal">
  <div class="modal-box">
    <div class="modal-title">Edit Profil</div>
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px;">
      <div class="av-img" id="profilePreview" style="width:48px;height:48px;font-size:15px">PT</div>
      <input type="file" id="editPhotoInput" accept="image/*">
    </div>
    <input class="modal-input" id="editNameInput" placeholder="Nama…" value="Budi Santoso" style="margin-bottom:10px">
    <input class="modal-input" id="editEmailInput" type="email" placeholder="Gmail…" value="budi@gmail.com" style="margin-bottom:10px">
    <input class="modal-input" id="editPasswordInput" type="password" placeholder="Password baru…" style="margin-bottom:10px">
    <div class="modal-actions">
      <button class="modal-btn modal-cancel" id="btnEditProfileCancel">Batal</button>
      <button class="modal-btn modal-confirm" id="btnEditProfileSave">Simpan</button>
    </div>
  </div>
</div>

<!-- TOAST -->
<div class="toast" id="toast">
  <span class="toast-icon" id="toastIcon"></span>
  <span id="toastMsg"></span>
</div>

<script>
let ulasanData = [
  { id:1, nama:"Rina Kusuma", inisial:"RK", buku:"Mikroekonomi: Pengantar, Konsep Dasar, dan Penerapan", rating:5, isi:"Bukunya sangat membantu! Penjelasan konsep dasar ekonomi sangat mudah dipahami bahkan untuk pemula. Sangat direkomendasikan.", waktu:"2 jam lalu", flagged:false },
  { id:2, nama:"Ahmad Fauzi", inisial:"AF", buku:"Same as Ever", rating:4, isi:"Konten buku ini luar biasa, banyak insight tentang psikologi keuangan. Terjemahan Bahasa Indonesia juga cukup baik dan enak dibaca.", waktu:"5 jam lalu", flagged:false },
  { id:3, nama:"Dewi Lestari", inisial:"DL", buku:"Sapiens: Riwayat Singkat Umat Manusia", rating:2, isi:"Jujur agak kecewa. Beberapa halaman kondisinya sudah kusam dan ada yang robek. Tolong dicek kondisi fisik bukunya sebelum dipinjamkan.", waktu:"Kemarin", flagged:true },
  { id:4, nama:"Bima Prakoso", inisial:"BP", buku:"Filsafat Ilmu: Sebuah Pengantar Populer", rating:5, isi:"Wajib baca buat mahasiswa filsafat! Penulisnya berhasil menyederhanakan konsep-konsep yang rumit menjadi sangat mudah dicerna.", waktu:"Kemarin", flagged:false },
  { id:5, nama:"Siti Rahayu", inisial:"SR", buku:"Pengantar Ilmu Ekonomi", rating:3, isi:"Isinya cukup lengkap tapi agak terlalu padat. Mungkin lebih cocok untuk yang sudah punya dasar ekonomi sebelumnya.", waktu:"2 hari lalu", flagged:false },
  { id:6, nama:"Reza Pratama", inisial:"RP", buku:"Machiavelli: The Prince", rating:1, isi:"Sangat buruk! Buku tidak sesuai deskripsi dan kondisi buku parah banget. Sudah lapor ke petugas tapi tidak ada respon sama sekali!!!", waktu:"3 hari lalu", flagged:true },
  { id:7, nama:"Maya Indah", inisial:"MI", buku:"Same as Ever", rating:4, isi:"Buku yang mengubah perspektif saya tentang uang dan keputusan finansial. Morgan Housel selalu menyampaikan ide dengan cara yang menarik.", waktu:"4 hari lalu", flagged:false },
  { id:8, nama:"Fajar Nugroho", inisial:"FN", buku:"Mikroekonomi: Pengantar, Konsep Dasar, dan Penerapan", rating:5, isi:"Referensi terbaik untuk kuliah ekonomi mikro. Contoh-contoh kasusnya relevan dengan kondisi Indonesia. Stok semoga selalu tersedia!", waktu:"5 hari lalu", flagged:false },
];

let activeFilter = "Semua";
let pendingHapusId = null;
let selectedProfilePhoto = null;

function escHtml(s){ return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }

function starsSVG(rating) {
  let html = '<div class="stars">';
  for (let i = 1; i <= 5; i++) {
    const filled = i <= rating;
    html += `<svg class="star ${filled ? 'filled' : 'empty'}" viewBox="0 0 24 24" fill="${filled ? '#FBBF24' : '#d1dde3'}" stroke="${filled ? '#F59E0B' : '#b8cdd4'}" stroke-width="1">
      <polygon points="12,2 15.09,8.26 22,9.27 17,14.14 18.18,21.02 12,17.77 5.82,21.02 7,14.14 2,9.27 8.91,8.26"/>
    </svg>`;
  }
  html += '</div>';
  return html;
}

function renderStats() {
  const total = ulasanData.length;
  const flagged = ulasanData.filter(u => u.flagged).length;
  const avgRating = (ulasanData.reduce((s, u) => s + u.rating, 0) / total).toFixed(1);
  const bintang5 = ulasanData.filter(u => u.rating === 5).length;

  document.getElementById('statsRow').innerHTML = `
    <div class="stat-card">
      <div class="stat-icon teal">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
          <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
        </svg>
      </div>
      <div>
        <div class="stat-num">${total}</div>
        <div class="stat-lbl">Total Ulasan</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon gold">
        <svg viewBox="0 0 24 24" fill="#FBBF24" stroke="#F59E0B" stroke-width="1.5">
          <polygon points="12,2 15.09,8.26 22,9.27 17,14.14 18.18,21.02 12,17.77 5.82,21.02 7,14.14 2,9.27 8.91,8.26"/>
        </svg>
      </div>
      <div>
        <div class="stat-num">${avgRating}</div>
        <div class="stat-lbl">Rata-rata Rating</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon blue">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
          <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
          <polyline points="22 4 12 14.01 9 11.01"/>
        </svg>
      </div>
      <div>
        <div class="stat-num">${bintang5}</div>
        <div class="stat-lbl">Ulasan Bintang 5</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon red">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
          <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
          <line x1="12" y1="9" x2="12" y2="13"/>
          <line x1="12" y1="17" x2="12.01" y2="17"/>
        </svg>
      </div>
      <div>
        <div class="stat-num">${flagged}</div>
        <div class="stat-lbl">Perlu Ditinjau</div>
      </div>
    </div>
  `;
}

function renderFilter() {
  const bar = document.getElementById('filterBar');
  bar.innerHTML = '<span class="filter-label">Filter:</span>';
  ["Semua", "Perlu Ditinjau", "Bintang 5", "Bintang 1–2"].forEach(f => {
    const btn = document.createElement('button');
    btn.className = 'pill ' + (activeFilter === f ? 'active' : 'default');
    btn.textContent = f;
    btn.onclick = () => { activeFilter = f; renderFilter(); renderUlasan(); };
    bar.appendChild(btn);
  });
}

function renderUlasan() {
  const q = document.getElementById('searchInput').value.toLowerCase();
  let data = [...ulasanData];

  if (activeFilter === "Perlu Ditinjau") data = data.filter(u => u.flagged);
  else if (activeFilter === "Bintang 5")  data = data.filter(u => u.rating === 5);
  else if (activeFilter === "Bintang 1–2") data = data.filter(u => u.rating <= 2);

  if (q) data = data.filter(u => u.nama.toLowerCase().includes(q) || u.buku.toLowerCase().includes(q));

  const grid = document.getElementById('ulasanGrid');

  if (data.length === 0) {
    grid.innerHTML = `
      <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
          <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
        </svg>
        Tidak ada ulasan yang sesuai filter.
      </div>`;
    return;
  }

  grid.innerHTML = data.map(u => `
    <div class="ulasan-card ${u.flagged ? 'flagged' : ''}" id="card-${u.id}">
      <div class="card-top">
        <div class="user-info">
          <div class="user-avatar">${escHtml(u.inisial)}</div>
          <div>
            <div class="user-name">${escHtml(u.nama)}</div>
            <div class="user-meta">${escHtml(u.waktu)}</div>
          </div>
        </div>
        <div class="card-right">
          ${u.flagged ? `<span class="flagged-badge"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg> Ditandai</span>` : ''}
          ${starsSVG(u.rating)}
          <span class="rating-num">${u.rating}/5</span>
        </div>
      </div>
      <div class="card-book">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
          <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
          <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
        </svg>
        ${escHtml(u.buku)}
      </div>
      <div class="card-body">${escHtml(u.isi)}</div>
      <div class="card-footer">
        <span class="card-time"></span>
        <div class="card-actions">
          ${u.flagged
            ? `<button class="btn-action btn-unflag" onclick="toggleFlag(${u.id})">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
                Batalkan Tandai
               </button>`
            : `<button class="btn-action btn-flag" onclick="toggleFlag(${u.id})">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/></svg>
                Tandai
               </button>`
          }
          <button class="btn-action btn-hapus" onclick="confirmHapus(${u.id})">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
              <polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/>
            </svg>
            Hapus
          </button>
        </div>
      </div>
    </div>
  `).join('');
}

function toggleFlag(id) {
  const u = ulasanData.find(x => x.id === id);
  if (!u) return;
  u.flagged = !u.flagged;
  renderStats();
  renderUlasan();
  showToast(u.flagged ? 'Ulasan ditandai untuk ditinjau.' : 'Tanda ditinjau dibatalkan.');
}

function confirmHapus(id) {
  pendingHapusId = id;
  document.getElementById('hapusOverlay').classList.add('open');
}

document.getElementById('btnHapusCancel').addEventListener('click', () => {
  pendingHapusId = null;
  document.getElementById('hapusOverlay').classList.remove('open');
});

document.getElementById('btnHapusConfirm').addEventListener('click', () => {
  if (pendingHapusId !== null) {
    ulasanData = ulasanData.filter(u => u.id !== pendingHapusId);
    pendingHapusId = null;
  }
  document.getElementById('hapusOverlay').classList.remove('open');
  renderStats();
  renderFilter();
  renderUlasan();
  showToast('Ulasan berhasil dihapus.');
});

document.getElementById('hapusOverlay').addEventListener('click', e => {
  if (e.target === document.getElementById('hapusOverlay')) {
    pendingHapusId = null;
    document.getElementById('hapusOverlay').classList.remove('open');
  }
});

// NOTIF
const notifBtn   = document.getElementById('notifBtn');
const notifPanel = document.getElementById('notifPanel');
const notifWrap  = document.getElementById('notifWrap');

notifBtn.addEventListener('click', e => { e.stopPropagation(); notifPanel.classList.toggle('open'); });
document.getElementById('notifClear').addEventListener('click', () => {
  document.querySelectorAll('.notif-item.unread').forEach(el => el.classList.remove('unread'));
  document.getElementById('notifDot').classList.add('hidden');
});

// PROFIL
const avWrap = document.getElementById('avWrap');
const avBtn  = document.getElementById('avBtn');

avBtn.addEventListener('click', e => { e.stopPropagation(); avWrap.classList.toggle('open'); });

document.addEventListener('click', e => {
  if (!notifWrap.contains(e.target)) notifPanel.classList.remove('open');
  if (!avWrap.contains(e.target)) avWrap.classList.remove('open');
});

// EDIT PROFIL
const editProfileModal = document.getElementById('editProfileModal');
const editPhotoInput   = document.getElementById('editPhotoInput');
const profilePreview   = document.getElementById('profilePreview');
const navAvatar        = document.getElementById('navAvatar');

document.getElementById('btnEditProfile').addEventListener('click', () => {
  avWrap.classList.remove('open');
  selectedProfilePhoto = null;
  editProfileModal.classList.add('show');
});

document.getElementById('btnEditProfileCancel').addEventListener('click', () => {
  editProfileModal.classList.remove('show');
});

editProfileModal.addEventListener('click', e => {
  if (e.target === editProfileModal) editProfileModal.classList.remove('show');
});

editPhotoInput.addEventListener('change', () => {
  const file = editPhotoInput.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = e => {
    selectedProfilePhoto = e.target.result;
    paintAvatar(profilePreview, selectedProfilePhoto);
  };
  reader.readAsDataURL(file);
});

document.getElementById('btnEditProfileSave').addEventListener('click', () => {
  const name  = document.getElementById('editNameInput').value.trim();
  const email = document.getElementById('editEmailInput').value.trim();
  if (!name) { alert('Nama tidak boleh kosong'); return; }
  if (!email.endsWith('@gmail.com')) { alert('Email harus Gmail'); return; }
  document.querySelector('.av-name').textContent = name;
  if (selectedProfilePhoto) {
    paintAvatar(navAvatar, selectedProfilePhoto);
    paintAvatar(profilePreview, selectedProfilePhoto);
  }
  document.getElementById('editPasswordInput').value = '';
  editProfileModal.classList.remove('show');
  showToast('Profil berhasil diperbarui!');
});

// LOGOUT
document.getElementById('btnLogout').addEventListener('click', () => {
  avWrap.classList.remove('open');
  document.getElementById('logoutOverlay').classList.add('open');
});

document.getElementById('btnLogoutCancel').addEventListener('click', () => {
  document.getElementById('logoutOverlay').classList.remove('open');
});

document.getElementById('btnLogoutConfirm').addEventListener('click', () => {
  location.href = 'login';
});

document.getElementById('logoutOverlay').addEventListener('click', e => {
  if (e.target === document.getElementById('logoutOverlay'))
    document.getElementById('logoutOverlay').classList.remove('open');
});

// ESC
document.addEventListener('keydown', e => {
  if (e.key === 'Escape') {
    editProfileModal.classList.remove('show');
    document.getElementById('logoutOverlay').classList.remove('open');
    document.getElementById('hapusOverlay').classList.remove('open');
    notifPanel.classList.remove('open');
    avWrap.classList.remove('open');
  }
});

function paintAvatar(el, photo) {
  el.style.backgroundImage = `url('${photo}')`;
  el.style.backgroundSize = 'cover';
  el.style.backgroundPosition = 'center';
  el.textContent = '';
}

function showToast(msg, success = true) {
  const toast = document.getElementById('toast');
  document.getElementById('toastMsg').textContent = msg;
  document.getElementById('toastIcon').innerHTML = success
    ? `<svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.4" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>`
    : `<svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>`;
  toast.classList.add('show');
  setTimeout(() => toast.classList.remove('show'), 2800);
}

renderStats();
renderFilter();
renderUlasan();
</script>
</body>
</html>