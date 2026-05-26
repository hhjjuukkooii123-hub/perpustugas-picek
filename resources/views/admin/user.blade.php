
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PICEK - Kelola Data User</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600&display=swap');

:root{
  --green-dark:#1e4532;
  --green-mid:#2B5740;
  --green-light:#3D7E5C;
  --green-pale:#e8f2ec;
  --accent:#87C957;
  --red:#e03c2a;
  --line:#dde8e2;
  --muted:#6E7971;
}

*{margin:0;padding:0;box-sizing:border-box;}
body{
  min-height:100vh;
  background:#E6E6E6;
  font-family:'Plus Jakarta Sans',system-ui,-apple-system,sans-serif;
}
button{font:inherit;cursor:pointer;border:none;}

/* NAVBAR SERAGAM MANAGEBUKU */
.navbar{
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

.logo-pill{
  display:flex;
  align-items:center;
  gap:10px;
  margin-right:28px;
  flex-shrink:0;
}

.logo-badge{
  background:var(--green-dark);
  border:1.5px solid rgba(255,255,255,.18);
  border-radius:8px;
  padding:4px 9px;
  font-family:'Playfair Display',serif;
  font-size:12px;
  font-weight:600;
  color:var(--accent);
}

.logo-wordmark{
  font-family:'Playfair Display',serif;
  font-size:19px;
  font-weight:600;
  color:#fff;
}

.nav-links{
  display:flex;
  align-items:center;
  gap:2px;
  flex:1;
  justify-content:center;
}

.nav-link{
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

.nav-link:hover{color:#fff;background:rgba(255,255,255,.08);}
.nav-link.active{
  background:#fff;
  color:var(--green-mid);
  font-weight:600;
  box-shadow:0 1px 4px rgba(0,0,0,.12);
}

.nav-right{
  display:flex;
  align-items:center;
  gap:8px;
  flex-shrink:0;
}

.notif-wrap,
.av-wrap{position:relative;}

.notif-btn{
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

.notif-btn:hover{background:rgba(255,255,255,.2);}
.notif-btn svg{width:18px;height:18px;color:#fff;}

.notif-dot{
  position:absolute;
  width:8px;
  height:8px;
  top:6px;
  right:6px;
  border-radius:50%;
  background:#FBBF24;
  border:1.5px solid var(--green-mid);
}

.notif-dot.hidden{display:none;}

.notif-panel{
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

.notif-panel.open{display:block;}

.notif-panel::before{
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

.notif-head{
  display:flex;
  align-items:center;
  justify-content:space-between;
  padding:12px 16px 10px;
  border-bottom:1px solid #edf3ef;
}

.notif-head-title{font-size:13.5px;font-weight:700;color:#17231C;}
.notif-clear-btn{font-size:12px;font-weight:600;color:var(--green-mid);background:none;}
.notif-clear-btn:hover{text-decoration:underline;}

.notif-item{
  display:flex;
  align-items:flex-start;
  gap:10px;
  padding:11px 16px;
  border-bottom:1px solid #f0f4f1;
  transition:background .12s;
}

.notif-item:last-child{border-bottom:none;}
.notif-item:hover{background:#f6faf7;}
.notif-item.unread{background:#F0F7FF;}

.n-ic{
  width:32px;
  height:32px;
  border-radius:50%;
  flex-shrink:0;
  display:flex;
  align-items:center;
  justify-content:center;
}

.n-ic svg{width:15px;height:15px;}
.n-ic.green{background:#EFF8E9;color:#2B5740;}
.n-ic.blue{background:#EFF4FF;color:#3B5FC0;}
.n-msg{font-size:12.5px;color:#2C3A32;line-height:1.45;}
.n-time{font-size:11px;color:var(--muted);margin-top:2px;}

.av-btn{
  display:flex;
  align-items:center;
  gap:8px;
  background:rgba(255,255,255,.1);
  border:1.5px solid rgba(255,255,255,.18);
  border-radius:100px;
  padding:4px 10px 4px 4px;
  transition:background .15s;
}

.av-btn:hover{background:rgba(255,255,255,.2);}

.av-img{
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

.av-name{font-size:13px;font-weight:600;color:#fff;}

.av-chevron{
  width:14px;
  height:14px;
  color:rgba(255,255,255,.7);
  transition:transform .18s;
  flex-shrink:0;
}

.av-wrap.open .av-chevron{transform:rotate(180deg);}

.profile-menu{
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

.av-wrap.open .profile-menu{display:block;}

.profile-menu::before{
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

.pm-item{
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

.pm-item:hover{background:var(--green-pale);color:var(--green-mid);}
.pm-item svg{width:16px;height:16px;flex-shrink:0;}
.pm-item.danger{color:#B13326;}
.pm-item.danger:hover{background:#FFF0EE;color:var(--red);}
.pm-div{height:1px;background:#EDF3EF;margin:4px 0;}

/* CONTENT */
.content{max-width:1200px;margin:0 auto;padding:32px 24px;}
.page-title{font-size:26px;font-weight:600;color:#222;margin-bottom:24px;text-align:center;}
.toolbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;}
.search-box{display:flex;align-items:center;gap:8px;background:#fff;border:1px solid #ccc;border-radius:8px;padding:8px 14px;width:240px;}
.search-box input{border:none;outline:none;background:transparent;font-size:13px;color:#333;width:100%;}
.search-box i{color:#888;font-size:16px;}
.btn-tambah{background:#2B5740;border:none;border-radius:8px;padding:9px 18px;color:#fff;font-size:13px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:7px;text-decoration:none;transition:background .15s,transform .1s;}
.btn-tambah:hover{background:#3D7E5C;}
.btn-tambah:active{transform:scale(0.98);}

/* TABLE */
.table-wrap{background:#3D7E5C;border-radius:0 0 18px 18px;overflow:hidden;}
.table-head{display:grid;grid-template-columns:2fr 1.4fr 0.7fr 0.9fr 1.8fr 0.8fr;border-bottom:2px solid rgba(255,255,255,0.3);}
.th{padding:12px 16px;color:#fff;font-size:14px;font-weight:600;border-right:2px solid rgba(255,255,255,0.3);}
.th:last-child{border-right:none;}
.table-row{display:grid;grid-template-columns:2fr 1.4fr 0.7fr 0.9fr 1.8fr 0.8fr;border-bottom:1px solid rgba(255,255,255,0.15);transition:background .15s;}
.table-row:last-child{border-bottom:none;}
.table-row:hover{background:rgba(255,255,255,0.07);}
.td{padding:14px 16px;color:#fff;font-size:14px;display:flex;align-items:center;border-right:1px solid rgba(255,255,255,0.1);overflow:hidden;}
.td:last-child{border-right:none;}
.user-cell{display:flex;align-items:center;gap:10px;min-width:0;}
.user-cell span,.td{word-break:break-word;}
.initials{width:32px;height:32px;border-radius:50%;background:rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;color:#fff;flex-shrink:0;}
.badge-aktif{display:inline-flex;align-items:center;gap:5px;background:rgba(255,255,255,0.15);color:#a8f0c6;font-size:12px;font-weight:600;padding:3px 10px;border-radius:20px;}
.badge-aktif::before{content:'';width:6px;height:6px;border-radius:50%;background:#a8f0c6;display:inline-block;}
.badge-nonaktif{display:inline-flex;align-items:center;gap:5px;background:rgba(255,255,255,0.15);color:#ffc2b7;font-size:12px;font-weight:600;padding:3px 10px;border-radius:20px;}
.badge-nonaktif::before{content:'';width:6px;height:6px;border-radius:50%;background:#ffc2b7;display:inline-block;}
.actions{display:flex;gap:8px;align-items:center;}
.btn-edit{background:rgba(255,255,255,0.15);border:none;border-radius:6px;width:32px;height:32px;display:flex;align-items:center;justify-content:center;cursor:pointer;color:#fff;font-size:16px;transition:background .15s;}
.btn-edit:hover{background:rgba(255,255,255,0.28);}
.btn-del{background:rgba(242,72,34,0.25);border:1px solid rgba(255,255,255,0.3);border-radius:6px;width:32px;height:32px;display:flex;align-items:center;justify-content:center;cursor:pointer;color:#ffb3a0;font-size:16px;transition:background .15s;}
.btn-del:hover{background:rgba(242,72,34,0.5);}
.empty-row{padding:22px 16px;color:#fff;text-align:center;font-size:14px;}

/* PAGINATION */
.pagination{display:flex;justify-content:flex-end;align-items:center;gap:6px;margin-top:14px;flex-wrap:wrap;}
.page-btn{background:#fff;border:1px solid #ccc;border-radius:6px;width:32px;height:32px;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:13px;font-weight:500;color:#333;transition:background .15s;}
.page-btn:hover{background:#f0f0f0;}
.page-btn.active{background:#2B5740;color:#fff;border-color:#2B5740;}
.page-btn:disabled{opacity:.45;cursor:not-allowed;}

/* MODAL */
.modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,0.45);display:none;align-items:center;justify-content:center;padding:20px;z-index:2000;}
.modal-overlay.show{display:flex;}
.modal{width:min(460px,100%);background:#fff;border-radius:14px;padding:22px;box-shadow:0 18px 50px rgba(0,0,0,0.22);}
.modal h2{font-size:20px;color:#222;margin-bottom:16px;}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
.form-group.full{grid-column:1/-1;}
.form-group label{display:block;font-size:12px;font-weight:700;color:#444;margin-bottom:6px;}
.form-group input,.form-group select{width:100%;border:1px solid #ccc;border-radius:8px;padding:10px 12px;font-size:14px;outline:none;}
.form-group input:focus,.form-group select:focus{border-color:#2B5740;box-shadow:0 0 0 3px rgba(43,87,64,0.14);}
.modal-actions{display:flex;justify-content:flex-end;gap:8px;margin-top:18px;}
.btn-cancel,.btn-save{border:none;border-radius:8px;padding:10px 16px;font-size:13px;font-weight:700;cursor:pointer;}
.btn-cancel{background:#eee;color:#333;}
.btn-save{background:#2B5740;color:#fff;}

.modal-box{width:360px;padding:26px 28px;border-radius:14px;background:#fff;box-shadow:0 12px 40px rgba(0,0,0,.2);}
.modal-title{font-family:'Playfair Display',serif;font-size:18px;color:var(--green-dark);margin-bottom:16px;}
.modal-input{width:100%;padding:10px 14px;border:1.5px solid #d0ddd5;border-radius:8px;font-size:14px;color:#2a3a31;outline:none;}
.modal-input:focus{border-color:var(--green-light);}
.modal-btn{padding:9px 20px;border-radius:8px;font-size:13px;font-weight:600;}
.modal-cancel{background:#eef2ef;color:#2a3a31;}
.modal-confirm{background:var(--green-mid);color:#fff;}
.modal-confirm:hover{background:var(--green-light);}

.lo-overlay{position:fixed;inset:0;background:rgba(10,18,14,.52);display:none;align-items:center;justify-content:center;z-index:2100;padding:20px;}
.lo-overlay.open{display:flex;}
.lo-modal{width:min(380px,100%);background:#fff;border-radius:14px;padding:26px;box-shadow:0 20px 48px rgba(0,0,0,.22);}
.lo-icon{width:44px;height:44px;border-radius:50%;background:#FFF0EE;color:var(--red);display:flex;align-items:center;justify-content:center;margin-bottom:16px;}
.lo-icon svg{width:22px;height:22px;}
.lo-modal h3{font-size:17px;font-weight:700;color:#17231C;margin-bottom:7px;}
.lo-modal p{font-size:13.5px;color:#59645E;line-height:1.55;}
.lo-actions{display:flex;justify-content:flex-end;gap:9px;margin-top:22px;}
.lo-btn{border-radius:8px;min-height:38px;padding:0 16px;font-size:13px;font-weight:700;}
.lo-cancel{background:#EEF1EF;color:#344039;}
.lo-confirm{background:var(--red);color:#fff;}

@media(max-width:900px){
  .navbar{padding:0 16px;}
  .nav-links{display:none;}
  .av-name{display:none;}
  .content{padding:24px 16px;}
  .toolbar{flex-direction:column;align-items:stretch;}
  .search-box{width:100%;}
  .table-wrap{overflow-x:auto;}
  .table-head,.table-row{min-width:920px;}
  .form-grid{grid-template-columns:1fr;}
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
    <a class="nav-link active" href="user">User</a>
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
              <div class="n-msg">User baru berhasil ditambahkan.</div>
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
              <div class="n-msg">Ada user nonaktif yang perlu dicek.</div>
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

<div class="content">
  <h1 class="page-title">Kelola data user</h1>

  <div class="toolbar">
    <div class="search-box">
      <i class="ti ti-search"></i>
      <input type="text" id="searchInput" placeholder="Cari nama user..." oninput="filterRows()">
    </div>
    <button type="button" class="btn-tambah" onclick="openAddModal()">
      <i class="ti ti-plus"></i> Tambah User
    </button>
  </div>

  <div class="table-wrap">
    <div class="table-head">
      <div class="th">Nama user</div>
      <div class="th">Lokasi</div>
      <div class="th">ID user</div>
      <div class="th">Status</div>
      <div class="th">Gmail</div>
      <div class="th">Aksi</div>
    </div>
    <div id="tableBody"></div>
  </div>

  <div class="pagination" id="pagination"></div>
</div>

<div class="modal-overlay" id="userModal">
  <div class="modal">
    <h2 id="modalTitle">Tambah User</h2>
    <form id="userForm">
      <div class="form-grid">
        <div class="form-group">
          <label for="namaInput">Nama user</label>
          <input type="text" id="namaInput" required>
        </div>
        <div class="form-group">
          <label for="lokasiInput">Lokasi</label>
          <input type="text" id="lokasiInput" required>
        </div>
        <div class="form-group">
          <label for="idInput">ID user</label>
          <input type="number" id="idInput" required>
        </div>
        <div class="form-group">
          <label for="statusInput">Status</label>
          <select id="statusInput" required>
            <option value="Aktif">Aktif</option>
            <option value="Nonaktif">Nonaktif</option>
          </select>
        </div>
        <div class="form-group full">
          <label for="gmailInput">Gmail</label>
          <input type="email" id="gmailInput" required>
        </div>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
        <button type="submit" class="btn-save">Simpan</button>
      </div>
    </form>
  </div>
</div>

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
let users = [
  {id:1,nama:'Farhan',lokasi:'Wanaherang',status:'Aktif',gmail:'asam.@gmail.com'},
  {id:2,nama:'Falk',lokasi:'Cicadas',status:'Aktif',gmail:'asak.@gmail.com'},
  {id:3,nama:'Cylenkop',lokasi:'Bojong Nangka',status:'Aktif',gmail:'asoy.@gmail.com'},
  {id:4,nama:'Jelo',lokasi:'Cileungsi',status:'Aktif',gmail:'jelo@gmail.com'},
  {id:5,nama:'Raka',lokasi:'Gunung Putri',status:'Aktif',gmail:'raka@gmail.com'},
  {id:6,nama:'Nadia',lokasi:'Cibubur',status:'Nonaktif',gmail:'nadia@gmail.com'},
  {id:7,nama:'Salsa',lokasi:'Citeureup',status:'Aktif',gmail:'salsa@gmail.com'},
  {id:8,nama:'Dimas',lokasi:'Depok',status:'Aktif',gmail:'dimas@gmail.com'},
  {id:9,nama:'Alya',lokasi:'Bogor',status:'Aktif',gmail:'alya@gmail.com'},
  {id:10,nama:'Bagas',lokasi:'Cimanggis',status:'Nonaktif',gmail:'bagas@gmail.com'},
  {id:11,nama:'Tari',lokasi:'Sentul',status:'Aktif',gmail:'tari@gmail.com'},
  {id:12,nama:'Reno',lokasi:'Cibinong',status:'Aktif',gmail:'reno@gmail.com'},
  {id:13,nama:'Mila',lokasi:'Leuwiliang',status:'Aktif',gmail:'mila@gmail.com'},
  {id:14,nama:'Yuda',lokasi:'Parung',status:'Nonaktif',gmail:'yuda@gmail.com'},
  {id:15,nama:'Putri',lokasi:'Dramaga',status:'Aktif',gmail:'putri@gmail.com'}
];

let editId = null;
let currentPage = 1;
let selectedProfilePhoto = null;
const rowsPerPage = 7;

function escapeHtml(text){
  return String(text).replace(/[&<>"']/g, m => ({
    '&':'&amp;',
    '<':'&lt;',
    '>':'&gt;',
    '"':'&quot;',
    "'":'&#039;'
  }[m]));
}

function getInitials(name){
  return name.trim().split(/\s+/).map(part => part[0]).join('').slice(0,2).toUpperCase();
}

function renderRows(){
  const q = document.getElementById('searchInput').value.toLowerCase();
  const tableBody = document.getElementById('tableBody');
  const filtered = users.filter(user =>
    [user.nama,user.lokasi,user.id,user.status,user.gmail].join(' ').toLowerCase().includes(q)
  );

  const totalPages = Math.max(1, Math.ceil(filtered.length / rowsPerPage));
  if(currentPage > totalPages) currentPage = totalPages;

  const start = (currentPage - 1) * rowsPerPage;
  const pagedUsers = filtered.slice(start, start + rowsPerPage);

  if(!filtered.length){
    tableBody.innerHTML = '<div class="empty-row">Data user tidak ditemukan.</div>';
    renderPagination(1);
    return;
  }

  tableBody.innerHTML = pagedUsers.map(user => {
    const badgeClass = user.status === 'Aktif' ? 'badge-aktif' : 'badge-nonaktif';
    return `
      <div class="table-row" data-name="${escapeHtml(user.nama.toLowerCase())}">
        <div class="td">
          <div class="user-cell">
            <div class="initials">${getInitials(user.nama)}</div>
            <span>${escapeHtml(user.nama)}</span>
          </div>
        </div>
        <div class="td">${escapeHtml(user.lokasi)}</div>
        <div class="td">${escapeHtml(user.id)}</div>
        <div class="td"><span class="${badgeClass}">${escapeHtml(user.status)}</span></div>
        <div class="td">${escapeHtml(user.gmail)}</div>
        <div class="td">
          <div class="actions">
            <button class="btn-edit" title="Edit" onclick="openEditModal(${user.id})"><i class="ti ti-edit"></i></button>
            <button class="btn-del" title="Hapus" onclick="deleteUser(${user.id})"><i class="ti ti-trash"></i></button>
          </div>
        </div>
      </div>
    `;
  }).join('');

  renderPagination(totalPages);
}

function renderPagination(totalPages){
  const pagination = document.getElementById('pagination');
  let html = `<button type="button" class="page-btn" onclick="changePage(${currentPage - 1})" ${currentPage === 1 ? 'disabled' : ''}><i class="ti ti-chevron-left" style="font-size:13px"></i></button>`;

  for(let i = 1; i <= totalPages; i++){
    html += `<button type="button" class="page-btn ${i === currentPage ? 'active' : ''}" onclick="changePage(${i})">${i}</button>`;
  }

  html += `<button type="button" class="page-btn" onclick="changePage(${currentPage + 1})" ${currentPage === totalPages ? 'disabled' : ''}><i class="ti ti-chevron-right" style="font-size:13px"></i></button>`;
  pagination.innerHTML = html;
}

function changePage(page){
  const q = document.getElementById('searchInput').value.toLowerCase();
  const totalPages = Math.max(1, Math.ceil(users.filter(user =>
    [user.nama,user.lokasi,user.id,user.status,user.gmail].join(' ').toLowerCase().includes(q)
  ).length / rowsPerPage));

  if(page < 1 || page > totalPages) return;
  currentPage = page;
  renderRows();
}

function filterRows(){
  currentPage = 1;
  renderRows();
}

function openAddModal(){
  editId = null;
  document.getElementById('modalTitle').textContent = 'Tambah User';
  document.getElementById('userForm').reset();
  document.getElementById('idInput').disabled = false;
  document.getElementById('userModal').classList.add('show');
  setTimeout(() => document.getElementById('namaInput').focus(), 50);
}

function openEditModal(id){
  const user = users.find(item => item.id === id);
  if(!user) return;

  editId = id;
  document.getElementById('modalTitle').textContent = 'Edit User';
  document.getElementById('namaInput').value = user.nama;
  document.getElementById('lokasiInput').value = user.lokasi;
  document.getElementById('idInput').value = user.id;
  document.getElementById('idInput').disabled = true;
  document.getElementById('statusInput').value = user.status;
  document.getElementById('gmailInput').value = user.gmail;
  document.getElementById('userModal').classList.add('show');
  setTimeout(() => document.getElementById('namaInput').focus(), 50);
}

function closeModal(){
  document.getElementById('userModal').classList.remove('show');
}

function deleteUser(id){
  const user = users.find(item => item.id === id);
  if(!user) return;
  if(!confirm(`Hapus user ${user.nama}?`)) return;

  users = users.filter(item => item.id !== id);
  renderRows();
}

document.getElementById('userForm').addEventListener('submit', function(e){
  e.preventDefault();

  const formData = {
    id:Number(document.getElementById('idInput').value),
    nama:document.getElementById('namaInput').value.trim(),
    lokasi:document.getElementById('lokasiInput').value.trim(),
    status:document.getElementById('statusInput').value,
    gmail:document.getElementById('gmailInput').value.trim()
  };

  if(!formData.nama || !formData.lokasi || !formData.id || !formData.gmail){
    alert('Semua kolom wajib diisi.');
    return;
  }

  if(editId === null && users.some(user => user.id === formData.id)){
    alert('ID user sudah digunakan.');
    return;
  }

  if(editId === null){
    users.push(formData);
    currentPage = Math.ceil(users.length / rowsPerPage);
  }else{
    users = users.map(user => user.id === editId ? {...formData,id:editId} : user);
  }

  closeModal();
  renderRows();
});

document.getElementById('userModal').addEventListener('click', function(e){
  if(e.target === this) closeModal();
});

/* NAVBAR JS */
const avWrap = document.getElementById('avWrap');
const avBtn = document.getElementById('avBtn');
const notifWrap = document.getElementById('notifWrap');
const notifBtn = document.getElementById('notifBtn');
const notifPanel = document.getElementById('notifPanel');
const notifDot = document.getElementById('notifDot');
const notifClear = document.getElementById('notifClear');
const editProfileModal = document.getElementById('editProfileModal');
const editPhotoInput = document.getElementById('editPhotoInput');
const profilePreview = document.getElementById('profilePreview');
const navAvatar = document.getElementById('navAvatar');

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
  if(!notifWrap.contains(e.target)) notifPanel.classList.remove('open');
  if(!avWrap.contains(e.target)) avWrap.classList.remove('open');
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
  if(e.target === editProfileModal) editProfileModal.classList.remove('show');
});

editPhotoInput.addEventListener('change', () => {
  const file = editPhotoInput.files[0];
  if(!file) return;

  const reader = new FileReader();
  reader.onload = e => {
    selectedProfilePhoto = e.target.result;
    paintAvatar(profilePreview, selectedProfilePhoto);
  };
  reader.readAsDataURL(file);
});

document.getElementById('btnEditProfileSave').addEventListener('click', () => {
  const name = document.getElementById('editNameInput').value.trim();
  const email = document.getElementById('editEmailInput').value.trim();
  const password = document.getElementById('editPasswordInput').value.trim();

  if(!name){
    alert('Nama tidak boleh kosong');
    return;
  }

  if(!email.endsWith('@gmail.com')){
    alert('Email harus gmail');
    return;
  }

  document.querySelector('.av-name').textContent = name;

  if(selectedProfilePhoto){
    paintAvatar(navAvatar, selectedProfilePhoto);
    paintAvatar(profilePreview, selectedProfilePhoto);
  }

  console.log({
    nama:name,
    gmail:email,
    password:password || 'Tidak diubah',
    foto:selectedProfilePhoto
  });

  document.getElementById('editPasswordInput').value = '';
  editProfileModal.classList.remove('show');
});

document.getElementById('btnLogout').addEventListener('click', () => {
  avWrap.classList.remove('open');
  document.getElementById('logoutOverlay').classList.add('open');
});

document.getElementById('btnLogoutCancel').addEventListener('click', () => {
  document.getElementById('logoutOverlay').classList.remove('open');
});

document.getElementById('logoutOverlay').addEventListener('click', e => {
  if(e.target === document.getElementById('logoutOverlay')){
    document.getElementById('logoutOverlay').classList.remove('open');
  }
});

document.getElementById('btnLogoutConfirm').addEventListener('click', () => {
  location.href = 'logincuy';
});

document.addEventListener('keydown', function(e){
  if(e.key === 'Escape'){
    closeModal();
    notifPanel.classList.remove('open');
    avWrap.classList.remove('open');
    editProfileModal.classList.remove('show');
    document.getElementById('logoutOverlay').classList.remove('open');
  }
});

function paintAvatar(el, photo){
  el.style.backgroundImage = `url('${photo}')`;
  el.style.backgroundSize = 'cover';
  el.style.backgroundPosition = 'center';
  el.textContent = '';
}

renderRows();
</script>

</body>
</html>
```