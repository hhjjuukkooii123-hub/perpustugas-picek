<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Notifikasi - PICEK</title>

  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: system-ui; }
    body { 
      background: #f4f6f4; 
      min-height: 100vh; 
      display: flex; 
      flex-direction: column; 
    }

    .navbar {
      background: #337047;
      min-height: 80px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 40px;
      color: white;
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    .navbar-logo {
      display: flex;
      align-items: center;
      gap: 12px;
      font-weight: bold;
      font-size: 20px;
      text-decoration: none;
      color: white;
    }

    .logo-img {
      height: 80px;
      width: auto;
      display: block;
    }

    .nav-links { display: flex; gap: 8px; }

    .nav-links a {
      cursor: pointer;
      padding: 8px 16px;
      border-radius: 6px;
      transition: 0.2s;
      font-size: 14px;
      color: white;
      text-decoration: none;
    }

    .nav-links a:hover { background: rgba(255,255,255,0.1); }
    .nav-links a.nav-active { background: white; color: #337047; font-weight: 600; }

    .nav-right { display: flex; align-items: center; gap: 14px; }

    .nav-avatar-wrap {
      position: relative;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .nav-avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: #D9D9D9;
      border: 2px solid rgba(255,255,255,0.5);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 11px;
      color: #888;
      overflow: hidden;
      position: relative;
    }

    .nav-chevron { color: white; display: flex; align-items: center; }

    .dropdown-menu {
      display: none;
      position: absolute;
      top: 52px;
      right: 0;
      background: white;
      border-radius: 8px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.15);
      min-width: 180px;
      overflow: hidden;
      z-index: 999;
    }

    .nav-avatar-wrap.open .dropdown-menu { display: block; }

    .dropdown-menu a,
    .dropdown-menu button {
      display: flex;
      align-items: center;
      gap: 10px;
      width: 100%;
      padding: 12px 18px;
      font-size: 14px;
      color: #333;
      text-decoration: none;
      transition: 0.15s;
      border: none;
      background: white;
      cursor: pointer;
      text-align: left;
    }

    .dropdown-menu a:hover,
    .dropdown-menu button:hover {
      background: #f0f8f3;
      color: #337047;
    }

    .dropdown-menu .danger { color: #e53935; }
    .dropdown-menu .danger:hover { background: #fff5f5; color: #e53935; }

    .page-wrapper {
      max-width: 820px;
      width: 100%;
      margin: 40px auto 0;
      padding: 0 24px 0;
      flex: 1;
    }

    .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px; }
    .page-title { font-size: 22px; font-weight: 700; color: #111; }
    .page-subtitle { font-size: 13px; color: #888; margin-bottom: 28px; }

    .filter-tabs {
      display: flex;
      gap: 6px;
      margin-bottom: 24px;
      border-bottom: 2px solid #e8e8e8;
    }
    .filter-tab {
      padding: 9px 18px;
      font-size: 13px;
      font-weight: 600;
      color: #888;
      cursor: pointer;
      border: none;
      background: none;
      border-bottom: 2px solid transparent;
      transition: all 0.18s;
    }
    .filter-tab.active { color: #337047; border-bottom-color: #337047; }

    .notif-group { margin-bottom: 32px; }
    .notif-group-label {
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      color: #aaa;
      margin-bottom: 12px;
      padding-left: 4px;
    }
    .notif-card {
      background: white;
      border-radius: 12px;
      display: flex;
      align-items: flex-start;
      gap: 16px;
      padding: 18px 20px;
      margin-bottom: 10px;
      box-shadow: 0 1px 4px rgba(0,0,0,0.06);
      transition: opacity 0.25s ease, transform 0.25s ease;
      position: relative;
    }
    .notif-card.removing {
      opacity: 0;
      transform: translateX(20px);
      pointer-events: none;
    }

    .notif-content { flex: 1; }
    .notif-meta { display: flex; align-items: center; gap: 8px; margin-bottom: 5px; }
    .notif-badge {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      font-size: 10px;
      font-weight: 700;
      text-transform: uppercase;
      padding: 2px 9px;
      border-radius: 20px;
      background: #eef2ee;
      color: #337047;
    }
    .notif-time-inline { font-size: 11px; color: #bbb; margin-left: auto; }
    .notif-title { font-size: 14px; font-weight: 700; margin-bottom: 4px; }
    .notif-desc { font-size: 13px; color: #666; line-height: 1.5; }

    /* Tombol hapus */
    .notif-delete-btn {
      flex-shrink: 0;
      width: 32px;
      height: 32px;
      border-radius: 8px;
      border: none;
      background: transparent;
      color: #ccc;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.18s;
      margin-top: 2px;
    }
    .notif-delete-btn:hover {
      background: #fff0f0;
      color: #e53935;
    }

    .empty-state {
      display: none;
      flex-direction: column;
      align-items: center;
      padding: 60px 20px;
      text-align: center;
    }
    .empty-state.show { display: flex; }

    .footer {
      background: #28543C;
      color: white;
      padding: 32px 40px 20px;
      margin-top: 0;
    }
    .footer-grid { display: flex; gap: 60px; margin-bottom: 24px; flex-wrap: wrap; }
    .footer-col h4 { font-size: 15px; margin-bottom: 14px; }
    .footer-col p { font-size: 13px; opacity: 0.8; margin-bottom: 6px; line-height: 1.5; }
    .footer-socials { display: flex; gap: 16px; margin-top: 8px; }
    .social-icon {
      width: 32px;
      height: 32px;
      background: rgba(255,255,255,0.15);
      border-radius: 6px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 12px;
      cursor: pointer;
      transition: 0.2s;
    }
    .social-icon:hover { background: rgba(255,255,255,0.3); }
    .footer-bottom {
      border-top: 1px solid rgba(255,255,255,0.15);
      padding-top: 16px;
      font-size: 12px;
      opacity: 0.7;
      text-align: center;
    }

    @media (max-width: 900px) {
      .navbar { min-height: 80px; padding: 14px 20px; flex-wrap: wrap; gap: 14px; }
      .nav-links { order: 3; width: 100%; overflow-x: auto; }
      .page-wrapper { padding: 0 20px; }
      .footer { padding: 24px 20px 16px; }
      .footer-grid { gap: 30px; }
    }
  </style>
</head>
<body>

<div class="navbar">
  <a href="{{ url('/') }}" class="navbar-logo">
    <img src="{{ asset('images/logo-picek.png') }}" alt="Logo PICEK" class="logo-img">
  </a>

  <div class="nav-links">
    <a href="{{ url('/beranda') }}">Beranda</a>
    <a href="{{ url('ulasansemua') }}">Ulasan</a>
    <a href="{{ url('buku') }}">Buku</a>
    <a href="#kontak">Kontak</a>
  </div>

  <div class="nav-right">
    <div class="nav-avatar-wrap" id="avatarWrap">
      <div class="nav-avatar" onclick="toggleProfileDropdown(event)">
        @if(auth()->check() && auth()->user()->photo)
          <img src="{{ asset('storage/' . auth()->user()->photo) }}" alt="" style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0;border-radius:50%;">
        @else
          <span>FOTO</span>
        @endif
      </div>
      <div class="nav-chevron" onclick="toggleProfileDropdown(event)">
        <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
          <path d="M2 4L6 8L10 4" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div>
      <div class="dropdown-menu" id="profileDropdown">
        <a href="{{ url('profile') }}">Profil Saya</a>
        <button type="button" onclick="openEditProfileModal(event)">Edit Profil</button>
        <a href="{{ url('profilenotif') }}">Notifikasi</a>
        <button type="button" class="danger" onclick="openLogoutModal(event)">Keluar</button>
      </div>
    </div>
  </div>
</div>

<main class="page-wrapper">
  <div class="page-header">
    <h1 class="page-title">Notifikasi</h1>
  </div>
  <p class="page-subtitle">Semua aktivitas dan pembaruan akun kamu.</p>

  <div class="filter-tabs">
    <button class="filter-tab active" data-filter="all">Semua</button>
    <button class="filter-tab" data-filter="peminjaman">Peminjaman</button>
    <button class="filter-tab" data-filter="pengembalian">Pengembalian</button>
  </div>

  <div id="notifications-container">
    @if($notifikasis->isEmpty())
      <div class="empty-state show">
        <p class="empty-title">Belum ada notifikasi</p>
        <p class="empty-desc">Aktivitas peminjaman dan akun kamu akan muncul di sini.</p>
      </div>
    @else
      @php $lastGroup = ''; @endphp
      @foreach($notifikasis as $notif)
        @if($notif->group_date != $lastGroup)
          @if($lastGroup != '') </div> @endif
          @php $lastGroup = $notif->group_date; @endphp
          <div class="notif-group">
            <p class="notif-group-label">{{ $notif->group_date }}</p>
        @endif

        <div class="notif-card" data-type="{{ $notif->type }}" data-id="{{ $notif->id }}">
          <div class="notif-content">
            <div class="notif-meta">
              <span class="notif-badge badge-{{ $notif->type ?? 'info' }}">
                {{ ucfirst(str_replace('_', ' ', $notif->type)) }}
              </span>
              <span class="notif-time-inline">{{ $notif->created_at->diffForHumans() }}</span>
            </div>
            <p class="notif-title">{{ $notif->title }}</p>
            <p class="notif-desc">{!! $notif->message !!}</p>
          </div>
          <button
            class="notif-delete-btn"
            onclick="deleteNotif(this, {{ $notif->id }})"
            title="Hapus notifikasi"
          >
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
              <path d="M2 4h12M5 4V2.5A.5.5 0 0 1 5.5 2h5a.5.5 0 0 1 .5.5V4M6.5 7v5M9.5 7v5M3 4l.9 9.1A1 1 0 0 0 4.9 14h6.2a1 1 0 0 0 1-.9L13 4" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </button>
        </div>

        @if($loop->last)
          </div>
        @endif
      @endforeach
    @endif
  </div>
</main>

<footer class="footer" id="kontak">
  <div class="footer-grid">
    <div class="footer-col">
      <h4>Kontak Kami</h4>
      <p>6238392738264817391</p>
      <p>ndajhuwahuewan@gmail.com</p>
      <p>Kantor pusat PICEK berlokasi di Gedung Literasi Nusantara, Lantai 5, Unit 502, Jl. Jenderal Sudirman Kav. 21-22, Kelurahan Karet, Kecamatan Setiabudi, Jakarta Selatan, DKI Jakarta, 12920</p>
      <div class="footer-socials">
        <div class="social-icon">IG</div>
        <div class="social-icon">YT</div>
        <div class="social-icon">TW</div>
        <div class="social-icon">FB</div>
      </div>
    </div>
  </div>
  <div class="footer-bottom">
    Hak Cipta Dilindungi Undang-undang ©2026
  </div>
</footer>

<script>
  function toggleProfileDropdown(event) {
    event.stopPropagation();
    document.getElementById('avatarWrap')?.classList.toggle('open');
  }

  function openEditProfileModal(event) {
    event.preventDefault();
    event.stopPropagation();
    window.location.href = "{{ url('profile') }}";
  }

  function openLogoutModal(event) {
    event.preventDefault();
    event.stopPropagation();
    if (confirm('Yakin ingin keluar?')) {
      window.location.href = "{{ url('logout') }}";
    }
  }

  // Menutup dropdown jika klik di luar
  document.addEventListener('click', function(e) {
    const avatarWrap = document.getElementById('avatarWrap');
    if (avatarWrap && !avatarWrap.contains(e.target)) avatarWrap.classList.remove('open');
  });

  // Filter tab
  document.querySelectorAll('.filter-tab').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.filter-tab').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const filter = btn.dataset.filter;
      const cards = document.querySelectorAll('.notif-card');
      cards.forEach(card => {
        if (filter === 'all') {
          card.style.display = 'flex';
        } else {
          card.style.display = (card.dataset.type === filter) ? 'flex' : 'none';
        }
      });
    });
  });

  // Hapus notifikasi
  function deleteNotif(btn, id) {
    const card = btn.closest('.notif-card');
    card.classList.add('removing');

    fetch(`/notifikasi/${id}`, {
      method: 'DELETE',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Accept': 'application/json',
      }
    })
    .then(res => {
      if (!res.ok) throw new Error('Gagal hapus');
      setTimeout(() => {
        card.remove();
        // Hapus group label kalau sudah kosong
        document.querySelectorAll('.notif-group').forEach(group => {
          if (group.querySelectorAll('.notif-card').length === 0) group.remove();
        });
        // Tampilkan empty state kalau semua notif habis
        const remaining = document.querySelectorAll('.notif-card').length;
        if (remaining === 0) {
          document.getElementById('notifications-container').innerHTML = `
            <div class="empty-state show">
              <p class="empty-title">Belum ada notifikasi</p>
              <p class="empty-desc">Aktivitas peminjaman dan akun kamu akan muncul di sini.</p>
            </div>`;
        }
      }, 260);
    })
    .catch(() => {
      card.classList.remove('removing');
      alert('Gagal menghapus notifikasi. Coba lagi.');
    });
  }
</script>
</body>
</html>