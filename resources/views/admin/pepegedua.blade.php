<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>PICEK - PEPEGE</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600&display=swap');

  :root {
    --green-dark:#1e4532;
    --green-mid:#2B5740;
    --green-light:#3D7E5C;
    --green-pale:#e8f2ec;
    --accent:#87C957;
    --red:#e03c2a;
    --orange:#FF5C17;
    --line:#dde8e2;
    --muted:#6E7971;
  }

  * { margin:0; padding:0; box-sizing:border-box; }
  body { background:#f0f4f1; font-family:'Plus Jakarta Sans',sans-serif; min-height:100vh; }
  button { font:inherit; cursor:pointer; border:none; }

  .navbar {
    width:100%; height:62px; background:var(--green-mid);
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
  .nav-link.active { background:#fff; color:var(--green-mid); font-weight:600; box-shadow:0 1px 4px rgba(0,0,0,.12); }

  .nav-right { display:flex; align-items:center; gap:8px; flex-shrink:0; }

  .av-wrap { position:relative; }
  .av-btn {
    display:flex; align-items:center; gap:8px;
    background:rgba(255,255,255,.1); border:1.5px solid rgba(255,255,255,.18);
    border-radius:100px; padding:4px 10px 4px 4px; transition:background .15s;
  }
  .av-btn:hover { background:rgba(255,255,255,.2); }
  .av-img {
    width:32px; height:32px; border-radius:50%;
    background:#c8d9cc; color:var(--green-mid);
    display:flex; align-items:center; justify-content:center;
    font-size:12px; font-weight:700; overflow:hidden;
  }
  .av-img img { width:100%; height:100%; object-fit:cover; border-radius:50%; }
  .av-name { font-size:13px; font-weight:600; color:#fff; }
  .av-chevron { width:14px; height:14px; color:rgba(255,255,255,.7); transition:transform .18s; flex-shrink:0; }
  .av-wrap.open .av-chevron { transform:rotate(180deg); }

  .profile-menu {
    position:absolute; top:calc(100% + 10px); right:0;
    width:190px; background:#fff; border:1px solid var(--line); border-radius:12px;
    box-shadow:0 14px 34px rgba(30,69,50,.18);
    padding:6px; display:none; z-index:200;
  }
  .av-wrap.open .profile-menu { display:block; }
  .profile-menu::before {
    content:""; position:absolute; top:-7px; right:22px;
    width:12px; height:12px; background:#fff;
    border-left:1px solid var(--line); border-top:1px solid var(--line);
    transform:rotate(45deg);
  }
  .pm-item {
    display:flex; align-items:center; gap:9px;
    padding:10px 12px; border-radius:8px;
    background:transparent; width:100%; text-align:left;
    font-size:13px; font-weight:600; color:#263c30;
    transition:background .12s; text-decoration:none;
  }
  .pm-item:hover { background:var(--green-pale); color:var(--green-mid); }
  .pm-item svg { width:16px; height:16px; flex-shrink:0; }
  .pm-item.danger { color:#B13326; }
  .pm-item.danger:hover { background:#FFF0EE; color:var(--red); }
  .pm-div { height:1px; background:#EDF3EF; margin:4px 0; }

  .page { padding:24px 40px 40px; }
  .page-heading { margin-bottom:20px; }
  .page-heading h1 { font-family:'Playfair Display',serif; font-size:28px; color:#1a2e22; }
  .page-heading p { font-size:13px; color:#6b8878; margin-top:2px; font-weight:500; }

  .top-bar { display:flex; gap:14px; align-items:flex-start; margin-bottom:20px; flex-wrap:wrap; }
  .stat-mini {
    border-radius:10px; padding:12px 20px 12px 16px;
    color:#fff; min-width:160px; display:flex; flex-direction:column; gap:4px;
    box-shadow:0 2px 8px rgba(43,87,64,.18); transition:transform .16s;
  }
  .stat-mini.clickable { cursor:pointer; }
  .stat-mini.clickable:hover { transform:translateY(-2px); }
  .stat-total, .stat-blokir { background:#2B5740; }
  .stat-telat { background:#3D7E5C; }
  .stat-mini-label { font-size:11.5px; font-weight:600; color:rgba(255,255,255,.7); text-transform:uppercase; letter-spacing:.06em; }
  .stat-mini-value { font-size:26px; font-weight:700; line-height:1; }

  .table-wrap {
    background:var(--green-mid); border-radius:12px; overflow:hidden;
    box-shadow:0 2px 14px rgba(43,87,64,.18);
  }
  table { width:100%; border-collapse:collapse; }
  thead tr { background:var(--green-dark); }
  th {
    padding:13px 16px; text-align:left; font-size:11.5px; font-weight:600;
    color:rgba(255,255,255,.55); text-transform:uppercase; letter-spacing:.07em; white-space:nowrap;
  }
  tbody tr { border-bottom:1px solid rgba(255,255,255,.08); transition:background .14s; }
  tbody tr:last-child { border-bottom:none; }
  tbody tr:hover { background:rgba(255,255,255,.05); }
  td { padding:15px 16px; font-size:13.5px; color:#fff; vertical-align:middle; }

  .nama-cell { display:flex; align-items:center; gap:10px; }
  .nama-avatar {
    width:32px; height:32px; border-radius:50%;
    background:rgba(255,255,255,.15); border:1.5px solid rgba(255,255,255,.25);
    display:flex; align-items:center; justify-content:center;
    font-size:12px; font-weight:700; color:#fff; flex-shrink:0;
  }
  .buku-cell { display:flex; align-items:center; gap:12px; min-width:260px; }
  .book-cover {
    width:38px; height:54px; border-radius:5px;
    display:flex; align-items:center; justify-content:center; padding:3px;
    background:#fff; box-shadow:0 6px 14px rgba(0,0,0,.18);
    border:1px solid rgba(255,255,255,.22); flex-shrink:0; overflow:hidden;
  }
  .book-cover img { width:100%; height:100%; object-fit:cover; border-radius:3px; display:block; }
  .book-title { font-size:13.5px; font-weight:600; color:#fff; }
  .penulis-text { font-size:12px; color:rgba(255,255,255,.6); margin-top:2px; }

  .status-badge {
    display:inline-flex; align-items:center; gap:5px;
    padding:4px 10px; border-radius:20px;
    font-size:12px; font-weight:600; white-space:nowrap;
    background:rgba(255,92,23,.18); color:#ff7a44;
    border:1px solid rgba(255,92,23,.3);
  }
  .status-badge.returned {
    background:rgba(135,201,87,.18); color:#87C957;
    border:1px solid rgba(135,201,87,.3);
  }
  .status-badge.overdue {
    background:rgba(224,60,42,.18); color:#e03c2a;
    border:1px solid rgba(224,60,42,.3);
  }
  .status-dot { width:6px; height:6px; border-radius:50%; background:#ff7a44; flex-shrink:0; }
  .status-dot.returned { background:#87C957; }
  .status-dot.overdue { background:#e03c2a; }
  .overdue-days {
    display:inline-block; background:rgba(255,92,23,.25);
    color:#ff7a44; border-radius:5px; padding:3px 8px;
    font-size:12px; font-weight:700; margin-top:5px;
  }
  .overdue-max { color:#e03c2a; }
  .status-col { display:flex; flex-direction:column; gap:2px; }

  .modal-overlay {
    position:fixed; inset:0; background:rgba(0,0,0,.45);
    display:none; align-items:center; justify-content:center; z-index:999; padding:20px;
  }
  .modal-overlay.show { display:flex; }
  .modal-box {
    width:360px; padding:26px 28px; border-radius:14px;
    background:#fff; box-shadow:0 12px 40px rgba(0,0,0,.2);
  }
  .modal-title {
    font-family:'Playfair Display',serif; font-size:18px;
    color:var(--green-mid); margin-bottom:16px;
  }
  .modal-input {
    width:100%; padding:10px 14px; border:1.5px solid #d0ddd5;
    border-radius:8px; font-size:14px; color:#2a3a31; outline:none; margin-bottom:10px;
  }
  .modal-input:focus { border-color:var(--green-light); }
  .modal-actions { display:flex; gap:10px; margin-top:18px; justify-content:flex-end; }
  .modal-btn { padding:9px 20px; border-radius:8px; font-size:13px; font-weight:600; }
  .modal-cancel { background:#eef2ef; color:#2a3a31; }
  .modal-confirm { background:var(--green-mid); color:#fff; }
  .modal-confirm:hover { background:var(--green-light); }

  .lo-overlay {
    position:fixed; inset:0; background:rgba(10,18,14,.52);
    display:none; align-items:center; justify-content:center;
    z-index:1000; padding:20px;
  }
  .lo-overlay.open { display:flex; }
  .lo-modal {
    width:min(380px,100%); background:#fff; border-radius:14px; padding:26px;
    box-shadow:0 20px 48px rgba(0,0,0,.22);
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

  @media (max-width:900px) {
    .navbar { padding:0 16px; }
    .nav-links { display:none; }
    .page { padding:18px 16px 32px; }
    .table-wrap { overflow-x:auto; }
    table { min-width:760px; }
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
    <a class="nav-link active" href="pepegesatu">PEPEGE</a>
    <a class="nav-link" href="user">User</a>
    <a class="nav-link" href="petugas">Petugas</a>
    <a class="nav-link" href="ulasanih">Ulasan</a>
  </div>

  <div class="nav-right">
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
  <div class="page-heading">
    <h1>PEPEGE</h1>
    <p>semua riwayat peminjaman</p>
  </div>

  <div class="top-bar">
    <div class="stat-mini stat-total clickable" onclick="location.href='pepegesatu'">
      <div class="stat-mini-label">Total Dipinjam</div>
      <div class="stat-mini-value">{{ $totalDipinjam }}</div>
    </div>
 <div class="stat-mini stat-telat clickable" onclick="location.href='pepegedua'">
  <div class="stat-mini-label">Riwayat</div>
  <div class="stat-mini-value">{{ $peminjaman->count() }}</div>
</div>
    <div class="stat-mini stat-blokir clickable" onclick="location.href='pepegetiga'">
      <div class="stat-mini-label">User Diblokir</div>
      <div class="stat-mini-value">{{ $totalBlokir }}</div>
    </div>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>User</th>
          <th>Buku</th>
          <th>Status Keterlambatan</th>
        </tr>
      </thead>
      <tbody>
        @forelse($peminjaman as $p)
          @php
            $user = $p->user;
            $buku = $p->buku;
            $tglKembali = \Carbon\Carbon::parse($p->tgl_kembali_jadwal);
            $sekarang = now();
            $sudahDikembalikan = $p->status === 'dikembalikan';
            $terlambat = !$sudahDikembalikan && $tglKembali->lt($sekarang);
            $hariLewat = $terlambat ? $tglKembali->diffInDays($sekarang) : 0;
            $maxHari = 3;
          @endphp
          <tr>
            <td>
              <div class="nama-cell">
                <div class="nama-avatar">{{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}</div>
                {{ $user->name ?? 'Unknown' }}
              </div>
            </td>
            <td>
              <div class="buku-cell">
                <div class="book-cover">
                  @if($buku->cover ?? false)
                    <img src="{{ asset('storage/' . $buku->cover) }}" alt="Cover {{ $buku->judul }}">
                  @else
                    <span style="color:rgba(255,255,255,.4); font-size:10px;">No Cover</span>
                  @endif
                </div>
                <div>
                  <div class="book-title">{{ $buku->judul ?? 'Unknown' }}</div>
                  <div class="penulis-text">{{ $buku->penulis ?? '-' }}</div>
                </div>
              </div>
            </td>
            <td>
              <div class="status-col">
                <span class="status-badge {{ $sudahDikembalikan ? 'returned' : ($terlambat ? 'overdue' : '') }}">
                  <span class="status-dot {{ $sudahDikembalikan ? 'returned' : ($terlambat ? 'overdue' : '') }}"></span>
                  @if($sudahDikembalikan)
                    Sudah dikembalikan
                  @elseif($terlambat)
                    Telat mengembalikan
                  @else
                    Belum dikembalikan
                  @endif
                </span>
                @if($terlambat)
                  <span class="overdue-days {{ $hariLewat >= $maxHari ? 'overdue-max' : '' }}">
                    +{{ $hariLewat }} hari / maks. {{ $maxHari }} hari
                  </span>
                @endif
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="3" style="text-align:center; padding:32px; color:rgba(255,255,255,.4); font-style:italic;">
              Tidak ada data peminjaman.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- Modal Edit Profil --}}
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
    <input class="modal-input" id="editNameInput" placeholder="Nama..." value="{{ auth()->user()->name }}">
    <input class="modal-input" id="editEmailInput" type="email" placeholder="Gmail..." value="{{ auth()->user()->email }}">
    <input class="modal-input" id="editPasswordInput" type="password" placeholder="Password baru...">
    <div class="modal-actions">
      <button class="modal-btn modal-cancel" id="btnEditProfileCancel">Batal</button>
      <button class="modal-btn modal-confirm" id="btnEditProfileSave">Simpan</button>
    </div>
  </div>
</div>

{{-- Logout Modal --}}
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
const avWrap = document.getElementById('avWrap');
const avBtn  = document.getElementById('avBtn');
avBtn.addEventListener('click', e => { e.stopPropagation(); avWrap.classList.toggle('open'); });
document.addEventListener('click', e => { if (!avWrap.contains(e.target)) avWrap.classList.remove('open'); });

const editProfileModal     = document.getElementById('editProfileModal');
const btnEditProfile       = document.getElementById('btnEditProfile');
const btnEditProfileCancel = document.getElementById('btnEditProfileCancel');
const btnEditProfileSave   = document.getElementById('btnEditProfileSave');
const editNameInput        = document.getElementById('editNameInput');
const editEmailInput       = document.getElementById('editEmailInput');
const editPasswordInput    = document.getElementById('editPasswordInput');
const editPhotoInput       = document.getElementById('editPhotoInput');
const profilePreview       = document.getElementById('profilePreview');

btnEditProfile.addEventListener('click', () => { avWrap.classList.remove('open'); editProfileModal.classList.add('show'); editNameInput.focus(); });
btnEditProfileCancel.addEventListener('click', () => editProfileModal.classList.remove('show'));
editProfileModal.addEventListener('click', e => { if (e.target === editProfileModal) editProfileModal.classList.remove('show'); });

editPhotoInput.addEventListener('change', () => {
  const file = editPhotoInput.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = e => { profilePreview.innerHTML = `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">`; };
  reader.readAsDataURL(file);
});

btnEditProfileSave.addEventListener('click', async () => {
  const name     = editNameInput.value.trim();
  const email    = editEmailInput.value.trim();
  const password = editPasswordInput.value.trim();
  if (!name) { alert('Nama tidak boleh kosong.'); return; }
  if (!email.includes('@')) { alert('Email tidak valid.'); return; }
  const formData = new FormData();
  formData.append('_method', 'PUT');
  formData.append('name', name);
  formData.append('email', email);
  if (password) formData.append('password', password);
  if (editPhotoInput.files[0]) formData.append('photo', editPhotoInput.files[0]);
  try {
    const res  = await fetch('{{ route("profile.update") }}', { method:'POST', headers:{'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')}, body:formData });
    const data = await res.json();
    if (data.success) {
      document.getElementById('navName').textContent = name;
      const navAvatar = document.getElementById('navAvatar');
      if (data.photo_url) { navAvatar.innerHTML = `<img src="${data.photo_url}" alt="Avatar">`; } else { navAvatar.textContent = name.charAt(0).toUpperCase(); }
      editProfileModal.classList.remove('show');
      editPasswordInput.value = '';
    } else { alert(data.message || 'Gagal menyimpan profil'); }
  } catch (err) { alert('Terjadi kesalahan jaringan'); }
});

const logoutOverlay = document.getElementById('logoutOverlay');
document.getElementById('btnLogout').addEventListener('click', () => { avWrap.classList.remove('open'); logoutOverlay.classList.add('open'); });
document.getElementById('btnLogoutCancel').addEventListener('click', () => logoutOverlay.classList.remove('open'));
logoutOverlay.addEventListener('click', e => { if (e.target === logoutOverlay) logoutOverlay.classList.remove('open'); });
document.getElementById('btnLogoutConfirm').addEventListener('click', () => {
  const form = document.createElement('form');
  form.method = 'POST';
  form.action = '{{ route("logout") }}';
  form.style.display = 'none';
  const csrf = document.createElement('input');
  csrf.type = 'hidden'; csrf.name = '_token'; csrf.value = '{{ csrf_token() }}';
  form.appendChild(csrf);
  document.body.appendChild(form);
  form.submit();
});

document.addEventListener('keydown', e => {
  if (e.key === 'Escape') { avWrap.classList.remove('open'); editProfileModal.classList.remove('show'); logoutOverlay.classList.remove('open'); }
});
</script>
</body>
</html>