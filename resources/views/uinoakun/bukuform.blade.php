<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>PICEK - Formulir Peminjaman</title>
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
            --error: #dc2626;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8faf7; color: var(--text-dark); min-height: 100vh; }

        /* ── NAVBAR ── */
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
        .nav-chevron { display: flex; align-items: center; }
        .dropdown-menu { display: none; position: absolute; top: 52px; right: 0; background: white; border-radius: 8px; box-shadow: 0 6px 20px rgba(0,0,0,0.15); min-width: 180px; overflow: hidden; z-index: 999; }
        .nav-avatar-wrap.open .dropdown-menu { display: block; }
        .dropdown-menu a, .dropdown-menu button { display: flex; align-items: center; gap: 10px; width: 100%; padding: 12px 18px; font-size: 14px; color: #333; text-decoration: none; transition: 0.15s; border: none; background: white; cursor: pointer; text-align: left; font-family: inherit; }
        .dropdown-menu a:hover, .dropdown-menu button:hover { background: #f0f8f3; color: var(--green-primary); }
        .dropdown-menu .danger { color: #e53935; }
        .dropdown-menu .danger:hover { background: #fff5f5; }

        /* ── PAGE WRAP ── */
        .page-wrap { max-width: 1100px; margin: 40px auto 80px; padding: 0 40px; }

        /* ── BUKU INFO BANNER ── */
        .buku-banner {
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 20px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            box-shadow: var(--shadow);
            margin-bottom: 24px;
        }
        .buku-banner-left { display: flex; align-items: center; gap: 16px; }
        .buku-banner-cover {
            width: 52px; height: 72px; border-radius: 6px; overflow: hidden;
            background: #c8d9c8; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
            font-size: 10px; color: var(--green-dark);
        }
        .buku-banner-cover img { width: 100%; height: 100%; object-fit: cover; }
        .buku-banner-info h3 { font-size: 15px; font-weight: 700; margin-bottom: 3px; }
        .buku-banner-info p { font-size: 13px; color: var(--text-muted); }
        .buku-banner-right { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }
        .badge-green { background: #d1fae5; color: #065f46; padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; }

        /* ── FORM GRID ── */
        .form-wrap {
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: var(--shadow);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .form-section {
            padding: 28px 32px;
            border-bottom: 1px solid var(--border);
        }
        .form-section:last-child { border-bottom: none; }

        .section-label {
            font-size: 12px; font-weight: 700; color: var(--green-primary);
            text-transform: uppercase; letter-spacing: 0.08em;
            margin-bottom: 20px; display: flex; align-items: center; gap: 8px;
        }

        /* horizontal grid */
        .form-grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
        .form-grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; }
        .form-grid-half { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

        .form-group label { display: block; font-size: 12px; font-weight: 700; color: var(--text-dark); margin-bottom: 6px; }
        .form-group label .req { color: var(--error); margin-left: 2px; }
        .form-group label .note { font-weight: 400; color: var(--text-muted); font-size: 11px; }

        input[type="text"], input[type="email"], input[type="tel"], select {
            width: 100%; padding: 10px 13px;
            border: 1.5px solid var(--border); border-radius: 8px;
            font-family: inherit; font-size: 13px; color: var(--text-dark);
            background: white; transition: border-color .2s, box-shadow .2s;
            appearance: none;
        }
        input:focus, select:focus { outline: none; border-color: var(--green-primary); box-shadow: 0 0 0 3px rgba(51,112,71,.1); }
        input.readonly-field { background: var(--green-light); color: var(--green-dark); font-weight: 600; cursor: default; border-color: transparent; }
        input.invalid, select.invalid { border-color: var(--error); }

        .select-wrap { position: relative; }
        .select-wrap::after { content: '▼'; position: absolute; right: 13px; top: 50%; transform: translateY(-50%); font-size: 9px; color: var(--text-muted); pointer-events: none; }

        .field-error { font-size: 11px; color: var(--error); margin-top: 4px; display: none; }

        /* ── CHECKBOX ROW ── */
        .checkbox-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; }
        .checkbox-item { display: flex; align-items: flex-start; gap: 9px; background: var(--green-light); border-radius: 8px; padding: 12px 14px; }
        .checkbox-item input[type="checkbox"] { width: 15px; height: 15px; margin-top: 2px; accent-color: var(--green-primary); flex-shrink: 0; }
        .checkbox-item label { font-size: 12px; color: var(--text-dark); line-height: 1.55; font-weight: 400; margin: 0; }

        /* ── RULES STRIP ── */
        .rules-strip {
            background: var(--green-primary);
            border-radius: 14px;
            padding: 20px 28px;
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 20px;
            align-items: start;
            margin-bottom: 24px;
        }
        .rules-strip h4 { font-size: 13px; font-weight: 700; color: white; white-space: nowrap; padding-top: 2px; }
        .rules-list { display: flex; flex-wrap: wrap; gap: 8px 24px; }
        .rules-list li { list-style: none; font-size: 12px; color: rgba(255,255,255,.85); display: flex; align-items: flex-start; gap: 6px; }
        .rules-list li::before { content: '✓'; color: #86efac; font-weight: 700; flex-shrink: 0; }

        /* ── ACTIONS ── */
        .actions-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .field-error-global { font-size: 12px; color: var(--error); display: none; }
        .btn { padding: 11px 28px; border-radius: 8px; font-family: inherit; font-size: 14px; font-weight: 700; cursor: pointer; transition: all .2s; border: none; }
        .btn-back { background: white; color: var(--text-dark); border: 1.5px solid var(--border); }
        .btn-back:hover { border-color: #9ca3af; }
        .btn-submit { background: var(--green-primary); color: white; padding: 11px 36px; }
        .btn-submit:hover { background: var(--green-dark); transform: translateY(-1px); box-shadow: 0 4px 14px rgba(51,112,71,.25); }

        /* ── SUCCESS MODAL ── */
        .success-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.45); z-index: 999; align-items: center; justify-content: center; }
        .success-overlay.show { display: flex; }
        .success-modal { background: white; border-radius: 18px; padding: 48px 40px; max-width: 420px; width: 90%; text-align: center; }
        .success-icon { width: 64px; height: 64px; background: var(--green-primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; }
        .success-icon svg { color: white; }
        .success-modal h2 { font-size: 22px; font-weight: 800; margin-bottom: 10px; }
        .success-modal p { font-size: 14px; color: var(--text-muted); line-height: 1.6; margin-bottom: 20px; }
        .success-modal .ref { background: var(--green-light); border-radius: 8px; padding: 10px 16px; font-size: 13px; color: var(--green-dark); font-weight: 700; margin-bottom: 24px; }

        /* ── TENTANG ── */
        .tentang-section { background: #416251; padding: 80px 40px; color: white; }
        .tentang-inner { max-width: 1100px; margin: 0 auto; display: flex; gap: 60px; align-items: center; flex-wrap: wrap; }
        .tentang-text { flex: 1; min-width: 300px; }
        .tentang-text h2 { font-size: 32px; font-weight: 800; margin-bottom: 20px; }
        .tentang-text p { font-size: 16px; line-height: 1.8; opacity: 0.9; }
        .tentang-img { width: 340px; height: 340px; background: rgba(255,255,255,0.1); border-radius: 20px; display: flex; align-items: center; justify-content: center; border: 1px dashed rgba(255,255,255,0.3); font-size: 14px; opacity: 0.7; }

        /* ── FOOTER ── */
        .footer { background: var(--green-footer); color: white; padding: 48px 40px 24px; }
        .footer-inner { max-width: 1100px; margin: 0 auto; }
        .footer-col h4 { font-size: 15px; font-weight: 700; margin-bottom: 14px; }
        .footer-col p, .footer-col a { font-size: 13px; opacity: 0.8; line-height: 1.6; display: block; margin-bottom: 6px; color: white; text-decoration: none; }
        .footer-socials { display: flex; gap: 12px; margin-top: 16px; }
        .social-icon { width: 34px; height: 34px; background: rgba(255,255,255,0.15); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 600; cursor: pointer; transition: 0.2s; }
        .social-icon:hover { background: rgba(255,255,255,0.25); }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,0.15); padding-top: 20px; font-size: 13px; opacity: 0.6; text-align: center; margin-top: 32px; }

        @media (max-width: 860px) {
            .form-grid-3, .checkbox-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 640px) {
            .navbar { padding: 0 20px; }
            .nav-links { display: none; }
            .page-wrap { padding: 0 16px; margin-top: 24px; }
            .form-section { padding: 20px; }
            .form-grid-3, .form-grid-2, .checkbox-grid { grid-template-columns: 1fr; }
            .rules-strip { grid-template-columns: 1fr; }
            .actions-row { flex-direction: column-reverse; }
            .btn-submit, .btn-back { width: 100%; text-align: center; }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <a href="{{ url('beranda') }}" class="navbar-logo">
        <div class="logo-placeholder">
            <img src="{{ asset('img/logo-PICEK-dengan-buku-terbuka-1.png') }}" alt="PICEK" onerror="this.style.display='none'">
        </div>
        PICEK
    </a>
    <div class="nav-links">
        <a href="{{ url('beranda') }}">Beranda</a>
        <a href="{{ url('ulasan') }}">Ulasan</a>
        <a href="{{ url('buku') }}" class="nav-active">Buku</a>
        <a href="#tentang">Tentang Kami</a>
        <a href="#kontak">Kontak</a>
    </div>
    <div class="nav-right">
        <div class="nav-avatar-wrap" id="avatarWrap" onclick="toggleProfileDropdown(event)">
            <div class="nav-avatar">
                @auth
                    @if(auth()->user()->photo)
                        <img src="{{ asset('storage/'.auth()->user()->photo) }}" alt="foto">
                    @else FOTO @endif
                @else FOTO @endauth
            </div>
            <div class="nav-chevron">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
                    <path d="M2 4L6 8L10 4" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="dropdown-menu">
                <a href="{{ url('profile') }}">Profil Saya</a>
                <button type="button" onclick="window.location.href='{{ url('profile') }}'">Edit Profil</button>
                <a href="{{ url('profilenotif') }}">Notifikasi</a>
                <button type="button" class="danger" onclick="document.getElementById('logout-form').submit()">Keluar</button>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
            </div>
        </div>
    </div>
</nav>

<!-- MAIN FORM -->
<div class="page-wrap">
  @if($errors->any())
    <div style="background:red;color:white;padding:16px;border-radius:8px;margin-bottom:16px;">
        <ul>
            @foreach($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
@endif
    <form id="formPeminjaman" action="{{ route('peminjaman.store') }}" method="POST">
        @csrf
        <input type="hidden" name="buku_id" value="{{ $buku->id }}">
        <input type="hidden" name="user_id" value="{{ auth()->id() }}">
        <input type="hidden" name="tgl_pinjam" value="{{ now()->format('Y-m-d') }}">
        <input type="hidden" name="tgl_kembali_jadwal" id="tgl_kembali_input" value="">

        <!-- INFO BUKU BANNER -->
        <div class="buku-banner">
            <div class="buku-banner-left">
                <div class="buku-banner-cover">
                    @if($buku->cover)
                        <img src="{{ asset('storage/'.$buku->cover) }}" alt="cover">
                    @else 📖 @endif
                </div>
                <div class="buku-banner-info">
                    <h3>{{ $buku->judul }}</h3>
                    <p>{{ $buku->penulis }} · {{ $buku->kategori }}</p>
                </div>
            </div>
           
        </div>

        <!-- FORM -->
        <div class="form-wrap">
            <!-- Data Peminjam -->
            <div class="form-section">
                <div class="section-label">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                    Data Peminjam
                </div>
                <div class="form-grid-3">
                    <div class="form-group">
                        <label>Nama Lengkap <span class="req">*</span></label>
                        <input type="text" name="nama" id="nama" placeholder="Nama lengkap" value="{{ old('nama', auth()->user()->name) }}" required />
                        <div class="field-error" id="err-nama">Nama wajib diisi.</div>
                    </div>
                    <div class="form-group">
                        <label>Email <span class="req">*</span></label>
                        <input type="email" name="email" id="email" placeholder="email@contoh.com" value="{{ old('email', auth()->user()->email) }}" required />
                        <div class="field-error" id="err-email">Email tidak valid.</div>
                    </div>
                    <div class="form-group">
                        <label>No. Telepon <span class="req">*</span></label>
                        <input type="tel" name="telepon" id="telepon" placeholder="08xxxxxxxxxx" value="{{ old('telepon') }}" required />
                        <div class="field-error" id="err-telepon">Nomor telepon wajib diisi.</div>
                    </div>
                </div>
            </div>

            <!-- Detail Peminjaman -->
            <div class="form-section">
                <div class="section-label">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                    Detail Peminjaman
                </div>
                <div class="form-grid-3">
                    <div class="form-group">
                        <label>Durasi Peminjaman <span class="req">*</span></label>
                        <div class="select-wrap">
                            <select name="durasi" id="durasi" required>
                                <option value="">— Pilih durasi —</option>
                                <option value="7">7 hari</option>
                                <option value="14">14 hari</option>
                            </select>
                        </div>
                        <div class="field-error" id="err-durasi">Silakan pilih durasi.</div>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Pengembalian <span class="note">(otomatis)</span></label>
                        <input type="text" id="tglKembali" class="readonly-field" value="— Pilih durasi —" readonly />
                    </div>
                    <div class="form-group">
                        <label>Metode Pengambilan <span class="req">*</span></label>
                        <div class="select-wrap">
                            <select name="metode" id="metode" required>
                                <option value="">— Pilih metode —</option>
                                <option value="ambil">Ambil di Perpustakaan</option>
                            </select>
                        </div>
                        <div class="field-error" id="err-metode">Silakan pilih metode.</div>
                    </div>
                </div>
            </div>

            <!-- Pernyataan -->
            <div class="form-section">
                <div class="section-label">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="10"/></svg>
                    Pernyataan & Persetujuan
                </div>
                <div class="checkbox-grid">
                    <div class="checkbox-item">
                        <input type="checkbox" id="setuju1" name="setuju1" />
                        <label for="setuju1">Data yang saya isi adalah benar dan dapat dipertanggungjawabkan.</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" id="setuju2" name="setuju2" />
                        <label for="setuju2">Saya menyetujui peraturan peminjaman PICEK, termasuk ketentuan denda keterlambatan.</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" id="setuju3" name="setuju3" />
                        <label for="setuju3">Saya bersedia dihubungi melalui email atau nomor telepon yang tercantum.</label>
                    </div>
                </div>
                <div class="field-error" id="err-setuju" style="margin-top:10px;">Harap centang semua pernyataan.</div>
            </div>
        </div>

        <!-- PERATURAN STRIP -->
        <div class="rules-strip">
            <h4>Peraturan</h4>
            <ul class="rules-list">
                <li>Kembalikan tepat waktu atau akun diblokir, toleransi 3 hari telat</li>
                <li>Jaga kebersihan dan keutuhan buku</li>
                <li>Maks. 1 buku aktif per anggota</li>
            </ul>
        </div>

        <!-- ACTIONS -->
        <div class="actions-row">
            <button type="button" class="btn btn-back" onclick="history.back()">← Kembali</button>
            <button type="submit" class="btn btn-submit">Konfirmasi Peminjaman →</button>
        </div>
    </form>
</div>

<!-- TENTANG KAMI -->
<section class="tentang-section" id="tentang">
    <div class="tentang-inner">
        <div class="tentang-text">
            <h2>Tentang PICEK</h2>
            <p>PICEK (Perpustakaan Indonesia dan Cek Eksistensi Karya) adalah platform literasi yang membantu masyarakat menemukan, mengeksplorasi, dan mengakses berbagai buku dengan lebih mudah.</p>
        </div>
        
    </div>
</section>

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

<!-- SUCCESS MODAL -->
<div class="success-overlay" id="successOverlay">
    <div class="success-modal">
        <div class="success-icon">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <path d="M20 6L9 17l-5-5"/>
            </svg>
        </div>
        <h2>Peminjaman Berhasil!</h2>
        <p>Permintaan peminjaman kamu telah diterima. Konfirmasi akan dikirim melalui email dalam 1×24 jam.</p>
        <div class="ref" id="refNumber">No. Referensi: PCK-2026-XXXX</div>
        <button class="btn btn-submit" style="width:100%;" onclick="window.location.href='{{ url('bukutelahdipinjam') }}'">
            Lihat Riwayat Peminjaman
        </button>
    </div>
</div>

<script>
    // Hitung tanggal kembali
    const durasiSelect = document.getElementById('durasi');
    const tglKembaliDisplay = document.getElementById('tglKembali');
    const tglKembaliInput = document.getElementById('tgl_kembali_input');

    durasiSelect.addEventListener('change', function() {
        const durasi = parseInt(this.value);
        if (!durasi) {
            tglKembaliDisplay.value = '— Pilih durasi —';
            tglKembaliInput.value = '';
            return;
        }
        const today = new Date();
        const returnDate = new Date(today);
        returnDate.setDate(today.getDate() + durasi);
        const options = { day: 'numeric', month: 'long', year: 'numeric' };
        tglKembaliDisplay.value = returnDate.toLocaleDateString('id-ID', options);
        const yyyy = returnDate.getFullYear();
        const mm = String(returnDate.getMonth() + 1).padStart(2, '0');
        const dd = String(returnDate.getDate()).padStart(2, '0');
        tglKembaliInput.value = `${yyyy}-${mm}-${dd}`;
    });

    // Validasi form sebelum submit
    document.getElementById('formPeminjaman').addEventListener('submit', function(e) {
        let valid = true;
        // Reset error display
        document.querySelectorAll('.field-error').forEach(el => el.style.display = 'none');
        document.querySelectorAll('.invalid').forEach(el => el.classList.remove('invalid'));

        // Cek checkbox persetujuan
        const setuju1 = document.getElementById('setuju1').checked;
        const setuju2 = document.getElementById('setuju2').checked;
        const setuju3 = document.getElementById('setuju3').checked;
        if (!setuju1 || !setuju2 || !setuju3) {
            document.getElementById('err-setuju').style.display = 'block';
            valid = false;
        }

        // Cek durasi (required sudah menangani, tapi pastikan)
        if (!durasiSelect.value) {
            document.getElementById('err-durasi').style.display = 'block';
            durasiSelect.classList.add('invalid');
            valid = false;
        }

        // Cek metode
        const metode = document.getElementById('metode');
        if (!metode.value) {
            document.getElementById('err-metode').style.display = 'block';
            metode.classList.add('invalid');
            valid = false;
        }

        if (!valid) {
            e.preventDefault();
            // Scroll ke error pertama
            const firstError = document.querySelector('.field-error[style*="block"]');
            if (firstError) firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
        // Jika valid, form akan tersubmit normal
    });

    // Toggle profile dropdown
    function toggleProfileDropdown(event) {
        event.stopPropagation();
        document.getElementById('avatarWrap').classList.toggle('open');
    }

    document.addEventListener('click', function(e) {
        const wrap = document.getElementById('avatarWrap');
        if (wrap && !wrap.contains(e.target)) {
            wrap.classList.remove('open');
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.getElementById('avatarWrap')?.classList.remove('open');
        }
    });

   
   : @if(session('success'))@endif
 
</script>
<!-- MODAL NOTIF BLOKIR -->
<div id="modal-blokir" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.45); z-index:9999; align-items:center; justify-content:center;">
  <div style="background:white; border-radius:14px; padding:36px 32px; max-width:400px; width:90%; text-align:center; box-shadow:0 20px 60px rgba(0,0,0,0.2);">
    <div style="font-size:42px; margin-bottom:14px;">⚠️</div>
    <h3 style="font-size:18px; font-weight:800; color:#111; margin-bottom:10px;">Tidak Dapat Meminjam</h3>
    <p style="font-size:14px; color:#666; line-height:1.6; margin-bottom:24px;" id="modal-blokir-pesan"></p>
    <button onclick="document.getElementById('modal-blokir').style.display='none'" 
      style="padding:10px 32px; background:#337047; color:white; border:none; border-radius:8px; font-size:14px; font-weight:700; cursor:pointer; font-family:inherit;">
      Mengerti
    </button>
  </div>
</div>

@if(session('error'))
<script>
    document.getElementById('modal-blokir-pesan').textContent = "{{ session('error') }}";
    document.getElementById('modal-blokir').style.display = 'flex';
</script>
@endif
</body>
</html>