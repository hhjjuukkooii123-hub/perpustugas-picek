<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>PICEK - Bukti Peminjaman</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    :root {
      --green-primary: #337047;
      --green-dark: #256239;
      --green-footer: #28543c;
      --green-light: #f0f7f3;
      --orange: #F08B13;
      --white: #ffffff;
      --text-dark: #111111;
      --text-muted: #666666;
      --border: #e2e8e4;
      --shadow: 0 8px 24px rgba(18,43,26,0.09);
    }
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8faf7; color: var(--text-dark); min-height: 100vh; }

    /* NAVBAR */
    .navbar { background: var(--green-primary); height: 70px; display: flex; align-items: center; justify-content: space-between; padding: 0 40px; position: sticky; top: 0; z-index: 1000; }
    .navbar-logo { display: flex; align-items: center; gap: 12px; font-weight: 800; font-size: 20px; color: white; text-decoration: none; }
    .logo-placeholder { width: 40px; height: 40px; background: rgba(255,255,255,0.2); border-radius: 6px; display: flex; align-items: center; justify-content: center; overflow: hidden; }
    .logo-placeholder img { width: 100%; height: 100%; object-fit: contain; }
    .nav-links { display: flex; gap: 4px; }
    .nav-links a { padding: 8px 16px; border-radius: 6px; font-size: 14px; font-weight: 500; color: rgba(255,255,255,0.9); text-decoration: none; transition: 0.2s; }
    .nav-links a:hover { background: rgba(255,255,255,0.15); }
    .nav-links a.nav-active { background: white; color: var(--green-primary); font-weight: 600; }
    .nav-right { display: flex; align-items: center; }
    .nav-avatar-wrap { position: relative; cursor: pointer; display: flex; align-items: center; gap: 8px; }
    .nav-avatar { width: 40px; height: 40px; border-radius: 50%; background: #D9D9D9; border: 2px solid rgba(255,255,255,0.5); display: flex; align-items: center; justify-content: center; font-size: 11px; color: #888; overflow: hidden; }
    .nav-avatar img { width: 100%; height: 100%; object-fit: cover; }
    .dropdown-menu { display: none; position: absolute; top: 52px; right: 0; background: white; border-radius: 8px; box-shadow: 0 6px 20px rgba(0,0,0,0.15); min-width: 180px; overflow: hidden; z-index: 999; }
    .nav-avatar-wrap.open .dropdown-menu { display: block; }
    .dropdown-menu a, .dropdown-menu button { display: flex; align-items: center; gap: 10px; width: 100%; padding: 12px 18px; font-size: 14px; color: #333; text-decoration: none; transition: 0.15s; border: none; background: white; cursor: pointer; text-align: left; font-family: inherit; }
    .dropdown-menu a:hover, .dropdown-menu button:hover { background: #f0f8f3; color: var(--green-primary); }
    .dropdown-menu .danger { color: #e53935; }
    .dropdown-menu .danger:hover { background: #fff5f5; }

    /* PAGE */
    .page-wrap { max-width: 760px; margin: 48px auto 80px; padding: 0 24px; }

    /* BUKTI CARD */
    .bukti-card {
      background: white;
      border: 1px solid var(--border);
      border-radius: 18px;
      box-shadow: var(--shadow);
      overflow: hidden;
      animation: fadeUp .4s ease both;
    }
    @keyframes fadeUp {
      from { opacity:0; transform:translateY(18px); }
      to   { opacity:1; transform:translateY(0); }
    }

    /* HEADER KARTU */
    .bukti-header {
      background: linear-gradient(135deg, var(--green-primary) 0%, #3c7b52 100%);
      padding: 28px 32px 24px;
      color: white;
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 16px;
    }
    .bukti-header-left h1 { font-size: 22px; font-weight: 800; margin-bottom: 12px; }

    /* BADGE STATUS APPROVAL */
    .status-badge {
      display: inline-flex; align-items: center; gap: 6px;
      padding: 5px 14px; border-radius: 999px; font-size: 12px; font-weight: 700;
    }
    .status-pending  { background: rgba(255,255,255,.18); color: white; border: 1px solid rgba(255,255,255,.35); }
    .status-approved { background: #d1fae5; color: #065f46; }
    .status-rejected { background: #fee2e2; color: #991b1b; }
    .status-dot { width: 7px; height: 7px; border-radius: 50%; }
    .dot-pending  { background: #fcd34d; }
    .dot-approved { background: #34d399; }
    .dot-rejected { background: #f87171; }

    /* KODE REFERENSI */
    .ref-box {
      display: inline-flex; align-items: center; gap: 8px;
      background: rgba(255,255,255,.15); border: 1px solid rgba(255,255,255,.3);
      border-radius: 8px; padding: 6px 14px; margin-top: 14px;
    }
    .ref-label { font-size: 10px; font-weight: 600; opacity: .7; text-transform: uppercase; letter-spacing: .06em; }
    .ref-code   { font-size: 15px; font-weight: 800; letter-spacing: .04em; }

    /* TANGGAL BOX di header kanan */
    .date-box {
      background: rgba(255,255,255,.12);
      border: 1px solid rgba(255,255,255,.25);
      border-radius: 12px;
      padding: 14px 18px;
      min-width: 180px;
      flex-shrink: 0;
    }
    .date-box-row { margin-bottom: 10px; }
    .date-box-row:last-child { margin-bottom: 0; }
    .date-label { font-size: 10px; font-weight: 600; opacity: .7; text-transform: uppercase; letter-spacing: .06em; margin-bottom: 2px; }
    .date-val   { font-size: 14px; font-weight: 700; }

    /* DIVIDER */
    .divider { height: 1px; background: var(--border); margin: 0; }

    /* SECTIONS dalam card */
    .bukti-section { padding: 24px 32px; }
    .section-title { font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: .08em; margin-bottom: 16px; }

    /* DATA PEMINJAM */
    .data-row { display: flex; align-items: center; gap: 8px; margin-bottom: 8px; font-size: 14px; }
    .data-row:last-child { margin-bottom: 0; }
    .data-row .lbl { color: var(--text-muted); min-width: 60px; }
    .data-row .val { font-weight: 600; color: var(--text-dark); }

    /* BUKU INFO */
    .buku-row {
      display: flex; align-items: flex-start; gap: 16px;
    }
    .buku-cover {
      width: 80px; height: 112px; border-radius: 8px; overflow: hidden;
      flex-shrink: 0; background: #c8d9c8;
      display: flex; align-items: center; justify-content: center;
      font-size: 24px;
      box-shadow: 0 4px 14px rgba(0,0,0,0.15);
    }
    .buku-cover img { width: 100%; height: 100%; object-fit: cover; }
    .buku-meta { flex: 1; }
    .buku-slug { font-size: 12px; color: var(--text-muted); margin-bottom: 4px; }
    .buku-judul { font-size: 17px; font-weight: 800; line-height: 1.3; margin-bottom: 6px; }
    .buku-detail-row { font-size: 12px; color: var(--text-muted); margin-bottom: 3px; }
    .buku-detail-row span { font-weight: 600; color: var(--text-dark); }

    /* PERINGATAN */
    .peringatan {
      background: #fff7ed;
      border: 1px solid #fed7aa;
      border-radius: 10px;
      padding: 14px 16px;
      margin-top: 16px;
      font-size: 13px;
      font-weight: 700;
      color: #9a3412;
      line-height: 1.5;
    }
    .peringatan::before { content: '⚠ '; }

    /* STATUS PILL bawah */
    .status-bar {
      background: var(--orange);
      padding: 14px 32px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
    }
    .status-bar-text { font-size: 13px; font-weight: 700; color: white; }
    .status-bar-pill {
      background: white; color: var(--orange);
      padding: 5px 16px; border-radius: 999px;
      font-size: 12px; font-weight: 800;
    }
    .status-bar.approved { background: var(--green-primary); }
    .status-bar.approved .status-bar-pill { color: var(--green-primary); }
    .status-bar.rejected { background: #dc2626; }
    .status-bar.rejected .status-bar-pill { color: #dc2626; }

    /* ACTIONS BAWAH */
    .actions { display: flex; gap: 12px; margin-top: 24px; flex-wrap: wrap; }
    .btn { padding: 11px 24px; border-radius: 8px; font-family: inherit; font-size: 14px; font-weight: 700; cursor: pointer; transition: all .2s; border: none; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
    .btn-primary { background: var(--green-primary); color: white; }
    .btn-primary:hover { background: var(--green-dark); transform: translateY(-1px); }
    .btn-outline { background: white; color: var(--text-dark); border: 1.5px solid var(--border); }
    .btn-outline:hover { border-color: #9ca3af; }
    .btn-print { background: #1e293b; color: white; }
    .btn-print:hover { background: #0f172a; }

    /* PRINT */
    @media print {
      .navbar, .actions, .no-print { display: none !important; }
      body { background: white; }
      .page-wrap { margin: 0; padding: 0; max-width: 100%; }
      .bukti-card { box-shadow: none; border: 1px solid #ccc; border-radius: 0; }
    }

    /* FOOTER */
    .footer { background: var(--green-footer); color: white; padding: 48px 40px 24px; }
    .footer-inner { max-width: 1100px; margin: 0 auto; }
    .footer-col h4 { font-size: 15px; font-weight: 700; margin-bottom: 14px; }
    .footer-col p, .footer-col a { font-size: 13px; opacity: 0.8; line-height: 1.6; display: block; margin-bottom: 6px; color: white; text-decoration: none; }
    .footer-socials { display: flex; gap: 12px; margin-top: 16px; }
    .social-icon { width: 34px; height: 34px; background: rgba(255,255,255,0.15); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 600; cursor: pointer; }
    .footer-bottom { border-top: 1px solid rgba(255,255,255,0.15); padding-top: 20px; font-size: 13px; opacity: 0.6; text-align: center; margin-top: 32px; }

    @media (max-width: 640px) {
      .navbar { padding: 0 20px; }
      .nav-links { display: none; }
      .bukti-header { flex-direction: column; gap: 16px; }
      .date-box { min-width: unset; width: 100%; }
      .bukti-section { padding: 20px; }
      .status-bar { padding: 14px 20px; }
      .actions { flex-direction: column; }
      .btn { width: 100%; justify-content: center; }
    }
        .logo-img {
  height: 80px;        
  width: auto;        
  display: block;
}
  </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="navbar-logo">
  <img src="{{ asset('images/logo-picek.png') }}" alt="Logo PICEK" class="logo-img">
  </div>
  <div class="nav-links">
    <a href="{{ url('beranda') }}">Beranda</a>
    <a href="{{ url('ulasan') }}">Ulasan</a>
    <a href="{{ url('buku') }}" class="nav-active">Buku</a>
    <a href="#tentang">Tentang Kami</a>
    <a href="#kontak">Kontak</a>
  </div>
  <div class="nav-right">
    <div class="nav-avatar-wrap" id="avatarWrap" onclick="toggleDropdown(event)">
      <div class="nav-avatar">
        @auth
          @if(auth()->user()->photo)
            <img src="{{ asset('storage/'.auth()->user()->photo) }}" alt="foto">
          @else FOTO @endif
        @else FOTO @endauth
      </div>
      <div style="display:flex;align-items:center;">
        <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
          <path d="M2 4L6 8L10 4" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div>
      <div class="dropdown-menu">
        <a href="{{ url('profile') }}">Profil Saya</a>
        <a href="{{ url('profile') }}">Edit Profile</a>
        <a href="{{ url('profilenotif') }}">Notifikasi</a>
        <button type="button" class="danger" onclick="document.getElementById('logout-form').submit()">Keluar</button>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
      </div>
    </div>
  </div>
</nav>

<!-- MAIN -->
<div class="page-wrap">

  <div class="bukti-card">

    <!-- HEADER -->
    <div class="bukti-header">
      <div class="bukti-header-left">
        <h1>Bukti Peminjaman</h1>

        {{-- Status approval --}}
        @if($peminjaman->status_approval === 'pending')
          <div class="status-badge status-pending">
            <span class="status-dot dot-pending"></span>
            Menunggu Persetujuan Petugas
          </div>
        @elseif($peminjaman->status_approval === 'approved')
          <div class="status-badge status-approved">
            <span class="status-dot dot-approved"></span>
            Disetujui
          </div>
        @else
          <div class="status-badge status-rejected">
            <span class="status-dot dot-rejected"></span>
            Ditolak
          </div>
        @endif

        {{-- Nomor referensi --}}
        <div class="ref-box">
          <div>
            <div class="ref-label">Kode Peminjaman</div>
            <div class="ref-code">{{ $peminjaman->no_referensi }}</div>
          </div>
        </div>
      </div>

      {{-- Tanggal --}}
      <div class="date-box">
        <div class="date-box-row">
          <div class="date-label">Tanggal Peminjaman</div>
          <div class="date-val">{{ $peminjaman->tgl_pinjam->translatedFormat('d F Y') }}</div>
        </div>
        <div class="date-box-row">
          <div class="date-label">Tanggal Pengembalian</div>
          <div class="date-val">{{ $peminjaman->tgl_kembali_jadwal->translatedFormat('d F Y') }}</div>
        </div>
        <div class="date-box-row">
          <div class="date-label">Durasi</div>
          <div class="date-val">{{ $peminjaman->durasi }} hari</div>
        </div>
      </div>
    </div>

    <div class="divider"></div>

    <!-- DATA PEMINJAM -->
    <div class="bukti-section">
      <div class="section-title">Data Peminjam</div>
      <div class="data-row">
        <span class="lbl">Nama</span>
        <span class="val">{{ $peminjaman->user->name }}</span>
      </div>
      <div class="data-row">
        <span class="lbl">Email</span>
        <span class="val">{{ $peminjaman->user->email }}</span>
      </div>
      @if($peminjaman->user->lokasi ?? null)
      <div class="data-row">
        <span class="lbl">Lokasi</span>
        <span class="val">{{ $peminjaman->user->lokasi }}</span>
      </div>
      @endif
    </div>

    <div class="divider"></div>

    <!-- DETAIL BUKU -->
    <div class="bukti-section">
      <div class="section-title">Detail Buku</div>
      <div class="buku-row">
        <div class="buku-cover">
          @if($peminjaman->buku->cover)
            <img src="{{ asset('storage/'.$peminjaman->buku->cover) }}" alt="cover">
          @else @endif
        </div>
        <div class="buku-meta">
          @if($peminjaman->buku->slug)
            <div class="buku-slug">{{ $peminjaman->buku->slug }}</div>
          @endif
          <div class="buku-judul">{{ $peminjaman->buku->judul }}</div>
          @if($peminjaman->buku->penulis)
            <div class="buku-detail-row">Penulis: <span>{{ $peminjaman->buku->penulis }}</span></div>
          @endif
          @if($peminjaman->buku->penerbit)
            <div class="buku-detail-row">Penerbit: <span>{{ $peminjaman->buku->penerbit }}</span></div>
          @endif
          @if($peminjaman->buku->kategori)
            <div class="buku-detail-row">Kategori: <span>{{ $peminjaman->buku->kategori }}</span></div>
          @endif
        </div>
      </div>

      <div class="peringatan">
        Jangan telat balikin lebih dari 3 hari. Kalau langgar, akun kamu diblock.
      </div>
    </div>

    <div class="divider"></div>

    <!-- STATUS BAR BAWAH -->
    @php
      $barClass = $peminjaman->status_approval === 'approved' ? 'approved' : ($peminjaman->status_approval === 'rejected' ? 'rejected' : '');
      $barText  = $peminjaman->status_approval === 'pending'
                    ? 'Permintaan sedang diproses oleh petugas perpustakaan'
                    : ($peminjaman->status_approval === 'approved' ? 'Peminjaman telah disetujui — silakan ambil buku' : 'Permintaan ditolak oleh petugas');
      $barPill  = $peminjaman->status_approval === 'pending' ? 'Pending'
                    : ($peminjaman->status_approval === 'approved' ? 'Disetujui' : 'Ditolak');
    @endphp
    <div class="status-bar {{ $barClass }}">
      <span class="status-bar-text">{{ $barText }}</span>
      <span class="status-bar-pill">{{ $barPill }}</span>
    </div>

  </div><!-- /bukti-card -->

  <!-- TOMBOL AKSI -->
  <div class="actions no-print">

    <a href="{{ url('buku') }}" class="btn btn-outline">Jelajahi Buku Lain</a>
    <button class="btn btn-print" onclick="window.print()">🖨 Cetak Bukti</button>
  </div>

</div>

<!-- FOOTER -->
<footer class="footer" id="kontak">
  <div class="footer-inner">
    <div class="footer-col">
      <h4>Kontak Kami</h4>
      <p>6238392738264817391</p>
      <a href="mailto:ndajhuwahuewan@gmail.com">ndajhuwahuewan@gmail.com</a>
      <p>Gedung Literasi Nusantara, Lantai 5, Jl. Jenderal Sudirman Kav. 21-22, Jakarta Selatan</p>
      <div class="footer-socials">
        <div class="social-icon">IG</div>
        <div class="social-icon">YT</div>
        <div class="social-icon">TW</div>
        <div class="social-icon">FB</div>
      </div>
    </div>
    <div class="footer-bottom">Hak Cipta Dilindungi Undang-undang ©2026</div>
  </div>
</footer>

<script>
  function toggleDropdown(event) {
    event.stopPropagation();
    document.getElementById('avatarWrap').classList.toggle('open');
  }
  document.addEventListener('click', e => {
    const w = document.getElementById('avatarWrap');
    if (w && !w.contains(e.target)) w.classList.remove('open');
  });
</script>
</body>
</html>