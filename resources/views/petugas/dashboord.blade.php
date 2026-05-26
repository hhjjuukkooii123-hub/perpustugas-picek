<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<title>PICEK — Petugas</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600&display=swap');

  :root {
    /* Petugas palette: teal-biru, beda dari admin yg hijau gelap */
    --gd:  #143a4a;
    --gm:  #1a5068;
    --gl:  #256e8c;
    --gp:  #e4f2f8;
    --acc: #38c9b0;   /* teal mint — beda dari admin #87C957 */
    --red: #e03c2a;
    --ln:  #cde4ee;
    --mu:  #637a84;

    /* badge warna khusus petugas */
    --badge-bg: #e4f2f8;
    --badge-tx: #1a5068;
  }

  *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
  body { background:#eef4f7; font-family:'Plus Jakarta Sans',sans-serif; min-height:100vh; }
  button { font:inherit; cursor:pointer; border:none; }

 
  /* ── NAVBAR ── */
  .navbar {
    width:100%; height:62px; background:var(--gm);
    display:flex; align-items:center; padding:0 28px; gap:0;
    box-shadow:0 2px 12px rgba(0,0,0,.18);
    position:sticky; top:0; z-index:100;
  }

  .logo-pill { display:flex; align-items:center; gap:10px; margin-right:28px; flex-shrink:0; }

  .logo-badge {
    background:var(--gd); border:1.5px solid rgba(255,255,255,.18);
    border-radius:8px; padding:4px 9px;
    font-family:'Playfair Display',serif; font-size:12px; color:var(--acc);
  }

  .logo-wordmark { font-family:'Playfair Display',serif; font-size:19px; color:#fff; }

  /* Petugas label kecil di sebelah logo */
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

  /* ── NOTIFICATION ── */
  .notif-wrap { position:relative; }

  .notif-btn {
    width:36px; height:36px; border-radius:50%;
    background:rgba(255,255,255,.1); border:1.5px solid rgba(255,255,255,.18);
    display:flex; align-items:center; justify-content:center;
    position:relative; transition:background .15s;
  }

  .notif-btn:hover { background:rgba(255,255,255,.2); }
  .notif-btn svg   { width:18px; height:18px; color:#fff; }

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
  .notif-clear-btn  { font-size:12px; font-weight:600; color:var(--gm); background:none; border:none; }
  .notif-clear-btn:hover { text-decoration:underline; }

  .notif-item {
    display:flex; align-items:flex-start; gap:10px;
    padding:11px 16px; border-bottom:1px solid #eef4f7;
    transition:background .12s;
  }

  .notif-item:last-child { border-bottom:none; }
  .notif-item:hover   { background:#f4fafc; }
  .notif-item.unread  { background:#F0F7FF; }

  .n-ic {
    width:32px; height:32px; border-radius:50%; flex-shrink:0;
    display:flex; align-items:center; justify-content:center;
  }

  .n-ic svg { width:15px; height:15px; }
  .n-ic.teal  { background:#E0F7F3; color:#1a5068; }
  .n-ic.blue  { background:#EFF4FF; color:#3B5FC0; }
  .n-ic.red   { background:#FDECEA; color:#E03C31; }

  .n-msg  { font-size:12.5px; color:#2C3A32; line-height:1.45; }
  .n-time { font-size:11px; color:var(--mu); margin-top:2px; }

  /* ── AVATAR ── */
  .av-wrap { position:relative; }

  .av-btn {
    display:flex; align-items:center; gap:8px;
    background:rgba(255,255,255,.1); border:1.5px solid rgba(255,255,255,.18);
    border-radius:100px; padding:4px 10px 4px 4px;
    transition:background .15s;
  }

  .av-btn:hover { background:rgba(255,255,255,.2); }

  .av-img {
    width:32px; height:32px; border-radius:50%;
    background:rgba(56,201,176,.25); color:var(--acc);
    display:flex; align-items:center; justify-content:center;
    font-size:12px; font-weight:700; border:1.5px solid rgba(56,201,176,.4);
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

  /* info role di dalam menu */
  .pm-role-info {
    padding:10px 12px 8px;
    border-bottom:1px solid #e4f2f8;
    margin-bottom:4px;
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
    transition:background .12s;
  }

  .pm-item:hover { background:var(--gp); color:var(--gm); }
  .pm-item svg   { width:16px; height:16px; flex-shrink:0; }
  .pm-item.danger { color:#B13326; }
  .pm-item.danger:hover { background:#FFF0EE; color:var(--red); }

  .pm-div { height:1px; background:#e4f2f8; margin:4px 0; }

  /* ── STATS ── */
  .stats-row { display:flex; gap:14px; padding:20px 32px 14px; flex-wrap:wrap; }

  .stat-card {
    flex:1; min-width:160px; max-width:230px;
    background:var(--gm); border-radius:12px;
    display:flex; align-items:center; padding:16px 18px; gap:12px;
    color:#fff; box-shadow:0 2px 8px rgba(20,58,74,.2);
    position:relative; overflow:hidden;
  }

  /* accent strip kiri — penanda visual petugas */
  .stat-card::before {
    content:""; position:absolute; left:0; top:0; bottom:0;
    width:3px; background:var(--acc); border-radius:0;
  }

  .stat-icon {
    width:40px; height:40px; background:rgba(56,201,176,.18);
    border-radius:10px; display:flex; align-items:center; justify-content:center; flex-shrink:0;
  }

  .stat-icon svg { width:20px; height:20px; }
  .stat-label { font-size:11px; color:rgba(255,255,255,.72); font-weight:500; margin-bottom:2px; }
  .stat-value { font-size:22px; font-weight:700; line-height:1; }

  /* ── MAIN ── */
  .main-content { display:flex; gap:16px; padding:0 32px 32px; }

  /* ── ANTRIAN PEMINJAMAN (ganti ulasan untuk petugas) ── */
  .ulasan-panel {
    width:300px; background:#fff; border-radius:12px;
    border:1px solid var(--ln); box-shadow:0 2px 10px rgba(0,0,0,.06);
    overflow:hidden; flex-shrink:0; display:flex; flex-direction:column;
  }

  .panel-header {
    padding:14px 18px 11px;
    font-family:'Playfair Display',serif; font-size:16px; color:var(--gm);
    border-bottom:1px solid #e4f2f8;
    display:flex; align-items:center; justify-content:space-between; flex-shrink:0;
  }

  .panel-badge {
    background:var(--gp); color:var(--gm);
    font-family:'Plus Jakarta Sans',sans-serif;
    font-size:11px; font-weight:600; border-radius:20px; padding:2px 9px;
  }

  .ulasan-list {
    padding:10px; display:flex; flex-direction:column; gap:8px;
    overflow-y:auto; max-height:480px; scroll-behavior:smooth;
  }

  .ulasan-list::-webkit-scrollbar { width:4px; }
  .ulasan-list::-webkit-scrollbar-track { background:transparent; }
  .ulasan-list::-webkit-scrollbar-thumb { background:rgba(26,80,104,.25); border-radius:4px; }

  /* Card antrian — warna teal beda dari admin */
  .ulasan-item {
    background:var(--gm); border-radius:10px; padding:11px 13px;
    display:flex; gap:10px; align-items:flex-start; flex-shrink:0;
    position:relative;
  }

  .ulasan-avatar {
    width:35px; height:35px; border-radius:50%;
    background:rgba(56,201,176,.2); border:1.5px solid rgba(56,201,176,.4);
    flex-shrink:0; display:flex; align-items:center; justify-content:center;
    color:var(--acc); font-size:13px; font-weight:700;
  }

  .ulasan-username { color:#fff; font-size:12px; font-weight:600; margin-bottom:2px; }
  .ulasan-review   { color:rgba(255,255,255,.82); font-size:11px; line-height:1.45; }

  /* status badge dalam antrian */
  .antrian-status {
    position:absolute; top:9px; right:10px;
    font-size:10px; font-weight:700; border-radius:20px; padding:2px 7px;
  }

  .status-menunggu  { background:rgba(251,191,36,.2); color:#FBBF24; }
  .status-proses    { background:rgba(56,201,176,.2); color:var(--acc); }
  .status-selesai   { background:rgba(56,201,176,.12); color:rgba(56,201,176,.6); }

  /* ── PANEL KANAN — Daftar Peminjaman ── */
  .kategori-panel {
    flex:1; background:var(--gm); border-radius:12px;
    border:1px solid rgba(255,255,255,.08);
    box-shadow:0 2px 10px rgba(20,58,74,.18);
    padding:20px 24px; color:#fff;
  }

  .kategori-top { display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; }
  .kategori-title { font-family:'Playfair Display',serif; font-size:19px; }

  /* tombol aksi petugas */
  .tambah-btn {
    display:flex; align-items:center; gap:8px;
    background:rgba(56,201,176,.15); border:1.5px solid rgba(56,201,176,.4);
    border-radius:8px; color:#fff; padding:8px 14px;
    font-family:'Plus Jakarta Sans',sans-serif; font-size:13px; font-weight:600;
    transition:background .18s;
  }

  .tambah-btn:hover { background:rgba(56,201,176,.28); }

  .plus-icon {
    width:20px; height:20px; background:var(--acc); border-radius:5px;
    display:flex; align-items:center; justify-content:center;
    color:var(--gd); flex-shrink:0;
  }

  .plus-icon svg { width:14px; height:14px; }

  /* filter bar */
  .filter-bar {
    display:flex; gap:8px; margin-bottom:14px; flex-wrap:wrap;
  }

  .filter-chip {
    font-size:12px; font-weight:600; border-radius:20px; padding:5px 13px;
    background:rgba(255,255,255,.1); color:rgba(255,255,255,.7); border:none; cursor:pointer;
    transition:background .15s, color .15s;
  }

  .filter-chip.active { background:var(--acc); color:var(--gd); }
  .filter-chip:hover:not(.active) { background:rgba(255,255,255,.18); color:#fff; }

  .table-head {
    display:grid; grid-template-columns: 2fr 1.5fr 1.2fr 1fr 80px;
    padding-bottom:10px; border-bottom:1px solid rgba(255,255,255,.2);
    font-size:11px; font-weight:600; color:rgba(255,255,255,.55);
    text-transform:uppercase; letter-spacing:.08em;
  }

  .table-row {
    display:grid; grid-template-columns: 2fr 1.5fr 1.2fr 1fr 80px;
    align-items:center;
    padding:12px 0; border-bottom:1px solid rgba(255,255,255,.1);
    transition:background .12s;
  }

  .table-row:last-child { border-bottom:none; }
  .table-row:hover { background:rgba(255,255,255,.04); border-radius:8px; }

  .row-name { font-size:13.5px; font-weight:500; color:#fff; }
  .row-sub  { font-size:11px; color:rgba(255,255,255,.55); margin-top:2px; }

  .row-status {
    display:inline-block; font-size:11px; font-weight:700;
    border-radius:20px; padding:3px 10px;
  }

  .rs-menunggu  { background:rgba(251,191,36,.18); color:#FBBF24; }
  .rs-dipinjam  { background:rgba(56,201,176,.18); color:var(--acc); }
  .rs-terlambat { background:rgba(224,60,42,.18);  color:#FF7A6B; }
  .rs-kembali   { background:rgba(255,255,255,.12); color:rgba(255,255,255,.55); }

  .row-actions { display:flex; gap:6px; }

  .btn-act {
    padding:5px 11px; border-radius:7px; font-size:11.5px; font-weight:600;
    display:flex; align-items:center; gap:4px;
    transition:opacity .18s, transform .14s;
  }

  .btn-act:hover { opacity:.82; transform:scale(1.04); }

  .btn-approve    { background:var(--acc); color:var(--gd); }
  .btn-disetujui  { background:rgba(255,255,255,.08); color:rgba(255,255,255,.4); cursor:default; border:1px solid rgba(255,255,255,.12); }
  .btn-blokir     { background:var(--red); color:#fff; }
  .btn-done       { background:rgba(255,255,255,.08); color:rgba(255,255,255,.45); cursor:default; }

  /* ── MODAL KONFIRMASI ── */
  .modal-overlay {
    position:fixed; inset:0; background:rgba(0,0,0,.45);
    display:none; align-items:center; justify-content:center; z-index:999;
  }

  .modal-overlay.show { display:flex; }

  .modal-box {
    background:#fff; border-radius:14px; padding:26px 28px;
    width:360px; box-shadow:0 12px 40px rgba(0,0,0,.2);
  }

  .modal-title {
    font-family:'Playfair Display',serif; font-size:18px;
    color:var(--gm); margin-bottom:8px;
  }

  .modal-sub { font-size:13px; color:#637a84; margin-bottom:16px; line-height:1.55; }

  .modal-input {
    width:100%; border:1.5px solid #cde4ee; border-radius:8px;
    padding:10px 14px; font-family:'Plus Jakarta Sans',sans-serif;
    font-size:14px; color:#2a3a31; outline:none; margin-bottom:6px;
  }

  .modal-input:focus { border-color:var(--gl); }

  .modal-actions { display:flex; gap:10px; margin-top:18px; justify-content:flex-end; }

  .modal-btn { padding:9px 20px; border-radius:8px; font-size:13px; font-weight:600; }
  .modal-cancel  { background:#eef2ef; color:#2a3a31; }
  .modal-confirm { background:var(--gm); color:#fff; }
  .modal-confirm:hover { background:var(--gl); }

  /* ── LOGOUT MODAL ── */
  .lo-overlay {
    position:fixed; inset:0; background:rgba(10,18,14,.52);
    display:none; align-items:center; justify-content:center;
    z-index:1000; padding:20px;
  }

  .lo-overlay.open { display:flex; }

  .lo-modal {
    width:min(380px,100%); background:#fff;
    border-radius:14px; padding:26px;
    box-shadow:0 20px 48px rgba(0,0,0,.22);
    animation:pop .16s ease-out;
  }

  @keyframes pop {
    from { transform:translateY(8px) scale(.97); opacity:0; }
    to   { transform:none; opacity:1; }
  }

  .lo-icon {
    width:44px; height:44px; border-radius:50%;
    background:#FFF0EE; color:var(--red);
    display:flex; align-items:center; justify-content:center; margin-bottom:16px;
  }

  .lo-icon svg { width:22px; height:22px; }
  .lo-modal h3 { font-size:17px; font-weight:700; color:#17231C; margin-bottom:7px; }
  .lo-modal p  { font-size:13.5px; color:#59645E; line-height:1.55; }

  .lo-actions { display:flex; justify-content:flex-end; gap:9px; margin-top:22px; }

  .lo-btn { border-radius:8px; min-height:38px; padding:0 16px; font-size:13px; font-weight:700; }
  .lo-cancel  { background:#EEF1EF; color:#344039; }
  .lo-confirm { background:var(--red); color:#fff; }
  .lo-confirm:hover { opacity:.88; }
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="logo-pill">
    <span class="logo-wordmark">PICEK</span>
    <span class="role-chip">Petugas</span>
  </div>

  <!-- Nav petugas: hanya menu yang relevan, tanpa User/Petugas Management -->
  <div class="nav-links">
    <a class="nav-link active" href="dashboord">Dashboard</a>
    <a class="nav-link" href="peminjaman">Peminjaman</a>
    <a class="nav-link" href="pengembalian">Pengembalian</a>
    <a class="nav-link" href="katalogbuku">Katalog Buku</a>
    <a class="nav-link" href="ulasanjay">Ulasan</a>
  </div>

  <div class="nav-right">

    <!-- NOTIFIKASI -->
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
              <div class="n-msg">Buku <b>Laskar Pelangi</b> melewati batas pengembalian (3 hari).</div>
              <div class="n-time">1 jam lalu</div>
            </div>
          </div>
          <div class="notif-item">
            <div class="n-ic teal">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            </div>
            <div>
              <div class="n-msg">Pengembalian buku <b>Animal Farm</b> oleh <b>Sari</b> berhasil dicatat.</div>
              <div class="n-time">2 jam lalu</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- PROFIL PETUGAS -->
    <div class="av-wrap" id="avWrap">
      <button class="av-btn" id="avBtn">
        <div class="av-img">PT</div>
        <span class="av-name">Petugas</span>
        <svg class="av-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg>
      </button>

      <div class="profile-menu">
        <!-- info role di dalam menu -->
        <div class="pm-role-info">
          <div class="pm-role-label">Masuk sebagai</div>
          <div class="pm-role-name">Budi Santoso</div>
          <span class="pm-role-chip">Petugas</span>
        </div>

        <button class="pm-item" type="button" onclick="location.href='profile-petugas'">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M20 21a8 8 0 0 0-16 0"/><circle cx="12" cy="7" r="4"/></svg>
          Profile Saya
        </button>
        <button class="pm-item" type="button">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
          </svg>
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

<!-- STATS — konteks petugas: peminjaman, pengembalian, terlambat -->
<div class="stats-row">
  <div class="stat-card">
    <div class="stat-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8" stroke-linecap="round"><path d="M6 3h12l1 18H5L6 3z"/><path d="M12 3v10l-3-2-3 2"/></svg>
    </div>
    <div><div class="stat-label">Dipinjam Hari Ini</div><div class="stat-value">12</div></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8" stroke-linecap="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
    </div>
    <div><div class="stat-label">Dikembalikan</div><div class="stat-value">8</div></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
    </div>
    <div><div class="stat-label">Terlambat</div><div class="stat-value">3</div></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8" stroke-linecap="round"><rect x="2" y="4" width="20" height="16" rx="2"/><line x1="8" y1="10" x2="16" y2="10"/><line x1="8" y1="14" x2="13" y2="14"/></svg>
    </div>
    <div><div class="stat-label">Stok Tersedia</div><div class="stat-value">120</div></div>
  </div>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">

  <!-- KIRI: Antrian Permintaan (ganti "Ulasan Pengguna" → relevan petugas) -->
  <div class="ulasan-panel">
    <div class="panel-header">
      Antrian Permintaan
      <span class="panel-badge" id="ulasanBadge">4 menunggu</span>
    </div>
    <div class="ulasan-list" id="ulasanList">

      <div class="ulasan-item">
        <div class="ulasan-avatar">RP</div>
        <div style="flex:1">
          <div class="ulasan-username">Reza Pratama</div>
          <div class="ulasan-review">Hujan Bulan Juni · Sapardi Djoko</div>
          <div class="ulasan-review" style="margin-top:3px;font-size:10px;opacity:.7">Req: 16 Mei 2025</div>
        </div>
        <span class="antrian-status status-menunggu">Menunggu</span>
      </div>

      <div class="ulasan-item">
        <div class="ulasan-avatar">AS</div>
        <div style="flex:1">
          <div class="ulasan-username">Anisa Sari</div>
          <div class="ulasan-review">Bumi Manusia · Pramoedya</div>
          <div class="ulasan-review" style="margin-top:3px;font-size:10px;opacity:.7">Req: 16 Mei 2025</div>
        </div>
        <span class="antrian-status status-menunggu">Menunggu</span>
      </div>

      <div class="ulasan-item">
        <div class="ulasan-avatar">DK</div>
        <div style="flex:1">
          <div class="ulasan-username">Doni Kusuma</div>
          <div class="ulasan-review">Animal Farm · George Orwell</div>
          <div class="ulasan-review" style="margin-top:3px;font-size:10px;opacity:.7">Req: 15 Mei 2025</div>
        </div>
        <span class="antrian-status status-proses">Diproses</span>
      </div>

      <div class="ulasan-item">
        <div class="ulasan-avatar">NR</div>
        <div style="flex:1">
          <div class="ulasan-username">Nina Rahayu</div>
          <div class="ulasan-review">Laskar Pelangi · Andrea H.</div>
          <div class="ulasan-review" style="margin-top:3px;font-size:10px;opacity:.7">Req: 14 Mei 2025</div>
        </div>
        <span class="antrian-status status-proses">Diproses</span>
      </div>

      <div class="ulasan-item">
        <div class="ulasan-avatar">FH</div>
        <div style="flex:1">
          <div class="ulasan-username">Fajar Hidayat</div>
          <div class="ulasan-review">Filosofi Teras · Henry Manampiring</div>
          <div class="ulasan-review" style="margin-top:3px;font-size:10px;opacity:.7">Req: 13 Mei 2025</div>
        </div>
        <span class="antrian-status status-selesai">Selesai</span>
      </div>

    </div>
  </div>

  <!-- KANAN: Daftar Peminjaman Aktif -->
  <div class="kategori-panel">
    <div class="kategori-top">
      <div class="kategori-title">Peminjaman Aktif</div>
      <button class="tambah-btn" onclick="openAddModal()">
        <div class="plus-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        </div>
        Catat Peminjaman
      </button>
    </div>

    <!-- Filter chip -->
    <div class="filter-bar">
      <button class="filter-chip active" onclick="filterTable(this,'semua')">Semua</button>
      <button class="filter-chip" onclick="filterTable(this,'menunggu')">Menunggu</button>
      <button class="filter-chip" onclick="filterTable(this,'dipinjam')">Dipinjam</button>
      <button class="filter-chip" onclick="filterTable(this,'terlambat')">Terlambat</button>
      <button class="filter-chip" onclick="filterTable(this,'kembali')">Dikembalikan</button>
    </div>

    <div class="table-head">
      <span>Peminjam / Buku</span>
      <span>Tgl Pinjam</span>
      <span>Tgl Kembali</span>
      <span>Status</span>
      <span>Aksi</span>
    </div>

    <div id="tableBody"></div>
  </div>

</div>

<!-- MODAL CATAT PEMINJAMAN -->
<div class="modal-overlay" id="addModal">
  <div class="modal-box">
    <div class="modal-title">Catat Peminjaman Baru</div>
    <div class="modal-sub">Isi data peminjam dan buku yang akan dipinjam.</div>
    <input class="modal-input" placeholder="Nama peminjam…" id="inputPeminjam"/>
    <input class="modal-input" style="margin-top:8px" placeholder="Judul buku…" id="inputBuku"/>
    <input class="modal-input" style="margin-top:8px" type="date" id="inputTanggal"/>
    <div class="modal-actions">
      <button class="modal-btn modal-cancel" onclick="closeAddModal()">Batal</button>
      <button class="modal-btn modal-confirm" onclick="savePeminjaman()">Simpan</button>
    </div>
  </div>
</div>

<!-- MODAL LOGOUT -->
<div class="lo-overlay" id="loOverlay">
  <div class="lo-modal">
    <div class="lo-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
    </div>
    <h3>Keluar dari Portal Petugas?</h3>
    <p>Sesi Anda akan diakhiri. Pastikan semua data peminjaman sudah disimpan sebelum keluar.</p>
    <div class="lo-actions">
      <button class="lo-btn lo-cancel" id="loCancelBtn">Batal</button>
      <button class="lo-btn lo-confirm" onclick="location.href='loginah'">Ya, Keluar</button>
    </div>
  </div>
</div>

<script>
// ── DATA PEMINJAMAN ──
const dataPeminjaman = [
  { peminjam:"Reza Pratama",  buku:"Hujan Bulan Juni",      pinjam:"2025-05-10", kembali:"2025-05-17", status:"terlambat" },
  { peminjam:"Anisa Sari",    buku:"Bumi Manusia",          pinjam:"2025-05-12", kembali:"2025-05-19", status:"dipinjam"  },
  { peminjam:"Doni Kusuma",   buku:"Animal Farm",           pinjam:"2025-05-13", kembali:"2025-05-20", status:"dipinjam"  },
  { peminjam:"Nina Rahayu",   buku:"Laskar Pelangi",        pinjam:"2025-05-08", kembali:"2025-05-15", status:"terlambat" },
  { peminjam:"Fajar Hidayat", buku:"Filosofi Teras",        pinjam:"2025-05-15", kembali:"2025-05-22", status:"menunggu"  },
  { peminjam:"Sari Dewi",     buku:"Negeri 5 Menara",       pinjam:"2025-05-01", kembali:"2025-05-08", status:"kembali"   },
  { peminjam:"Andi Wijaya",   buku:"Prinsipil Ekonomi",     pinjam:"2025-05-14", kembali:"2025-05-21", status:"dipinjam"  },
];

let currentFilter = 'semua';

function fmt(d){ const [y,m,dd]=d.split('-'); return `${dd}/${m}/${y}`; }

const statusMap = {
  menunggu:  { label:'Menunggu',      cls:'rs-menunggu' },
  disetujui: { label:'Disetujui',     cls:'rs-dipinjam' },
  dipinjam:  { label:'Dipinjam',      cls:'rs-dipinjam' },
  terlambat: { label:'Terlambat',     cls:'rs-terlambat' },
  kembali:   { label:'Dikembalikan',  cls:'rs-kembali' },
  diblokir:  { label:'Diblokir',      cls:'rs-terlambat' },
};

function renderTable(filter){
  const tbody = document.getElementById('tableBody');
  const rows = filter==='semua' ? dataPeminjaman : dataPeminjaman.filter(r=>r.status===filter);

  if(rows.length===0){
    tbody.innerHTML=`<div style="padding:32px;text-align:center;color:rgba(255,255,255,.4);font-size:13px">Tidak ada data untuk filter ini.</div>`;
    return;
  }

  tbody.innerHTML = rows.map((r,i)=>{
    const s = statusMap[r.status];
    let aksi = '';
    if(r.status==='menunggu')
      aksi = `<button class="btn-act btn-approve" onclick="approveRow(${i})">✓ Setujui</button>`;
    else if(r.status==='disetujui')
      aksi = `<button class="btn-act btn-disetujui" disabled>✓ Disetujui</button>`;
    else if(r.status==='dipinjam')
      aksi = `<button class="btn-act btn-done" disabled>Dipinjam</button>`;
    else if(r.status==='terlambat')
      aksi = `<button class="btn-act btn-blokir" onclick="blokirRow(${i})">⊘ Blokir</button>`;
    else if(r.status==='kembali')
      aksi = `<button class="btn-act btn-done" disabled>Dikembalikan</button>`;

    return `
      <div class="table-row">
        <div>
          <div class="row-name">${r.peminjam}</div>
          <div class="row-sub">${r.buku}</div>
        </div>
        <div style="font-size:13px;color:rgba(255,255,255,.75)">${fmt(r.pinjam)}</div>
        <div style="font-size:13px;color:${r.status==='terlambat'?'#FF7A6B':'rgba(255,255,255,.75)'}">${fmt(r.kembali)}</div>
        <div><span class="row-status ${s.cls}">${s.label}</span></div>
        <div class="row-actions">${aksi}</div>
      </div>`;
  }).join('');
}

function approveRow(i){
  dataPeminjaman[i].status='disetujui';
  renderTable(currentFilter);
}

function blokirRow(i){
  dataPeminjaman[i].status='diblokir';
  renderTable(currentFilter);
}

function filterTable(btn, filter){
  document.querySelectorAll('.filter-chip').forEach(b=>b.classList.remove('active'));
  btn.classList.add('active');
  currentFilter = filter;
  renderTable(filter);
}

renderTable('semua');

// ── MODAL PEMINJAMAN ──
function openAddModal(){ document.getElementById('addModal').classList.add('show'); }
function closeAddModal(){ document.getElementById('addModal').classList.remove('show'); }

function savePeminjaman(){
  const p = document.getElementById('inputPeminjam').value.trim();
  const b = document.getElementById('inputBuku').value.trim();
  const t = document.getElementById('inputTanggal').value;
  if(!p||!b||!t){ alert('Isi semua field!'); return; }

  // hitung tgl kembali +7 hari
  const tgl = new Date(t); tgl.setDate(tgl.getDate()+7);
  const kembali = tgl.toISOString().split('T')[0];

  dataPeminjaman.unshift({ peminjam:p, buku:b, pinjam:t, kembali, status:'menunggu' });
  document.getElementById('inputPeminjam').value='';
  document.getElementById('inputBuku').value='';
  document.getElementById('inputTanggal').value='';
  closeAddModal();
  renderTable(currentFilter);
}

// ── NOTIFIKASI ──
const notifBtn   = document.getElementById('notifBtn');
const notifPanel = document.getElementById('notifPanel');
const notifWrap  = document.getElementById('notifWrap');

notifBtn.addEventListener('click', e=>{ e.stopPropagation(); notifPanel.classList.toggle('open'); });
document.addEventListener('click', ()=>notifPanel.classList.remove('open'));
notifPanel.addEventListener('click', e=>e.stopPropagation());

document.getElementById('notifClear').addEventListener('click',()=>{
  document.querySelectorAll('.notif-item.unread').forEach(el=>el.classList.remove('unread'));
  document.getElementById('notifDot').classList.add('hidden');
});

// ── PROFIL ──
const avWrap = document.getElementById('avWrap');
const avBtn  = document.getElementById('avBtn');

avBtn.addEventListener('click', e=>{ e.stopPropagation(); avWrap.classList.toggle('open'); });
document.addEventListener('click', ()=>avWrap.classList.remove('open'));
avWrap.querySelector('.profile-menu').addEventListener('click', e=>e.stopPropagation());

// ── LOGOUT ──
const loOverlay  = document.getElementById('loOverlay');
const loCancelBtn= document.getElementById('loCancelBtn');

document.getElementById('btnLogout').addEventListener('click',()=>{
  avWrap.classList.remove('open');
  loOverlay.classList.add('open');
});

loCancelBtn.addEventListener('click',()=>loOverlay.classList.remove('open'));
loOverlay.addEventListener('click', e=>{ if(e.target===loOverlay) loOverlay.classList.remove('open'); });
</script>
</body>
</html>
