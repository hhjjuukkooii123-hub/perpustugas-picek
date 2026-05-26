<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<title>PICEK — Peminjaman</title>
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

  /* ── NAVBAR (IDENTIK 100%) ── */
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

  /* ── MODAL EDIT PROFIL ── */
  .modal-overlay {
    position:fixed; inset:0; background:rgba(0,0,0,.55);
    display:flex; align-items:center; justify-content:center;
    z-index:1000; opacity:0; pointer-events:none; transition:opacity .2s; padding:20px;
  }
  .modal-overlay.open, .modal-overlay.show { opacity:1; pointer-events:all; }

  .modal-box {
    width:360px; padding:26px 28px; border-radius:14px;
    background:#fff; box-shadow:0 12px 40px rgba(0,0,0,.2);
  }

  .modal-box .modal-title {
    font-family:'Playfair Display',serif; font-size:18px; color:var(--gd); margin-bottom:16px;
  }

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

  /* ════════════════════════════════════
     PAGE — PEMINJAMAN
  ════════════════════════════════════ */
  .page { padding:24px 40px 40px; }

  .top-row {
    display:flex; justify-content:space-between; align-items:center; margin-bottom:18px;
  }

  .page-title { font-family:'Playfair Display',serif; font-size:22px; color:var(--gd); }

  .top-actions { display:flex; align-items:center; gap:10px; }

  .search-input {
    border:1.5px solid var(--ln); border-radius:8px;
    padding:9px 14px 9px 38px; font-size:13px; font-family:'Plus Jakarta Sans',sans-serif;
    color:#1e3828; outline:none; width:240px; background:#fff;
    transition:border-color .18s;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23637a84' stroke-width='2' stroke-linecap='round'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cline x1='21' y1='21' x2='16.65' y2='16.65'/%3E%3C/svg%3E");
    background-repeat:no-repeat; background-position:11px center;
  }

  .search-input:focus { border-color:var(--gl); }

  /* stat cards */
  .stat-row { display:flex; gap:14px; margin-bottom:20px; }

  .stat-card {
    flex:1; background:var(--gm); border-radius:12px; padding:18px 20px;
    box-shadow:0 2px 10px rgba(20,58,74,.15); position:relative; overflow:hidden;
  }

  .stat-card::after {
    content:""; position:absolute; right:-14px; top:-14px;
    width:70px; height:70px; border-radius:50%;
    background:rgba(255,255,255,.06);
  }

  .stat-label { font-size:11px; font-weight:700; color:rgba(255,255,255,.5); text-transform:uppercase; letter-spacing:.07em; margin-bottom:6px; }
  .stat-val   { font-size:26px; font-weight:700; color:#fff; font-family:'Playfair Display',serif; }
  .stat-sub   { font-size:12px; color:rgba(255,255,255,.5); margin-top:4px; }

  .stat-card.warn .stat-val { color:#FBBF24; }
  .stat-card.danger .stat-val { color:#FF7A6B; }

  /* filter tabs */
  .tab-row { display:flex; gap:8px; margin-bottom:16px; flex-wrap:wrap; }

  .tab-btn {
    padding:7px 18px; border-radius:32px; font-size:12.5px; font-weight:600;
    transition:all .18s; background:#cde4ee; color:var(--gm); border:none;
  }

  .tab-btn:hover { opacity:.85; }
  .tab-btn.active { background:var(--acc); color:var(--gd); box-shadow:0 3px 8px rgba(56,201,176,.3); }

  /* table */
  .table-wrap {
    background:var(--gm); border-radius:12px;
    overflow:hidden; box-shadow:0 2px 12px rgba(20,58,74,.18);
    position:relative; margin-bottom:24px;
  }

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

  .empty-row td { text-align:center; padding:32px; color:rgba(255,255,255,.45); font-style:italic; font-size:14px; }

  /* status badge */
  .status-badge {
    display:inline-flex; align-items:center; gap:5px;
    padding:4px 11px; border-radius:20px; font-size:12px; font-weight:700;
  }

  .status-badge::before {
    content:""; width:6px; height:6px; border-radius:50%; flex-shrink:0;
  }

  .status-menunggu { background:rgba(251,191,36,.15); color:#FBBF24; border:1px solid rgba(251,191,36,.3); }
  .status-menunggu::before { background:#FBBF24; }

  .status-dipinjam { background:rgba(56,201,176,.15); color:var(--acc); border:1px solid rgba(56,201,176,.3); }
  .status-dipinjam::before { background:var(--acc); }

  .status-terlambat { background:rgba(224,60,42,.15); color:#FF7A6B; border:1px solid rgba(224,60,42,.3); }
  .status-terlambat::before { background:#FF7A6B; }

  .status-selesai { background:rgba(255,255,255,.08); color:rgba(255,255,255,.5); border:1px solid rgba(255,255,255,.15); }
  .status-selesai::before { background:rgba(255,255,255,.4); }

  /* action buttons */
  .btn-set { display:inline-flex; align-items:center; gap:5px; }

  .btn-act {
    display:inline-flex; align-items:center; gap:4px;
    padding:6px 11px; border-radius:7px; font-size:12px; font-weight:600;
    transition:background .15s; margin:0 2px;
  }

  .btn-act svg { width:12px; height:12px; flex-shrink:0; }

  .btn-konfirmasi {
    background:rgba(56,201,176,.15); border:1px solid rgba(56,201,176,.3); color:var(--acc);
  }
  .btn-konfirmasi:hover { background:rgba(56,201,176,.28); }

  .btn-tolak {
    background:rgba(224,60,42,.12); border:1px solid rgba(224,60,42,.25); color:#FF7A6B;
  }
  .btn-tolak:hover { background:rgba(224,60,42,.22); }

  .btn-detail {
    background:rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.18); color:rgba(255,255,255,.7);
  }
  .btn-detail:hover { background:rgba(255,255,255,.15); }

  .btn-kembali {
    background:rgba(56,201,176,.15); border:1px solid rgba(56,201,176,.3); color:var(--acc);
  }
  .btn-kembali:hover { background:rgba(56,201,176,.28); }

  /* ── MODAL DETAIL PEMINJAMAN ── */
  .modal {
    background:#fff; border-radius:16px; padding:32px 36px;
    width:500px; max-width:95vw;
    box-shadow:0 20px 60px rgba(0,0,0,.25);
    transform:translateY(20px); transition:transform .25s ease; position:relative;
  }

  .modal-overlay.open .modal { transform:translateY(0); }
  .modal-title-d { font-family:'Playfair Display',serif; font-size:20px; color:var(--gd); margin-bottom:20px; }
  .modal-close { position:absolute; top:16px; right:18px; background:none; font-size:20px; color:#8aaa96; line-height:1; }
  .modal-close:hover { color:var(--red); }

  .detail-row { display:flex; gap:14px; margin-bottom:14px; flex-wrap:wrap; }
  .detail-field { flex:1; min-width:140px; }
  .detail-label { font-size:11px; font-weight:700; color:#4a6358; text-transform:uppercase; letter-spacing:.06em; margin-bottom:4px; }
  .detail-val   { font-size:14px; color:#1e3828; font-weight:500; }
  .detail-chip  {
    display:inline-block; padding:3px 12px;
    background:var(--gp); color:var(--gm);
    border-radius:20px; font-size:13px; font-weight:600;
  }

  .modal-divider { height:1px; background:#e4f2f8; margin:16px 0; }

  .modal-footer { margin-top:22px; display:flex; justify-content:flex-end; gap:10px; }
  .btn-tutup { padding:10px 22px; border-radius:8px; background:#eef4f7; border:1.5px solid var(--ln); color:#4a6358; font-size:14px; font-weight:600; }
  .btn-tutup:hover { background:#d8eaf3; }
  .btn-confirm-modal { padding:10px 20px; border-radius:8px; background:var(--gm); color:#fff; font-size:14px; font-weight:600; }
  .btn-confirm-modal:hover { background:var(--gl); }

  /* konfirmasi modal */
  .confirm-modal {
    background:#fff; border-radius:14px; padding:28px;
    width:380px; max-width:95vw;
    box-shadow:0 20px 60px rgba(0,0,0,.25);
    transform:translateY(20px); transition:transform .25s ease;
  }

  .modal-overlay.open .confirm-modal { transform:translateY(0); }

  .confirm-icon {
    width:44px; height:44px; border-radius:50%;
    display:flex; align-items:center; justify-content:center; margin-bottom:14px;
  }

  .confirm-icon.teal { background:#E0F7F3; color:var(--gm); }
  .confirm-icon.red  { background:#FDECEA; color:var(--red); }
  .confirm-icon svg  { width:22px; height:22px; }
  .confirm-modal h3  { font-size:16px; font-weight:700; color:#17231C; margin-bottom:6px; }
  .confirm-modal p   { font-size:13.5px; color:#59645E; line-height:1.55; }

  .c-actions { display:flex; justify-content:flex-end; gap:9px; margin-top:20px; }
  .c-btn { border-radius:8px; min-height:38px; padding:0 16px; font-size:13px; font-weight:700; }
  .c-cancel  { background:#EEF1EF; color:#344039; }
  .c-ok-teal { background:var(--gm); color:#fff; }
  .c-ok-teal:hover { background:var(--gl); }
  .c-ok-red  { background:var(--red); color:#fff; }
  .c-ok-red:hover { opacity:.88; }

  @media (max-width:900px) {
    .navbar { padding:0 16px; }
    .nav-links { display:none; }
    .page { padding:18px 16px 32px; }
    .top-row { flex-direction:column; align-items:flex-start; gap:10px; }
    .stat-row { flex-wrap:wrap; }
    .stat-card { min-width:calc(50% - 7px); }
    .table-wrap { overflow-x:auto; }
    table { min-width:750px; }
    .av-name { display:none; }
    .search-input { width:180px; }
  }
</style>
</head>
<body>

<!-- NAVBAR (identik dengan katalog) -->
<nav class="navbar">
  <div class="logo-pill">
    <span class="logo-wordmark">PICEK</span>
    <span class="role-chip">Petugas</span>
  </div>

  <div class="nav-links">
    <a class="nav-link" href="dashboord">Dashboard</a>
    <a class="nav-link active" href="peminjaman">Peminjaman</a>
    <a class="nav-link" href="pengembalian">Pengembalian</a>
    <a class="nav-link" href="katalogbuku">Katalog Buku</a>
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
    <span class="page-title">Peminjaman</span>
    <div class="top-actions">
      <input class="search-input" id="searchInput" placeholder="Cari nama atau judul buku…" oninput="render()"/>
    </div>
  </div>

  <!-- STAT CARDS -->
  <div class="stat-row" id="statRow"></div>

  <!-- FILTER TABS -->
  <div class="tab-row" id="tabRow"></div>

  <!-- TABLE -->
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Peminjam</th>
          <th>Judul Buku</th>
          <th>Tgl Pinjam</th>
          <th>Tgl Kembali</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody id="tableBody"></tbody>
    </table>
  </div>
</div>

<!-- MODAL DETAIL PEMINJAMAN -->
<div class="modal-overlay" id="detailOverlay">
  <div class="modal">
    <button class="modal-close" onclick="closeDetail()">✕</button>
    <div class="modal-title-d">Detail Peminjaman</div>

    <div class="detail-row">
      <div class="detail-field">
        <div class="detail-label">Nama Peminjam</div>
        <div class="detail-val" id="dNama">—</div>
      </div>
      <div class="detail-field">
        <div class="detail-label">ID Anggota</div>
        <div class="detail-val" id="dId" style="font-family:monospace;font-size:13px">—</div>
      </div>
    </div>

    <div class="detail-row">
      <div class="detail-field">
        <div class="detail-label">Judul Buku</div>
        <div class="detail-val" id="dJudul">—</div>
      </div>
      <div class="detail-field">
        <div class="detail-label">ISBN</div>
        <div class="detail-val" id="dIsbn" style="font-family:monospace;font-size:12px">—</div>
      </div>
    </div>

    <div class="modal-divider"></div>

    <div class="detail-row">
      <div class="detail-field">
        <div class="detail-label">Tanggal Pinjam</div>
        <div class="detail-val" id="dPinjam">—</div>
      </div>
      <div class="detail-field">
        <div class="detail-label">Tanggal Kembali</div>
        <div class="detail-val" id="dKembali">—</div>
      </div>
    </div>

    <div class="detail-row">
      <div class="detail-field">
        <div class="detail-label">Status</div>
        <div class="detail-val"><span id="dStatus">—</span></div>
      </div>
      <div class="detail-field">
        <div class="detail-label">Denda</div>
        <div class="detail-val" id="dDenda">—</div>
      </div>
    </div>

    <div class="detail-row">
      <div class="detail-field" style="flex:unset;width:100%">
        <div class="detail-label">Catatan</div>
        <div class="detail-val" id="dCatatan">—</div>
      </div>
    </div>

    <div class="modal-footer" id="detailFooter"></div>
  </div>
</div>

<!-- MODAL KONFIRMASI / TOLAK -->
<div class="modal-overlay" id="confirmOverlay">
  <div class="confirm-modal">
    <div class="confirm-icon" id="confirmIcon">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
    </div>
    <h3 id="confirmTitle">Konfirmasi Peminjaman?</h3>
    <p id="confirmMsg">Apakah kamu yakin ingin mengkonfirmasi peminjaman ini?</p>
    <div class="c-actions">
      <button class="c-btn c-cancel" onclick="closeConfirm()">Batal</button>
      <button class="c-btn c-ok-teal" id="confirmOkBtn">Ya, Konfirmasi</button>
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
/* ══════════════════════════════════
   DATA
══════════════════════════════════ */
let loans = [
  { id:1, nama:"Reza Pratama",    anggotaId:"MBR-0021", judul:"Sapiens: Riwayat Singkat Umat Manusia",      isbn:"978-602-430-013-5", tglPinjam:"2025-05-01", tglKembali:"2025-05-15", status:"menunggu",  denda:0,     catatan:"Permintaan pertama bulan ini." },
  { id:2, nama:"Siti Nurhaliza",  anggotaId:"MBR-0034", judul:"Pengantar Ilmu Ekonomi",                    isbn:"978-623-315-465-9", tglPinjam:"2025-04-20", tglKembali:"2025-05-04", status:"terlambat", denda:14000, catatan:"Sudah dihubungi via WA." },
  { id:3, nama:"Andi Firmansyah", anggotaId:"MBR-0017", judul:"Same as Ever",                              isbn:"978-623-00-5616-1", tglPinjam:"2025-04-28", tglKembali:"2025-05-12", status:"dipinjam",  denda:0,     catatan:"-" },
  { id:4, nama:"Dewi Rahmawati",  anggotaId:"MBR-0055", judul:"Machiavelli: The Prince",                   isbn:"978-012-345-678-9", tglPinjam:"2025-04-15", tglKembali:"2025-04-29", status:"selesai",   denda:0,     catatan:"Dikembalikan tepat waktu." },
  { id:5, nama:"Bima Saputra",    anggotaId:"MBR-0042", judul:"Filsafat Ilmu: Sebuah Pengantar Populer",   isbn:"978-979-605-190-0", tglPinjam:"2025-05-03", tglKembali:"2025-05-17", status:"menunggu",  denda:0,     catatan:"-" },
  { id:6, nama:"Linda Wulandari", anggotaId:"MBR-0061", judul:"Mikroekonomi: Pengantar, Konsep Dasar",     isbn:"978-602-446-243-7", tglPinjam:"2025-05-02", tglKembali:"2025-05-16", status:"dipinjam",  denda:0,     catatan:"-" },
  { id:7, nama:"Hendra Gunawan",  anggotaId:"MBR-0028", judul:"Same as Ever",                              isbn:"978-623-00-5616-1", tglPinjam:"2025-03-10", tglKembali:"2025-03-24", status:"selesai",   denda:0,     catatan:"-" },
];

const TABS = ["Semua", "Menunggu", "Dipinjam", "Terlambat", "Selesai"];
let activeTab = "Semua";
let pendingAction = null; // { type:'konfirmasi'|'tolak'|'kembali', id }
let selectedProfilePhoto = null;

/* ══════════════════════════════════
   UTILS
══════════════════════════════════ */
function esc(s){ return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }

function fmtDate(d) {
  if (!d || d === '-') return '-';
  const [y,m,dy] = d.split('-');
  const months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
  return `${+dy} ${months[+m-1]} ${y}`;
}

function fmtRupiah(n) {
  if (!n || n === 0) return '<span style="color:rgba(255,255,255,.45)">Tidak ada</span>';
  return 'Rp ' + n.toLocaleString('id-ID');
}

function fmtRupiahPlain(n) {
  return n === 0 ? 'Tidak ada' : 'Rp ' + n.toLocaleString('id-ID');
}

/* ══════════════════════════════════
   STATS
══════════════════════════════════ */
function renderStats() {
  const menunggu  = loans.filter(l => l.status === 'menunggu').length;
  const dipinjam  = loans.filter(l => l.status === 'dipinjam').length;
  const terlambat = loans.filter(l => l.status === 'terlambat').length;
  const selesai   = loans.filter(l => l.status === 'selesai').length;

  const el = document.getElementById('statRow');
  el.innerHTML = `
    <div class="stat-card">
      <div class="stat-label">Menunggu Konfirmasi</div>
      <div class="stat-val">${menunggu}</div>
      <div class="stat-sub">Perlu tindakan segera</div>
    </div>
    <div class="stat-card warn">
      <div class="stat-label">Sedang Dipinjam</div>
      <div class="stat-val">${dipinjam}</div>
      <div class="stat-sub">Aktif saat ini</div>
    </div>
    <div class="stat-card danger">
      <div class="stat-label">Terlambat</div>
      <div class="stat-val">${terlambat}</div>
      <div class="stat-sub">Melewati batas kembali</div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Selesai</div>
      <div class="stat-val">${selesai}</div>
      <div class="stat-sub">Sudah dikembalikan</div>
    </div>
  `;
}

/* ══════════════════════════════════
   TABS
══════════════════════════════════ */
function renderTabs() {
  const row = document.getElementById('tabRow');
  row.innerHTML = TABS.map(t => `
    <button class="tab-btn ${activeTab === t ? 'active' : ''}" onclick="setTab('${t}')">${t}</button>
  `).join('');
}

function setTab(t) { activeTab = t; render(); }

/* ══════════════════════════════════
   TABLE
══════════════════════════════════ */
function statusHtml(st) {
  const map = {
    menunggu:  { cls:'status-menunggu',  label:'Menunggu' },
    dipinjam:  { cls:'status-dipinjam',  label:'Dipinjam' },
    terlambat: { cls:'status-terlambat', label:'Terlambat' },
    selesai:   { cls:'status-selesai',   label:'Selesai' },
  };
  const m = map[st] || { cls:'', label: st };
  return `<span class="status-badge ${m.cls}">${m.label}</span>`;
}

function actionBtns(loan) {
  const id = loan.id;
  const st = loan.status;

  if (st === 'menunggu') return `
    <div class="btn-set">
      <button class="btn-act btn-konfirmasi" onclick="openConfirm('konfirmasi',${id})">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
        Konfirmasi
      </button>
      <button class="btn-act btn-tolak" onclick="openConfirm('tolak',${id})">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        Tolak
      </button>
    </div>`;

  if (st === 'dipinjam' || st === 'terlambat') return `
    <div class="btn-set">
      <button class="btn-act btn-kembali" onclick="openConfirm('kembali',${id})">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3"/></svg>
        Proses Kembali
      </button>
      <button class="btn-act btn-detail" onclick="openDetail(${id})">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        Detail
      </button>
    </div>`;

  return `
    <button class="btn-act btn-detail" onclick="openDetail(${id})">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      Detail
    </button>`;
}

function renderTable() {
  const tbody = document.getElementById('tableBody');
  const q = document.getElementById('searchInput').value.toLowerCase();

  let filtered = activeTab === 'Semua' ? loans : loans.filter(l => l.status === activeTab.toLowerCase());
  if (q) filtered = filtered.filter(l =>
    l.nama.toLowerCase().includes(q) || l.judul.toLowerCase().includes(q) || l.anggotaId.toLowerCase().includes(q)
  );

  if (filtered.length === 0) {
    tbody.innerHTML = '<tr class="empty-row"><td colspan="6">Tidak ada data ditemukan.</td></tr>';
    return;
  }

  tbody.innerHTML = filtered.map(l => `
    <tr>
      <td>
        <div style="font-weight:600">${esc(l.nama)}</div>
        <div style="font-size:11.5px;color:rgba(255,255,255,.45);margin-top:2px;font-family:monospace">${esc(l.anggotaId)}</div>
      </td>
      <td style="max-width:220px">
        <div style="font-weight:500;line-height:1.4">${esc(l.judul)}</div>
      </td>
      <td style="white-space:nowrap">${fmtDate(l.tglPinjam)}</td>
      <td style="white-space:nowrap">${fmtDate(l.tglKembali)}</td>
      <td>${statusHtml(l.status)}</td>
      <td>${actionBtns(l)}</td>
    </tr>
  `).join('');
}

/* ══════════════════════════════════
   MODAL DETAIL
══════════════════════════════════ */
function openDetail(id) {
  const l = loans.find(x => x.id === id);
  if (!l) return;

  document.getElementById('dNama').textContent   = l.nama;
  document.getElementById('dId').textContent     = l.anggotaId;
  document.getElementById('dJudul').textContent  = l.judul;
  document.getElementById('dIsbn').textContent   = l.isbn;
  document.getElementById('dPinjam').textContent = fmtDate(l.tglPinjam);
  document.getElementById('dKembali').textContent= fmtDate(l.tglKembali);
  document.getElementById('dCatatan').textContent= l.catatan || '-';

  // status badge
  const stMap = {
    menunggu:  { cls:'status-badge status-menunggu',  label:'Menunggu' },
    dipinjam:  { cls:'status-badge status-dipinjam',  label:'Dipinjam' },
    terlambat: { cls:'status-badge status-terlambat', label:'Terlambat' },
    selesai:   { cls:'status-badge status-selesai',   label:'Selesai' },
  };
  const sm = stMap[l.status] || { cls:'status-badge', label: l.status };
  document.getElementById('dStatus').innerHTML = `<span class="${sm.cls}">${sm.label}</span>`;

  document.getElementById('dDenda').textContent = fmtRupiahPlain(l.denda);

  // footer
  const footer = document.getElementById('detailFooter');
  if (l.status === 'menunggu') {
    footer.innerHTML = `
      <button class="btn-tutup" onclick="closeDetail()">Tutup</button>
      <button class="btn-act btn-tolak" style="padding:9px 14px" onclick="closeDetail();openConfirm('tolak',${id})">Tolak</button>
      <button class="btn-confirm-modal" onclick="closeDetail();openConfirm('konfirmasi',${id})">Konfirmasi</button>
    `;
  } else if (l.status === 'dipinjam' || l.status === 'terlambat') {
    footer.innerHTML = `
      <button class="btn-tutup" onclick="closeDetail()">Tutup</button>
      <button class="btn-confirm-modal" onclick="closeDetail();openConfirm('kembali',${id})">Proses Kembali</button>
    `;
  } else {
    footer.innerHTML = `<button class="btn-tutup" onclick="closeDetail()">Tutup</button>`;
  }

  document.getElementById('detailOverlay').classList.add('open');
}

function closeDetail() { document.getElementById('detailOverlay').classList.remove('open'); }

/* ══════════════════════════════════
   KONFIRMASI MODAL
══════════════════════════════════ */
function openConfirm(type, id) {
  const l = loans.find(x => x.id === id);
  if (!l) return;
  pendingAction = { type, id };

  const icon = document.getElementById('confirmIcon');
  const title = document.getElementById('confirmTitle');
  const msg   = document.getElementById('confirmMsg');
  const okBtn = document.getElementById('confirmOkBtn');

  if (type === 'konfirmasi') {
    icon.className = 'confirm-icon teal';
    icon.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>`;
    title.textContent = 'Konfirmasi Peminjaman?';
    msg.textContent   = `Setujui peminjaman "${l.judul}" oleh ${l.nama}?`;
    okBtn.className   = 'c-btn c-ok-teal';
    okBtn.textContent = 'Ya, Konfirmasi';
  } else if (type === 'tolak') {
    icon.className = 'confirm-icon red';
    icon.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>`;
    title.textContent = 'Tolak Peminjaman?';
    msg.textContent   = `Tolak permintaan peminjaman "${l.judul}" dari ${l.nama}?`;
    okBtn.className   = 'c-btn c-ok-red';
    okBtn.textContent = 'Ya, Tolak';
  } else if (type === 'kembali') {
    icon.className = 'confirm-icon teal';
    icon.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3"/></svg>`;
    title.textContent = 'Proses Pengembalian?';
    msg.textContent   = `Tandai "${l.judul}" oleh ${l.nama} sudah dikembalikan?`;
    okBtn.className   = 'c-btn c-ok-teal';
    okBtn.textContent = 'Ya, Proses';
  }

  document.getElementById('confirmOverlay').classList.add('open');
}

function closeConfirm() {
  document.getElementById('confirmOverlay').classList.remove('open');
  pendingAction = null;
}

document.getElementById('confirmOkBtn').addEventListener('click', () => {
  if (!pendingAction) return;
  const { type, id } = pendingAction;
  const l = loans.find(x => x.id === id);
  if (!l) return;

  if (type === 'konfirmasi') {
    l.status = 'dipinjam';
    showToast(`Peminjaman ${l.nama} dikonfirmasi.`);
  } else if (type === 'tolak') {
    loans = loans.filter(x => x.id !== id);
    showToast(`Permintaan ${l.nama} ditolak.`, false);
  } else if (type === 'kembali') {
    l.status = 'selesai';
    showToast(`Buku "${l.judul}" berhasil dikembalikan.`);
  }

  closeConfirm();
  render();
});

/* ══════════════════════════════════
   RENDER
══════════════════════════════════ */
function render() {
  renderStats();
  renderTabs();
  renderTable();
}

/* ══════════════════════════════════
   NAVBAR LOGIC (identik)
══════════════════════════════════ */
const notifBtn   = document.getElementById('notifBtn');
const notifPanel = document.getElementById('notifPanel');
const notifWrap  = document.getElementById('notifWrap');

notifBtn.addEventListener('click', e => { e.stopPropagation(); notifPanel.classList.toggle('open'); });
document.getElementById('notifClear').addEventListener('click', () => {
  document.querySelectorAll('.notif-item.unread').forEach(el => el.classList.remove('unread'));
  document.getElementById('notifDot').classList.add('hidden');
});

const avWrap = document.getElementById('avWrap');
const avBtn  = document.getElementById('avBtn');
avBtn.addEventListener('click', e => { e.stopPropagation(); avWrap.classList.toggle('open'); });

document.addEventListener('click', e => {
  if (!notifWrap.contains(e.target)) notifPanel.classList.remove('open');
  if (!avWrap.contains(e.target)) avWrap.classList.remove('open');
});

// Edit Profil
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

// Logout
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

// Overlay tutup klik luar
document.getElementById('detailOverlay').addEventListener('click', e => {
  if (e.target === document.getElementById('detailOverlay')) closeDetail();
});

document.getElementById('confirmOverlay').addEventListener('click', e => {
  if (e.target === document.getElementById('confirmOverlay')) closeConfirm();
});

// ESC
document.addEventListener('keydown', e => {
  if (e.key === 'Escape') {
    closeDetail();
    closeConfirm();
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