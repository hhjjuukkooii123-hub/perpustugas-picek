<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>PICEK – PEPEGE Tiga</title>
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

  /* ── NAVBAR (sama seperti sebelumnya, dipertahankan) ── */
  .navbar {
    width: 100%; height: 62px; background: var(--green-mid);
    display: flex; align-items: center; padding: 0 28px; gap: 0;
    box-shadow: 0 2px 12px rgba(0,0,0,.18);
    position: sticky; top: 0; z-index: 100;
  }
  .logo-pill { display: flex; align-items: center; gap: 10px; margin-right: 28px; flex-shrink: 0; }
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

  /* ── AVATAR ── */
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
    font-size: 12px; font-weight: 700; overflow: hidden;
  }
  .av-img img { width: 100%; height: 100%; object-fit: cover; border-radius: 50%; }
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
  }
  .lo-icon { width: 44px; height: 44px; border-radius: 50%; background: #FFF0EE; color: var(--red); display: flex; align-items: center; justify-content: center; margin-bottom: 16px; }
  .lo-icon svg { width: 22px; height: 22px; }
  .lo-modal h3 { font-size: 17px; font-weight: 700; color: #17231C; margin-bottom: 7px; }
  .lo-modal p  { font-size: 13.5px; color: #59645E; line-height: 1.55; }
  .lo-actions { display: flex; justify-content: flex-end; gap: 9px; margin-top: 22px; }
  .lo-btn { border-radius: 8px; min-height: 38px; padding: 0 16px; font-size: 13px; font-weight: 700; }
  .lo-cancel  { background: #EEF1EF; color: #344039; }
  .lo-confirm { background: var(--red); color: #fff; }

  /* ── PAGE ── */
  .page { padding: 24px 40px 40px; }
  .page-heading { margin-bottom: 20px; }
  .page-heading h1 { font-family: 'Playfair Display', serif; font-size: 28px; color: #1a2e22; }
  .page-heading p { font-size: 13px; color: #6b8878; margin-top: 2px; font-weight: 500; }

  /* ── TOP BAR ── */
  .top-bar { display: flex; gap: 14px; align-items: flex-start; margin-bottom: 20px; flex-wrap: wrap; }
  .stat-mini { border-radius: 10px; padding: 12px 20px 12px 16px; color: white; min-width: 160px; display: flex; flex-direction: column; gap: 4px; box-shadow: 0 2px 8px rgba(43,87,64,0.18); transition: transform 0.16s; }
  .stat-mini.clickable { cursor: pointer; }
  .stat-mini.clickable:hover { transform: translateY(-2px); }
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
  td { padding: 15px 16px; font-size: 13.5px; color: white; vertical-align: middle; }
  td:last-child { text-align: center; }
  .date-text { font-size: 13px; color: rgba(255,255,255,0.85); font-variant-numeric: tabular-nums; }

  .nama-cell { display: flex; align-items: center; gap: 10px; }
  .nama-avatar { width: 32px; height: 32px; border-radius: 50%; background: rgba(255,255,255,0.15); border: 1.5px solid rgba(255,255,255,0.25); display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; color: white; flex-shrink: 0; }

  .buku-cell { display: flex; align-items: center; gap: 12px; }
  .book-cover { width: 38px; height: 54px; border-radius: 5px; background: white; box-shadow: 0 4px 10px rgba(0,0,0,0.18); border: 1px solid rgba(255,255,255,0.2); flex-shrink: 0; overflow: hidden; display: flex; align-items: center; justify-content: center; }
  .book-cover img { width: 100%; height: 100%; object-fit: cover; border-radius: 3px; display: block; }
  .book-title { font-size: 13.5px; font-weight: 600; color: white; }
  .penulis-text { font-size: 12px; color: rgba(255,255,255,0.6); margin-top: 2px; }

  .status-badge { display: inline-flex; align-items: center; gap: 5px; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; white-space: nowrap; background: rgba(224,60,42,0.18); color: #ff6b5b; border: 1px solid rgba(224,60,42,0.3); }
  .status-dot { width: 6px; height: 6px; border-radius: 50%; background: #ff6b5b; flex-shrink: 0; }

  .action-btns { display: flex; gap: 6px; justify-content: center; }
  .btn-aksi { display: inline-flex; align-items: center; padding: 6px 16px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; border: none; font-family: 'Plus Jakarta Sans', sans-serif; transition: opacity 0.16s, transform 0.14s; }
  .btn-aksi:hover { opacity: 0.82; transform: scale(1.04); }
  .btn-aksi.unblock { background: var(--lime); color: #1a2e22; }

  .empty-row td { text-align: center; padding: 36px; color: rgba(255,255,255,0.4); font-style: italic; font-size: 14px; }

  /* ── CONFIRM POPUP ── */
  .confirm-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 1000; opacity: 0; pointer-events: none; transition: opacity 0.2s; }
  .confirm-overlay.open { opacity: 1; pointer-events: all; }
  .confirm-box { background: white; border-radius: 16px; padding: 32px 36px; width: 380px; max-width: 92vw; box-shadow: 0 20px 60px rgba(0,0,0,0.22); text-align: center; transform: scale(0.93); transition: transform 0.22s ease; }
  .confirm-overlay.open .confirm-box { transform: scale(1); }
  .confirm-icon { font-size: 40px; margin-bottom: 14px; }
  .confirm-title { font-family: 'Playfair Display', serif; font-size: 20px; color: #1a2e22; margin-bottom: 8px; }
  .confirm-msg { font-size: 13.5px; color: #5a7a6a; margin-bottom: 26px; line-height: 1.6; }
  .confirm-nama { font-weight: 700; color: var(--green-mid); }
  .confirm-btns { display: flex; gap: 10px; justify-content: center; }
  .btn-confirm-cancel { padding: 10px 26px; border-radius: 8px; background: #f0f4f1; border: 1.5px solid #d1ddd6; color: #4a6358; font-size: 14px; font-weight: 600; cursor: pointer; }
  .btn-confirm-cancel:hover { background: #e2ece6; }
  .btn-confirm-ok { padding: 10px 26px; border-radius: 8px; background: var(--green-mid); border: none; color: white; font-size: 14px; font-weight: 600; cursor: pointer; }
  .btn-confirm-ok:hover { background: var(--green-dark); }

  /* ── TOAST ── */
  .toast { position: fixed; bottom: 28px; right: 28px; z-index: 2000; background: var(--green-dark); color: white; padding: 12px 22px; border-radius: 10px; font-size: 14px; font-weight: 600; box-shadow: 0 8px 24px rgba(0,0,0,0.2); transform: translateY(60px); opacity: 0; transition: all 0.3s ease; display: flex; align-items: center; gap: 8px; }
  .toast.show { transform: translateY(0); opacity: 1; }
</style>
</head>
<body>

<nav class="navbar">
  <div class="logo-pill">
    <span class="logo-wordmark">PICEK</span>
  </div>
  <div class="nav-links">
    <a class="nav-link" href="{{ url('dashboard') }}">Dashboard</a>
    <a class="nav-link" href="{{ url('managebuku') }}">Manage Buku</a>
    <a class="nav-link" href="{{ url('pepegesatu') }}">PEPEGE</a>
    <a class="nav-link" href="{{ url('user') }}">User</a>
    <a class="nav-link" href="{{ url('petugas') }}">Petugas</a>
    <a class="nav-link" href="{{ url('ulasanih') }}">Ulasan</a>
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
        <svg class="av-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg>
      </button>
      <div class="profile-menu">
        <button class="pm-item" type="button" onclick="location.href='{{ url('profilemin') }}'">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M20 21a8 8 0 0 0-16 0"/><circle cx="12" cy="7" r="4"/></svg>
          Profile Saya
        </button>
        <button class="pm-item" id="btnEditProfile" type="button">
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

<div class="page">
  <div class="page-heading">
    <h1>PEPEGE</h1>
    <p>daftar user yang diblokir</p>
  </div>

  <div class="top-bar">
    <div class="stat-mini clickable" style="background: var(--green-mid);" onclick="location.href='{{ url('pepegesatu') }}'">
      <div class="stat-mini-label">Total Dipinjam</div>
      <div class="stat-mini-value">{{ $totalDipinjam ?? 0 }}</div>
    </div>
    <div class="stat-mini clickable" style="background: var(--green-light);" onclick="location.href='{{ url('pepegedua') }}'">
      <div class="stat-mini-label">Riwayat</div>
      <div class="stat-mini-value">{{ $totalRiwayat ?? 0 }}</div>
    </div>
    <div class="stat-mini clickable" style="background: var(--green-dark);" onclick="location.href='{{ url('pepegetiga') }}'">
      <div class="stat-mini-label">User Diblokir</div>
      <div class="stat-mini-value">{{ $totalBlokir ?? 0 }}</div>
    </div>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th style="width:16%">Nama Akun</th>
          <th style="width:26%">Buku Terkait</th>
          <th>Tgl Diblokir</th>
          <th>Alasan</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($blockedUsers ?? [] as $user)
          <tr>
            <td>
              <div class="nama-cell">
                <div class="nama-avatar">{{ strtoupper(substr($user['nama'], 0, 1)) }}</div>
                {{ $user['nama'] }}
              </div>
            </td>
            <td>
              <div class="buku-cell">
                <div class="book-cover">
                  @if($user['cover'])
                    <img src="{{ $user['cover'] }}" alt="cover" onerror="this.style.display='none'">
                  @endif
                </div>
                <div>
                  <div class="book-title">{{ $user['buku'] }}</div>
                  <div class="penulis-text">{{ $user['penulis'] }}</div>
                </div>
              </div>
            </td>
            <td><span class="date-text">{{ \Carbon\Carbon::parse($user['tgl_blokir'])->format('d/m/Y') }}</span></td>
            <td>{{ $user['alasan'] }}</td>
            <td><span class="status-badge"><span class="status-dot"></span>Diblokir</span></td>
            <td>
              <div class="action-btns">
                <button class="btn-aksi unblock" onclick="confirmUnblock({{ $user['user_id'] }}, '{{ addslashes($user['nama']) }}')">Unblock</button>
              </div>
            </td>
          </tr>
        @empty
          <tr class="empty-row">
            <td colspan="6">Tidak ada user yang diblokir.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<!-- CONFIRM UNBLOCK -->
<div class="confirm-overlay" id="confirmOverlay">
  <div class="confirm-box">
    <div class="confirm-icon">🔓</div>
    <div class="confirm-title">Yakin unblock?</div>
    <div class="confirm-msg">Kamu akan membuka blokir akun <span class="confirm-nama" id="confirmNama"></span>. User ini akan bisa meminjam buku kembali.</div>
    <div class="confirm-btns">
      <button class="btn-confirm-cancel" onclick="closeConfirm()">Batal</button>
      <button class="btn-confirm-ok" onclick="doUnblock()">Ya, Unblock</button>
    </div>
  </div>
</div>

<!-- LOGOUT MODAL -->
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
  let pendingUserId = null;
  let pendingUserName = '';

  function confirmUnblock(userId, userName) {
    pendingUserId = userId;
    pendingUserName = userName;
    document.getElementById('confirmNama').textContent = userName;
    document.getElementById('confirmOverlay').classList.add('open');
  }

  function closeConfirm() {
    document.getElementById('confirmOverlay').classList.remove('open');
    pendingUserId = null;
  }

  async function doUnblock() {
    if (!pendingUserId) return;
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    try {
      const response = await fetch(`/user/unblock/${pendingUserId}`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': token
        }
      });
      const result = await response.json();
      if (result.success) {
        showToast(`${pendingUserName} berhasil di-unblock ✅`);
        setTimeout(() => location.reload(), 1200);
      } else {
        showToast(result.message || 'Gagal unblock.');
      }
    } catch (err) {
      showToast('Terjadi kesalahan jaringan.');
    }
    closeConfirm();
  }

  // AVATAR & LOGOUT (dari script sebelumnya)
  const avWrap = document.getElementById('avWrap');
  const avBtn = document.getElementById('avBtn');
  avBtn.addEventListener('click', e => {
    e.stopPropagation();
    avWrap.classList.toggle('open');
  });
  document.addEventListener('click', e => {
    if (!avWrap.contains(e.target)) avWrap.classList.remove('open');
  });

  const logoutOverlay = document.getElementById('logoutOverlay');
  document.getElementById('btnLogout').addEventListener('click', () => {
    avWrap.classList.remove('open');
    logoutOverlay.classList.add('open');
  });
  document.getElementById('btnLogoutCancel').addEventListener('click', () => logoutOverlay.classList.remove('open'));
  logoutOverlay.addEventListener('click', e => {
    if (e.target === logoutOverlay) logoutOverlay.classList.remove('open');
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

  function showToast(msg) {
    const t = document.getElementById('toast');
    document.getElementById('toastMsg').textContent = msg;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 2800);
  }

  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeConfirm();
  });
</script>
</body>
</html>