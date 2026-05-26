
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<title>PICEK - Kelola Ulasan</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap');

  :root {
    --green-dark:#1e4532;
    --green-mid:#2B5740;
    --green-light:#3D7E5C;
    --green-pale:#e8f2ec;
    --accent:#87C957;
    --orange:#F08B13;
    --red:#e03c2a;
    --line:#dde8e2;
    --muted:#6E7971;
    --bg:#F2F4F1;
    --tx:#1B241F;
  }

  *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }

  body {
    min-height:100vh;
    background:var(--bg);
    color:var(--tx);
    font-family:'Plus Jakarta Sans',sans-serif;
  }

  button, input, select, textarea { font:inherit; }
  button { cursor:pointer; border:none; }

  .navbar {
    width:100%;
    height:62px;
    background:var(--green-mid);
    display:flex;
    align-items:center;
    padding:0 28px;
    gap:0;
    box-shadow:0 2px 12px rgba(0,0,0,.18);
    position:sticky;
    top:0;
    z-index:100;
  }

  .logo-pill {
    display:flex;
    align-items:center;
    gap:10px;
    margin-right:28px;
    flex-shrink:0;
  }

  .logo-badge {
    background:var(--green-dark);
    border:1.5px solid rgba(255,255,255,.18);
    border-radius:8px;
    padding:4px 9px;
    font-family:'Playfair Display',serif;
    font-size:12px;
    font-weight:600;
    color:var(--accent);
  }

  .logo-wordmark {
    font-family:'Playfair Display',serif;
    font-size:19px;
    font-weight:600;
    color:#fff;
  }

  .nav-links {
    display:flex;
    align-items:center;
    gap:2px;
    flex:1;
    justify-content:center;
  }

  .nav-link {
    color:rgba(255,255,255,.65);
    font-size:13px;
    font-weight:500;
    cursor:pointer;
    white-space:nowrap;
    text-decoration:none;
    padding:7px 13px;
    border-radius:8px;
    transition:color .18s, background .18s;
  }

  .nav-link:hover { color:#fff; background:rgba(255,255,255,.08); }
  .nav-link.active {
    background:#fff;
    color:var(--green-mid);
    font-weight:600;
    box-shadow:0 1px 4px rgba(0,0,0,.12);
  }

  .nav-right {
    display:flex;
    align-items:center;
    gap:8px;
    flex-shrink:0;
  }

  .notif-wrap,
  .av-wrap { position:relative; }

  .notif-btn {
    width:36px;
    height:36px;
    border-radius:50%;
    background:rgba(255,255,255,.1);
    border:1.5px solid rgba(255,255,255,.18);
    display:flex;
    align-items:center;
    justify-content:center;
    position:relative;
    transition:background .15s;
  }

  .notif-btn:hover { background:rgba(255,255,255,.2); }
  .notif-btn svg { width:18px; height:18px; color:#fff; }

  .notif-dot {
    position:absolute;
    width:8px;
    height:8px;
    top:6px;
    right:6px;
    border-radius:50%;
    background:#FBBF24;
    border:1.5px solid var(--green-mid);
  }

  .notif-dot.hidden { display:none; }

  .notif-panel {
    position:absolute;
    top:calc(100% + 10px);
    right:0;
    width:300px;
    background:#fff;
    border:1px solid var(--line);
    border-radius:12px;
    box-shadow:0 14px 34px rgba(30,69,50,.18);
    overflow:hidden;
    display:none;
    z-index:200;
  }

  .notif-panel.open { display:block; }

  .notif-panel::before {
    content:"";
    position:absolute;
    top:-7px;
    right:14px;
    width:12px;
    height:12px;
    background:#fff;
    border-left:1px solid var(--line);
    border-top:1px solid var(--line);
    transform:rotate(45deg);
  }

  .notif-head {
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:12px 16px 10px;
    border-bottom:1px solid #edf3ef;
  }

  .notif-head-title { font-size:13.5px; font-weight:700; color:#17231C; }
  .notif-clear-btn { font-size:12px; font-weight:600; color:var(--green-mid); background:none; }
  .notif-clear-btn:hover { text-decoration:underline; }

  .notif-item {
    display:flex;
    align-items:flex-start;
    gap:10px;
    padding:11px 16px;
    border-bottom:1px solid #f0f4f1;
    transition:background .12s;
  }

  .notif-item:last-child { border-bottom:none; }
  .notif-item:hover { background:#f6faf7; }
  .notif-item.unread { background:#F0F7FF; }

  .n-ic {
    width:32px;
    height:32px;
    border-radius:50%;
    flex-shrink:0;
    display:flex;
    align-items:center;
    justify-content:center;
  }

  .n-ic svg { width:15px; height:15px; }
  .n-ic.green { background:#EFF8E9; color:#2B5740; }
  .n-ic.blue { background:#EFF4FF; color:#3B5FC0; }
  .n-msg { font-size:12.5px; color:#2C3A32; line-height:1.45; }
  .n-time { font-size:11px; color:var(--muted); margin-top:2px; }

  .av-btn {
    display:flex;
    align-items:center;
    gap:8px;
    background:rgba(255,255,255,.1);
    border:1.5px solid rgba(255,255,255,.18);
    border-radius:100px;
    padding:4px 10px 4px 4px;
    transition:background .15s;
  }

  .av-btn:hover { background:rgba(255,255,255,.2); }

  .av-img {
    width:32px;
    height:32px;
    border-radius:50%;
    background:#c8d9cc;
    color:var(--green-mid);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:12px;
    font-weight:700;
    background-size:cover;
    background-position:center;
    flex-shrink:0;
  }

  .av-name { font-size:13px; font-weight:600; color:#fff; }

  .av-chevron {
    width:14px;
    height:14px;
    color:rgba(255,255,255,.7);
    transition:transform .18s;
    flex-shrink:0;
  }

  .av-wrap.open .av-chevron { transform:rotate(180deg); }

  .profile-menu {
    position:absolute;
    top:calc(100% + 10px);
    right:0;
    width:190px;
    background:#fff;
    border:1px solid var(--line);
    border-radius:12px;
    box-shadow:0 14px 34px rgba(30,69,50,.18);
    padding:6px;
    display:none;
    z-index:200;
  }

  .av-wrap.open .profile-menu { display:block; }

  .profile-menu::before {
    content:"";
    position:absolute;
    top:-7px;
    right:22px;
    width:12px;
    height:12px;
    background:#fff;
    border-left:1px solid var(--line);
    border-top:1px solid var(--line);
    transform:rotate(45deg);
  }

  .pm-item {
    display:flex;
    align-items:center;
    gap:9px;
    padding:10px 12px;
    border-radius:8px;
    background:transparent;
    width:100%;
    text-align:left;
    font-size:13px;
    font-weight:600;
    color:#263c30;
    transition:background .12s;
    text-decoration:none;
  }

  .pm-item:hover { background:var(--green-pale); color:var(--green-mid); }
  .pm-item svg { width:16px; height:16px; flex-shrink:0; }
  .pm-item.danger { color:#B13326; }
  .pm-item.danger:hover { background:#FFF0EE; color:var(--red); }
  .pm-div { height:1px; background:#EDF3EF; margin:4px 0; }

  .page {
    width:min(1120px, calc(100% - 48px));
    margin:auto;
    padding:34px 0 56px;
  }

  .page-hd { margin-bottom:24px; }
  .page-hd h1 { font-size:26px; font-weight:700; color:#16241c; }
  .page-hd p { margin-top:5px; font-size:13.5px; color:var(--muted); }

  .shell {
    background:#fff;
    border:1px solid var(--line);
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 8px 28px rgba(30,61,47,.08);
  }

  .toolbar {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    padding:12px 16px;
    border-bottom:1px solid var(--line);
    background:#FAFBF9;
  }

  .btn-add {
    display:inline-flex;
    align-items:center;
    gap:7px;
    background:var(--green-mid);
    color:#fff;
    border-radius:8px;
    padding:0 16px;
    height:38px;
    font-size:13.5px;
    font-weight:600;
    transition:background .15s;
    white-space:nowrap;
  }

  .btn-add:hover { background:var(--green-dark); }
  .btn-add svg { width:15px; height:15px; flex-shrink:0; }

  .search {
    display:flex;
    align-items:center;
    gap:8px;
    border:1px solid #D7E0D9;
    border-radius:8px;
    background:#fff;
    padding:0 11px;
    height:38px;
    width:min(300px,100%);
  }

  .search svg { width:15px; height:15px; color:var(--muted); flex-shrink:0; }
  .search input { flex:1; border:none; outline:none; font-size:13.5px; background:transparent; }

  .tscroll { overflow-x:auto; }

  table {
    width:100%;
    border-collapse:collapse;
    table-layout:fixed;
    min-width:860px;
  }

  col.c1 { width:15%; }
  col.c2 { width:24%; }
  col.c3 { width:19%; }
  col.c4 { width:10%; }
  col.c5 { width:22%; }
  col.c6 { width:10%; }

  thead th {
    background:var(--green-dark);
    color:rgba(255,255,255,.78);
    padding:12px 14px;
    font-size:11px;
    font-weight:700;
    letter-spacing:.06em;
    text-transform:uppercase;
    text-align:left;
    white-space:nowrap;
  }

  thead th.center { text-align:center; }

  tbody tr { border-bottom:1px solid var(--line); transition:background .1s; }
  tbody tr:last-child { border-bottom:none; }
  tbody tr:hover { background:#F6FAF6; }

  tbody td {
    padding:13px 14px;
    font-size:13.5px;
    color:#223028;
    vertical-align:middle;
    overflow:hidden;
  }

  tbody td.center { text-align:center; }

  .uc { display:flex; align-items:center; gap:8px; }

  .uc-av {
    width:30px;
    height:30px;
    border-radius:50%;
    flex-shrink:0;
    background:#EEF5EF;
    color:var(--green-mid);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:12px;
    font-weight:700;
  }

  .uc-name { font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }

  .book-info { display:flex; align-items:center; gap:10px; min-width:0; }

  .book-cover {
    width:34px;
    height:46px;
    border-radius:4px;
    flex-shrink:0;
    object-fit:cover;
    background:#EEF5EF;
    border:1px solid var(--line);
  }

  .bc { display:flex; flex-direction:column; gap:2px; min-width:0; }
  .bc-title { font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
  .bc-author { font-size:12px; color:var(--muted); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }

  .isbn {
    display:inline-block;
    padding:4px 9px;
    background:#F0F4F1;
    color:#405248;
    border-radius:6px;
    font-size:12px;
    white-space:nowrap;
    overflow:hidden;
    text-overflow:ellipsis;
    max-width:100%;
  }

  .rating {
    display:inline-flex;
    align-items:center;
    gap:4px;
    padding:4px 10px;
    border-radius:100px;
    background:#EFF8E9;
    color:#497F2F;
    font-size:12.5px;
    font-weight:700;
    white-space:nowrap;
  }

  .star { color:#D99A00; }

  .rv-text {
    display:-webkit-box;
    overflow:hidden;
    font-size:13px;
    color:#2C3A32;
    line-height:1.45;
    -webkit-line-clamp:2;
    -webkit-box-orient:vertical;
  }

  .rv-more {
    background:transparent;
    color:var(--green-mid);
    font-size:12px;
    font-weight:700;
    padding:3px 0 0;
    display:block;
  }

  .rv-more:hover { text-decoration:underline; }

  .aksi { display:flex; justify-content:center; gap:6px; }

  .ic-btn {
    width:32px;
    height:32px;
    border-radius:7px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    transition:transform .1s, opacity .1s;
  }

  .ic-btn:hover { transform:translateY(-1px); opacity:.85; }
  .ic-btn svg { width:14px; height:14px; }
  .ic-del { background:#FDECEA; color:var(--red); }

  .empty td {
    padding:36px;
    text-align:center;
    color:var(--muted);
    font-style:italic;
    font-size:13.5px;
  }

  .overlay {
    position:fixed;
    inset:0;
    z-index:1000;
    background:rgba(10,18,14,.5);
    display:none;
    align-items:center;
    justify-content:center;
    padding:20px;
  }

  .overlay.open,
  .overlay.show { display:flex; }

  .modal {
    width:min(440px,100%);
    background:#fff;
    border-radius:12px;
    padding:26px;
    box-shadow:0 20px 48px rgba(0,0,0,.22);
    animation:pop .15s ease-out;
  }

  @keyframes pop {
    from { transform:translateY(6px) scale(.97); opacity:0; }
    to { transform:none; opacity:1; }
  }

  .modal-head { margin-bottom:16px; }
  .modal-head h3 { font-size:17px; font-weight:700; color:#17231C; }
  .modal-head p { margin-top:4px; font-size:13px; color:var(--muted); }

  .modal-icon {
    width:42px;
    height:42px;
    border-radius:50%;
    background:#FDECEA;
    color:var(--red);
    display:flex;
    align-items:center;
    justify-content:center;
    margin-bottom:14px;
  }

  .modal-icon svg { width:20px; height:20px; }
  .modal-body { font-size:13.5px; color:#59645E; line-height:1.55; }

  .modal-foot {
    display:flex;
    justify-content:flex-end;
    gap:8px;
    margin-top:22px;
  }

  .mb {
    border-radius:8px;
    min-height:38px;
    padding:0 16px;
    font-size:13px;
    font-weight:700;
    transition:opacity .15s;
  }

  .mb:hover { opacity:.84; }
  .mb-cancel { background:#EEF1EF; color:#344039; }
  .mb-save { background:var(--green-mid); color:#fff; }
  .mb-del { background:var(--red); color:#fff; }

  .fgrid { display:grid; grid-template-columns:1fr 1fr; gap:13px 15px; }
  .fgrid .s2 { grid-column:1/-1; }

  .field > label {
    display:block;
    margin-bottom:5px;
    font-size:11.5px;
    font-weight:700;
    letter-spacing:.04em;
    text-transform:uppercase;
    color:#4a5a52;
  }

  .field input,
  .field select,
  .field textarea,
  .modal-input {
    width:100%;
    border:1px solid #D7E0D9;
    border-radius:8px;
    padding:9px 11px;
    font-size:13.5px;
    color:var(--tx);
    outline:none;
    transition:border-color .15s, box-shadow .15s;
  }

  .field input:focus,
  .field select:focus,
  .field textarea:focus,
  .modal-input:focus {
    border-color:var(--green-mid);
    box-shadow:0 0 0 3px rgba(43,87,64,.12);
  }

  .field select {
    appearance:none;
    background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%236E7971' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E") no-repeat right 11px center white;
    padding-right:30px;
  }

  .field textarea { resize:vertical; min-height:82px; }

  .modal-box {
    width:360px;
    padding:26px 28px;
    border-radius:14px;
    background:#fff;
    box-shadow:0 12px 40px rgba(0,0,0,.2);
  }

  .modal-title {
    font-family:'Playfair Display',serif;
    font-size:18px;
    color:var(--green-dark);
    margin-bottom:16px;
  }

  .modal-actions {
    display:flex;
    gap:10px;
    justify-content:flex-end;
    margin-top:18px;
  }

  .modal-btn {
    padding:9px 20px;
    border-radius:8px;
    font-size:13px;
    font-weight:600;
  }

  .modal-cancel { background:#eef2ef; color:#2a3a31; }
  .modal-confirm { background:var(--green-mid); color:#fff; }
  .modal-confirm:hover { background:var(--green-light); }

  .lo-overlay {
    position:fixed;
    inset:0;
    background:rgba(10,18,14,.52);
    display:none;
    align-items:center;
    justify-content:center;
    z-index:2100;
    padding:20px;
  }

  .lo-overlay.open { display:flex; }

  .lo-modal {
    width:min(380px,100%);
    background:#fff;
    border-radius:14px;
    padding:26px;
    box-shadow:0 20px 48px rgba(0,0,0,.22);
  }

  .lo-icon {
    width:44px;
    height:44px;
    border-radius:50%;
    background:#FFF0EE;
    color:var(--red);
    display:flex;
    align-items:center;
    justify-content:center;
    margin-bottom:16px;
  }

  .lo-icon svg { width:22px; height:22px; }
  .lo-modal h3 { font-size:17px; font-weight:700; color:#17231C; margin-bottom:7px; }
  .lo-modal p { font-size:13.5px; color:#59645E; line-height:1.55; }
  .lo-actions { display:flex; justify-content:flex-end; gap:9px; margin-top:22px; }
  .lo-btn { border-radius:8px; min-height:38px; padding:0 16px; font-size:13px; font-weight:700; }
  .lo-cancel { background:#EEF1EF; color:#344039; }
  .lo-confirm { background:var(--red); color:#fff; }

  @media (max-width:900px) {
    .navbar { padding:0 16px; }
    .nav-links { display:none; }
    .page { width:calc(100% - 28px); padding:24px 0 42px; }
    .toolbar { flex-direction:column; align-items:stretch; }
    .search { width:100%; }
    .fgrid { grid-template-columns:1fr; }
    .fgrid .s2 { grid-column:1; }
    .av-name { display:none; }
  }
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
    <a class="nav-link" href="pepegesatu">PEPEGE</a>
    <a class="nav-link" href="user">User</a>
    <a class="nav-link" href="petugas">Petugas</a>
    <a class="nav-link active" href="ulasanih">Ulasan</a>
  </div>

  <div class="nav-right">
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
            <div class="n-ic green">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 20h9"/>
                <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>
              </svg>
            </div>
            <div>
              <div class="n-msg">Ulasan baru dari <b>jelo</b></div>
              <div class="n-time">2 menit lalu</div>
            </div>
          </div>

          <div class="notif-item unread">
            <div class="n-ic blue">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
              </svg>
            </div>
            <div>
              <div class="n-msg">Stok buku <b>Animal Farm</b> hampir habis.</div>
              <div class="n-time">15 menit lalu</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="av-wrap" id="avWrap">
      <button class="av-btn" id="avBtn" type="button">
        <div class="av-img" id="navAvatar">FO</div>
        <span class="av-name">Admin</span>
        <svg class="av-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
          <polyline points="6 9 12 15 18 9"/>
        </svg>
      </button>

      <div class="profile-menu">
        <button class="pm-item" type="button" onclick="location.href='profilemin'">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <path d="M20 21a8 8 0 0 0-16 0"/>
            <circle cx="12" cy="7" r="4"/>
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

<main class="page">
  <div class="page-hd">
    <h1>Kelola Ulasan</h1>
    <p>Manajemen ulasan pembaca perpustakaan.</p>
  </div>

  <section class="shell">
    <div class="toolbar">
      <button class="btn-add" id="btnAdd">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <path d="M12 5v14M5 12h14"/>
        </svg>
        Tambah Ulasan
      </button>

      <label class="search">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="11" cy="11" r="7"/>
          <line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
        <input id="searchInput" type="search" placeholder="Cari akun, buku, atau ISBN...">
      </label>
    </div>

    <div class="tscroll">
      <table>
        <colgroup>
          <col class="c1"><col class="c2"><col class="c3">
          <col class="c4"><col class="c5"><col class="c6">
        </colgroup>
        <thead>
          <tr>
            <th>Nama Akun</th>
            <th>Nama Buku</th>
            <th>ISBN</th>
            <th class="center">Rating</th>
            <th>Ulasan</th>
            <th class="center">Aksi</th>
          </tr>
        </thead>
        <tbody id="tblBody"></tbody>
      </table>
    </div>
  </section>
</main>

<div class="overlay" id="editProfileModal">
  <div class="modal-box">
    <div class="modal-title">Edit Profil</div>

    <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px;">
      <div class="av-img" id="profilePreview">FO</div>
      <input type="file" id="editPhotoInput" accept="image/*">
    </div>

    <input class="modal-input" id="editNameInput" placeholder="Nama..." value="Admin" style="margin-bottom:10px;">
    <input class="modal-input" id="editEmailInput" type="email" placeholder="Gmail..." value="admin@gmail.com" style="margin-bottom:10px;">
    <input class="modal-input" id="editPasswordInput" type="password" placeholder="Password baru..." style="margin-bottom:10px;">

    <div class="modal-actions">
      <button class="modal-btn modal-cancel" id="btnEditProfileCancel">Batal</button>
      <button class="modal-btn modal-confirm" id="btnEditProfileSave">Simpan</button>
    </div>
  </div>
</div>

<div class="overlay" id="detailOverlay">
  <div class="modal">
    <div class="modal-head">
      <h3>Detail Ulasan</h3>
      <p id="detailSub"></p>
    </div>
    <div class="modal-body" id="detailText"></div>
    <div class="modal-foot">
      <button class="mb mb-cancel" id="btnDetailClose">Tutup</button>
    </div>
  </div>
</div>

<div class="overlay" id="formOverlay">
  <div class="modal">
    <div class="modal-head">
      <h3 id="formTitle">Tambah Ulasan</h3>
      <p>Isi semua kolom dengan lengkap.</p>
    </div>

    <div class="fgrid">
      <div class="field">
        <label>Nama Akun</label>
        <input id="fAkun" type="text" placeholder="cth. jelo">
      </div>

      <div class="field">
        <label>Rating</label>
        <select id="fRating">
          <option value="5">★ 5 / 5</option>
          <option value="4">★ 4 / 5</option>
          <option value="3">★ 3 / 5</option>
          <option value="2">★ 2 / 5</option>
          <option value="1">★ 1 / 5</option>
        </select>
      </div>

      <div class="field">
        <label>Nama Buku</label>
        <input id="fBuku" type="text" placeholder="cth. Animal Farm">
      </div>

      <div class="field">
        <label>Penulis</label>
        <input id="fPenulis" type="text" placeholder="cth. George Orwell">
      </div>

      <div class="field s2">
        <label>ISBN</label>
        <input id="fIsbn" type="text" placeholder="cth. 978-0-452-28424-1">
      </div>

      <div class="field s2">
        <label>Teks Ulasan</label>
        <textarea id="fUlasan" placeholder="Tulis ulasan lengkap di sini..."></textarea>
      </div>
    </div>

    <div class="modal-foot">
      <button class="mb mb-cancel" id="btnFormCancel">Batal</button>
      <button class="mb mb-save" id="btnFormSave">Simpan</button>
    </div>
  </div>
</div>

<div class="overlay" id="delOverlay">
  <div class="modal">
    <div class="modal-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <polyline points="3 6 5 6 21 6"/>
        <path d="M19 6l-1 14H6L5 6"/>
        <path d="M10 11v6M14 11v6M9 6V4h6v2"/>
      </svg>
    </div>
    <div class="modal-head">
      <h3>Hapus ulasan?</h3>
    </div>
    <div class="modal-body" id="delText"></div>
    <div class="modal-foot">
      <button class="mb mb-cancel" id="btnDelCancel">Batal</button>
      <button class="mb mb-del" id="btnDelConfirm">Hapus</button>
    </div>
  </div>
</div>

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

<script>
let data = [
  { id:1, akun:'jelo', buku:'Prinsipil Ekonomi', penulis:'Ferry Iwandi', isbn:'978-602-1234-56-7', rating:5, ulasan:'Buku ini membantu memahami konsep ekonomi dasar dengan bahasa yang ringan dan contoh yang mudah dibayangkan. Cocok untuk pembaca yang baru mulai belajar ekonomi.' },
  { id:2, akun:'Falk', buku:'Timun Jelita', penulis:'Raditya Dika', isbn:'978-602-9876-43-2', rating:4, ulasan:'Ceritanya lucu dan santai dibaca, cocok buat hiburan ringan setelah aktivitas sekolah. Beberapa bagian terasa sederhana, tapi tetap menyenangkan sampai selesai.' },
  { id:3, akun:'cylenkop', buku:'Animal Farm', penulis:'George Orwell', isbn:'978-0-452-28424-1', rating:4, ulasan:'Alurnya tajam dan pesannya kuat tentang kekuasaan, walaupun gaya bahasanya cukup serius. Buku ini membuat pembaca berpikir ulang tentang kepemimpinan dan manipulasi.' },
];

let nextId = 4;
let delId = null;
let selectedProfilePhoto = null;

const $ = id => document.getElementById(id);
const esc = s => String(s)
  .replace(/&/g,'&amp;')
  .replace(/</g,'&lt;')
  .replace(/>/g,'&gt;')
  .replace(/"/g,'&quot;');
const ini = n => (n || '?')[0].toUpperCase();

function open(id) {
  $(id).classList.add('open');
}

function close(id) {
  $(id).classList.remove('open');
}

function render() {
  const kw = $('searchInput').value.trim().toLowerCase();
  const body = $('tblBody');
  body.innerHTML = '';

  const list = data.filter(d =>
    [d.akun, d.buku, d.penulis, d.isbn, d.ulasan].join(' ').toLowerCase().includes(kw)
  );

  if (!list.length) {
    const tr = document.createElement('tr');
    tr.className = 'empty';
    tr.innerHTML = '<td colspan="6">Tidak ada ulasan yang ditemukan.</td>';
    body.appendChild(tr);
    return;
  }

  list.forEach(d => {
    const short = d.ulasan.length > 80 ? d.ulasan.slice(0, 78) + '...' : d.ulasan;
    const hasMore = d.ulasan.length > 80;
    const coverIsbn = esc(d.isbn.replaceAll('-', ''));

    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>
        <div class="uc">
          <div class="uc-av">${ini(d.akun)}</div>
          <span class="uc-name">${esc(d.akun)}</span>
        </div>
      </td>
      <td>
        <div class="book-info">
          <img class="book-cover" src="https://covers.openlibrary.org/b/isbn/${coverIsbn}-S.jpg" alt="">
          <div class="bc">
            <span class="bc-title">${esc(d.buku)}</span>
            <span class="bc-author">${esc(d.penulis)}</span>
          </div>
        </div>
      </td>
      <td><span class="isbn">${esc(d.isbn)}</span></td>
      <td class="center">
        <span class="rating"><span class="star">★</span>${d.rating}/5</span>
      </td>
      <td>
        <div class="rv-text">${esc(short)}</div>
        ${hasMore ? `<button class="rv-more" data-act="detail" data-id="${d.id}">Selengkapnya</button>` : ''}
      </td>
      <td class="center">
        <div class="aksi">
          <button class="ic-btn ic-del" data-act="del" data-id="${d.id}" title="Hapus">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polyline points="3 6 5 6 21 6"/>
              <path d="M19 6l-1 14H6L5 6"/>
              <path d="M10 11v6M14 11v6M9 6V4h6v2"/>
            </svg>
          </button>
        </div>
      </td>`;
    body.appendChild(tr);
  });
}

$('tblBody').addEventListener('click', e => {
  const btn = e.target.closest('[data-act]');
  if (!btn) return;

  const id = +btn.dataset.id;
  const d = data.find(x => x.id === id);
  const act = btn.dataset.act;

  if (act === 'detail') {
    $('detailSub').textContent = `${d.akun} - ${d.buku}`;
    $('detailText').textContent = d.ulasan;
    open('detailOverlay');
  }

  if (act === 'del') {
    delId = id;
    $('delText').textContent = `Ulasan dari akun "${d.akun}" untuk buku "${d.buku}" akan dihapus dari sistem.`;
    open('delOverlay');
  }
});

$('btnAdd').addEventListener('click', () => {
  $('formTitle').textContent = 'Tambah Ulasan';
  ['fAkun','fBuku','fPenulis','fIsbn','fUlasan'].forEach(id => $(id).value = '');
  $('fRating').value = '5';
  open('formOverlay');
  setTimeout(() => $('fAkun').focus(), 80);
});

$('btnFormSave').addEventListener('click', () => {
  const vals = {
    akun:$('fAkun').value.trim(),
    buku:$('fBuku').value.trim(),
    penulis:$('fPenulis').value.trim(),
    isbn:$('fIsbn').value.trim(),
    ulasan:$('fUlasan').value.trim(),
    rating:+$('fRating').value,
  };

  if (!vals.akun || !vals.buku || !vals.penulis || !vals.isbn || !vals.ulasan) {
    alert('Harap isi semua kolom terlebih dahulu.');
    return;
  }

  data.push({ id:nextId++, ...vals });
  close('formOverlay');
  render();
});

$('btnDelConfirm').addEventListener('click', () => {
  data = data.filter(x => x.id !== delId);
  close('delOverlay');
  render();
});

$('btnDetailClose').addEventListener('click', () => close('detailOverlay'));
$('btnFormCancel').addEventListener('click', () => close('formOverlay'));
$('btnDelCancel').addEventListener('click', () => close('delOverlay'));

['detailOverlay','formOverlay','delOverlay'].forEach(id => {
  $(id).addEventListener('click', e => {
    if (e.target === $(id)) close(id);
  });
});

$('searchInput').addEventListener('input', render);

const avWrap = $('avWrap');
const avBtn = $('avBtn');
const notifWrap = $('notifWrap');
const notifBtn = $('notifBtn');
const notifPanel = $('notifPanel');
const notifDot = $('notifDot');
const notifClear = $('notifClear');
const editProfileModal = $('editProfileModal');
const editPhotoInput = $('editPhotoInput');
const profilePreview = $('profilePreview');
const navAvatar = $('navAvatar');

avBtn.addEventListener('click', e => {
  e.stopPropagation();
  avWrap.classList.toggle('open');
  notifPanel.classList.remove('open');
});

notifBtn.addEventListener('click', e => {
  e.stopPropagation();
  notifPanel.classList.toggle('open');
  avWrap.classList.remove('open');
});


notifClear.addEventListener('click', () => {
  document.querySelectorAll('.notif-item.unread').forEach(el => el.classList.remove('unread'));
  notifDot.classList.add('hidden');
});

document.addEventListener('click', e => {
  if (!notifWrap.contains(e.target)) notifPanel.classList.remove('open');
  if (!avWrap.contains(e.target)) avWrap.classList.remove('open');
});

$('btnEditProfile').addEventListener('click', () => {
  avWrap.classList.remove('open');
  selectedProfilePhoto = null;
  editProfileModal.classList.add('show');
  $('editNameInput').focus();
});

$('btnEditProfileCancel').addEventListener('click', () => {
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

$('btnEditProfileSave').addEventListener('click', () => {
  const name = $('editNameInput').value.trim();
  const email = $('editEmailInput').value.trim();
  const password = $('editPasswordInput').value.trim();

  if (!name) {
    alert('Nama tidak boleh kosong');
    return;
  }

  if (!email.endsWith('@gmail.com')) {
    alert('Email harus gmail');
    return;
  }

  document.querySelector('.av-name').textContent = name;

  if (selectedProfilePhoto) {
    paintAvatar(navAvatar, selectedProfilePhoto);
    paintAvatar(profilePreview, selectedProfilePhoto);
  }

  console.log({
    nama:name,
    gmail:email,
    password:password || 'Tidak diubah',
    foto:selectedProfilePhoto
  });

  $('editPasswordInput').value = '';
  editProfileModal.classList.remove('show');
});

$('btnLogout').addEventListener('click', () => {
  avWrap.classList.remove('open');
  $('logoutOverlay').classList.add('open');
});

$('btnLogoutCancel').addEventListener('click', () => {
  $('logoutOverlay').classList.remove('open');
});

$('logoutOverlay').addEventListener('click', e => {
  if (e.target === $('logoutOverlay')) {
    $('logoutOverlay').classList.remove('open');
  }
});

$('btnLogoutConfirm').addEventListener('click', () => {
  location.href = 'logincuy';
});

document.addEventListener('keydown', e => {
  if (e.key === 'Escape') {
    ['detailOverlay','formOverlay','delOverlay'].forEach(close);
    notifPanel.classList.remove('open');
    avWrap.classList.remove('open');
    editProfileModal.classList.remove('show');
    $('logoutOverlay').classList.remove('open');
  }
});

function paintAvatar(el, photo) {
  el.style.backgroundImage = `url('${photo}')`;
  el.style.backgroundSize = 'cover';
  el.style.backgroundPosition = 'center';
  el.textContent = '';
}

render();
</script>
</body>
</html>
```