<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>PICEK - Manage Buku</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600&display=swap');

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
  }

  * { margin:0; padding:0; box-sizing:border-box; }

  body {
    background:#f0f4f1;
    font-family:'Plus Jakarta Sans',sans-serif;
    min-height:100vh;
  }

  button { font:inherit; cursor:pointer; border:none; }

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

  .av-wrap { position:relative; }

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
    overflow:hidden;
}

.av-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 50%;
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

  .page { padding:24px 40px 40px; }
  .top-row { display:flex; justify-content:space-between; align-items:center; margin-bottom:14px; }
  .page-title { font-family:'Playfair Display',serif; font-size:22px; color:var(--green-dark); }

  .tambah-buku-btn {
    display:flex;
    align-items:center;
    gap:8px;
    background:var(--green-mid);
    border-radius:8px;
    color:#fff;
    padding:10px 18px;
    font-size:13px;
    font-weight:600;
    transition:background .18s;
  }

  .tambah-buku-btn:hover { background:var(--green-dark); }

  .plus-icon {
    width:20px;
    height:20px;
    background:var(--accent);
    border-radius:5px;
    display:flex;
    align-items:center;
    justify-content:center;
    color:var(--green-dark);
    flex-shrink:0;
  }

  .plus-icon svg { width:14px; height:14px; }

  .filter-row { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:16px; align-items:center; }
  .filter-label { font-size:13px; font-weight:600; color:#4a6358; margin-right:4px; }

  .pill {
    padding:6px 16px;
    border-radius:32px;
    font-size:12.5px;
    font-weight:600;
    transition:opacity .18s, transform .14s, background .2s, color .2s;
  }

  .pill:hover { opacity:.85; transform:scale(1.03); }
  .pill.active { background:var(--orange); color:#fff; box-shadow:0 3px 8px rgba(240,139,19,.3); }
  .pill.default { background:#dde8e2; color:var(--green-mid); }

  .table-wrap {
    background:var(--green-mid);
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 2px 12px rgba(43,87,64,.18);
    margin-bottom:24px;
  }

  table { width:100%; border-collapse:collapse; }
  thead tr { background:var(--green-dark); }

  th {
    padding:13px 16px;
    text-align:left;
    font-size:12px;
    font-weight:600;
    color:rgba(255,255,255,.6);
    text-transform:uppercase;
    letter-spacing:.07em;
    white-space:nowrap;
  }

  th:last-child { text-align:center; }
  tbody tr { border-bottom:1px solid rgba(255,255,255,.08); transition:background .14s; }
  tbody tr:last-child { border-bottom:none; }
  tbody tr:hover { background:rgba(255,255,255,.05); }
  td { padding:12px 16px; font-size:13.5px; color:#fff; vertical-align:middle; }
  td:last-child { text-align:center; }

  .book-cover-thumb {
    width:36px;
    height:50px;
    border-radius:4px;
    object-fit:cover;
    display:block;
    box-shadow:1px 2px 6px rgba(0,0,0,.4);
  }

  .cover-placeholder {
    width:36px;
    height:50px;
    border-radius:4px;
    background:rgba(255,255,255,.1);
    border:1.5px dashed rgba(255,255,255,.3);
    display:flex;
    align-items:center;
    justify-content:center;
    color:rgba(255,255,255,.35);
  }

  .cover-placeholder svg { width:16px; height:16px; }

  .isbn-text { font-size:12px; color:rgba(255,255,255,.75); font-family:monospace; letter-spacing:.03em; }
  .stock-badge { display:inline-flex; align-items:center; gap:6px; font-size:13px; font-weight:600; }
  .stock-bar { width:48px; height:5px; background:rgba(255,255,255,.2); border-radius:10px; overflow:hidden; }
  .stock-fill { height:100%; background:var(--accent); border-radius:10px; }

  .kategori-chip {
    display:inline-block;
    padding:3px 10px;
    background:rgba(255,255,255,.13);
    border-radius:20px;
    font-size:11.5px;
    color:rgba(255,255,255,.9);
  }

  .action-btns { display:flex; gap:6px; justify-content:center; }

  .btn-edit,
  .btn-delete {
    width:32px;
    height:32px;
    border-radius:7px;
    display:flex;
    align-items:center;
    justify-content:center;
    transition:opacity .18s, transform .14s;
  }

  .btn-edit:hover,
  .btn-delete:hover { opacity:.8; transform:scale(1.08); }
  .btn-edit { background:#fff; }
  .btn-edit svg,
  .btn-delete svg { width:15px; height:15px; }
  .btn-delete { background:var(--red); border:1.5px solid rgba(255,255,255,.25); }

  .empty-row td { text-align:center; padding:32px; color:rgba(255,255,255,.45); font-style:italic; font-size:14px; }
  .bottom-panels { display:flex; gap:18px; }

  .kategori-panel {
    flex:1;
    background:var(--green-mid);
    border-radius:12px;
    box-shadow:0 2px 10px rgba(43,87,64,.18);
    padding:22px 26px;
    color:#fff;
  }

  .kategori-top { display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; }
  .kategori-title { font-family:'Playfair Display',serif; font-size:19px; }

  .tambah-btn {
    display:flex;
    align-items:center;
    gap:8px;
    background:rgba(255,255,255,.12);
    border:1.5px solid rgba(255,255,255,.3);
    border-radius:8px;
    color:#fff;
    padding:8px 14px;
    font-size:13px;
    font-weight:600;
    transition:background .18s;
  }

  .tambah-btn:hover { background:rgba(255,255,255,.2); }

  .table-head-k {
    display:flex;
    justify-content:space-between;
    padding-bottom:10px;
    border-bottom:1px solid rgba(255,255,255,.2);
    font-size:11px;
    font-weight:600;
    color:rgba(255,255,255,.5);
    text-transform:uppercase;
    letter-spacing:.08em;
    margin-bottom:4px;
  }

  .k-row {
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:13px 10px;
    border-bottom:1px solid rgba(255,255,255,.08);
    border-radius:6px;
    transition:background .15s;
    cursor:pointer;
  }

  .k-row:last-child { border-bottom:none; }
  .k-row:hover { background:rgba(255,255,255,.07); }
  .k-row.active-kat { background:rgba(135,201,87,.15); border-left:3px solid var(--accent); padding-left:7px; }
  .k-name { font-size:15px; font-weight:500; }
  .k-actions { display:flex; gap:6px; }

  .modal-overlay {
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.55);
    display:flex;
    align-items:center;
    justify-content:center;
    z-index:1000;
    opacity:0;
    pointer-events:none;
    transition:opacity .2s;
    padding:20px;
  }

  .modal-overlay.open,
  .modal-overlay.show {
    opacity:1;
    pointer-events:all;
  }

  .modal {
    background:#fff;
    border-radius:16px;
    padding:32px 36px;
    width:540px;
    max-width:95vw;
    max-height:90vh;
    overflow-y:auto;
    box-shadow:0 20px 60px rgba(0,0,0,.25);
    transform:translateY(20px);
    transition:transform .25s ease;
    position:relative;
  }

  .modal-overlay.open .modal { transform:translateY(0); }

  .modal-title {
    font-family:'Playfair Display',serif;
    font-size:22px;
    color:var(--green-dark);
    margin-bottom:24px;
  }

  .form-group { margin-bottom:16px; }
  .form-label { display:block; font-size:12px; font-weight:700; color:#4a6358; text-transform:uppercase; letter-spacing:.06em; margin-bottom:6px; }

  .form-input,
  .form-select {
    width:100%;
    padding:10px 14px;
    border:1.5px solid #d1ddd6;
    border-radius:8px;
    font-size:14px;
    font-family:'Plus Jakarta Sans',sans-serif;
    color:#1e3828;
    outline:none;
    transition:border-color .18s;
  }

  .form-input:focus,
  .form-select:focus { border-color:var(--green-light); }

  .form-row { display:flex; gap:14px; }
  .form-row .form-group { flex:1; }

  .modal-actions {
    display:flex;
    gap:10px;
    justify-content:flex-end;
    margin-top:24px;
  }

  .btn-cancel {
    padding:10px 22px;
    border-radius:8px;
    background:#f0f4f1;
    border:1.5px solid #d1ddd6;
    color:#4a6358;
    font-size:14px;
    font-weight:600;
    transition:background .18s;
  }

  .btn-cancel:hover { background:#e2ece6; }

  .btn-save {
    padding:10px 26px;
    border-radius:8px;
    background:var(--green-mid);
    color:#fff;
    font-size:14px;
    font-weight:600;
    transition:background .18s;
  }

  .btn-save:hover { background:var(--green-dark); }

  .modal-close {
    position:absolute;
    top:16px;
    right:18px;
    background:none;
    font-size:20px;
    color:#8aaa96;
    line-height:1;
  }

  .modal-close:hover { color:var(--red); }

  /* ── COVER UPLOAD AREA ── */
  .cover-upload-area {
    border:1.5px dashed #c8d9ce;
    border-radius:10px;
    background:#f6fbf8;
    padding:14px;
    display:flex;
    align-items:center;
    gap:14px;
    cursor:pointer;
    transition:border-color .18s, background .18s;
  }

  .cover-upload-area:hover { border-color:var(--green-light); background:#edf7f2; }

  .cover-upload-preview {
    width:48px;
    height:66px;
    border-radius:6px;
    background:#ddeae3;
    border:1.5px solid #c0d5ca;
    overflow:hidden;
    flex-shrink:0;
    display:flex;
    align-items:center;
    justify-content:center;
    color:#7aaa8e;
  }

  .cover-upload-preview img {
    width:100%;
    height:100%;
    object-fit:cover;
    display:none;
  }

  .cover-upload-preview svg { width:20px; height:20px; }

  .cover-upload-meta { flex:1; min-width:0; }
  .cover-upload-label { font-size:13px; font-weight:700; color:#2B5740; margin-bottom:3px; }
  .cover-upload-hint { font-size:12px; color:#7aaa8e; }

  .cover-upload-btns { display:flex; gap:7px; flex-shrink:0; }

  .cover-pick-btn {
    padding:7px 13px;
    border-radius:7px;
    background:var(--green-mid);
    color:#fff;
    font-size:12.5px;
    font-weight:600;
    transition:background .18s;
  }

  .cover-pick-btn:hover { background:var(--green-dark); }

  .cover-clear-btn {
    padding:7px 13px;
    border-radius:7px;
    background:#ffecea;
    color:var(--red);
    font-size:12.5px;
    font-weight:600;
    display:none;
    transition:background .18s;
  }

  .cover-clear-btn:hover { background:#ffd5d0; }
  /* ───────────────────── */

  .modal-box {
    width:360px;
    padding:26px 28px;
    border-radius:14px;
    background:#fff;
    box-shadow:0 12px 40px rgba(0,0,0,.2);
  }

  .modal-box .modal-title {
    font-size:18px;
    margin-bottom:16px;
  }

  .modal-input {
    width:100%;
    padding:10px 14px;
    border:1.5px solid #d0ddd5;
    border-radius:8px;
    font-size:14px;
    color:#2a3a31;
    outline:none;
  }

  .modal-input:focus { border-color:var(--green-light); }

  .modal-box .modal-actions {
    gap:10px;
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

  .toast {
    position:fixed;
    bottom:28px;
    right:28px;
    z-index:2000;
    background:var(--green-dark);
    color:#fff;
    padding:12px 22px;
    border-radius:10px;
    font-size:14px;
    font-weight:600;
    box-shadow:0 8px 24px rgba(0,0,0,.2);
    transform:translateY(60px);
    opacity:0;
    transition:all .3s ease;
    display:flex;
    align-items:center;
    gap:8px;
  }

  .toast.show { transform:translateY(0); opacity:1; }
  .toast-icon svg { width:16px; height:16px; display:block; }

  .confirm-overlay {
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.5);
    display:flex;
    align-items:center;
    justify-content:center;
    z-index:2000;
    opacity:0;
    pointer-events:none;
    transition:opacity .2s;
    padding:20px;
  }

  .confirm-overlay.open {
    opacity:1;
    pointer-events:all;
  }

  .confirm-box {
    background:#fff;
    border-radius:14px;
    padding:28px 32px;
    width:380px;
    max-width:92vw;
    box-shadow:0 16px 50px rgba(0,0,0,.22);
    text-align:center;
    transform:scale(.95);
    transition:transform .2s;
  }

  .confirm-overlay.open .confirm-box { transform:scale(1); }

  .confirm-icon {
    width:44px;
    height:44px;
    border-radius:50%;
    background:#FFF0EE;
    color:var(--red);
    display:flex;
    align-items:center;
    justify-content:center;
    margin:0 auto 12px;
  }

  .confirm-icon svg { width:22px; height:22px; }
  .confirm-title { font-size:17px; font-weight:700; color:#1e3828; margin-bottom:8px; }
  .confirm-msg { font-size:13.5px; color:#5a7a6a; margin-bottom:22px; line-height:1.5; }
  .confirm-btns { display:flex; gap:10px; justify-content:center; }
  .btn-confirm-cancel { padding:9px 24px; border-radius:8px; background:#f0f4f1; border:1.5px solid #d1ddd6; color:#4a6358; font-size:13.5px; font-weight:600; }
  .btn-confirm-ok { padding:9px 24px; border-radius:8px; background:var(--red); color:#fff; font-size:13.5px; font-weight:600; }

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
    .page { padding:18px 16px 32px; }
    .top-row { align-items:flex-start; gap:12px; flex-direction:column; }
    .table-wrap { overflow-x:auto; }
    table { min-width:900px; }
    .form-row { flex-direction:column; gap:0; }
    .bottom-panels { flex-direction:column; }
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
    <a class="nav-link active" href="managebuku">Manage Buku</a>
    <a class="nav-link" href="pepegesatu">PEPEGE</a>
    <a class="nav-link" href="user">User</a>
    <a class="nav-link" href="petugas">Petugas</a>
    <a class="nav-link" href="ulasanih">Ulasan</a>
  </div>

  <div class="nav-right">
    {{-- Avatar saja, tidak ada notifikasi --}}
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

<div class="page">
  <div class="top-row">
    <span class="page-title">Manage Buku</span>
    <button class="tambah-buku-btn" onclick="openAddModal()">
      <div class="plus-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round">
          <line x1="12" y1="5" x2="12" y2="19"/>
          <line x1="5" y1="12" x2="19" y2="12"/>
        </svg>
      </div>
      Tambah Buku
    </button>
  </div>

  <div class="filter-row" id="filterRow">
    <span class="filter-label">Kategori:</span>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th style="width:64px">Cover</th>
          <th style="width:25%">Judul Buku</th>
          <th>ISBN</th>
          <th>Penulis</th>
          <th>Stock</th>
          <th>Kategori</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody id="tableBody"></tbody>
    </table>
  </div>

  <div class="bottom-panels">
    <div class="kategori-panel">
      <div class="kategori-top">
        <div class="kategori-title">Kategori Buku</div>
        <button class="tambah-btn" onclick="openAddKatModal()">
          <div class="plus-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round">
              <line x1="12" y1="5" x2="12" y2="19"/>
              <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
          </div>
          Tambah Kategori
        </button>
      </div>
      <div class="table-head-k">
        <span>Nama Kategori</span>
        <span>Aksi</span>
      </div>
      <div id="kategoriList"></div>
    </div>
  </div>
</div>

<!-- Modal Edit Profil -->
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
    <input class="modal-input" id="editNameInput" placeholder="Nama..." value="{{ auth()->user()->name }}" style="margin-bottom:10px;">
    <input class="modal-input" id="editEmailInput" type="email" placeholder="Gmail..." value="{{ auth()->user()->email }}" style="margin-bottom:10px;">
    <input class="modal-input" id="editPasswordInput" type="password" placeholder="Password baru..." style="margin-bottom:10px;">
    <div class="modal-actions">
      <button class="modal-btn modal-cancel" id="btnEditProfileCancel">Batal</button>
      <button class="modal-btn modal-confirm" id="btnEditProfileSave">Simpan</button>
    </div>
  </div>
</div>

<!-- Modal Tambah/Edit Buku -->
<div class="modal-overlay" id="modalOverlay">
  <div class="modal">
    <button class="modal-close" onclick="closeModal()">&times;</button>
    <div class="modal-title" id="modalTitle">Tambah Buku</div>
    <input type="file" id="fCoverInput" name="gambar" accept="image/jpeg,image/png,image/webp" style="display:none;" onchange="onCoverSelected(this)">
    <div class="form-group">
      <label class="form-label">Cover Buku</label>
      <div class="cover-upload-area" onclick="document.getElementById('fCoverInput').click()">
        <div class="cover-upload-preview">
          <img id="coverPreviewImg" src="" alt="preview">
          <svg id="coverPreviewIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
            <rect x="3" y="3" width="18" height="18" rx="2"/>
            <circle cx="8.5" cy="8.5" r="1.5"/>
            <polyline points="21 15 16 10 5 21"/>
          </svg>
        </div>
        <div class="cover-upload-meta">
          <div class="cover-upload-label" id="coverUploadLabel">Pilih cover buku</div>
          <div class="cover-upload-hint">JPG / PNG / WebP &middot; maks. 2 MB</div>
        </div>
        <div class="cover-upload-btns" onclick="event.stopPropagation()">
          <button type="button" class="cover-pick-btn" onclick="document.getElementById('fCoverInput').click()">Pilih File</button>
          <button type="button" class="cover-clear-btn" id="coverClearBtn" onclick="clearCover()">Hapus</button>
        </div>
      </div>
    </div>
    <div class="form-row">
      <div class="form-group" style="flex:2">
        <label class="form-label">Judul Buku</label>
        <input class="form-input" id="fJudul" type="text" placeholder="Masukkan judul buku"/>
      </div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">ISBN</label>
        <input class="form-input" id="fIsbn" type="text" placeholder="978-xxx-xxx-xxx-x"/>
      </div>
      <div class="form-group">
        <label class="form-label">Penulis</label>
        <input class="form-input" id="fPenulis" type="text" placeholder="Nama penulis"/>
      </div>
    </div>
    <div class="form-group">
      <label class="form-label">Stok</label>
      <input class="form-input" id="fStok" type="number" placeholder="Jumlah stok" min="0"/>
    </div>
    <div class="form-group">
      <label class="form-label">Kategori</label>
      <select class="form-select" id="fKategori"></select>
    </div>
    <div class="modal-actions">
      <button class="btn-cancel" onclick="closeModal()">Batal</button>
      <button class="btn-save" onclick="saveModal()">Simpan</button>
    </div>
  </div>
</div>

<!-- Modal Kategori -->
<div class="modal-overlay" id="modalKatOverlay">
  <div class="modal" style="width:380px">
    <button class="modal-close" onclick="closeKatModal()">&times;</button>
    <div class="modal-title" id="modalKatTitle">Tambah Kategori</div>
    <div class="form-group">
      <label class="form-label">Nama Kategori</label>
      <input class="form-input" id="fKatNama" type="text" placeholder="Nama kategori baru"/>
    </div>
    <div class="modal-actions">
      <button class="btn-cancel" onclick="closeKatModal()">Batal</button>
      <button class="btn-save" onclick="saveKatModal()">Simpan</button>
    </div>
  </div>
</div>

<!-- Confirm Delete -->
<div class="confirm-overlay" id="confirmOverlay">
  <div class="confirm-box">
    <div class="confirm-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
        <polyline points="3 6 5 6 21 6"/>
        <path d="M19 6l-1 14H6L5 6"/>
        <path d="M10 11v6M14 11v6M9 6V4h6v2"/>
      </svg>
    </div>
    <div class="confirm-title" id="confirmTitle">Hapus Buku?</div>
    <div class="confirm-msg" id="confirmMsg">Apakah kamu yakin ingin menghapus buku ini?</div>
    <div class="confirm-btns">
      <button class="btn-confirm-cancel" onclick="closeConfirm()">Batal</button>
      <button class="btn-confirm-ok" onclick="doDelete()">Hapus</button>
    </div>
  </div>
</div>

<!-- Logout -->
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

<div class="toast" id="toast">
  <span class="toast-icon" id="toastIcon"></span>
  <span id="toastMsg"></span>
</div>

<script>
// ═══════════════ DATA DARI DATABASE ═══════════════
let books = {!! json_encode($bukus->map(function($b) {
    return [
        'id'       => $b->id,
        'judul'    => $b->judul,
        'isbn'     => $b->isbn,
        'penulis'  => $b->penulis,
        'stok'     => (int) $b->stok,
        'kategori' => $b->kategori,
        'cover' => $b->cover ? asset('storage/' . $b->cover) : null,  
    ];
})) !!};

let categories = {!! json_encode($kategoris->pluck('nama')) !!};
let kategoriIds = {!! json_encode($kategoris->mapWithKeys(fn($k) => [$k->nama => $k->id])) !!};

let activeCategory = 'Semua';
let editingId = null;
let deletingId = null;
let deletingKat = null;
let editingKatIdx = null;
let pendingCover = null;

/* ─── RENDER ─────────────────────────────────── */
function render() {
  renderPills();
  renderTable();
  renderKategori();
}

function renderPills() {
  const row = document.getElementById('filterRow');
  row.innerHTML = '<span class="filter-label">Kategori:</span>';
  ['Semua', ...categories].forEach(kat => {
    const btn = document.createElement('button');
    btn.className = 'pill ' + (activeCategory === kat ? 'active' : 'default');
    btn.textContent = kat;
    btn.onclick = () => { activeCategory = kat; render(); };
    row.appendChild(btn);
  });
}

function renderTable() {
  const tbody = document.getElementById('tableBody');
  const filtered = activeCategory === 'Semua'
    ? books
    : books.filter(b => b.kategori === activeCategory);

  if (!filtered.length) {
    tbody.innerHTML = '<tr class="empty-row"><td colspan="7">Tidak ada buku dalam kategori ini.</td></tr>';
    return;
  }

  tbody.innerHTML = filtered.map(b => {
    const coverCell = b.cover
      ? `<img class="book-cover-thumb" src="${b.cover}" alt="cover">`
      : `<div class="cover-placeholder">
           <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
             <rect x="3" y="3" width="18" height="18" rx="2"/>
             <circle cx="8.5" cy="8.5" r="1.5"/>
             <polyline points="21 15 16 10 5 21"/>
           </svg>
         </div>`;

    return `
      <tr>
        <td>${coverCell}</td>
        <td>${escHtml(b.judul)}</td>
        <td><span class="isbn-text">${escHtml(b.isbn)}</span></td>
        <td>${escHtml(b.penulis)}</td>
        <td>${b.stok}</td>
        <td><span class="kategori-chip">${escHtml(b.kategori)}</span></td>
        <td>
          <div class="action-btns">
            <button class="btn-edit" onclick="openEditModal(${b.id})" title="Edit">${iconEdit('#3D7E5C')}</button>
            <button class="btn-delete" onclick="confirmDeleteBook(${b.id})" title="Hapus">${iconTrash('white')}</button>
          </div>
        </td>
      </tr>`;
  }).join('');
}

function renderKategori() {
  const list = document.getElementById('kategoriList');
  list.innerHTML = categories.map((kat, i) => `
    <div class="k-row ${activeCategory === kat ? 'active-kat' : ''}" onclick="setKat('${escAttr(kat)}')">
      <span class="k-name">${escHtml(kat)}</span>
      <div class="k-actions" onclick="event.stopPropagation()">
        <button class="btn-edit" onclick="openEditKatModal(${i})" title="Edit">${iconEdit('#3D7E5C')}</button>
        <button class="btn-delete" onclick="confirmDeleteKat(${i})" title="Hapus">${iconTrash('white')}</button>
      </div>
    </div>
  `).join('');
}

function setKat(kat) { activeCategory = kat; render(); }

function populateKatSelect(selected) {
  const sel = document.getElementById('fKategori');
  sel.innerHTML = categories.map(k => `<option value="${escAttr(k)}" ${k === selected ? 'selected' : ''}>${escHtml(k)}</option>`).join('');
}

/* ─── COVER ──────────────────────────────── */
function onCoverSelected(input) {
  const file = input.files[0];
  if (!file) return;
  if (file.size > 2 * 1024 * 1024) {
    showToast('Ukuran cover maks. 2 MB.', false);
    input.value = '';
    return;
  }
  const reader = new FileReader();
  reader.onload = e => setCoverPreview(e.target.result, file.name);
  reader.readAsDataURL(file);
}

function setCoverPreview(dataUrl, filename) {
  pendingCover = dataUrl;
  document.getElementById('coverPreviewImg').src = dataUrl;
  document.getElementById('coverPreviewImg').style.display = 'block';
  document.getElementById('coverPreviewIcon').style.display = 'none';
  document.getElementById('coverUploadLabel').textContent = filename || 'Cover dipilih';
  document.getElementById('coverClearBtn').style.display = 'inline-flex';
}

function clearCover() {
  pendingCover = null;
  document.getElementById('coverPreviewImg').src = '';
  document.getElementById('coverPreviewImg').style.display = 'none';
  document.getElementById('coverPreviewIcon').style.display = '';
  document.getElementById('coverUploadLabel').textContent = 'Pilih cover buku';
  document.getElementById('coverClearBtn').style.display = 'none';
  document.getElementById('fCoverInput').value = '';
}

/* ─── MODAL BUKU ──────────────────────────── */
function openEditModal(id) {
  const book = books.find(b => b.id === id);
  if (!book) return;
  editingId = id;
  document.getElementById('modalTitle').textContent = 'Edit Buku';
  document.getElementById('fJudul').value = book.judul;
  document.getElementById('fIsbn').value = book.isbn;
  document.getElementById('fPenulis').value = book.penulis;
  document.getElementById('fStok').value = book.stok;
  populateKatSelect(book.kategori);
  if (book.cover) {
    setCoverPreview(book.cover, 'Cover tersimpan');
  } else {
    clearCover();
  }
  document.getElementById('modalOverlay').classList.add('open');
}

function openAddModal() {
  editingId = null;
  document.getElementById('modalTitle').textContent = 'Tambah Buku';
  document.getElementById('fJudul').value = '';
  document.getElementById('fIsbn').value = '';
  document.getElementById('fPenulis').value = '';
  document.getElementById('fStok').value = '';
  populateKatSelect(activeCategory !== 'Semua' ? activeCategory : categories[0] || '');
  clearCover();
  document.getElementById('modalOverlay').classList.add('open');
}

function closeModal() { document.getElementById('modalOverlay').classList.remove('open'); }

async function saveModal() {
  const judul = document.getElementById('fJudul').value.trim();
  const isbn = document.getElementById('fIsbn').value.trim();
  const penulis = document.getElementById('fPenulis').value.trim();
  const stok = parseInt(document.getElementById('fStok').value, 10) || 0;
  const kategori = document.getElementById('fKategori').value;

  if (!judul || !isbn || !penulis) { showToast('Mohon isi semua field wajib.', false); return; }

  const formData = new FormData();
  formData.append('judul', judul);
  formData.append('isbn', isbn);
  formData.append('penulis', penulis);
  formData.append('stok', stok);
  formData.append('kategori', kategori);

  const coverInput = document.getElementById('fCoverInput');
  if (coverInput.files[0]) {
    formData.append('gambar', coverInput.files[0]);
  }

  const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

  try {
    let res;
    if (editingId !== null) {
      formData.append('_method', 'PUT');
      res = await fetch(`/managebuku/${editingId}`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': token },
        body: formData
      });
    } else {
      res = await fetch('/managebuku', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': token },
        body: formData
      });
    }

    const data = await res.json();
    if (data.success) {
      if (editingId !== null) {
        const idx = books.findIndex(b => b.id === editingId);
        books[idx] = { ...books[idx], judul, isbn, penulis, stok, kategori, cover: data.cover_url || books[idx].cover };
      } else {
        books.push({ id: data.id, judul, isbn, penulis, stok, kategori, cover: data.cover_url || null });
      }
      showToast(editingId ? 'Buku diperbarui!' : 'Buku ditambahkan!');
      closeModal();
      render();
    } else {
      showToast(data.message || 'Gagal menyimpan.', false);
    }
  } catch (err) {
    showToast('Terjadi kesalahan jaringan.', false);
  }
}

/* ─── MODAL KATEGORI ──────────────────────── */
function openAddKatModal() {
  editingKatIdx = null;
  document.getElementById('modalKatTitle').textContent = 'Tambah Kategori';
  document.getElementById('fKatNama').value = '';
  document.getElementById('modalKatOverlay').classList.add('open');
}

function openEditKatModal(idx) {
  editingKatIdx = idx;
  document.getElementById('modalKatTitle').textContent = 'Edit Kategori';
  document.getElementById('fKatNama').value = categories[idx];
  document.getElementById('modalKatOverlay').classList.add('open');
}

function closeKatModal() {
  document.getElementById('modalKatOverlay').classList.remove('open');
}

async function saveKatModal() {
  const nama = document.getElementById('fKatNama').value.trim();
  if (!nama) { showToast('Nama kategori tidak boleh kosong.', false); return; }

  const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

  try {
    let res;
    if (editingKatIdx !== null) {
      const oldNama = categories[editingKatIdx];
      const katId = kategoriIds[oldNama];
      res = await fetch(`/kategori/${katId}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
        body: JSON.stringify({ nama })
      });
      const data = await res.json();
      if (data.success) {
        categories[editingKatIdx] = nama;
        kategoriIds[nama] = katId;
        delete kategoriIds[oldNama];
        books.forEach(b => { if (b.kategori === oldNama) b.kategori = nama; });
        if (activeCategory === oldNama) activeCategory = nama;
        showToast('Kategori diperbarui!');
      }
    } else {
      res = await fetch('/kategori', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
        body: JSON.stringify({ nama })
      });
      const data = await res.json();
      if (data.id) {
        categories.push(nama);
        kategoriIds[nama] = data.id;
        showToast('Kategori ditambahkan!');
      }
    }
    closeKatModal();
    render();
  } catch (err) {
    showToast('Gagal menyimpan kategori.', false);
  }
}

/* ─── DELETE ──────────────────────────────── */
function confirmDeleteBook(id) {
  deletingId = id; deletingKat = null;
  const book = books.find(b => b.id === id);
  document.getElementById('confirmTitle').textContent = 'Hapus Buku?';
  document.getElementById('confirmMsg').textContent = `Apakah kamu yakin ingin menghapus "${book.judul}"?`;
  document.getElementById('confirmOverlay').classList.add('open');
}

function confirmDeleteKat(idx) {
  deletingKat = idx; deletingId = null;
  const kat = categories[idx];
  document.getElementById('confirmTitle').textContent = 'Hapus Kategori?';
  document.getElementById('confirmMsg').textContent = `Hapus kategori "${kat}"?`;
  document.getElementById('confirmOverlay').classList.add('open');
}

function closeConfirm() {
  document.getElementById('confirmOverlay').classList.remove('open');
  deletingId = null; deletingKat = null;
}

async function doDelete() {
  const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
  if (deletingId !== null) {
    const res = await fetch(`/managebuku/${deletingId}`, {
      method: 'DELETE',
      headers: { 'X-CSRF-TOKEN': token }
    });
    const data = await res.json();
    if (data.success) {
      books = books.filter(b => b.id !== deletingId);
      showToast('Buku dihapus.');
    }
  } else if (deletingKat !== null) {
    const kat = categories[deletingKat];
    const katId = kategoriIds[kat];
    const res = await fetch(`/kategori/${katId}`, {
      method: 'DELETE',
      headers: { 'X-CSRF-TOKEN': token }
    });
    const data = await res.json();
    if (data.success) {
      categories.splice(deletingKat, 1);
      delete kategoriIds[kat];
      if (activeCategory === kat) activeCategory = 'Semua';
      showToast('Kategori dihapus.');
    }
  }
  closeConfirm();
  render();
}

/* ─── TOAST ───────────────────────────────── */
function showToast(msg, success = true) {
  const toast = document.getElementById('toast');
  document.getElementById('toastMsg').textContent = msg;
  document.getElementById('toastIcon').innerHTML = success ? iconCheck() : iconAlert();
  toast.classList.add('show');
  setTimeout(() => toast.classList.remove('show'), 2800);
}

/* ─── NAVBAR INTERACTIONS (tanpa notifikasi) ─────────────────── */
const avWrap = document.getElementById('avWrap');
const avBtn  = document.getElementById('avBtn');

avBtn.addEventListener('click', e => {
  e.stopPropagation();
  avWrap.classList.toggle('open');
});

document.addEventListener('click', e => {
  if (!avWrap.contains(e.target)) avWrap.classList.remove('open');
});

// Edit Profil
document.getElementById('btnEditProfile').addEventListener('click', () => {
  avWrap.classList.remove('open');
  document.getElementById('editProfileModal').classList.add('show');
  document.getElementById('editNameInput').focus();
});

document.getElementById('btnEditProfileCancel').addEventListener('click', () => {
  document.getElementById('editProfileModal').classList.remove('show');
});

document.getElementById('editProfileModal').addEventListener('click', e => {
  if (e.target === document.getElementById('editProfileModal'))
    document.getElementById('editProfileModal').classList.remove('show');
});

document.getElementById('editPhotoInput').addEventListener('change', () => {
  const file = document.getElementById('editPhotoInput').files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = e => {
    document.getElementById('profilePreview').innerHTML = `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">`;
  };
  reader.readAsDataURL(file);
});

document.getElementById('btnEditProfileSave').addEventListener('click', async () => {
  const name = document.getElementById('editNameInput').value.trim();
  const email = document.getElementById('editEmailInput').value.trim();
  const password = document.getElementById('editPasswordInput').value.trim();

  if (!name) { alert('Nama tidak boleh kosong.'); return; }
  if (!email.endsWith('@gmail.com')) { alert('Email harus Gmail.'); return; }

  const formData = new FormData();
  formData.append('_method', 'PUT');
  formData.append('name', name);
  formData.append('email', email);
  if (password) formData.append('password', password);
  const photoInput = document.getElementById('editPhotoInput');
  if (photoInput.files[0]) formData.append('photo', photoInput.files[0]);

  const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
  try {
    const res = await fetch('{{ route("profile.update") }}', {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': token },
      body: formData
    });
    const data = await res.json();
    if (data.success) {
      document.getElementById('navName').textContent = name;
      const navAvatar = document.getElementById('navAvatar');
      if (data.photo_url) {
        navAvatar.innerHTML = `<img src="${data.photo_url}" alt="Avatar">`;
      } else {
        navAvatar.textContent = name.charAt(0).toUpperCase();
      }
      document.getElementById('editProfileModal').classList.remove('show');
      document.getElementById('editPasswordInput').value = '';
    } else {
      alert(data.message || 'Gagal menyimpan profil');
    }
  } catch (err) {
    alert('Terjadi kesalahan jaringan');
  }
});

// Logout
document.getElementById('btnLogout').addEventListener('click', () => {
  avWrap.classList.remove('open');
  document.getElementById('logoutOverlay').classList.add('open');
});
document.getElementById('btnLogoutCancel').addEventListener('click', () => {
  document.getElementById('logoutOverlay').classList.remove('open');
});
document.getElementById('logoutOverlay').addEventListener('click', e => {
  if (e.target === document.getElementById('logoutOverlay'))
    document.getElementById('logoutOverlay').classList.remove('open');
});
document.getElementById('btnLogoutConfirm').addEventListener('click', () => {
  const form = document.createElement('form');
  form.method = 'POST';
  form.action = '{{ route("logout") }}';
  form.style.display = 'none';
  const csrf = document.createElement('input');
  csrf.type = 'hidden';
  csrf.name = '_token';
  csrf.value = '{{ csrf_token() }}';
  form.appendChild(csrf);
  document.body.appendChild(form);
  form.submit();
});

// Overlay clicks
document.getElementById('modalOverlay').addEventListener('click', e => {
  if (e.target === e.currentTarget) closeModal();
});
document.getElementById('modalKatOverlay').addEventListener('click', e => {
  if (e.target === e.currentTarget) closeKatModal();
});
document.getElementById('confirmOverlay').addEventListener('click', e => {
  if (e.target === e.currentTarget) closeConfirm();
});

document.addEventListener('keydown', e => {
  if (e.key !== 'Escape') return;
  closeModal();
  closeKatModal();
  closeConfirm();
  avWrap.classList.remove('open');
  document.getElementById('editProfileModal').classList.remove('show');
  document.getElementById('logoutOverlay').classList.remove('open');
});

/* ─── UTILS ───────────────────────────────── */
function iconEdit(color) {
  return `<svg viewBox="0 0 24 24" fill="none" stroke="${color}" stroke-width="2" stroke-linecap="round" width="15" height="15">
    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
  </svg>`;
}
function iconTrash(color) {
  return `<svg viewBox="0 0 24 24" fill="none" stroke="${color}" stroke-width="2" stroke-linecap="round" width="15" height="15">
    <polyline points="3 6 5 6 21 6"/>
    <path d="M19 6l-1 14H6L5 6"/>
    <path d="M10 11v6M14 11v6M9 6V4h6v2"/>
  </svg>`;
}
function iconCheck() {
  return `<svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.4"><polyline points="20 6 9 17 4 12"/></svg>`;
}
function iconAlert() {
  return `<svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>`;
}
function escHtml(str) {
  return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
function escAttr(str) {
  return escHtml(str).replace(/'/g,'&#39;');
}

render();
</script>
</body>
</html>