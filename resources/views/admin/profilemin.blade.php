<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<title>Profil Admin - PICEK</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600&display=swap');

  :root {
    --gd:#1e4532;
    --gm:#2B5740;
    --gl:#3D7E5C;
    --gp:#e8f2ec;
    --acc:#87C957;
    --red:#e03c2a;
    --ln:#dde8e2;
    --mu:#6E7971;
  }

  *, *::before, *::after { box-sizing:border-box; margin:0; padding:0; }
  body { min-height:100vh; background:#f0f4f1; font-family:'Plus Jakarta Sans',sans-serif; color:#17231C; }
  button, input { font:inherit; }
  button { border:none; cursor:pointer; }

  .navbar {
    width:100%; height:62px; background:var(--gm);
    display:flex; align-items:center; padding:0 28px;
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
  .nav-links { display:flex; align-items:center; gap:2px; flex:1; justify-content:center; }
  .nav-right { display:flex; align-items:center; gap:8px; flex-shrink:0; }

  .nav-link {
    color:rgba(255,255,255,.65); font-size:13px; font-weight:500;
    text-decoration:none; padding:7px 13px; border-radius:8px;
    transition:color .18s, background .18s; white-space:nowrap;
    display:flex; align-items:center; gap:7px;
  }

  .nav-link:hover { color:#fff; background:rgba(255,255,255,.08); }
  .nav-link.active { background:#fff; color:var(--gm); font-weight:700; }
  .nav-link svg { width:15px; height:15px; flex-shrink:0; }

  .notif-wrap,
  .av-wrap { position:relative; }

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
    box-shadow:0 14px 34px rgba(30,69,50,.18);
    overflow:hidden; display:none; z-index:200;
  }

  .notif-panel.open { display:block; }

  .notif-panel::before {
    content:""; position:absolute; top:-7px; right:14px;
    width:12px; height:12px; background:#fff;
    border-left:1px solid var(--ln); border-top:1px solid var(--ln);
    transform:rotate(45deg);
  }

  .notif-head {
    display:flex; align-items:center; justify-content:space-between;
    padding:12px 16px 10px; border-bottom:1px solid #edf3ef;
  }

  .notif-head-title { font-size:13.5px; font-weight:700; color:#17231C; }
  .notif-clear-btn { font-size:12px; font-weight:600; color:var(--gm); background:none; }
  .notif-clear-btn:hover { text-decoration:underline; }

  .notif-item {
    display:flex; align-items:flex-start; gap:10px;
    padding:11px 16px; border-bottom:1px solid #f0f4f1;
    transition:background .12s;
  }

  .notif-item:last-child { border-bottom:none; }
  .notif-item:hover { background:#f6faf7; }
  .notif-item.unread { background:#F0F7FF; }

  .n-ic {
    width:32px; height:32px; border-radius:50%; flex-shrink:0;
    display:flex; align-items:center; justify-content:center;
  }

  .n-ic svg { width:15px; height:15px; }
  .n-ic.green { background:#EFF8E9; color:#2B5740; }
  .n-msg { font-size:12.5px; color:#2C3A32; line-height:1.45; }
  .n-time { font-size:11px; color:var(--mu); margin-top:2px; }

  .av-btn {
    display:flex; align-items:center; gap:8px;
    background:rgba(255,255,255,.1); border:1.5px solid rgba(255,255,255,.18);
    border-radius:100px; padding:4px 10px 4px 4px;
    transition:background .15s;
  }

  .av-btn:hover { background:rgba(255,255,255,.2); }

  .av-img {
    width:32px; height:32px; border-radius:50%;
    background:#c8d9cc; color:var(--gm);
    display:flex; align-items:center; justify-content:center;
    font-size:12px; font-weight:700;
    background-size:cover; background-position:center;
    flex-shrink:0;
  }

  .av-name { font-size:13px; font-weight:600; color:#fff; }

  .av-chevron {
    width:14px; height:14px; color:rgba(255,255,255,.7);
    transition:transform .18s; flex-shrink:0;
  }

  .av-wrap.open .av-chevron { transform:rotate(180deg); }

  .profile-menu {
    position:absolute; top:calc(100% + 10px); right:0;
    width:190px; background:#fff;
    border:1px solid var(--ln); border-radius:12px;
    box-shadow:0 14px 34px rgba(30,69,50,.18);
    padding:6px; display:none; z-index:200;
  }

  .av-wrap.open .profile-menu { display:block; }

  .profile-menu::before {
    content:""; position:absolute; top:-7px; right:22px;
    width:12px; height:12px; background:#fff;
    border-left:1px solid var(--ln); border-top:1px solid var(--ln);
    transform:rotate(45deg);
  }

  .pm-item {
    display:flex; align-items:center; gap:9px;
    padding:10px 12px; border-radius:8px;
    background:transparent; width:100%; text-align:left;
    font-size:13px; font-weight:600; color:#263c30;
    transition:background .12s;
  }

  .pm-item:hover { background:var(--gp); color:var(--gm); }
  .pm-item svg { width:16px; height:16px; flex-shrink:0; }
  .pm-item.danger { color:#B13326; }
  .pm-item.danger:hover { background:#FFF0EE; color:var(--red); }
  .pm-div { height:1px; background:#EDF3EF; margin:4px 0; }

  .page {
    width:min(980px, calc(100% - 32px));
    margin:28px auto 40px;
    display:grid;
    grid-template-columns:300px 1fr;
    gap:18px;
  }

  .profile-card {
    background:#fff; border:1px solid var(--ln); border-radius:14px;
    box-shadow:0 2px 10px rgba(0,0,0,.06);
    overflow:hidden; align-self:start;
  }

  .card-top { background:var(--gm); padding:20px 20px 56px; }
  .card-top-label { font-size:11px; font-weight:700; color:rgba(255,255,255,.55); text-transform:uppercase; letter-spacing:.1em; }
  .card-top-title { font-family:'Playfair Display',serif; font-size:17px; color:#fff; margin-top:3px; }
  .avatar-float { display:flex; justify-content:center; margin-top:-44px; }

  .avatar-ring {
    width:90px; height:90px; border-radius:50%; border:4px solid #fff;
    box-shadow:0 4px 18px rgba(43,87,64,.22);
    background:var(--gm); display:flex; align-items:center; justify-content:center;
    font-size:26px; font-weight:800; color:#fff;
    position:relative; overflow:hidden; background-size:cover; background-position:center;
    cursor:pointer;
  }

  .avatar-ring:hover .av-overlay { opacity:1; }

  .av-overlay {
    position:absolute; inset:0; background:rgba(0,0,0,.42);
    display:flex; align-items:center; justify-content:center;
    opacity:0; transition:opacity .2s;
  }

  .av-overlay svg { width:20px; height:20px; color:#fff; }
  #photoInput { display:none; }

  .card-body { padding:14px 22px 24px; text-align:center; }
  .profile-name { font-size:18px; font-weight:800; color:var(--gd); margin-top:10px; }
  .profile-email { font-size:12.5px; color:var(--mu); word-break:break-word; margin-top:3px; }

  .role-chip {
    display:inline-flex; align-items:center; gap:6px;
    background:var(--gp); color:var(--gm);
    border-radius:999px; padding:6px 14px;
    margin-top:14px; font-size:12px; font-weight:700;
  }

  .role-chip svg { width:14px; height:14px; }

  .form-panel {
    background:#fff; border:1px solid var(--ln); border-radius:14px;
    box-shadow:0 2px 10px rgba(0,0,0,.06); overflow:hidden;
  }

  .panel-head {
    padding:16px 22px; border-bottom:1px solid #edf3ef;
    display:flex; justify-content:space-between; align-items:center; gap:12px;
  }

  .panel-title { font-family:'Playfair Display',serif; font-size:19px; color:var(--gm); }
  .panel-desc { font-size:12px; color:var(--mu); margin-top:2px; }

  .save-status {
    display:none; align-items:center; gap:6px;
    background:var(--gp); color:var(--gm);
    border-radius:999px; padding:6px 12px;
    font-size:12px; font-weight:700;
  }

  .save-status.show { display:inline-flex; }
  .save-status svg { width:14px; height:14px; }

  .tab-bar { display:flex; border-bottom:1px solid #edf3ef; padding:0 22px; background:#fafcfb; }

  .tab-btn {
    padding:12px 15px; font-size:13px; font-weight:600;
    color:var(--mu); background:none; border-bottom:2px solid transparent;
    margin-bottom:-1px; transition:color .15s, border-color .15s;
    display:flex; align-items:center; gap:7px;
  }

  .tab-btn svg { width:15px; height:15px; }
  .tab-btn:hover { color:var(--gm); }
  .tab-btn.active { color:var(--gm); border-bottom-color:var(--gm); font-weight:700; }
  .tab-pane { display:none; padding:22px; }
  .tab-pane.active { display:block; }

  .section-label {
    font-size:11px; font-weight:700; color:var(--mu);
    text-transform:uppercase; letter-spacing:.1em; margin-bottom:14px;
  }

  .field-grid { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
  .field-full { grid-column:1/-1; }
  .field { display:flex; flex-direction:column; gap:7px; }
  .field label { font-size:12px; font-weight:700; color:#2C3A32; }
  .input-wrap { position:relative; }

  .input-wrap svg.ico {
    position:absolute; left:13px; top:50%; transform:translateY(-50%);
    width:16px; height:16px; color:var(--mu); pointer-events:none;
  }

  .form-input {
    width:100%; min-height:44px;
    border:1.5px solid #d0ddd5; border-radius:9px;
    padding:0 14px 0 40px; color:#2a3a31; outline:none;
    background:#fff; font-size:14px; font-weight:500;
    transition:border-color .15s, box-shadow .15s;
  }

  .form-input:focus { border-color:var(--gl); box-shadow:0 0 0 3px rgba(61,126,92,.12); }
  .form-input[readonly] { opacity:.65; cursor:not-allowed; }
  .pass-row { display:grid; grid-template-columns:1fr auto; gap:8px; }

  .toggle-pass {
    width:44px; height:44px; border-radius:9px;
    background:var(--gp); color:var(--gm);
    display:flex; align-items:center; justify-content:center;
  }

  .toggle-pass svg { width:18px; height:18px; }

  .form-actions {
    display:flex; justify-content:flex-end; gap:10px;
    padding-top:18px; border-top:1px solid #edf3ef; margin-top:6px;
  }

  .btn {
    min-height:40px; border-radius:9px; padding:0 18px;
    display:flex; align-items:center; gap:8px;
    font-size:13px; font-weight:700;
  }

  .btn svg { width:15px; height:15px; }
  .btn-muted { background:#eef2ef; color:#344039; }
  .btn-main { background:var(--gm); color:#fff; }
  .btn-main:hover { background:var(--gl); }

  .danger-zone {
    border:1.5px solid #f5c6c1; border-radius:10px;
    padding:16px 18px; background:#fff9f8;
    display:flex; align-items:center; justify-content:space-between; gap:16px;
    margin-top:22px;
  }

  .danger-zone h4 { font-size:14px; font-weight:700; color:#9a2c1e; margin-bottom:3px; }
  .danger-zone p { font-size:12.5px; color:#b55a52; }

  .btn-danger {
    min-height:38px; border-radius:9px; padding:0 16px;
    display:flex; align-items:center; gap:7px;
    font-size:13px; font-weight:700;
    background:var(--red); color:#fff; flex-shrink:0;
  }

  .btn-danger:hover { opacity:.88; }
  .btn-danger svg { width:15px; height:15px; }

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
    to { transform:none; opacity:1; }
  }

  .lo-icon {
    width:44px; height:44px; border-radius:50%;
    background:#FFF0EE; color:var(--red);
    display:flex; align-items:center; justify-content:center; margin-bottom:16px;
  }

  .lo-icon svg { width:22px; height:22px; }
  .lo-modal h3 { font-size:17px; font-weight:700; color:#17231C; margin-bottom:7px; }
  .lo-modal p { font-size:13.5px; color:#59645E; line-height:1.55; }
  .lo-actions { display:flex; justify-content:flex-end; gap:9px; margin-top:22px; }
  .lo-btn { border-radius:8px; min-height:38px; padding:0 16px; font-size:13px; font-weight:700; }
  .lo-cancel { background:#EEF1EF; color:#344039; }
  .lo-confirm { background:var(--red); color:#fff; }
  .lo-confirm:hover { opacity:.88; }

  .modal-overlay {
    position:fixed; inset:0; background:rgba(0,0,0,.45);
    display:none; align-items:center; justify-content:center; z-index:999;
    padding:20px;
  }

  .modal-overlay.show { display:flex; }

  .modal-box {
    background:#fff; border-radius:14px; padding:26px 28px;
    width:min(360px,100%); box-shadow:0 12px 40px rgba(0,0,0,.2);
  }

  .modal-title {
    font-family:'Playfair Display',serif; font-size:18px;
    color:var(--gm); margin-bottom:16px;
  }

  .modal-input {
    width:100%; border:1.5px solid #d0ddd5; border-radius:8px;
    padding:10px 14px; font-family:'Plus Jakarta Sans',sans-serif;
    font-size:14px; color:#2a3a31; outline:none;
  }

  .modal-input:focus { border-color:var(--gl); }
  .modal-actions { display:flex; gap:10px; margin-top:18px; justify-content:flex-end; }
  .modal-btn { padding:9px 20px; border-radius:8px; font-size:13px; font-weight:600; }
  .modal-cancel { background:#eef2ef; color:#2a3a31; }
  .modal-confirm { background:var(--gm); color:#fff; }
  .modal-confirm:hover { background:var(--gl); }

  @media (max-width:760px) {
    .navbar { padding:0 16px; }
    .nav-links { display:none; }
    .page { grid-template-columns:1fr; width:calc(100% - 24px); margin-top:18px; }
    .field-grid { grid-template-columns:1fr; }
    .danger-zone { flex-direction:column; align-items:flex-start; }
    .nav-right .nav-link span { display:none; }
  }
  /* ───────── NOTIFIKASI ───────── */

.notif-wrap {
  position: relative;
}

.notif-btn {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  background: rgba(255,255,255,.1);
  border: 1.5px solid rgba(255,255,255,.18);

  display: flex;
  align-items: center;
  justify-content: center;

  position: relative;
  cursor: pointer;

  transition: background .15s;
}

.notif-btn:hover {
  background: rgba(255,255,255,.2);
}

.notif-btn svg {
  width: 18px;
  height: 18px;
  color: white;
}

.notif-dot {
  position: absolute;
  top: 6px;
  right: 6px;

  width: 8px;
  height: 8px;
  border-radius: 50%;

  background: #FBBF24;
  border: 1.5px solid #2B5740;
}

.notif-dot.hidden {
  display: none;
}

.notif-panel {
  position: absolute;
  top: calc(100% + 10px);
  right: 0;

  width: 300px;
  background: white;

  border-radius: 12px;
  border: 1px solid #dde8e2;

  box-shadow: 0 14px 34px rgba(30,69,50,.18);

  overflow: hidden;
  display: none;

  z-index: 200;
}

.notif-panel.open {
  display: block;
}

.notif-panel::before {
  content: "";

  position: absolute;
  top: -7px;
  right: 14px;

  width: 12px;
  height: 12px;

  background: white;

  border-left: 1px solid #dde8e2;
  border-top: 1px solid #dde8e2;

  transform: rotate(45deg);
}

.notif-head {
  display: flex;
  align-items: center;
  justify-content: space-between;

  padding: 12px 16px 10px;

  border-bottom: 1px solid #edf3ef;
}

.notif-head-title {
  font-size: 13.5px;
  font-weight: 700;
  color: #17231C;
}

.notif-clear-btn {
  border: none;
  background: none;

  font-size: 12px;
  font-weight: 600;

  color: #2B5740;
  cursor: pointer;
}

.notif-clear-btn:hover {
  text-decoration: underline;
}

.notif-item {
  display: flex;
  align-items: flex-start;
  gap: 10px;

  padding: 11px 16px;

  border-bottom: 1px solid #f0f4f1;

  transition: background .12s;
}

.notif-item:last-child {
  border-bottom: none;
}

.notif-item:hover {
  background: #f6faf7;
}

.notif-item.unread {
  background: #F0F7FF;
}

.n-ic {
  width: 32px;
  height: 32px;
  border-radius: 50%;

  display: flex;
  align-items: center;
  justify-content: center;

  flex-shrink: 0;
}

.n-ic svg {
  width: 15px;
  height: 15px;
}

.n-ic.green {
  background: #EFF8E9;
  color: #2B5740;
}

.n-ic.blue {
  background: #EFF4FF;
  color: #3B5FC0;
}

.n-ic.red {
  background: #FDECEA;
  color: #E03C31;
}

.n-msg {
  font-size: 12.5px;
  color: #2C3A32;
  line-height: 1.45;
}

.n-time {
  font-size: 11px;
  color: #6E7971;
  margin-top: 2px;
}
</style>
</head>
<body>

<nav class="navbar">
  <div class="logo-pill">

    <span class="logo-wordmark">PICEK</span>
  </div>


  <div class="notif-panel" id="notifPanel">

    <div class="notif-head">
      <span class="notif-head-title">Notifikasi</span>
      <button class="notif-clear-btn" id="notifClear">
        Tandai semua dibaca
      </button>
    </div>

    <!-- ITEM NOTIF -->
    <div class="notif-item unread">
      <div class="n-ic green">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M5 13l4 4L19 7"/>
        </svg>
      </div>

      <div>
        <div class="n-msg">
          Buku berhasil ditambahkan.
        </div>
        <div class="n-time">
          2 menit lalu
        </div>
      </div>
    </div>

    <div class="notif-item unread">
      <div class="n-ic blue">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="12" cy="12" r="10"/>
          <path d="M12 6v6l4 2"/>
        </svg>
      </div>

      <div>
        <div class="n-msg">
          Ada user baru mendaftar.
        </div>
        <div class="n-time">
          10 menit lalu
        </div>
      </div>
    </div>

    <div class="notif-item">
      <div class="n-ic red">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="12" cy="12" r="10"/>
          <line x1="12" y1="8" x2="12" y2="12"/>
          <line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
      </div>

      <div>
        <div class="n-msg">
          Password petugas diperbarui.
        </div>
        <div class="n-time">
          Kemarin
        </div>
      </div>
    </div>

  </div>
</div>
   <div class="nav-links">
    <a class="nav-link" href="dashboard">Dashboard</a>
       <a class="nav-link" href="managebuku">Manage Buku</a>
    <a class="nav-link" href="pepegesatu">PEPEGE</a>
    <a class="nav-link" href="user">User</a>
    <a class="nav-link" href="petugas">Petugas</a>
    <a class="nav-link" href="ulasanih">Ulasan</a>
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
        <button class="pm-item" type="button" onclick="location.href='profile.html'">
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
  <section class="profile-card">
    <div class="card-top">
      <div class="card-top-label">Admin PICEK</div>
      <div class="card-top-title">Akun Saya</div>
    </div>

    <div class="avatar-float">
      <label for="photoInput">
        <div class="avatar-ring" id="avatarRing">
          <span id="avatarInitials">FO</span>
          <div class="av-overlay">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
              <circle cx="12" cy="13" r="4"/>
            </svg>
          </div>
        </div>
      </label>
      <input id="photoInput" type="file" accept="image/*">
    </div>

    <div class="card-body">
      <div class="profile-name" id="profileName">Admin</div>
      <div class="profile-email" id="profileEmail">admin@gmail.com</div>

      <div class="role-chip">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/>
          <path d="M9 12l2 2 4-4"/>
        </svg>
        Admin PICEK
      </div>
    </div>
  </section>

  <section class="form-panel">
    <div class="panel-head">
      <div>
        <div class="panel-title">Edit Profil</div>
        <div class="panel-desc">Perubahan langsung tersimpan di sistem</div>
      </div>
      <div class="save-status" id="saveStatus">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <polyline points="20 6 9 17 4 12"/>
        </svg>
        Profil tersimpan!
      </div>
    </div>

    <div class="tab-bar">
      <button class="tab-btn active" data-tab="info">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
          <path d="M20 21a8 8 0 0 0-16 0"/><circle cx="12" cy="7" r="4"/>
        </svg>
        Info Akun
      </button>
      <button class="tab-btn" data-tab="keamanan">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <rect x="3" y="11" width="18" height="10" rx="2"/>
          <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
        </svg>
        Keamanan
      </button>
    </div>

    <div class="tab-pane active" id="tab-info">
      <div class="section-label">Informasi Dasar</div>
      <div class="field-grid">
        <div class="field">
          <label for="nameInput">Nama</label>
          <div class="input-wrap">
            <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round">
              <path d="M20 21a8 8 0 0 0-16 0"/><circle cx="12" cy="7" r="4"/>
            </svg>
            <input class="form-input" id="nameInput" type="text" value="Admin" placeholder="Masukkan nama">
          </div>
        </div>

        <div class="field">
          <label>Role</label>
          <div class="input-wrap">
            <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/>
            </svg>
            <input class="form-input" type="text" value="Admin PICEK" readonly>
          </div>
        </div>

        <div class="field field-full">
          <label for="emailInput">Gmail</label>
          <div class="input-wrap">
            <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="5" width="18" height="14" rx="2"/>
              <path d="M3 7l9 6 9-6"/>
            </svg>
            <input class="form-input" id="emailInput" type="email" value="admin@gmail.com" placeholder="nama@gmail.com">
          </div>
        </div>
      </div>

      <div class="form-actions">
        <button class="btn btn-muted" id="resetInfoBtn" type="button">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 12a9 9 0 1 0 3-6.7"/><path d="M3 4v6h6"/>
          </svg>
          Reset
        </button>
        <button class="btn btn-main" id="saveInfoBtn" type="button">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 6 9 17 4 12"/>
          </svg>
          Simpan Profil
        </button>
      </div>
    </div>

    <div class="tab-pane" id="tab-keamanan">
      <div class="section-label">Ubah Password</div>
      <div class="field-grid">
        <div class="field field-full">
          <label for="currPass">Password Saat Ini</label>
          <div class="pass-row">
            <div class="input-wrap">
              <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
              </svg>
              <input class="form-input" id="currPass" type="password" placeholder="Password lama...">
            </div>
            <button class="toggle-pass" data-target="currPass" type="button">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/>
              </svg>
            </button>
          </div>
        </div>

        <div class="field">
          <label for="newPass">Password Baru</label>
          <div class="input-wrap">
            <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
            <input class="form-input" id="newPass" type="password" placeholder="Password baru...">
          </div>
        </div>

        <div class="field">
          <label for="confPass">Konfirmasi Password</label>
          <div class="input-wrap">
            <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="20 6 9 17 4 12"/>
            </svg>
            <input class="form-input" id="confPass" type="password" placeholder="Ulangi password baru...">
          </div>
        </div>
      </div>

      <div class="form-actions">
        <button class="btn btn-muted" id="resetPassBtn" type="button">Reset</button>
        <button class="btn btn-main" id="savePassBtn" type="button">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 6 9 17 4 12"/>
          </svg>
          Simpan Password
        </button>
      </div>

      <div class="danger-zone">
        <div>
          <h4>Keluar dari akun</h4>
          <p>Sesi admin akan segera berakhir setelah logout.</p>
        </div>
        <button class="btn-danger" id="btnLogoutSecurity" type="button">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
            <polyline points="16 17 21 12 16 7"/>
            <line x1="21" y1="12" x2="9" y2="12"/>
          </svg>
          Keluar
        </button>
      </div>
    </div>
  </section>
</main>

<div class="modal-overlay" id="editProfileModal">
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
let profile = { name:'Admin', email:'admin@gmail.com', photo:'' };
let selectedProfilePhoto = null;

function initials(name) {
  return name.split(' ').filter(Boolean).slice(0,2).map(p=>p[0]).join('').toUpperCase() || 'AD';
}

function paintAvatar(el, text, photo) {
  if (!el) return;

  if (photo) {
    el.style.backgroundImage = `url('${photo}')`;
    el.textContent = '';
  } else {
    el.style.backgroundImage = '';
    el.textContent = text;
  }
}

function renderProfile() {
  document.getElementById('profileName').textContent = profile.name;
  document.getElementById('profileEmail').textContent = profile.email;
  document.getElementById('nameInput').value = profile.name;
  document.getElementById('emailInput').value = profile.email;
  document.querySelector('.av-name').textContent = profile.name;
  document.getElementById('editNameInput').value = profile.name;
  document.getElementById('editEmailInput').value = profile.email;

  const ring = document.getElementById('avatarRing');
  const init = initials(profile.name);
  if (profile.photo) {
    ring.style.backgroundImage = `url('${profile.photo}')`;
    document.getElementById('avatarInitials').textContent = '';
  } else {
    ring.style.backgroundImage = '';
    document.getElementById('avatarInitials').textContent = init;
  }

  paintAvatar(document.getElementById('navAvatar'), init, profile.photo);
  paintAvatar(document.getElementById('profilePreview'), init, profile.photo);
}

document.getElementById('photoInput').addEventListener('change', function() {
  const file = this.files[0];
  if (!file) return;

  const reader = new FileReader();
  reader.onload = e => {
    profile.photo = e.target.result;
    renderProfile();
  };
  reader.readAsDataURL(file);
});

const avWrap = document.getElementById('avWrap');
const avBtn = document.getElementById('avBtn');
const notifWrap = document.getElementById('notifWrap');
const notifBtn = document.getElementById('notifBtn');
const notifPanel = document.getElementById('notifPanel');
const notifDot = document.getElementById('notifDot');
const notifClear = document.getElementById('notifClear');
const editProfileModal = document.getElementById('editProfileModal');
const editPhotoInput = document.getElementById('editPhotoInput');
const editPasswordInput = document.getElementById('editPasswordInput');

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
  if (!notifWrap.contains(e.target)) {
    notifPanel.classList.remove('open');
  }

  if (!avWrap.contains(e.target)) {
    avWrap.classList.remove('open');
  }
});

document.getElementById('btnEditProfile').addEventListener('click', () => {
  avWrap.classList.remove('open');
  selectedProfilePhoto = null;
  editProfileModal.classList.add('show');
  document.getElementById('editNameInput').focus();
});

document.getElementById('btnEditProfileCancel').addEventListener('click', () => {
  editProfileModal.classList.remove('show');
});

editProfileModal.addEventListener('click', e => {
  if (e.target === editProfileModal) {
    editProfileModal.classList.remove('show');
  }
});

editPhotoInput.addEventListener('change', () => {
  const file = editPhotoInput.files[0];
  if (!file) return;

  const reader = new FileReader();
  reader.onload = e => {
    selectedProfilePhoto = e.target.result;
    paintAvatar(document.getElementById('profilePreview'), initials(profile.name), selectedProfilePhoto);
  };
  reader.readAsDataURL(file);
});

document.getElementById('btnEditProfileSave').addEventListener('click', () => {
  const name = document.getElementById('editNameInput').value.trim();
  const email = document.getElementById('editEmailInput').value.trim();
  const password = editPasswordInput.value.trim();

  if (!name) {
    alert('Nama tidak boleh kosong');
    return;
  }

  if (!email.endsWith('@gmail.com')) {
    alert('Email harus gmail');
    return;
  }

  profile.name = name;
  profile.email = email;

  if (selectedProfilePhoto) {
    profile.photo = selectedProfilePhoto;
  }

  renderProfile();
  console.log({
    nama: name,
    gmail: email,
    password: password || 'Tidak diubah',
    foto: profile.photo || null
  });

  editPasswordInput.value = '';
  editProfileModal.classList.remove('show');
});

document.querySelectorAll('.tab-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('tab-' + btn.dataset.tab).classList.add('active');
  });
});

document.getElementById('saveInfoBtn').addEventListener('click', () => {
  const name = document.getElementById('nameInput').value.trim();
  const email = document.getElementById('emailInput').value.trim();

  if (!name) {
    alert('Nama tidak boleh kosong.');
    return;
  }

  if (!email.endsWith('@gmail.com')) {
    alert('Email harus menggunakan Gmail.');
    return;
  }

  profile.name = name;
  profile.email = email;
  renderProfile();

  const s = document.getElementById('saveStatus');
  s.classList.add('show');
  setTimeout(() => s.classList.remove('show'), 2000);
});

document.getElementById('resetInfoBtn').addEventListener('click', renderProfile);

document.querySelectorAll('.toggle-pass').forEach(btn => {
  btn.addEventListener('click', () => {
    const inp = document.getElementById(btn.dataset.target);
    inp.type = inp.type === 'password' ? 'text' : 'password';
  });
});

document.getElementById('savePassBtn').addEventListener('click', () => {
  const curr = document.getElementById('currPass').value.trim();
  const nw = document.getElementById('newPass').value.trim();
  const conf = document.getElementById('confPass').value.trim();

  if (!curr) {
    alert('Masukkan password saat ini.');
    return;
  }

  if (!nw) {
    alert('Masukkan password baru.');
    return;
  }

  if (nw !== conf) {
    alert('Konfirmasi password tidak cocok.');
    return;
  }

  alert('Password berhasil diperbarui!');
  ['currPass','newPass','confPass'].forEach(id => document.getElementById(id).value = '');
});

document.getElementById('resetPassBtn').addEventListener('click', () => {
  ['currPass','newPass','confPass'].forEach(id => document.getElementById(id).value = '');
});

['btnLogout', 'btnLogoutSecurity'].forEach(id => {
  document.getElementById(id).addEventListener('click', () => {
    avWrap.classList.remove('open');
    document.getElementById('logoutOverlay').classList.add('open');
  });
});

document.getElementById('btnLogoutCancel').addEventListener('click', () => {
  document.getElementById('logoutOverlay').classList.remove('open');
});

document.getElementById('logoutOverlay').addEventListener('click', e => {
  if (e.target === document.getElementById('logoutOverlay')) {
    document.getElementById('logoutOverlay').classList.remove('open');
  }
});

document.getElementById('btnLogoutConfirm').addEventListener('click', () => {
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
    notifPanel.classList.remove('open');
    avWrap.classList.remove('open');
    editProfileModal.classList.remove('show');
    document.getElementById('logoutOverlay').classList.remove('open');
  }
});
</script>
<script>
document.addEventListener('DOMContentLoaded', () => {

  renderProfile();

});

  /* ───────── NOTIFIKASI ───────── */

  const notifWrap  = document.getElementById('notifWrap');
  const notifBtn   = document.getElementById('notifBtn');
  const notifPanel = document.getElementById('notifPanel');
  const notifClear = document.getElementById('notifClear');
  const notifDot   = document.getElementById('notifDot');

  /* buka tutup dropdown */

  notifBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    notifPanel.classList.toggle('open');
  });

  /* klik luar = tutup */

  document.addEventListener('click', (e) => {
    if (!notifWrap.contains(e.target)) {
      notifPanel.classList.remove('open');
    }
  });

  /* tandai semua dibaca */

  notifClear.addEventListener('click', () => {

    document
      .querySelectorAll('.notif-item.unread')
      .forEach((item) => {
        item.classList.remove('unread');
      });

    notifDot.classList.add('hidden');

  });

});
</script>
</body>
</html>
