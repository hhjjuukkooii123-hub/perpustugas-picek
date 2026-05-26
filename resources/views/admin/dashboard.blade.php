<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>PICEK Dashboard</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600&display=swap');

  :root {
    --gd:  #1e4532;
    --gm:  #2B5740;
    --gl:  #3D7E5C;
    --gp:  #e8f2ec;
    --acc: #87C957;
    --red: #e03c2a;
    --ln:  #dde8e2;
    --mu:  #6E7971;
  }

  *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }

  body { background:#f0f4f1; font-family:'Plus Jakarta Sans',sans-serif; min-height:100vh; }

  button { font:inherit; cursor:pointer; border:none; }

  /* ── NAVBAR ── */
  .navbar {
    width:100%; height:62px; background:var(--gm);
    display:flex; align-items:center; padding:0 28px; gap:0;
    box-shadow:0 2px 12px rgba(0,0,0,.18);
    position:sticky; top:0; z-index:100;
  }

  .logo-pill { display:flex; align-items:center; gap:10px; margin-right:28px; flex-shrink:0; }

  .logo-wordmark { font-family:'Playfair Display',serif; font-size:19px; color:#fff; }

  .nav-links { display:flex; align-items:center; gap:2px; flex:1; justify-content:center; }

  .nav-link {
    color:rgba(255,255,255,.65); font-size:13px; font-weight:500;
    text-decoration:none; padding:7px 13px; border-radius:8px;
    transition:color .18s, background .18s; white-space:nowrap;
  }

  .nav-link:hover { color:#fff; background:rgba(255,255,255,.08); }
  .nav-link.active { background:#fff; color:var(--gm); font-weight:600; }

  .nav-right { display:flex; align-items:center; gap:8px; flex-shrink:0; }

  /* ── AVATAR / PROFILE ── */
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
    background:#c8d9cc; color:var(--gm);
    display:flex; align-items:center; justify-content:center;
    font-size:12px; font-weight:700; overflow:hidden;
  }

  .av-img img { width:100%; height:100%; object-fit:cover; border-radius:50%; }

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
  .pm-item svg   { width:16px; height:16px; flex-shrink:0; }
  .pm-item.danger { color:#B13326; }
  .pm-item.danger:hover { background:#FFF0EE; color:var(--red); }

  .pm-div { height:1px; background:#EDF3EF; margin:4px 0; }

  /* ── STATS ── */
  .stats-row { display:flex; gap:14px; padding:20px 32px 14px; flex-wrap:wrap; }

  .stat-card {
    flex:1; min-width:160px; max-width:230px;
    background:var(--gm); border-radius:12px;
    display:flex; align-items:center; padding:16px 18px; gap:12px;
    color:#fff; box-shadow:0 2px 8px rgba(43,87,64,.18);
  }

  .stat-icon {
    width:40px; height:40px; background:rgba(255,255,255,.13);
    border-radius:10px; display:flex; align-items:center; justify-content:center; flex-shrink:0;
  }

  .stat-icon svg { width:20px; height:20px; }
  .stat-label { font-size:11px; color:rgba(255,255,255,.72); font-weight:500; margin-bottom:2px; }
  .stat-value { font-size:22px; font-weight:700; line-height:1; }

  /* ── MAIN ── */
  .main-content { display:flex; gap:16px; padding:0 32px 32px; }

  /* ulasan panel */
  .ulasan-panel {
    width:300px; background:#fff; border-radius:12px;
    border:1px solid #dde8e2; box-shadow:0 2px 10px rgba(0,0,0,.06);
    overflow:hidden; flex-shrink:0; display:flex; flex-direction:column;
  }

  .panel-header {
    padding:14px 18px 11px;
    font-family:'Playfair Display',serif; font-size:16px; color:var(--gm);
    border-bottom:1px solid #edf3ef;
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
  .ulasan-list::-webkit-scrollbar-thumb { background:rgba(43,87,64,.25); border-radius:4px; }

  .ulasan-item {
    background:var(--gm); border-radius:10px; padding:11px 13px;
    display:flex; gap:10px; align-items:flex-start; flex-shrink:0;
  }

  .ulasan-avatar {
    width:35px; height:35px; border-radius:50%;
    background:rgba(255,255,255,.15); border:1.5px solid rgba(255,255,255,.3);
    flex-shrink:0; display:flex; align-items:center; justify-content:center;
    color:#fff; font-size:13px; font-weight:700;
  }

  .ulasan-username { color:#fff; font-size:12px; font-weight:600; margin-bottom:2px; }
  .ulasan-review   { color:rgba(255,255,255,.82); font-size:11px; line-height:1.45; }

  /* kategori panel */
  .kategori-panel {
    flex:1; background:var(--gm); border-radius:12px;
    border:1px solid rgba(255,255,255,.08);
    box-shadow:0 2px 10px rgba(43,87,64,.18);
    padding:20px 24px; color:#fff;
  }

  .kategori-top { display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; }
  .kategori-title { font-family:'Playfair Display',serif; font-size:19px; }

  .tambah-btn {
    display:flex; align-items:center; gap:8px;
    background:rgba(255,255,255,.12); border:1.5px solid rgba(255,255,255,.3);
    border-radius:8px; color:#fff; padding:8px 14px;
    font-family:'Plus Jakarta Sans',sans-serif; font-size:13px; font-weight:600;
    transition:background .18s;
  }

  .tambah-btn:hover { background:rgba(255,255,255,.22); }

  .plus-icon {
    width:20px; height:20px; background:var(--acc); border-radius:5px;
    display:flex; align-items:center; justify-content:center;
    color:var(--gd); flex-shrink:0;
  }

  .plus-icon svg { width:14px; height:14px; }

  .table-head {
    display:flex; justify-content:space-between;
    padding-bottom:10px; border-bottom:1px solid rgba(255,255,255,.2);
    font-size:11px; font-weight:600; color:rgba(255,255,255,.55);
    text-transform:uppercase; letter-spacing:.08em;
  }

  .table-row {
    display:flex; justify-content:space-between; align-items:center;
    padding:12px 0; border-bottom:1px solid rgba(255,255,255,.1);
  }

  .table-row:last-child { border-bottom:none; }

  .row-name-wrap { display:flex; align-items:center; gap:8px; flex:1; }
  .row-name      { font-size:14px; font-weight:500; color:#fff; }

  .name-input {
    background:rgba(255,255,255,.12); border:1.5px solid rgba(255,255,255,.4);
    border-radius:7px; color:#fff;
    font-family:'Plus Jakarta Sans',sans-serif; font-size:14px; font-weight:500;
    padding:5px 10px; outline:none; width:100%;
  }

  .name-input::placeholder { color:rgba(255,255,255,.45); }

  .row-actions { display:flex; gap:6px; flex-shrink:0; }

  .btn-act {
    width:30px; height:30px; border-radius:7px;
    display:flex; align-items:center; justify-content:center;
    transition:opacity .18s, transform .14s;
  }

  .btn-act:hover { opacity:.82; transform:scale(1.07); }

  .btn-edit   { background:#fff; }
  .btn-save   { background:var(--acc); }
  .btn-cancel { background:rgba(255,255,255,.2); border:1px solid rgba(255,255,255,.3); }
  .btn-delete { background:var(--red); border:1.5px solid rgba(255,255,255,.25); }

  /* ── ADD MODAL ── */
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
  .lo-cancel { background:#EEF1EF; color:#344039; }
  .lo-confirm { background:var(--red); color:#fff; }
  .lo-confirm:hover { opacity:.88; }

  /* del confirm inline */
  .del-confirm {
    background:#fff5f4; border:1.5px solid #f0c2bc; border-radius:10px;
    padding:11px 14px; display:none; margin-top:6px;
    font-size:12.5px; color:#9a2c1e; align-items:center; gap:10px;
  }

  .del-confirm.show { display:flex; }
  .del-yes { background:var(--red); color:#fff; border-radius:7px; padding:5px 12px; font-size:12px; font-weight:600; }
  .del-no  { background:#eee; color:#333; border-radius:7px; padding:5px 12px; font-size:12px; font-weight:600; }
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="logo-pill">
    <span class="logo-wordmark">PICEK</span>
  </div>

  <div class="nav-links">
    <a class="nav-link active" href="dashboard">Dashboard</a>
    <a class="nav-link" href="managebuku">Manage Buku</a>
    <a class="nav-link" href="pepegesatu">PEPEGE</a>
    <a class="nav-link" href="user">User</a>
    <a class="nav-link" href="petugas">Petugas</a>
    <a class="nav-link" href="ulasanih">Ulasan</a>
  </div>

  <div class="nav-right">
    <!-- PROFIL -->
    <div class="av-wrap" id="avWrap">
      <button class="av-btn" id="avBtn">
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

<!-- STATS -->
<div class="stats-row">
  <div class="stat-card">
    <div class="stat-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8" stroke-linecap="round"><rect x="2" y="4" width="20" height="16" rx="2"/><line x1="8" y1="10" x2="16" y2="10"/><line x1="8" y1="14" x2="13" y2="14"/></svg>
    </div>
    <div>
      <div class="stat-label">Total Buku</div>
      <div class="stat-value">{{ $totalBuku }}</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8" stroke-linecap="round"><path d="M6 3h12l1 18H5L6 3z"/><path d="M12 3v10l-3-2-3 2"/></svg>
    </div>
    <div>
      <div class="stat-label">Total Dipinjam</div>
      <div class="stat-value">{{ $totalDipinjam }}</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="3,17 8,11 13,14 19,7"/><polyline points="17,7 21,7 21,11"/></svg>
    </div>
    <div>
      <div class="stat-label">Stok Tersedia</div>
      <div class="stat-value">{{ $stokTersedia }}</div>
    </div>
  </div>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">

  <!-- ULASAN PANEL -->
  <div class="ulasan-panel">
    <div class="panel-header">
      Ulasan Pengguna
      <span class="panel-badge" id="ulasanBadge">{{ $ulasanList->count() }} ulasan</span>
    </div>
    <div class="ulasan-list" id="ulasanList">
      @forelse ($ulasanList as $ulasan)
        <div class="ulasan-item">
          <div class="ulasan-avatar">{{ strtoupper(substr($ulasan->user->name ?? 'U', 0, 1)) }}</div>
          <div>
            <div class="ulasan-username">{{ $ulasan->user->name ?? 'Unknown' }}</div>
            <div class="ulasan-review">{{ $ulasan->komentar }}</div>
          </div>
        </div>
      @empty
        <div style="color:rgba(255,255,255,.6); padding:16px; text-align:center;">Belum ada ulasan</div>
      @endforelse
    </div>
  </div>

  <!-- KATEGORI PANEL -->
  <div class="kategori-panel">
    <div class="kategori-top">
      <div class="kategori-title">Kategori Buku</div>
      <button class="tambah-btn" onclick="openAddModal()">
        <div class="plus-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        </div>
        Tambah Kategori
      </button>
    </div>
    <div class="table-head">
      <span>Nama Kategori</span>
      <span>Aksi</span>
    </div>
    <div id="kategoriList"></div>
  </div>

</div>

<!-- MODAL: TAMBAH KATEGORI -->
<div class="modal-overlay" id="addModal">
  <div class="modal-box">
    <div class="modal-title">Tambah Kategori Baru</div>
    <input class="modal-input" id="addInput" placeholder="Nama kategori...">
    <div class="modal-actions">
      <button class="modal-btn modal-cancel" onclick="closeAddModal()">Batal</button>
      <button class="modal-btn modal-confirm" onclick="confirmAdd()">Tambah</button>
    </div>
  </div>
</div>

<!-- MODAL: LOGOUT -->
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

<!-- MODAL: EDIT PROFIL -->
<div class="modal-overlay" id="editProfileModal">
  <div class="modal-box">
    <div class="modal-title">Edit Profil</div>

    <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px;">
      <div class="av-img" id="profilePreview" style="width:48px;height:48px;font-size:16px;">
        @if(auth()->user()->photo)
          <img src="{{ asset('storage/' . auth()->user()->photo) }}" alt="Preview">
        @else
          {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        @endif
      </div>
      <input type="file" id="editPhotoInput" accept="image/*" style="font-size:12px;">
    </div>

    <input class="modal-input" id="editNameInput" placeholder="Nama..." value="{{ auth()->user()->name }}" style="margin-bottom:10px;">
    <input class="modal-input" id="editEmailInput" type="email" placeholder="Gmail..." value="{{ auth()->user()->email }}" style="margin-bottom:10px;">
    <input class="modal-input" id="editPasswordInput" type="password" placeholder="Password baru (kosongkan jika tidak ingin mengubah)..." style="margin-bottom:10px;">

    <div class="modal-actions">
      <button class="modal-btn modal-cancel" id="btnEditProfileCancel">Batal</button>
      <button class="modal-btn modal-confirm" id="btnEditProfileSave">Simpan</button>
    </div>
  </div>
</div>

<script>
/* ── PROFILE DROPDOWN ── */
const avWrap = document.getElementById('avWrap');
const avBtn  = document.getElementById('avBtn');

avBtn.addEventListener('click', e => {
  e.stopPropagation();
  avWrap.classList.toggle('open');
});

document.addEventListener('click', e => {
  if (!avWrap.contains(e.target)) avWrap.classList.remove('open');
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

/* ── EDIT PROFIL ── */
const editProfileModal    = document.getElementById('editProfileModal');
const btnEditProfile      = document.getElementById('btnEditProfile');
const btnEditProfileCancel= document.getElementById('btnEditProfileCancel');
const btnEditProfileSave  = document.getElementById('btnEditProfileSave');
const editNameInput       = document.getElementById('editNameInput');
const editEmailInput      = document.getElementById('editEmailInput');
const editPasswordInput   = document.getElementById('editPasswordInput');
const editPhotoInput      = document.getElementById('editPhotoInput');
const profilePreview      = document.getElementById('profilePreview');

btnEditProfile.addEventListener('click', () => {
  avWrap.classList.remove('open');
  editProfileModal.classList.add('show');
  editNameInput.focus();
});

btnEditProfileCancel.addEventListener('click', () => {
  editProfileModal.classList.remove('show');
});

editProfileModal.addEventListener('click', e => {
  if (e.target === editProfileModal) editProfileModal.classList.remove('show');
});

// Preview foto sebelum upload
editPhotoInput.addEventListener('change', () => {
  const file = editPhotoInput.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = e => {
    profilePreview.innerHTML = `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">`;
  };
  reader.readAsDataURL(file);
});

// Simpan profil ke database
btnEditProfileSave.addEventListener('click', async () => {
  const name  = editNameInput.value.trim();
  const email = editEmailInput.value.trim();
  const password = editPasswordInput.value.trim();

  if (!name) { alert('Nama tidak boleh kosong.'); return; }
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

if (!emailRegex.test(email)) {
  alert('Format email tidak valid.');
  return;
}

  const formData = new FormData();
  formData.append('_method', 'PUT');
  formData.append('name', name);
  formData.append('email', email);
  if (password) formData.append('password', password);
  if (editPhotoInput.files[0]) formData.append('photo', editPhotoInput.files[0]);

  try {
    const response = await fetch('{{ route("profile.update") }}', {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      },
      body: formData
    });

    const data = await response.json();
    if (data.success) {
      // Update navbar
      document.getElementById('navName').textContent = name;
      const navAvatar = document.getElementById('navAvatar');
      if (data.photo_url) {
        navAvatar.innerHTML = `<img src="${data.photo_url}" alt="Avatar">`;
      } else {
        navAvatar.textContent = name.charAt(0).toUpperCase();
      }
      editPasswordInput.value = '';
      editProfileModal.classList.remove('show');
    } else {
      alert(data.message || 'Gagal menyimpan profil');
    }
  } catch (err) {
    alert('Terjadi kesalahan jaringan');
  }
});

/* ── KATEGORI ── */
let categories = {!! json_encode($kategoriList->map(fn($k) => ['id' => $k->id, 'nama' => $k->nama])) !!};
let editingIdx  = null;

function renderKategori() {
  const list = document.getElementById('kategoriList');
  list.innerHTML = '';
  categories.forEach((cat, i) => {
    const row = document.createElement('div');
    row.className = 'table-row';
    row.id = 'row-' + i;
    row.innerHTML = `
      <div class="row-name-wrap" id="nameWrap-${i}">
        <span class="row-name">${cat.nama}</span>
      </div>
      <div class="row-actions" id="actions-${i}">
        <button class="btn-act btn-edit" onclick="startEdit(${i})" title="Edit">
          <svg viewBox="0 0 24 24" fill="none" stroke="#3D7E5C" stroke-width="2" stroke-linecap="round" width="15" height="15"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
        </button>
        <button class="btn-act btn-delete" onclick="confirmDelete(${i})" title="Hapus">
          <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" width="15" height="15"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6M9 6V4h6v2"/></svg>
        </button>
      </div>`;
    list.appendChild(row);

    const delConf = document.createElement('div');
    delConf.className = 'del-confirm';
    delConf.id = 'delConf-' + i;
    delConf.innerHTML = `Yakin hapus <b>${cat.nama}</b>? &nbsp;<button class="del-yes" onclick="doDelete(${i})">Hapus</button><button class="del-no" onclick="cancelDelete(${i})">Batal</button>`;
    list.appendChild(delConf);
  });
}

function startEdit(i) {
  if (editingIdx !== null && editingIdx !== i) cancelEdit(editingIdx);
  editingIdx = i;
  document.getElementById('nameWrap-' + i).innerHTML = `<input class="name-input" id="editInput-${i}" value="${categories[i].nama}">`;
  document.getElementById('actions-' + i).innerHTML = `
    <button class="btn-act btn-save" onclick="saveEdit(${i})" title="Simpan">
      <svg viewBox="0 0 24 24" fill="none" stroke="#1e4532" stroke-width="2.5" stroke-linecap="round" width="14" height="14"><polyline points="20 6 9 17 4 12"/></svg>
    </button>
    <button class="btn-act btn-cancel" onclick="cancelEdit(${i})" title="Batal">
      <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" width="14" height="14"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
    </button>`;
  document.getElementById('editInput-' + i).focus();
}

function saveEdit(i) {
  const val = document.getElementById('editInput-' + i).value.trim();
  if (!val) return;

  const cat = categories[i];
  fetch(`/kategori/${cat.id}`, {
    method: 'PUT',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    },
    body: JSON.stringify({ nama: val })
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      categories[i].nama = val;
      editingIdx = null;
      renderKategori();
    } else {
      alert('Gagal menyimpan perubahan');
    }
  })
  .catch(err => alert('Terjadi kesalahan'));
}

function cancelEdit(i) { editingIdx = null; renderKategori(); }

function confirmDelete(i) {
  document.querySelectorAll('.del-confirm').forEach(el => el.classList.remove('show'));
  document.getElementById('delConf-' + i).classList.add('show');
}

function cancelDelete(i) { document.getElementById('delConf-' + i).classList.remove('show'); }

function doDelete(i) {
  const cat = categories[i];
  fetch(`/kategori/${cat.id}`, {
    method: 'DELETE',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    }
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      categories.splice(i, 1);
      renderKategori();
    } else {
      alert('Gagal menghapus kategori');
    }
  })
  .catch(err => alert('Terjadi kesalahan'));
}

/* ── TAMBAH KATEGORI MODAL ── */
function openAddModal() {
  document.getElementById('addModal').classList.add('show');
  document.getElementById('addInput').value = '';
  setTimeout(() => document.getElementById('addInput').focus(), 50);
}

function closeAddModal() { document.getElementById('addModal').classList.remove('show'); }

function confirmAdd() {
  const val = document.getElementById('addInput').value.trim();
  if (!val) return;

  fetch('/kategori', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    },
    body: JSON.stringify({ nama: val })
  })
  .then(res => res.json())
  .then(data => {
    if (data.id) {
      categories.push({ id: data.id, nama: data.nama });
      renderKategori();
      closeAddModal();
    } else {
      alert('Gagal menambah kategori');
    }
  })
  .catch(err => alert('Terjadi kesalahan'));
}

document.getElementById('addInput').addEventListener('keydown', e => {
  if (e.key === 'Enter')  confirmAdd();
  if (e.key === 'Escape') closeAddModal();
});

document.getElementById('addModal').addEventListener('click', e => {
  if (e.target === document.getElementById('addModal')) closeAddModal();
});

/* ── GLOBAL ESC ── */
document.addEventListener('keydown', e => {
  if (e.key === 'Escape') {
    avWrap.classList.remove('open');
    logoutOverlay.classList.remove('open');
    editProfileModal.classList.remove('show');
    closeAddModal();
  }
});

renderKategori();
</script>
</body>
</html>