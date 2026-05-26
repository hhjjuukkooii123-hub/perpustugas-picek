<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<title>PICEK – Kelola Petugas</title>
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

  /* ── NAVBAR ── */
  .navbar {
    width: 100%; height: 62px; background: var(--green-mid);
    display: flex; align-items: center; padding: 0 28px; gap: 0;
    box-shadow: 0 2px 12px rgba(0,0,0,.18);
    position: sticky; top: 0; z-index: 100;
  }
  .logo-pill { display: flex; align-items: center; gap: 10px; margin-right: 28px; flex-shrink: 0; }
  .logo-badge {
    background: var(--green-dark); border: 1.5px solid rgba(255,255,255,.18);
    border-radius: 8px; padding: 4px 9px;
    font-family: 'Playfair Display', serif; font-size: 12px; color: var(--accent);
  }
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

  /* ── NOTIFICATION ── */
  .notif-wrap { position: relative; }
  .notif-btn {
    width: 36px; height: 36px; border-radius: 50%;
    background: rgba(255,255,255,.1); border: 1.5px solid rgba(255,255,255,.18);
    display: flex; align-items: center; justify-content: center;
    position: relative; transition: background .15s;
  }
  .notif-btn:hover { background: rgba(255,255,255,.2); }
  .notif-btn svg { width: 18px; height: 18px; color: #fff; }
  .notif-dot {
    position: absolute; top: 6px; right: 6px;
    width: 8px; height: 8px; border-radius: 50%;
    background: #FBBF24; border: 1.5px solid var(--green-mid);
  }
  .notif-dot.hidden { display: none; }
  .notif-panel {
    position: absolute; top: calc(100% + 10px); right: 0;
    width: 300px; background: #fff;
    border: 1px solid var(--ln); border-radius: 12px;
    box-shadow: 0 14px 34px rgba(30,69,50,.18);
    overflow: hidden; display: none; z-index: 200;
  }
  .notif-panel::before {
    content: ""; position: absolute; top: -7px; right: 14px;
    width: 12px; height: 12px; background: #fff;
    border-left: 1px solid var(--ln); border-top: 1px solid var(--ln);
    transform: rotate(45deg);
  }
  .notif-panel.open { display: block; }
  .notif-head {
    display: flex; align-items: center; justify-content: space-between;
    padding: 12px 16px 10px; border-bottom: 1px solid #edf3ef;
  }
  .notif-head-title { font-size: 13.5px; font-weight: 700; color: #17231C; }
  .notif-clear-btn { font-size: 12px; font-weight: 600; color: var(--green-mid); background: none; border: none; cursor: pointer; }
  .notif-clear-btn:hover { text-decoration: underline; }
  .notif-item {
    display: flex; align-items: flex-start; gap: 10px;
    padding: 11px 16px; border-bottom: 1px solid #f0f4f1; transition: background .12s;
  }
  .notif-item:last-child { border-bottom: none; }
  .notif-item:hover { background: #f6faf7; }
  .notif-item.unread { background: #F0F7FF; }
  .n-ic { width: 32px; height: 32px; border-radius: 50%; flex-shrink: 0; display: flex; align-items: center; justify-content: center; }
  .n-ic svg { width: 15px; height: 15px; }
  .n-ic.green { background: #EFF8E9; color: #2B5740; }
  .n-ic.blue  { background: #EFF4FF; color: #3B5FC0; }
  .n-ic.red   { background: #FDECEA; color: #E03C31; }
  .n-msg  { font-size: 12.5px; color: #2C3A32; line-height: 1.45; }
  .n-time { font-size: 11px; color: var(--mu); margin-top: 2px; }
  .notif-empty { padding: 24px 16px; text-align: center; font-size: 13px; color: var(--mu); font-style: italic; }

  /* ── AVATAR / PROFILE ── */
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
    font-size: 12px; font-weight: 700;
  }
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

  /* ── LOGOUT MODAL ── */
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
  .lo-icon { width: 44px; height: 44px; border-radius: 50%; background: #FFF0EE; color: var(--red); display: flex; align-items: center; justify-content: center; margin-bottom: 16px; }
  .lo-icon svg { width: 22px; height: 22px; }
  .lo-modal h3 { font-size: 17px; font-weight: 700; color: #17231C; margin-bottom: 7px; }
  .lo-modal p  { font-size: 13.5px; color: #59645E; line-height: 1.55; }
  .lo-actions { display: flex; justify-content: flex-end; gap: 9px; margin-top: 22px; }
  .lo-btn { border-radius: 8px; min-height: 38px; padding: 0 16px; font-size: 13px; font-weight: 700; }
  .lo-cancel  { background: #EEF1EF; color: #344039; }
  .lo-confirm { background: var(--red); color: #fff; }
  .lo-confirm:hover { opacity: .88; }

  /* ── PAGE ── */
  .page { padding: 24px 40px 40px; }
  .top-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
  .page-heading h1 { font-family: 'Playfair Display', serif; font-size: 28px; color: #1a2e22; }
  .page-heading p { font-size: 13px; color: #6b8878; margin-top: 2px; font-weight: 500; }

  .tambah-btn { display: flex; align-items: center; gap: 8px; background: var(--green-mid); border: none; border-radius: 8px; color: white; padding: 10px 18px; font-size: 13px; font-weight: 600; cursor: pointer; font-family: 'Plus Jakarta Sans', sans-serif; transition: background 0.18s; }
  .tambah-btn:hover { background: var(--green-dark); }
  .plus-icon { width: 20px; height: 20px; background: var(--accent); border-radius: 5px; display: flex; align-items: center; justify-content: center; color: var(--green-dark); font-size: 16px; font-weight: 700; line-height: 1; flex-shrink: 0; }

  /* ── STATS ── */
  .stats-row { display: flex; gap: 14px; margin-bottom: 20px; }
  .stat-mini { border-radius: 10px; padding: 12px 20px 12px 16px; color: white; min-width: 160px; display: flex; flex-direction: column; gap: 4px; box-shadow: 0 2px 8px rgba(43,87,64,0.18); }
  .stat-mini-label { font-size: 11.5px; font-weight: 600; color: rgba(255,255,255,0.7); text-transform: uppercase; letter-spacing: 0.06em; }
  .stat-mini-value { font-size: 26px; font-weight: 700; line-height: 1; }

  /* ── TABLE ── */
  .table-wrap { background: var(--green-mid); border-radius: 12px; overflow: hidden; box-shadow: 0 2px 14px rgba(43,87,64,0.18); }
  table { width: 100%; border-collapse: collapse; }
  thead tr { background: var(--green-dark); }
  th { padding: 13px 16px; text-align: left; font-size: 11.5px; font-weight: 600; color: rgba(255,255,255,0.55); text-transform: uppercase; letter-spacing: 0.07em; white-space: nowrap; }
  th:last-child { text-align: center; }
  tbody tr { border-bottom: 1px solid rgba(255,255,255,0.08); transition: background 0.14s; }
  tbody tr:last-child { border-bottom: none; }
  tbody tr:hover { background: rgba(255,255,255,0.05); }
  td { padding: 14px 16px; font-size: 13.5px; color: white; vertical-align: middle; }
  td:last-child { text-align: center; }

  .nama-cell { display: flex; align-items: center; gap: 10px; }
  .nama-avatar { width: 34px; height: 34px; border-radius: 50%; background: rgba(255,255,255,0.15); border: 1.5px solid rgba(255,255,255,0.25); display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 700; color: white; flex-shrink: 0; }

  .id-badge { display: inline-block; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; padding: 2px 10px; font-size: 12px; font-family: monospace; letter-spacing: 0.04em; }

  .pass-cell { display: flex; align-items: center; gap: 8px; }
  .pass-dots { letter-spacing: 3px; font-size: 14px; color: rgba(255,255,255,0.6); }
  .pass-toggle { background: none; border: none; color: rgba(255,255,255,0.4); cursor: pointer; font-size: 13px; padding: 0; transition: color 0.15s; }
  .pass-toggle:hover { color: white; }

  .status-badge { display: inline-flex; align-items: center; gap: 5px; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; white-space: nowrap; }
  .status-badge.aktif { background: rgba(135,201,87,0.15); color: var(--accent); border: 1px solid rgba(135,201,87,0.3); }
  .status-badge.nonaktif { background: rgba(224,60,42,0.15); color: #ff6b5b; border: 1px solid rgba(224,60,42,0.3); }
  .status-dot { width: 6px; height: 6px; border-radius: 50%; flex-shrink: 0; }
  .aktif .status-dot { background: var(--accent); }
  .nonaktif .status-dot { background: #ff6b5b; }

  .gmail-text { font-size: 13px; color: rgba(255,255,255,0.8); }

  .action-btns { display: flex; gap: 6px; justify-content: center; }
  .btn-edit, .btn-delete { width: 32px; height: 32px; border-radius: 7px; display: flex; align-items: center; justify-content: center; cursor: pointer; border: none; transition: opacity 0.18s, transform 0.14s; }
  .btn-edit:hover, .btn-delete:hover { opacity: 0.8; transform: scale(1.08); }
  .btn-edit { background: white; }
  .btn-edit svg { width: 15px; height: 15px; }
  .btn-delete { background: var(--red); }
  .btn-delete svg { width: 15px; height: 15px; }

  .empty-row td { text-align: center; padding: 36px; color: rgba(255,255,255,0.4); font-style: italic; font-size: 14px; }

  /* ── MODAL ── */
  .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.55); display: flex; align-items: center; justify-content: center; z-index: 1000; opacity: 0; pointer-events: none; transition: opacity 0.2s; }
  .modal-overlay.open { opacity: 1; pointer-events: all; }
  .modal { background: white; border-radius: 16px; padding: 32px 36px; width: 480px; max-width: 95vw; box-shadow: 0 20px 60px rgba(0,0,0,0.25); transform: translateY(20px); transition: transform 0.25s ease; position: relative; }
  .modal-overlay.open .modal { transform: translateY(0); }
  .modal-title { font-family: 'Playfair Display', serif; font-size: 22px; color: var(--green-dark); margin-bottom: 22px; }
  .modal-close { position: absolute; top: 16px; right: 18px; background: none; border: none; font-size: 20px; color: #8aaa96; cursor: pointer; }
  .modal-close:hover { color: var(--red); }
  .form-group { margin-bottom: 14px; }
  .form-label { display: block; font-size: 12px; font-weight: 700; color: #4a6358; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 6px; }
  .form-input, .form-select { width: 100%; padding: 10px 14px; border: 1.5px solid #d1ddd6; border-radius: 8px; font-size: 14px; font-family: 'Plus Jakarta Sans', sans-serif; color: #1e3828; outline: none; transition: border-color 0.18s; }
  .form-input:focus, .form-select:focus { border-color: var(--green-light); }
  .form-row { display: flex; gap: 14px; }
  .form-row .form-group { flex: 1; }
  .modal-actions { display: flex; gap: 10px; justify-content: flex-end; margin-top: 22px; }
  .btn-cancel { padding: 10px 22px; border-radius: 8px; background: #f0f4f1; border: 1.5px solid #d1ddd6; color: #4a6358; font-size: 14px; font-weight: 600; cursor: pointer; font-family: 'Plus Jakarta Sans', sans-serif; }
  .btn-cancel:hover { background: #e2ece6; }
  .btn-save { padding: 10px 26px; border-radius: 8px; background: var(--green-mid); border: none; color: white; font-size: 14px; font-weight: 600; cursor: pointer; font-family: 'Plus Jakarta Sans', sans-serif; }
  .btn-save:hover { background: var(--green-dark); }

  /* ── CONFIRM ── */
  .confirm-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 1100; opacity: 0; pointer-events: none; transition: opacity 0.2s; }
  .confirm-overlay.open { opacity: 1; pointer-events: all; }
  .confirm-box { background: white; border-radius: 16px; padding: 32px 36px; width: 360px; max-width: 92vw; box-shadow: 0 20px 60px rgba(0,0,0,0.22); text-align: center; transform: scale(0.93); transition: transform 0.22s ease; }
  .confirm-overlay.open .confirm-box { transform: scale(1); }
  .confirm-icon { font-size: 38px; margin-bottom: 12px; }
  .confirm-title { font-family: 'Playfair Display', serif; font-size: 20px; color: #1a2e22; margin-bottom: 8px; }
  .confirm-msg { font-size: 13.5px; color: #5a7a6a; margin-bottom: 24px; line-height: 1.6; }
  .confirm-nama { font-weight: 700; color: var(--green-mid); }
  .confirm-btns { display: flex; gap: 10px; justify-content: center; }
  .btn-confirm-cancel { padding: 10px 24px; border-radius: 8px; background: #f0f4f1; border: 1.5px solid #d1ddd6; color: #4a6358; font-size: 14px; font-weight: 600; cursor: pointer; font-family: 'Plus Jakarta Sans', sans-serif; }
  .btn-confirm-ok { padding: 10px 24px; border-radius: 8px; background: var(--red); border: none; color: white; font-size: 14px; font-weight: 600; cursor: pointer; font-family: 'Plus Jakarta Sans', sans-serif; }

  /* ── TOAST ── */
  .toast { position: fixed; bottom: 28px; right: 28px; z-index: 2000; background: var(--green-dark); color: white; padding: 12px 22px; border-radius: 10px; font-size: 14px; font-weight: 600; box-shadow: 0 8px 24px rgba(0,0,0,0.2); transform: translateY(60px); opacity: 0; transition: all 0.3s ease; display: flex; align-items: center; gap: 8px; }
  .toast.show { transform: translateY(0); opacity: 1; }
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="logo-pill">
   
    <span class="logo-wordmark">PICEK</span>
  </div>
  <div class="nav-links">
    <a class="nav-link" href="dashboard">Dashboard</a>
    <a class="nav-link" href="managebuku">Manage Buku</a>
    <a class="nav-link" href="pepegesatu">PEPEGE</a>
    <a class="nav-link" href="user">User</a>
    <a class="nav-link active" href="petugas">Petugas</a>
    <a class="nav-link" href="ulasanih">Ulasan</a>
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
        <div class="notif-empty">Tidak ada notifikasi baru.</div>
      </div>
    </div>

    <!-- PROFIL -->
    <div class="av-wrap" id="avWrap">
      <button class="av-btn" id="avBtn">
        <div class="av-img">FO</div>
        <span class="av-name">Admin</span>
        <svg class="av-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg>
      </button>
      <div class="profile-menu">
          <button class="pm-item" type="button" onclick="location.href='profilemin'">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M20 21a8 8 0 0 0-16 0"/><circle cx="12" cy="7" r="4"/></svg>
          Profile Saya
        </button>
        <button class="pm-item" type="button">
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

<!-- PAGE -->
<div class="page">

  <div class="top-row">
    <div class="page-heading">
      <h1>Kelola Petugas</h1>
      <p>manajemen akun petugas perpustakaan</p>
    </div>
    <button class="tambah-btn" onclick="openAddModal()">
      <div class="plus-icon">+</div>
      Tambah Petugas
    </button>
  </div>

  <div class="stats-row">
    <div class="stat-mini" style="background: var(--green-light);">
      <div class="stat-mini-label">Total Petugas</div>
      <div class="stat-mini-value" id="statTotal">0</div>
    </div>
    <div class="stat-mini" style="background: var(--green-mid);">
      <div class="stat-mini-label">Aktif</div>
      <div class="stat-mini-value" id="statAktif">0</div>
    </div>
    <div class="stat-mini" style="background: var(--orange);">
      <div class="stat-mini-label">Nonaktif</div>
      <div class="stat-mini-value" id="statNonaktif">0</div>
    </div>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Nama Petugas</th>
          <th>ID Petugas</th>
          <th>Password</th>
          <th>Gmail</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody id="tableBody"></tbody>
    </table>
  </div>

</div>

<!-- MODAL TAMBAH / EDIT -->
<div class="modal-overlay" id="modalOverlay">
  <div class="modal">
    <button class="modal-close" onclick="closeModal()">✕</button>
    <div class="modal-title" id="modalTitle">Tambah Petugas</div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Nama Petugas</label>
        <input class="form-input" id="fNama" type="text" placeholder="Nama lengkap"/>
      </div>
      <div class="form-group">
        <label class="form-label">ID Petugas</label>
        <input class="form-input" id="fId" type="text" placeholder="Contoh: PTG-004"/>
      </div>
    </div>
    <div class="form-group">
      <label class="form-label">Gmail</label>
      <input class="form-input" id="fGmail" type="email" placeholder="nama@gmail.com"/>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Password</label>
        <input class="form-input" id="fPassword" type="text" placeholder="Password akun"/>
      </div>
      <div class="form-group">
        <label class="form-label">Status</label>
        <select class="form-select" id="fStatus">
          <option value="aktif">Aktif</option>
          <option value="nonaktif">Nonaktif</option>
        </select>
      </div>
    </div>
    <div class="modal-actions">
      <button class="btn-cancel" onclick="closeModal()">Batal</button>
      <button class="btn-save" onclick="saveModal()">Simpan</button>
    </div>
  </div>
</div>

<!-- CONFIRM DELETE -->
<div class="confirm-overlay" id="confirmOverlay">
  <div class="confirm-box">
    <div class="confirm-icon">🗑️</div>
    <div class="confirm-title">Hapus Petugas?</div>
    <div class="confirm-msg">Yakin ingin menghapus akun <span class="confirm-nama" id="confirmNama"></span>? Tindakan ini tidak bisa dibatalkan.</div>
    <div class="confirm-btns">
      <button class="btn-confirm-cancel" onclick="closeConfirm()">Batal</button>
      <button class="btn-confirm-ok" onclick="doDelete()">Ya, Hapus</button>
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
  let nextId    = 4;
  let editingId = null;
  let deletingId = null;
  let showPass  = {};

  let petugas = [
    { id:1, nama:'Farhan',   idPetugas:'PTG-001', password:'asd',   gmail:'asam@gmail.com', status:'aktif' },
    { id:2, nama:'Falk',     idPetugas:'PTG-002', password:'asddd', gmail:'asak@gmail.com', status:'aktif' },
    { id:3, nama:'Cylenkop', idPetugas:'PTG-003', password:'ask',   gmail:'asoy@gmail.com', status:'aktif' },
  ];

  function render() {
    document.getElementById('statTotal').textContent    = petugas.length;
    document.getElementById('statAktif').textContent    = petugas.filter(p => p.status === 'aktif').length;
    document.getElementById('statNonaktif').textContent = petugas.filter(p => p.status === 'nonaktif').length;

    const tbody = document.getElementById('tableBody');
    if (petugas.length === 0) {
      tbody.innerHTML = '<tr class="empty-row"><td colspan="6">Belum ada data petugas.</td></tr>';
      return;
    }

    tbody.innerHTML = petugas.map(p => {
      const initial = p.nama.charAt(0).toUpperCase();
      const isShow  = showPass[p.id];
      const passDisplay = isShow ? escHtml(p.password) : '••••••••';
      const eyeIcon = isShow
        ? `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" width="14" height="14"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg>`
        : `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" width="14" height="14"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>`;

      return `
        <tr>
          <td><div class="nama-cell"><div class="nama-avatar">${initial}</div><div>${escHtml(p.nama)}</div></div></td>
          <td><span class="id-badge">${escHtml(p.idPetugas)}</span></td>
          <td>
            <div class="pass-cell">
              <span class="pass-dots">${passDisplay}</span>
              <button class="pass-toggle" onclick="togglePass(${p.id})" title="Lihat password">${eyeIcon}</button>
            </div>
          </td>
          <td><span class="gmail-text">${escHtml(p.gmail)}</span></td>
          <td>
            <span class="status-badge ${p.status}">
              <span class="status-dot"></span>
              ${p.status === 'aktif' ? 'Aktif' : 'Nonaktif'}
            </span>
          </td>
          <td>
            <div class="action-btns">
              <button class="btn-edit" onclick="openEditModal(${p.id})" title="Edit">
                <svg viewBox="0 0 24 24" fill="none" stroke="#3D7E5C" stroke-width="2" stroke-linecap="round" width="15" height="15"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
              </button>
              <button class="btn-delete" onclick="confirmDelete(${p.id})" title="Hapus">
                <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" width="15" height="15"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6M9 6V4h6v2"/></svg>
              </button>
            </div>
          </td>
        </tr>`;
    }).join('');
  }

  function togglePass(id) { showPass[id] = !showPass[id]; render(); }

  function openAddModal() {
    editingId = null;
    document.getElementById('modalTitle').textContent = 'Tambah Petugas';
    document.getElementById('fNama').value     = '';
    document.getElementById('fId').value       = `PTG-00${nextId}`;
    document.getElementById('fGmail').value    = '';
    document.getElementById('fPassword').value = '';
    document.getElementById('fStatus').value   = 'aktif';
    document.getElementById('modalOverlay').classList.add('open');
  }

  function openEditModal(id) {
    const p = petugas.find(x => x.id === id);
    if (!p) return;
    editingId = id;
    document.getElementById('modalTitle').textContent = 'Edit Petugas';
    document.getElementById('fNama').value     = p.nama;
    document.getElementById('fId').value       = p.idPetugas;
    document.getElementById('fGmail').value    = p.gmail;
    document.getElementById('fPassword').value = p.password;
    document.getElementById('fStatus').value   = p.status;
    document.getElementById('modalOverlay').classList.add('open');
  }

  function closeModal() { document.getElementById('modalOverlay').classList.remove('open'); }

  function saveModal() {
    const nama     = document.getElementById('fNama').value.trim();
    const idP      = document.getElementById('fId').value.trim();
    const gmail    = document.getElementById('fGmail').value.trim();
    const password = document.getElementById('fPassword').value.trim();
    const status   = document.getElementById('fStatus').value;
    if (!nama || !idP || !gmail || !password) { showToast('Mohon isi semua field. ⚠️'); return; }
    if (editingId !== null) {
      const idx = petugas.findIndex(x => x.id === editingId);
      petugas[idx] = { ...petugas[idx], nama, idPetugas: idP, gmail, password, status };
      showToast(`Data ${nama} berhasil diperbarui! ✅`);
    } else {
      petugas.push({ id: nextId++, nama, idPetugas: idP, gmail, password, status });
      showToast(`Petugas ${nama} berhasil ditambahkan! ✅`);
    }
    closeModal(); render();
  }

  function confirmDelete(id) {
    const p = petugas.find(x => x.id === id);
    if (!p) return;
    deletingId = id;
    document.getElementById('confirmNama').textContent = p.nama;
    document.getElementById('confirmOverlay').classList.add('open');
  }

  function closeConfirm() {
    document.getElementById('confirmOverlay').classList.remove('open');
    deletingId = null;
  }

  function doDelete() {
    const p = petugas.find(x => x.id === deletingId);
    if (!p) return;
    petugas = petugas.filter(x => x.id !== deletingId);
    closeConfirm();
    showToast(`${p.nama} berhasil dihapus.`);
    render();
  }

  document.getElementById('modalOverlay').addEventListener('click', e => { if (e.target === e.currentTarget) closeModal(); });
  document.getElementById('confirmOverlay').addEventListener('click', e => { if (e.target === e.currentTarget) closeConfirm(); });

  /* ── NOTIF ── */
  const notifWrap  = document.getElementById('notifWrap');
  const notifBtn   = document.getElementById('notifBtn');
  const notifPanel = document.getElementById('notifPanel');
  const notifClear = document.getElementById('notifClear');
  const notifDot   = document.getElementById('notifDot');

  notifBtn.addEventListener('click', e => {
    e.stopPropagation();
    notifPanel.classList.toggle('open');
    avWrap.classList.remove('open');
  });

  notifClear.addEventListener('click', () => {
    document.querySelectorAll('.notif-item.unread').forEach(el => el.classList.remove('unread'));
    notifDot.classList.add('hidden');
  });

  /* ── PROFIL ── */
  const avWrap = document.getElementById('avWrap');
  const avBtn  = document.getElementById('avBtn');

  avBtn.addEventListener('click', e => {
    e.stopPropagation();
    avWrap.classList.toggle('open');
    notifPanel.classList.remove('open');
  });

  document.addEventListener('click', e => {
    if (!notifWrap.contains(e.target)) notifPanel.classList.remove('open');
    if (!avWrap.contains(e.target))    avWrap.classList.remove('open');
  });

  /* ── LOGOUT ── */
  const logoutOverlay    = document.getElementById('logoutOverlay');
  const btnLogout        = document.getElementById('btnLogout');
  const btnLogoutCancel  = document.getElementById('btnLogoutCancel');
  const btnLogoutConfirm = document.getElementById('btnLogoutConfirm');

  btnLogout.addEventListener('click', () => {
    avWrap.classList.remove('open');
    logoutOverlay.classList.add('open');
  });

  btnLogoutCancel.addEventListener('click', () => logoutOverlay.classList.remove('open'));

  logoutOverlay.addEventListener('click', e => {
    if (e.target === logoutOverlay) logoutOverlay.classList.remove('open');
  });

  btnLogoutConfirm.addEventListener('click', () => {
    document.body.innerHTML = `
      <div style="height:100vh;display:flex;align-items:center;justify-content:center;font-family:'Plus Jakarta Sans',sans-serif;flex-direction:column;gap:14px;background:#f0f4f1;">
        <div style="width:54px;height:54px;border-radius:50%;background:#2B5740;display:flex;align-items:center;justify-content:center;">
          <svg width="27" height="27" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
            <polyline points="10 17 15 12 10 7"/>
            <line x1="15" y1="12" x2="3" y2="12"/>
          </svg>
        </div>
        <div style="font-size:17px;font-weight:700;color:#1e4532;">Berhasil keluar</div>
        <div style="font-size:13px;color:#6E7971;">Silakan login lagi cuy.</div>
        <button onclick="location.href='logincuy'" style="margin-top:4px;display:flex;align-items:center;gap:8px;background:#2B5740;color:white;border:none;border-radius:8px;padding:10px 16px;font-size:13px;font-weight:700;cursor:pointer;">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
            <polyline points="10 17 15 12 10 7"/>
            <line x1="15" y1="12" x2="3" y2="12"/>
          </svg>
          Ke Login
        </button>
      </div>`;
  });

  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
      closeModal();
      closeConfirm();
      logoutOverlay.classList.remove('open');
      notifPanel.classList.remove('open');
      avWrap.classList.remove('open');
    }
  });

  function showToast(msg) {
    const t = document.getElementById('toast');
    document.getElementById('toastMsg').textContent = msg;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 2800);
  }

  function escHtml(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  }

  render();
</script>
</body>
</html>