<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Semua Ulasan - PICEK</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: system-ui; }
    body { background: #fff; }
    html { scroll-behavior: smooth; }
    .navbar { background: #337047; height: 70px; display: flex; align-items: center; justify-content: space-between; padding: 0 40px; color: white; position: sticky; top: 0; z-index: 1000; }
    .navbar-logo { display: flex; align-items: center; gap: 12px; font-weight: bold; font-size: 20px; }
    .navbar-logo .logo-placeholder { width: 40px; height: 40px; background: rgba(255,255,255,0.2); border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 10px; }
    .nav-links { display: flex; gap: 8px; }
    .nav-links a { cursor: pointer; padding: 8px 16px; border-radius: 6px; transition: 0.2s; font-size: 14px; color: white; text-decoration: none; }
    .nav-links a:hover { background: rgba(255,255,255,0.1); }
    .nav-links a.nav-active { background: white; color: #337047; font-weight: 600; }
    .nav-right { display: flex; gap: 12px; }
    .container { max-width: 1100px; margin: 0 auto; padding: 40px 40px; }
    .back-link { display: inline-flex; align-items: center; gap: 6px; color: #337047; font-size: 14px; font-weight: 600; text-decoration: none; margin-bottom: 28px; }
    .back-link:hover { opacity: 0.75; }
    .page-header { margin-bottom: 28px; }
    .page-header h1 { font-size: 22px; font-weight: 600; color: #111; margin-bottom: 4px; }
    .page-header p { font-size: 14px; color: #888; }
    .review-scroll-area { height: 560px; overflow-y: auto; padding-right: 8px; background: #fff; }
    .review-scroll-area::-webkit-scrollbar { width: 6px; }
    .review-scroll-area::-webkit-scrollbar-track { background: #f0f0f0; border-radius: 4px; }
    .review-scroll-area::-webkit-scrollbar-thumb { background: #337047; border-radius: 4px; }
    .ulasan-card { display: flex; gap: 16px; padding: 20px 0; border-bottom: 1px solid #e0e0e0; }
    .ulasan-card:first-child { padding-top: 0; }
    .avatar { width: 48px; height: 48px; border-radius: 50%; background: #D9D9D9; flex-shrink: 0; display: flex; align-items: center; justify-content: center; font-size: 11px; color: #888; overflow: hidden; }
    .avatar img { width: 100%; height: 100%; object-fit: cover; }
    .ulasan-body { flex: 1; }
    .ulasan-name { font-size: 15px; font-weight: 500; margin-bottom: 4px; color: #111; }
    .ulasan-book { font-size: 13px; color: #337047; margin-bottom: 4px; }
    .ulasan-stars { color: gold; font-size: 16px; margin-bottom: 6px; }
    .ulasan-text { font-size: 14px; color: #333; line-height: 1.7; text-align: justify; }
    .empty-state { text-align: center; padding: 60px 0; color: #888; font-size: 15px; }
    .divider { border: none; border-top: 1px solid #e0e0e0; margin: 32px 0; }
    .tentang-section { background: #416251; padding: 80px 40px; color: white; }
    .tentang-inner { max-width: 1100px; margin: 0 auto; display: flex; gap: 60px; align-items: center; flex-wrap: wrap; }
    .tentang-text { flex: 1; min-width: 300px; }
    .tentang-text h2 { font-size: 32px; margin-bottom: 20px; }
    .tentang-text p { font-size: 16px; line-height: 1.8; opacity: 0.9; }
    .tentang-img { width: 340px; height: 340px; background: rgba(255,255,255,0.1); border-radius: 20px; display: flex; align-items: center; justify-content: center; border: 1px dashed rgba(255,255,255,0.3); }
    .footer { background: #28543C; color: white; padding: 48px 40px 24px; }
    .footer-grid { display: flex; gap: 60px; margin-bottom: 32px; }
    .footer-col h4 { font-size: 15px; margin-bottom: 14px; }
    .footer-col p { font-size: 13px; opacity: 0.8; margin-bottom: 8px; line-height: 1.6; }
    .footer-socials { display: flex; gap: 16px; margin-top: 8px; }
    .social-icon { width: 32px; height: 32px; background: rgba(255,255,255,0.15); border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 10px; cursor: pointer; }
    .footer-bottom { border-top: 1px solid rgba(255,255,255,0.15); padding-top: 20px; font-size: 13px; opacity: 0.7; text-align: center; }
    .nav-avatar-wrap { position: relative; cursor: pointer; display: flex; align-items: center; gap: 8px; }
    .nav-avatar { width: 40px; height: 40px; border-radius: 50%; background: #D9D9D9; border: 2px solid rgba(255,255,255,0.5); display: flex; align-items: center; justify-content: center; font-size: 11px; color: #888; overflow: hidden; }
    .nav-chevron { color: white; display: flex; align-items: center; }
    .dropdown-menu { display: none; position: absolute; top: 52px; right: 0; background: white; border-radius: 8px; box-shadow: 0 6px 20px rgba(0,0,0,0.15); min-width: 180px; overflow: hidden; z-index: 999; }
    .nav-avatar-wrap.open .dropdown-menu { display: block; }
    .dropdown-menu a, .dropdown-menu button { display: flex; align-items: center; gap: 10px; width: 100%; padding: 12px 18px; font-size: 14px; color: #333; text-decoration: none; transition: 0.15s; border: none; background: white; cursor: pointer; text-align: left; }
    .dropdown-menu a:hover, .dropdown-menu button:hover { background: #f0f8f3; color: #337047; }
    .dropdown-menu .danger { color: #e53935; }
    .dropdown-menu .danger:hover { background: #fff5f5; color: #e53935; }
        .logo-img {
  height: 80px;        
  width: auto;        
  display: block;
}
  </style>
</head>
<body>

<div class="navbar">
  <div class="navbar-logo">
  <img src="{{ asset('images/logo-picek.png') }}" alt="Logo PICEK" class="logo-img">
  </div>
  <div class="nav-links">
    <a href="{{ url('beranda') }}">Beranda</a>
    <a href="{{ url('ulasan') }}" class="nav-active">Ulasan</a>
  
    <a href="{{ url('buku') }}">Buku</a>
    <a href="#tentang">Tentang Kami</a>
    <a href="#kontak">Kontak</a>
  </div>
  <div class="nav-right">
    <div class="nav-avatar-wrap" id="avatarWrap" onclick="toggleProfileDropdown(event)">
      <div class="nav-avatar">
        @auth
          @if(auth()->user()->photo)
            <img src="{{ asset('storage/'.auth()->user()->photo) }}" style="width:100%;height:100%;object-fit:cover;">
          @else
            FOTO
          @endif
        @else
          FOTO
        @endauth
      </div>
      <div class="nav-chevron">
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

<div class="container">

  <a href="javascript:history.back()" class="back-link">← Kembali</a>

  <div class="page-header">
    <h1>Semua Ulasan Pembaca</h1>
    <p>{{ $ulasan->count() }} ulasan dari komunitas literasi PICEK.</p>
  </div>

  <hr class="divider" style="margin-top:0;">

  <div class="review-scroll-area">
    @forelse($ulasan as $u)
      <div class="ulasan-card">
        <div class="avatar">
          @if($u->user && $u->user->photo)
            <img src="{{ asset('storage/'.$u->user->photo) }}" alt="foto">
          @else
            FOTO
          @endif
        </div>
        <div class="ulasan-body">
          <p class="ulasan-name">{{ $u->user->name ?? 'Anonim' }}</p>
          <p class="ulasan-book">
            <a href="{{ route('ulasan.detail', $u->id) }}" style="color:#337047;text-decoration:none;">
              {{ $u->buku->judul ?? '-' }}
            </a>
          </p>
          <div class="ulasan-stars">
            @for($i = 1; $i <= 5; $i++)
              {{ $i <= $u->rating ? '★' : '☆' }}
            @endfor
          </div>
          <p class="ulasan-text">{{ $u->komentar }}</p>
        </div>
      </div>
    @empty
      <div class="empty-state">Belum ada ulasan.</div>
    @endforelse
  </div>

</div>

<section class="tentang-section" id="tentang">
  <div class="tentang-inner">
    <div class="tentang-text">
      <h2>Tentang PICEK</h2>
      <p>PICEK (Perpustakaan Indonesia dan Cek Eksistensi Karya) adalah platform literasi yang membantu masyarakat menemukan, mengeksplorasi, dan mengakses berbagai buku dengan lebih mudah.</p>
    </div>
   
  </div>
</section>

<div class="footer" id="kontak">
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
  <div class="footer-bottom">Hak Cipta Dilindungi Undang-undang ©2026</div>
</div>

<script>
  function toggleProfileDropdown(event) {
    event.stopPropagation();
    const avatarWrap = document.getElementById('avatarWrap');
    if (avatarWrap) avatarWrap.classList.toggle('open');
  }

  function openEditProfileModal(event) {
    if (event) { event.preventDefault(); event.stopPropagation(); }
    const avatarWrap = document.getElementById('avatarWrap');
    if (avatarWrap) avatarWrap.classList.remove('open');
    window.location.href = "{{ url('profile') }}";
  }

  function openLogoutModal(event) {
    if (event) { event.preventDefault(); event.stopPropagation(); }
    const avatarWrap = document.getElementById('avatarWrap');
    if (avatarWrap) avatarWrap.classList.remove('open');
    const logoutModal = document.getElementById('logoutModal');
    if (logoutModal) { logoutModal.classList.add('show'); return; }
    window.location.href = "{{ url('logout') }}";
  }

  document.addEventListener('click', function(event) {
    const avatarWrap = document.getElementById('avatarWrap');
    if (avatarWrap && !avatarWrap.contains(event.target)) avatarWrap.classList.remove('open');
  });

  document.addEventListener('keydown', function(event) {
    const avatarWrap = document.getElementById('avatarWrap');
    if (event.key === 'Escape' && avatarWrap) avatarWrap.classList.remove('open');
  });
</script>
</body>
</html>