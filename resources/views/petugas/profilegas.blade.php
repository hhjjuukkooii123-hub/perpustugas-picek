<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<title>PICEK — Profil Petugas</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap');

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

  /* NOTIF */
  .notif-wrap { position:relative; }
  .notif-btn {
    width:36px; height:36px; border-radius:50%;
    background:rgba(255,255,255,.1); border:1.5px solid rgba(255,255,255,.18);
    display:flex; align-items:center; justify-content:center;
    position:relative; transition:background .15s;
  }
  .notif-btn:hover { background:rgba(255,255,255,.2); }
  .notif-btn svg { width:18px; height:18px; color:#fff; }
  .notif-dot { position:absolute; top:6px; right:6px; width:8px; height:8px; border-radius:50%; background:#FBBF24; border:1.5px solid var(--gm); }
  .notif-dot.hidden { display:none; }
  .notif-panel {
    position:absolute; top:calc(100% + 10px); right:0;
    width:300px; background:#fff; border:1px solid var(--ln); border-radius:12px;
    box-shadow:0 14px 34px rgba(20,58,74,.18); overflow:hidden; display:none; z-index:200;
  }
  .notif-panel::before {
    content:""; position:absolute; top:-7px; right:14px; width:12px; height:12px; background:#fff;
    border-left:1px solid var(--ln); border-top:1px solid var(--ln); transform:rotate(45deg);
  }
  .notif-panel.open { display:block; }
  .notif-head { display:flex; align-items:center; justify-content:space-between; padding:12px 16px 10px; border-bottom:1px solid #e4f2f8; }
  .notif-head-title { font-size:13.5px; font-weight:700; color:#17231C; }
  .notif-clear-btn { font-size:12px; font-weight:600; color:var(--gm); background:none; }
  .notif-clear-btn:hover { text-decoration:underline; }
  .notif-item { display:flex; align-items:flex-start; gap:10px; padding:11px 16px; border-bottom:1px solid #eef4f7; transition:background .12s; }
  .notif-item:last-child { border-bottom:none; }
  .notif-item:hover { background:#f4fafc; }
  .notif-item.unread { background:#F0F7FF; }
  .n-ic { width:32px; height:32px; border-radius:50%; flex-shrink:0; display:flex; align-items:center; justify-content:center; }
  .n-ic svg { width:15px; height:15px; }
  .n-ic.teal { background:#E0F7F3; color:#1a5068; }
  .n-ic.red { background:#FDECEA; color:#E03C31; }
  .n-msg { font-size:12.5px; color:#2C3A32; line-height:1.45; }
  .n-time { font-size:11px; color:var(--mu); margin-top:2px; }

  /* AVATAR */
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
  .av-chevron { width:14px; height:14px; color:rgba(255,255,255,.7); transition:transform .18s; flex-shrink:0; }
  .av-wrap.open .av-chevron { transform:rotate(180deg); }
  .profile-menu {
    position:absolute; top:calc(100% + 10px); right:0;
    width:200px; background:#fff; border:1px solid var(--ln); border-radius:12px;
    box-shadow:0 14px 34px rgba(20,58,74,.18); padding:6px; display:none; z-index:200;
  }
  .av-wrap.open .profile-menu { display:block; }
  .profile-menu::before {
    content:""; position:absolute; top:-7px; right:22px; width:12px; height:12px; background:#fff;
    border-left:1px solid var(--ln); border-top:1px solid var(--ln); transform:rotate(45deg);
  }
  .pm-role-info { padding:10px 12px 8px; border-bottom:1px solid #e4f2f8; margin-bottom:4px; }
  .pm-role-label { font-size:10px; color:var(--mu); font-weight:600; text-transform:uppercase; letter-spacing:.05em; }
  .pm-role-name { font-size:13px; font-weight:700; color:var(--gm); margin-top:1px; }
  .pm-role-chip { display:inline-block; margin-top:4px; background:var(--gp); color:var(--gm); font-size:10px; font-weight:700; border-radius:20px; padding:2px 8px; }
  .pm-item {
    display:flex; align-items:center; gap:9px; padding:10px 12px; border-radius:8px;
    background:transparent; width:100%; text-align:left; font-size:13px; font-weight:600; color:#263c30;
    transition:background .12s; text-decoration:none;
  }
  .pm-item:hover { background:var(--gp); color:var(--gm); }
  .pm-item svg { width:16px; height:16px; flex-shrink:0; }
  .pm-item.active-page { background:var(--gp); color:var(--gm); }
  .pm-item.danger { color:#B13326; }
  .pm-item.danger:hover { background:#FFF0EE; color:var(--red); }
  .pm-div { height:1px; background:#e4f2f8; margin:4px 0; }

  /* ── PAGE ── */
  .page { padding:32px 40px 48px; max-width:1000px; margin:0 auto; }

  /* ── BREADCRUMB ── */
  .breadcrumb { display:flex; align-items:center; gap:6px; margin-bottom:24px; font-size:13px; color:var(--mu); }
  .breadcrumb a { color:var(--gm); text-decoration:none; font-weight:600; }
  .breadcrumb a:hover { text-decoration:underline; }
  .breadcrumb svg { width:14px; height:14px; flex-shrink:0; }

  /* ── PROFILE HERO ── */
  .profile-hero {
    background:linear-gradient(135deg, var(--gd) 0%, var(--gm) 60%, var(--gl) 100%);
    border-radius:16px; padding:32px; margin-bottom:20px;
    display:flex; align-items:center; gap:28px;
    position:relative; overflow:hidden;
    box-shadow:0 8px 28px rgba(20,58,74,.25);
  }
  .profile-hero::before {
    content:""; position:absolute; top:-40px; right:-40px;
    width:200px; height:200px; border-radius:50%;
    background:rgba(56,201,176,.08); pointer-events:none;
  }
  .profile-hero::after {
    content:""; position:absolute; bottom:-60px; right:80px;
    width:150px; height:150px; border-radius:50%;
    background:rgba(56,201,176,.05); pointer-events:none;
  }
  .hero-avatar {
    width:88px; height:88px; border-radius:50%; flex-shrink:0;
    background:rgba(56,201,176,.25); color:var(--acc);
    display:flex; align-items:center; justify-content:center;
    font-size:28px; font-weight:700;
    border:3px solid rgba(56,201,176,.5);
    background-size:cover; background-position:center;
    position:relative; z-index:1;
  }
  .hero-avatar-ring {
    position:absolute; inset:-5px; border-radius:50%;
    border:1.5px solid rgba(56,201,176,.25); pointer-events:none;
  }
  .hero-info { flex:1; position:relative; z-index:1; }
  .hero-name { font-family:'Playfair Display',serif; font-size:26px; color:#fff; margin-bottom:4px; }
  .hero-role-row { display:flex; align-items:center; gap:8px; margin-bottom:12px; }
  .hero-role-badge {
    background:rgba(56,201,176,.2); border:1px solid rgba(56,201,176,.4);
    color:var(--acc); font-size:11px; font-weight:700;
    border-radius:20px; padding:3px 10px; text-transform:uppercase; letter-spacing:.05em;
  }
  .hero-id { font-size:12.5px; color:rgba(255,255,255,.5); }
  .hero-meta-row { display:flex; gap:20px; flex-wrap:wrap; }
  .hero-meta-item { display:flex; align-items:center; gap:6px; }
  .hero-meta-item svg { width:14px; height:14px; color:var(--acc); flex-shrink:0; }
  .hero-meta-item span { font-size:13px; color:rgba(255,255,255,.75); }
  .hero-edit-btn {
    background:rgba(255,255,255,.12); border:1.5px solid rgba(255,255,255,.25);
    color:#fff; border-radius:9px; padding:9px 18px;
    font-size:13px; font-weight:600; display:flex; align-items:center; gap:7px;
    transition:background .18s; position:relative; z-index:1; flex-shrink:0; align-self:flex-start;
  }
  .hero-edit-btn:hover { background:rgba(255,255,255,.22); }
  .hero-edit-btn svg { width:15px; height:15px; }

  /* ── SECTION CARD ── */
  .section-card { background:#fff; border:1px solid var(--ln); border-radius:14px; overflow:hidden; }
  .section-head {
    display:flex; align-items:center; justify-content:space-between;
    padding:16px 22px; border-bottom:1px solid #eef4f7;
  }
  .section-title {
    display:flex; align-items:center; gap:8px;
    font-size:14px; font-weight:700; color:var(--gd);
  }
  .section-title svg { width:16px; height:16px; color:var(--gl); }

  /* ── INFO ROWS ── */
  .info-rows { padding:4px 0; }
  .info-row {
    display:flex; align-items:center; justify-content:space-between;
    padding:13px 22px; border-bottom:1px solid #f4f9fc;
    gap:12px;
  }
  .info-row:last-child { border-bottom:none; }
  .info-key { font-size:12.5px; color:var(--mu); font-weight:600; flex-shrink:0; }
  .info-val { font-size:13.5px; color:#1e3828; font-weight:600; text-align:right; }

  /* ── STATUS BADGE ── */
  .status-badge {
    display:inline-flex; align-items:center; gap:5px;
    border-radius:20px; padding:3px 10px; font-size:12px; font-weight:700;
  }
  .status-badge.active { background:#E0F7F3; color:#1a5068; }
  .status-badge.inactive { background:#FDECEA; color:var(--red); }
  .status-dot { width:6px; height:6px; border-radius:50%; }
  .status-dot.active { background:var(--acc); }
  .status-dot.inactive { background:var(--red); }

  /* ── MODAL EDIT ── */
  .modal-overlay {
    position:fixed; inset:0; background:rgba(0,0,0,.55);
    display:flex; align-items:center; justify-content:center;
    z-index:1000; opacity:0; pointer-events:none; transition:opacity .2s; padding:20px;
  }
  .modal-overlay.show { opacity:1; pointer-events:all; }
  .modal-box {
    width:400px; padding:28px 30px; border-radius:16px;
    background:#fff; box-shadow:0 12px 48px rgba(0,0,0,.22);
  }
  .modal-title { font-family:'Playfair Display',serif; font-size:20px; color:var(--gd); margin-bottom:6px; }
  .modal-sub { font-size:13px; color:var(--mu); margin-bottom:20px; }

  .form-group { margin-bottom:14px; }
  .form-label { font-size:12px; font-weight:700; color:#4a6358; margin-bottom:5px; display:block; text-transform:uppercase; letter-spacing:.04em; }
  .form-input {
    width:100%; padding:10px 14px;
    border:1.5px solid #cde4ee; border-radius:9px;
    font-size:14px; color:#2a3a31; outline:none;
    font-family:'Plus Jakarta Sans',sans-serif; transition:border-color .18s;
  }
  .form-input:focus { border-color:var(--gl); }

  .photo-upload-row { display:flex; align-items:center; gap:14px; margin-bottom:18px; }
  .photo-preview { width:54px; height:54px; border-radius:50%; background:rgba(56,201,176,.2); color:var(--gm); display:flex; align-items:center; justify-content:center; font-size:16px; font-weight:700; border:2px solid var(--ln); background-size:cover; background-position:center; flex-shrink:0; }
  .photo-upload-btn { padding:8px 14px; border-radius:8px; font-size:12.5px; font-weight:600; background:var(--gp); color:var(--gm); border:1px solid var(--ln); cursor:pointer; transition:background .15s; }
  .photo-upload-btn:hover { background:#cde4ee; }

  .modal-actions { display:flex; gap:10px; margin-top:20px; justify-content:flex-end; }
  .modal-btn { padding:10px 22px; border-radius:9px; font-size:13px; font-weight:700; transition:opacity .15s; }
  .modal-cancel { background:#eef2ef; color:#2a3a31; }
  .modal-cancel:hover { opacity:.8; }
  .modal-confirm { background:var(--gm); color:#fff; }
  .modal-confirm:hover { background:var(--gl); }

  /* ── MODAL LOGOUT ── */
  .lo-overlay { position:fixed; inset:0; background:rgba(10,18,14,.52); display:none; align-items:center; justify-content:center; z-index:2100; padding:20px; }
  .lo-overlay.open { display:flex; }
  .lo-modal { width:min(380px,100%); background:#fff; border-radius:14px; padding:26px; box-shadow:0 20px 48px rgba(0,0,0,.22); }
  .lo-icon { width:44px; height:44px; border-radius:50%; background:#FFF0EE; color:var(--red); display:flex; align-items:center; justify-content:center; margin-bottom:16px; }
  .lo-icon svg { width:22px; height:22px; }
  .lo-modal h3 { font-size:17px; font-weight:700; color:#17231C; margin-bottom:7px; }
  .lo-modal p { font-size:13.5px; color:#59645E; line-height:1.55; }
  .lo-actions { display:flex; justify-content:flex-end; gap:9px; margin-top:22px; }
  .lo-btn { border-radius:8px; min-height:38px; padding:0 16px; font-size:13px; font-weight:700; }
  .lo-cancel { background:#EEF1EF; color:#344039; }
  .lo-confirm { background:var(--red); color:#fff; }
  .lo-confirm:hover { opacity:.88; }

  /* ── TOAST ── */
  .toast {
    position:fixed; bottom:28px; right:28px; z-index:2000;
    background:var(--gd); color:#fff; padding:12px 22px; border-radius:10px;
    font-size:14px; font-weight:600; box-shadow:0 8px 24px rgba(0,0,0,.2);
    transform:translateY(60px); opacity:0; transition:all .3s ease;
    display:flex; align-items:center; gap:8px;
  }
  .toast.show { transform:translateY(0); opacity:1; }
  .toast-icon svg { width:16px; height:16px; display:block; }

  @media (max-width:900px) {
    .navbar { padding:0 16px; }
    .nav-links { display:none; }
    .page { padding:18px 16px 32px; }
    .profile-hero { flex-direction:column; align-items:flex-start; }
    .hero-edit-btn { align-self:flex-end; }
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
        <div class="av-img" id="navAvatar">BS</div>
        <span class="av-name" id="navName">Budi Santoso</span>
        <svg class="av-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
          <polyline points="6 9 12 15 18 9"/>
        </svg>
      </button>
      <div class="profile-menu">
        <div class="pm-role-info">
          <div class="pm-role-label">Masuk sebagai</div>
          <div class="pm-role-name" id="dropName">Budi Santoso</div>
          <span class="pm-role-chip">Petugas</span>
        </div>
        <button class="pm-item active-page" type="button">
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

  <!-- BREADCRUMB -->
  <div class="breadcrumb">
    <a href="dashboord">Dashboard</a>
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="9 18 15 12 9 6"/></svg>
    <span>Profil Saya</span>
  </div>

  <!-- HERO -->
  <div class="profile-hero">
    <div style="position:relative;">
      <div class="hero-avatar" id="heroAvatar">BS</div>
      <div class="hero-avatar-ring"></div>
    </div>
    <div class="hero-info">
      <div class="hero-name" id="heroName">Budi Santoso</div>
      <div class="hero-role-row">
        <span class="hero-role-badge">Petugas</span>
        <span class="hero-id">ID: PTC-2021-008</span>
      </div>
      <div class="hero-meta-row">
        <div class="hero-meta-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>
          </svg>
          <span id="heroEmail">budi@gmail.com</span>
        </div>
        <div class="hero-meta-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.65 3.18 2 2 0 0 1 3.62 1h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8 8a16 16 0 0 0 6 6l.36-.36a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 21 16z"/>
          </svg>
          <span>+62 812-3456-7890</span>
        </div>
        <div class="hero-meta-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
          </svg>
          <span>Bergabung Maret 2021</span>
        </div>
      </div>
    </div>
    <button class="hero-edit-btn" id="btnHeroEdit">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
      </svg>
      Edit Profil
    </button>
  </div>

  <!-- INFO AKUN (sekarang full width) -->
  <div class="section-card">
    <div class="section-head">
      <div class="section-title">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
          <path d="M20 21a8 8 0 0 0-16 0"/><circle cx="12" cy="7" r="4"/>
        </svg>
        Informasi Akun
      </div>
    </div>
    <div class="info-rows">
      <div class="info-row">
        <span class="info-key">Nama Lengkap</span>
        <span class="info-val" id="infoName">Budi Santoso</span>
      </div>
      <div class="info-row">
        <span class="info-key">ID Petugas</span>
        <span class="info-val">PTC-2021-008</span>
      </div>
      <div class="info-row">
        <span class="info-key">Email</span>
        <span class="info-val" id="infoEmail">budi@gmail.com</span>
      </div>
      <div class="info-row">
        <span class="info-key">No. Telepon</span>
        <span class="info-val">+62 812-3456-7890</span>
      </div>
      <div class="info-row">
        <span class="info-key">Status Akun</span>
        <span class="info-val">
          <span class="status-badge active">
            <span class="status-dot active"></span>
            Aktif
          </span>
        </span>
      </div>
      <div class="info-row">
        <span class="info-key">Bergabung</span>
        <span class="info-val">12 Maret 2021</span>
      </div>
    </div>
  </div>

</div>

<!-- MODAL EDIT PROFIL -->
<div class="modal-overlay" id="editProfileModal">
  <div class="modal-box">
    <div class="modal-title">Edit Profil</div>
    <div class="modal-sub">Perbarui informasi akun petugas Anda</div>

    <div class="photo-upload-row">
      <div class="photo-preview" id="editPhotoPreview">BS</div>
      <div>
        <label class="photo-upload-btn" for="editPhotoInput">Ganti Foto</label>
        <input type="file" id="editPhotoInput" accept="image/*" style="display:none">
        <div style="font-size:11.5px;color:var(--mu);margin-top:4px;">PNG, JPG maks. 2MB</div>
      </div>
    </div>

    <div class="form-group">
      <label class="form-label" for="editNameInput">Nama Lengkap</label>
      <input class="form-input" id="editNameInput" type="text" value="Budi Santoso">
    </div>
    <div class="form-group">
      <label class="form-label" for="editEmailInput">Email (Gmail)</label>
      <input class="form-input" id="editEmailInput" type="email" value="budi@gmail.com">
    </div>
    <div class="form-group">
      <label class="form-label" for="editPhoneInput">No. Telepon</label>
      <input class="form-input" id="editPhoneInput" type="tel" value="+62 812-3456-7890">
    </div>
    <div class="form-group">
      <label class="form-label" for="editPasswordInput">Password Baru <span style="font-weight:400;text-transform:none;letter-spacing:0;color:var(--mu)">(kosongkan jika tidak diubah)</span></label>
      <input class="form-input" id="editPasswordInput" type="password" placeholder="••••••••">
    </div>

    <div class="modal-actions">
      <button class="modal-btn modal-cancel" id="btnEditCancel">Batal</button>
      <button class="modal-btn modal-confirm" id="btnEditSave">Simpan Perubahan</button>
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
    <p>Sesi Anda akan diakhiri. Pastikan semua data sudah disimpan sebelum keluar.</p>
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
// ── STATE ──
let selectedPhoto = null;

// ── NOTIF ──
const notifBtn   = document.getElementById('notifBtn');
const notifPanel = document.getElementById('notifPanel');
const notifWrap  = document.getElementById('notifWrap');

notifBtn.addEventListener('click', e => { e.stopPropagation(); notifPanel.classList.toggle('open'); });
document.getElementById('notifClear').addEventListener('click', () => {
  document.querySelectorAll('.notif-item.unread').forEach(el => el.classList.remove('unread'));
  document.getElementById('notifDot').classList.add('hidden');
});

// ── PROFILE DROPDOWN ──
const avWrap = document.getElementById('avWrap');
const avBtn  = document.getElementById('avBtn');
avBtn.addEventListener('click', e => { e.stopPropagation(); avWrap.classList.toggle('open'); });

document.addEventListener('click', e => {
  if (!notifWrap.contains(e.target)) notifPanel.classList.remove('open');
  if (!avWrap.contains(e.target)) avWrap.classList.remove('open');
});

// ── EDIT MODAL ──
const editModal = document.getElementById('editProfileModal');

function openEditModal() {
  avWrap.classList.remove('open');
  selectedPhoto = null;
  editModal.classList.add('show');
}

document.getElementById('btnEditProfile').addEventListener('click', openEditModal);
document.getElementById('btnHeroEdit').addEventListener('click', openEditModal);
document.getElementById('btnEditCancel').addEventListener('click', () => editModal.classList.remove('show'));
editModal.addEventListener('click', e => { if (e.target === editModal) editModal.classList.remove('show'); });

// Photo preview
document.getElementById('editPhotoInput').addEventListener('change', function() {
  const file = this.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = e => {
    selectedPhoto = e.target.result;
    paintEl(document.getElementById('editPhotoPreview'), selectedPhoto);
  };
  reader.readAsDataURL(file);
});

// Save
document.getElementById('btnEditSave').addEventListener('click', () => {
  const name  = document.getElementById('editNameInput').value.trim();
  const email = document.getElementById('editEmailInput').value.trim();
  if (!name) { alert('Nama tidak boleh kosong'); return; }
  if (!email.endsWith('@gmail.com')) { alert('Email harus berakhiran @gmail.com'); return; }

  // Update UI
  document.getElementById('heroName').textContent   = name;
  document.getElementById('heroEmail').textContent  = email;
  document.getElementById('infoName').textContent   = name;
  document.getElementById('infoEmail').textContent  = email;
  document.getElementById('navName').textContent    = name;
  document.getElementById('dropName').textContent   = name;

  if (selectedPhoto) {
    paintEl(document.getElementById('heroAvatar'), selectedPhoto);
    paintEl(document.getElementById('navAvatar'), selectedPhoto);
    paintEl(document.getElementById('editPhotoPreview'), selectedPhoto);
  }

  document.getElementById('editPasswordInput').value = '';
  editModal.classList.remove('show');
  showToast('Profil berhasil diperbarui!');
});

// ── LOGOUT ──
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

// ── ESC ──
document.addEventListener('keydown', e => {
  if (e.key === 'Escape') {
    editModal.classList.remove('show');
    document.getElementById('logoutOverlay').classList.remove('open');
    notifPanel.classList.remove('open');
    avWrap.classList.remove('open');
  }
});

// ── HELPERS ──
function paintEl(el, photoUrl) {
  el.style.backgroundImage = `url('${photoUrl}')`;
  el.style.backgroundSize = 'cover';
  el.style.backgroundPosition = 'center';
  el.textContent = '';
}

function showToast(msg) {
  const toast = document.getElementById('toast');
  document.getElementById('toastMsg').textContent = msg;
  document.getElementById('toastIcon').innerHTML =
    `<svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.4" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>`;
  toast.classList.add('show');
  setTimeout(() => toast.classList.remove('show'), 2800);
}
</script>
</body>
</html>