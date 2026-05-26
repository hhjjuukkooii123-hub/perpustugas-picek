<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<title>PICEK — Katalog Buku</title>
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
    display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;
  }

  .page-title { font-family:'Playfair Display',serif; font-size:22px; color:var(--gd); }

  /* search bar untuk petugas (ganti tambah buku) */
  .search-wrap {
    display:flex; align-items:center; gap:10px;
  }

  .search-input {
    border:1.5px solid var(--ln); border-radius:8px;
    padding:9px 14px 9px 38px; font-size:13px; font-family:'Plus Jakarta Sans',sans-serif;
    color:#1e3828; outline:none; width:240px; background:#fff;
    transition:border-color .18s;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23637a84' stroke-width='2' stroke-linecap='round'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cline x1='21' y1='21' x2='16.65' y2='16.65'/%3E%3C/svg%3E");
    background-repeat:no-repeat; background-position:11px center;
  }

  .search-input:focus { border-color:var(--gl); }

  .filter-row { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:16px; align-items:center; }
  .filter-label { font-size:13px; font-weight:600; color:#4a6358; margin-right:4px; }

  .pill {
    padding:6px 16px; border-radius:32px; font-size:12.5px; font-weight:600;
    transition:opacity .18s, transform .14s, background .2s, color .2s;
  }

  .pill:hover { opacity:.85; transform:scale(1.03); }
  .pill.active { background:var(--acc); color:var(--gd); box-shadow:0 3px 8px rgba(56,201,176,.3); }
  .pill.default { background:#cde4ee; color:var(--gm); }

  /* ── TABLE ── */
  .table-wrap {
    background:var(--gm); border-radius:12px;
    overflow:hidden; box-shadow:0 2px 12px rgba(20,58,74,.18); margin-bottom:24px;
    position:relative;
  }

  /* accent strip kiri */
  .table-wrap::before {
    content:""; position:absolute; left:0; top:0; bottom:0;
    width:3px; background:var(--acc);
  }

  table { width:100%; border-collapse:collapse; }
  thead tr { background:var(--gd); }

  th {
    padding:13px 16px; text-align:left; font-size:12px; font-weight:600;
    color:rgba(255,255,255,.6); text-transform:uppercase; letter-spacing:.07em; white-space:nowrap;
  }

  th:last-child { text-align:center; }
  tbody tr { border-bottom:1px solid rgba(255,255,255,.08); transition:background .14s; }
  tbody tr:last-child { border-bottom:none; }
  tbody tr:hover { background:rgba(255,255,255,.05); }
  td { padding:14px 16px; font-size:13.5px; color:#fff; vertical-align:middle; }
  td:last-child { text-align:center; }

  .isbn-text { font-size:12px; color:rgba(255,255,255,.75); font-family:monospace; letter-spacing:.03em; }

  .stock-badge { display:inline-flex; align-items:center; gap:6px; font-size:13px; font-weight:600; }
  .stock-bar   { width:48px; height:5px; background:rgba(255,255,255,.2); border-radius:10px; overflow:hidden; }
  .stock-fill  { height:100%; background:var(--acc); border-radius:10px; }

  /* stock rendah */
  .stock-low .stock-fill { background:var(--red); }
  .stock-low .stock-num  { color:#FF7A6B; }

  .kategori-chip {
    display:inline-block; padding:3px 10px;
    background:rgba(56,201,176,.15); border-radius:20px;
    font-size:11.5px; color:rgba(255,255,255,.9);
    border:1px solid rgba(56,201,176,.25);
  }

  /* petugas: hanya tombol lihat detail, tidak ada edit/hapus */
  .btn-detail {
    display:inline-flex; align-items:center; gap:5px;
    padding:6px 12px; border-radius:7px;
    background:rgba(56,201,176,.15); border:1px solid rgba(56,201,176,.3);
    color:var(--acc); font-size:12px; font-weight:600;
    transition:background .15s;
  }

  .btn-detail:hover { background:rgba(56,201,176,.28); }
  .btn-detail svg { width:13px; height:13px; }

  .empty-row td { text-align:center; padding:32px; color:rgba(255,255,255,.45); font-style:italic; font-size:14px; }

  /* ── PANEL BAWAH — info kategori read-only ── */
  .bottom-panels { display:flex; gap:18px; }

  .kategori-panel {
    flex:1; background:var(--gm); border-radius:12px;
    box-shadow:0 2px 10px rgba(20,58,74,.18); padding:22px 26px; color:#fff;
  }

  .kategori-top { display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; }
  .kategori-title { font-family:'Playfair Display',serif; font-size:19px; }

  /* label readonly */
  .readonly-badge {
    font-size:11px; font-weight:600; color:rgba(255,255,255,.45);
    background:rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.15);
    border-radius:20px; padding:4px 10px;
  }

  .table-head-k {
    display:flex; justify-content:space-between;
    padding-bottom:10px; border-bottom:1px solid rgba(255,255,255,.2);
    font-size:11px; font-weight:600; color:rgba(255,255,255,.5);
    text-transform:uppercase; letter-spacing:.08em; margin-bottom:4px;
  }

  .k-row {
    display:flex; justify-content:space-between; align-items:center;
    padding:13px 10px; border-bottom:1px solid rgba(255,255,255,.08);
    border-radius:6px; transition:background .15s; cursor:pointer;
  }

  .k-row:last-child { border-bottom:none; }
  .k-row:hover { background:rgba(255,255,255,.07); }
  .k-row.active-kat { background:rgba(56,201,176,.12); border-left:3px solid var(--acc); padding-left:7px; }
  .k-name  { font-size:15px; font-weight:500; }
  .k-count { font-size:12px; color:rgba(255,255,255,.5); }

  /* ── MODAL DETAIL BUKU ── */
  .modal-overlay {
    position:fixed; inset:0; background:rgba(0,0,0,.55);
    display:flex; align-items:center; justify-content:center;
    z-index:1000; opacity:0; pointer-events:none; transition:opacity .2s; padding:20px;
  }

  .modal-overlay.open { opacity:1; pointer-events:all; }

  .modal {
    background:#fff; border-radius:16px; padding:32px 36px;
    width:480px; max-width:95vw;
    box-shadow:0 20px 60px rgba(0,0,0,.25);
    transform:translateY(20px); transition:transform .25s ease; position:relative;
  }

  .modal-overlay.open .modal { transform:translateY(0); }

  .modal-title { font-family:'Playfair Display',serif; font-size:22px; color:var(--gd); margin-bottom:20px; }
  .modal-close { position:absolute; top:16px; right:18px; background:none; font-size:20px; color:#8aaa96; line-height:1; }
  .modal-close:hover { color:var(--red); }

  .detail-row { display:flex; gap:14px; margin-bottom:14px; flex-wrap:wrap; }
  .detail-field { flex:1; min-width:140px; }
  .detail-label { font-size:11px; font-weight:700; color:#4a6358; text-transform:uppercase; letter-spacing:.06em; margin-bottom:4px; }
  .detail-val   { font-size:14px; color:#1e3828; font-weight:500; }

  .detail-chip {
    display:inline-block; padding:3px 12px;
    background:var(--gp); color:var(--gm);
    border-radius:20px; font-size:13px; font-weight:600;
  }

  .stock-detail { display:flex; align-items:center; gap:10px; }
  .stock-detail-bar { flex:1; height:8px; background:#dde8e2; border-radius:10px; overflow:hidden; }
  .stock-detail-fill { height:100%; background:var(--acc); border-radius:10px; transition:width .4s; }
  .stock-detail-fill.low { background:var(--red); }

  .modal-footer { margin-top:24px; display:flex; justify-content:flex-end; }
  .btn-tutup { padding:10px 22px; border-radius:8px; background:#eef4f7; border:1.5px solid var(--ln); color:#4a6358; font-size:14px; font-weight:600; }
  .btn-tutup:hover { background:#d8eaf3; }

  /* ── EDIT PROFIL MODAL ── */
  .modal-overlay.show { opacity:1; pointer-events:all; }

  .modal-box {
    width:360px; padding:26px 28px; border-radius:14px;
    background:#fff; box-shadow:0 12px 40px rgba(0,0,0,.2);
  }

  .modal-box .modal-title { font-size:18px; margin-bottom:16px; }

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

  /* ── LOGOUT ── */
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
    .table-wrap { overflow-x:auto; }
    table { min-width:700px; }
    .bottom-panels { flex-direction:column; }
    .av-name { display:none; }
    .search-input { width:180px; }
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
    <a class="nav-link active" href="katalogbuku">Katalog Buku</a>
    <a class="nav-link" href="ulasanjay">Ulasan</a>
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
    <span class="page-title">Katalog Buku</span>
    <!-- Petugas tidak bisa tambah buku, diganti search -->
    <div class="search-wrap">
      <input class="search-input" id="searchInput" placeholder="Cari judul atau penulis…" oninput="render()"/>
    </div>
  </div>

  <div class="filter-row" id="filterRow">
    <span class="filter-label">Kategori:</span>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th style="width:30%">Judul Buku</th>
          <th>ISBN</th>
          <th>Penulis</th>
          <th>Stok</th>
          <th>Kategori</th>
          <th>Detail</th>
        </tr>
      </thead>
      <tbody id="tableBody"></tbody>
    </table>
  </div>

  <!-- Kategori — read only, petugas hanya bisa lihat -->
  <div class="bottom-panels">
    <div class="kategori-panel">
      <div class="kategori-top">
        <div class="kategori-title">Kategori Buku</div>
        <span class="readonly-badge">Hanya Lihat</span>
      </div>
      <div class="table-head-k">
        <span>Nama Kategori</span>
        <span>Jumlah Buku</span>
      </div>
      <div id="kategoriList"></div>
    </div>
  </div>
</div>

<!-- MODAL DETAIL BUKU -->
<div class="modal-overlay" id="detailOverlay">
  <div class="modal">
    <button class="modal-close" onclick="closeDetail()">✕</button>
    <div class="modal-title" id="detailJudul">—</div>

    <div class="detail-row">
      <div class="detail-field">
        <div class="detail-label">ISBN</div>
        <div class="detail-val" id="detailIsbn" style="font-family:monospace;font-size:13px">—</div>
      </div>
      <div class="detail-field">
        <div class="detail-label">Penulis</div>
        <div class="detail-val" id="detailPenulis">—</div>
      </div>
    </div>

    <div class="detail-row">
      <div class="detail-field">
        <div class="detail-label">Kategori</div>
        <div class="detail-val"><span class="detail-chip" id="detailKat">—</span></div>
      </div>
      <div class="detail-field">
        <div class="detail-label">Stok Tersedia / Total</div>
        <div class="detail-val" id="detailStockNum">—</div>
      </div>
    </div>

    <div class="detail-label" style="margin-bottom:6px">Ketersediaan</div>
    <div class="stock-detail">
      <div class="stock-detail-bar">
        <div class="stock-detail-fill" id="detailStockBar" style="width:0%"></div>
      </div>
      <span id="detailStockPct" style="font-size:12px;color:#4a6358;font-weight:600"></span>
    </div>

    <div class="modal-footer">
      <button class="btn-tutup" onclick="closeDetail()">Tutup</button>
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

<!-- TOAST -->
<div class="toast" id="toast">
  <span class="toast-icon" id="toastIcon"></span>
  <span id="toastMsg"></span>
</div>

<script>
let categories = [
  "Bisnis dan Ekonomi",
  "Politik",
  "Memoar Pribadi",
  "Filsafat"
];

let books = [
  { id:1, judul:"Mikroekonomi: Pengantar, Konsep Dasar, dan Penerapan", isbn:"978-602-446-243-7", penulis:"Anugerah Surya Pratama", stockA:15, stockT:200, kategori:"Bisnis dan Ekonomi" },
  { id:2, judul:"Pengantar Ilmu Ekonomi", isbn:"978-623-315-465-9", penulis:"Rozaini, dkk.", stockA:12, stockT:200, kategori:"Bisnis dan Ekonomi" },
  { id:3, judul:"Same as Ever", isbn:"978-623-00-5616-1", penulis:"Morgan Housel", stockA:17, stockT:200, kategori:"Bisnis dan Ekonomi" },
  { id:4, judul:"Machiavelli: The Prince", isbn:"978-012-345-678-9", penulis:"Niccolo Machiavelli", stockA:8, stockT:50, kategori:"Politik" },
  { id:5, judul:"Sapiens: Riwayat Singkat Umat Manusia", isbn:"978-602-430-013-5", penulis:"Yuval Noah Harari", stockA:22, stockT:100, kategori:"Memoar Pribadi" },
  { id:6, judul:"Filsafat Ilmu: Sebuah Pengantar Populer", isbn:"978-979-605-190-0", penulis:"Jujun S. Suriasumantri", stockA:5, stockT:80, kategori:"Filsafat" },
];

let activeCategory = "Bisnis dan Ekonomi";
let selectedProfilePhoto = null;

function escHtml(s){ return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }

function render() {
  renderPills();
  renderTable();
  renderKategori();
}

function renderPills() {
  const row = document.getElementById('filterRow');
  row.innerHTML = '<span class="filter-label">Kategori:</span>';
  ["Semua", ...categories].forEach(kat => {
    const btn = document.createElement('button');
    btn.className = 'pill ' + (activeCategory === kat ? 'active' : 'default');
    btn.textContent = kat;
    btn.onclick = () => { activeCategory = kat; render(); };
    row.appendChild(btn);
  });
}

function renderTable() {
  const tbody = document.getElementById('tableBody');
  const q = document.getElementById('searchInput').value.toLowerCase();

  let filtered = activeCategory === "Semua" ? books : books.filter(b => b.kategori === activeCategory);
  if (q) filtered = filtered.filter(b => b.judul.toLowerCase().includes(q) || b.penulis.toLowerCase().includes(q));

  if (filtered.length === 0) {
    tbody.innerHTML = '<tr class="empty-row"><td colspan="6">Tidak ada buku ditemukan.</td></tr>';
    return;
  }

  tbody.innerHTML = filtered.map(b => {
    const pct = Math.max(0, Math.min(100, Math.round((b.stockA / b.stockT) * 100)));
    const lowStock = pct <= 15;
    return `
      <tr>
        <td>${escHtml(b.judul)}</td>
        <td><span class="isbn-text">${escHtml(b.isbn)}</span></td>
        <td>${escHtml(b.penulis)}</td>
        <td>
          <div class="stock-badge ${lowStock ? 'stock-low' : ''}">
            <span class="stock-num">${b.stockA}/${b.stockT}</span>
            <div class="stock-bar"><div class="stock-fill" style="width:${pct}%"></div></div>
          </div>
        </td>
        <td><span class="kategori-chip">${escHtml(b.kategori)}</span></td>
        <td>
          <button class="btn-detail" onclick="openDetail(${b.id})">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
              <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            Detail
          </button>
        </td>
      </tr>`;
  }).join('');
}

function renderKategori() {
  const list = document.getElementById('kategoriList');
  list.innerHTML = categories.map((kat) => {
    const count = books.filter(b => b.kategori === kat).length;
    return `
      <div class="k-row ${activeCategory === kat ? 'active-kat' : ''}" onclick="setKat('${kat.replace(/'/g,"\\'")}')">
        <span class="k-name">${escHtml(kat)}</span>
        <span class="k-count">${count} buku</span>
      </div>`;
  }).join('');
}

function setKat(kat) { activeCategory = kat; render(); }

// MODAL DETAIL
function openDetail(id) {
  const b = books.find(x => x.id === id);
  if (!b) return;
  const pct = Math.max(0, Math.min(100, Math.round((b.stockA / b.stockT) * 100)));
  const low = pct <= 15;

  document.getElementById('detailJudul').textContent = b.judul;
  document.getElementById('detailIsbn').textContent   = b.isbn;
  document.getElementById('detailPenulis').textContent = b.penulis;
  document.getElementById('detailKat').textContent    = b.kategori;
  document.getElementById('detailStockNum').textContent = `${b.stockA} tersedia dari ${b.stockT} total`;
  document.getElementById('detailStockBar').style.width = pct + '%';
  document.getElementById('detailStockBar').className = 'stock-detail-fill' + (low ? ' low' : '');
  document.getElementById('detailStockPct').textContent = pct + '%';

  document.getElementById('detailOverlay').classList.add('open');
}

function closeDetail() { document.getElementById('detailOverlay').classList.remove('open'); }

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

// DETAIL overlay klik luar
document.getElementById('detailOverlay').addEventListener('click', e => {
  if (e.target === document.getElementById('detailOverlay')) closeDetail();
});

// ESC
document.addEventListener('keydown', e => {
  if (e.key === 'Escape') {
    closeDetail();
    editProfileModal.classList.remove('show');
    document.getElementById('logoutOverlay').classList.remove('open');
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

render();
</script>
</body>
</html>
