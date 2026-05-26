<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PICEK - Tulis Ulasan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --green-primary: #337047;
            --green-dark: #256239;
            --green-footer: #28543c;
            --white: #ffffff;
            --text-dark: #111111;
            --text-muted: #666666;
            --border: #e2e8e4;
            --card-shadow: 0 10px 28px rgba(18,43,26,0.1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: "Plus Jakarta Sans", system-ui, sans-serif;
            background: linear-gradient(180deg, #ffffff 0%, #f8faf7 100%);
            color: var(--text-dark);
            min-height: 100vh;
        }

        /* ── NAVBAR ── */
        .navbar {
            background: var(--green-primary);
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 40px;
            color: white;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .navbar-logo { display: flex; align-items: center; gap: 12px; font-weight: 800; font-size: 20px; text-decoration: none; color: white; }
        .logo-placeholder { width: 40px; height: 40px; background: rgba(255,255,255,0.2); border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 10px; overflow: hidden; }
        .logo-placeholder img { width: 100%; height: 100%; object-fit: contain; }
        .nav-links { display: flex; gap: 8px; }
        .nav-links a { padding: 8px 16px; border-radius: 6px; font-size: 14px; color: white; text-decoration: none; transition: 0.2s; }
        .nav-links a:hover { background: rgba(255,255,255,0.1); }
        .nav-links a.active { background: white; color: var(--green-primary); font-weight: 600; }
        .nav-right { display: flex; align-items: center; gap: 12px; }
        .nav-avatar-wrap { position: relative; cursor: pointer; display: flex; align-items: center; gap: 8px; }
        .nav-avatar { width: 40px; height: 40px; border-radius: 50%; background: #D9D9D9; border: 2px solid rgba(255,255,255,0.5); display: flex; align-items: center; justify-content: center; font-size: 11px; color: #888; overflow: hidden; }
        .nav-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .nav-chevron { display: flex; align-items: center; }
        .dropdown-menu { display: none; position: absolute; top: 52px; right: 0; background: white; border-radius: 8px; box-shadow: 0 6px 20px rgba(0,0,0,0.15); min-width: 180px; overflow: hidden; z-index: 999; }
        .nav-avatar-wrap.open .dropdown-menu { display: block; }
        .dropdown-menu a, .dropdown-menu button { display: flex; align-items: center; gap: 10px; width: 100%; padding: 12px 18px; font-size: 14px; color: #333; text-decoration: none; transition: 0.15s; border: none; background: white; cursor: pointer; text-align: left; font-family: inherit; }
        .dropdown-menu a:hover, .dropdown-menu button:hover { background: #f0f8f3; color: var(--green-primary); }
        .dropdown-menu .danger { color: #e53935; }
        .dropdown-menu .danger:hover { background: #fff5f5; color: #e53935; }

        /* ── HERO STRIP ── */
        .hero-strip {
            background: linear-gradient(180deg, var(--green-primary) 0%, #3c7b52 100%);
            padding: 28px 40px;
            color: white;
        }
        .hero-strip .breadcrumb {
            font-size: 13px;
            opacity: 0.75;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .hero-strip .breadcrumb a { color: white; text-decoration: none; opacity: 0.8; }
        .hero-strip .breadcrumb a:hover { opacity: 1; }
        .hero-strip h1 { font-size: 22px; font-weight: 800; margin-top: 8px; }

        /* ── MAIN LAYOUT ── */
        .page-wrap {
            max-width: 960px;
            margin: 48px auto;
            padding: 0 40px 80px;
        }

        /* ── CARD UTAMA ── */
        .card-main {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(135deg, var(--green-primary) 0%, #3c7b52 100%);
            padding: 24px 32px;
            color: white;
        }
        .card-header p { font-size: 12px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; opacity: 0.8; margin-bottom: 4px; }
        .card-header h2 { font-size: 20px; font-weight: 800; }

        .card-body { padding: 32px; }

        /* ── BUKU INFO ── */
        .buku-info {
            display: flex;
            gap: 24px;
            align-items: flex-start;
            margin-bottom: 32px;
            padding-bottom: 32px;
            border-bottom: 1px solid var(--border);
        }

        .buku-cover {
            width: 120px;
            height: 170px;
            border-radius: 8px;
            background: #D9D9D9;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            color: #888;
            overflow: hidden;
            box-shadow: 2px 4px 14px rgba(0,0,0,0.16);
        }
        .buku-cover img { width: 100%; height: 100%; object-fit: cover; display: block; }

        .buku-meta { flex: 1; }
        .buku-meta h3 { font-size: 20px; font-weight: 800; color: var(--text-dark); margin-bottom: 4px; }
        .buku-meta .author { font-size: 14px; color: var(--text-muted); margin-bottom: 20px; }

        .rating-label { font-size: 13px; font-weight: 700; color: var(--green-primary); margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.06em; }
        .stars-wrap { display: flex; gap: 6px; }
        .star {
            font-size: 32px;
            color: #d1d5db;
            cursor: pointer;
            user-select: none;
            transition: color 0.15s, transform 0.1s;
            line-height: 1;
        }
        .star:hover { transform: scale(1.1); }
        .star.hovered, .star.active { color: #f59e0b; text-shadow: 0 0 8px rgba(245,158,11,0.4); }

        /* ── PANDUAN ── */
        .panduan {
            background: #f0f7f3;
            border: 1px solid #c8e6d4;
            border-radius: 10px;
            padding: 16px 20px;
            margin-bottom: 28px;
        }
        .panduan p { font-size: 12px; font-weight: 700; color: var(--green-primary); text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 10px; }
        .panduan ul { list-style: none; display: flex; flex-direction: column; gap: 6px; }
        .panduan ul li { font-size: 13px; color: #444; display: flex; gap: 8px; align-items: flex-start; }
        .panduan ul li::before { content: "✓"; color: var(--green-primary); font-weight: 700; flex-shrink: 0; margin-top: 1px; }

        /* ── TEXTAREA ── */
        .textarea-wrap {
            position: relative;
            margin-bottom: 28px;
        }
        .textarea-wrap label { display: block; font-size: 13px; font-weight: 700; color: var(--text-dark); margin-bottom: 8px; }
        .textarea-wrap textarea {
            width: 100%;
            height: 140px;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 14px 16px;
            font-size: 14px;
            font-family: inherit;
            color: var(--text-dark);
            background: #fafcfb;
            resize: none;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .textarea-wrap textarea:focus { border-color: var(--green-primary); box-shadow: 0 0 0 3px rgba(51,112,71,0.1); background: white; }
        .word-counter { font-size: 12px; color: var(--text-muted); text-align: right; margin-top: 6px; }

        /* ── ACTIONS ── */
        .actions { display: flex; gap: 12px; align-items: center; }
        .btn-kirim {
            padding: 12px 32px;
            background: var(--green-primary);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
        }
        .btn-kirim:hover { background: var(--green-dark); transform: translateY(-1px); }
        .btn-kirim:active { transform: translateY(0); }
        .btn-batal {
            padding: 12px 32px;
            background: none;
            color: var(--green-primary);
            border: 1.5px solid var(--green-primary);
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: 0.2s;
        }
        .btn-batal:hover { background: #f0f7f3; }

        /* ── FOOTER ── */
        .footer { background: var(--green-footer); color: white; padding: 48px 40px 24px; }
        .footer-inner { max-width: 1100px; margin: 0 auto; }
        .footer-col h4 { font-size: 15px; font-weight: 700; margin-bottom: 14px; }
        .footer-col p, .footer-col a { font-size: 13px; opacity: 0.8; line-height: 1.6; display: block; margin-bottom: 6px; color: white; text-decoration: none; }
        .footer-socials { display: flex; gap: 12px; margin-top: 16px; }
        .social-icon { width: 34px; height: 34px; background: rgba(255,255,255,0.15); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 600; cursor: pointer; transition: 0.2s; }
        .social-icon:hover { background: rgba(255,255,255,0.25); }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,0.15); padding-top: 20px; font-size: 13px; opacity: 0.6; text-align: center; margin-top: 32px; }

        @media (max-width: 720px) {
            .navbar { padding: 0 20px; }
            .nav-links { display: none; }
            .page-wrap { padding: 0 16px 60px; margin-top: 32px; }
            .card-body { padding: 20px; }
            .buku-info { flex-direction: column; align-items: center; text-align: center; }
            .actions { flex-direction: column; }
            .btn-kirim, .btn-batal { width: 100%; text-align: center; justify-content: center; }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<header class="navbar">
    <a class="navbar-logo" href="{{ url('beranda') }}">
        <div class="logo-placeholder">
            <img src="{{ asset('img/logo-PICEK-dengan-buku-terbuka-1.png') }}" alt="PICEK" onerror="this.style.display='none'">
        </div>
        PICEK
    </a>
    <nav class="nav-links">
        <a href="{{ url('beranda') }}">Beranda</a>
        <a href="{{ url('ulasan') }}" class="active">Ulasan</a>
    
        <a href="{{ url('buku') }}">Buku</a>
        <a href="#tentang">Tentang Kami</a>
        <a href="#kontak">Kontak</a>
    </nav>
    <div class="nav-right">
        <div class="nav-avatar-wrap" id="avatarWrap" onclick="toggleProfileDropdown(event)">
            <div class="nav-avatar">
                @auth
                    @if(auth()->user()->photo)
                        <img src="{{ asset('storage/'.auth()->user()->photo) }}" alt="foto">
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
            <div class="dropdown-menu">
                <a href="{{ route('profile') }}">Profil Saya</a>
                <button onclick="window.location.href='{{ route('profile') }}'">Edit Profil</button>
                <a href="{{ route('profilenotif') }}">Notifikasi</a>
                <button class="danger" onclick="document.getElementById('logout-form').submit()">Keluar</button>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
            </div>
        </div>
    </div>
</header>

<!-- HERO STRIP -->
<div class="hero-strip">
    <div class="breadcrumb">
        <a href="{{ url('ulasan') }}">Ulasan</a>
        <span>›</span>
        <span>Tulis Ulasan</span>
    </div>
    <h1>Tulis Ulasan Buku</h1>
</div>

<!-- MAIN -->
<div class="page-wrap">
    <div class="card-main">
        <div class="card-header">
            <p>Koleksi Buku</p>
            <h2>{{ $buku->judul }}</h2>
        </div>

        <div class="card-body">
            <form id="formUlasan" action="{{ route('ulasan.store') }}" method="POST">
                @csrf
                <input type="hidden" name="buku_id" value="{{ $buku->id }}">
                <input type="hidden" name="rating" id="ratingInput" value="0">

                <!-- INFO BUKU -->
                <div class="buku-info">
                    <div class="buku-cover">
                        @if($buku->cover)
                            <img src="{{ asset('storage/'.$buku->cover) }}" alt="Cover">
                        @else
                            Cover Buku
                        @endif
                    </div>
                    <div class="buku-meta">
                        <h3>{{ $buku->judul }}</h3>
                        <p class="author">oleh {{ $buku->penulis }}</p>
                        <p class="rating-label">Berikan Rating</p>
                        <div class="stars-wrap" id="stars">
                            <span class="star" data-v="1">★</span>
                            <span class="star" data-v="2">★</span>
                            <span class="star" data-v="3">★</span>
                            <span class="star" data-v="4">★</span>
                            <span class="star" data-v="5">★</span>
                        </div>
                    </div>
                </div>

                <!-- PANDUAN -->
                <div class="panduan">
                    <p>Panduan Menulis Ulasan</p>
                    <ul>
                        <li><b>Jujur dan Objektif:</b> Sampaikan pengalaman baca kamu apa adanya.</li>
                        <li><b>Fokus pada Konten:</b> Bahas alur, penokohan, atau gaya bahasa.</li>
                        <li><b>Bahasa Sopan:</b> Hindari kata kasar atau mengandung unsur SARA.</li>
                    </ul>
                </div>

                <!-- TEXTAREA -->
                <div class="textarea-wrap">
                    <label for="ulasan">Ulasan Kamu</label>
                    <textarea name="komentar" id="ulasan" placeholder="Tulis ulasan maksimal 200 kata..."></textarea>
                    <div class="word-counter" id="counter">0 / 200 kata</div>
                </div>

                <!-- ACTIONS -->
                <div class="actions">
                    <button type="button" class="btn-kirim" onclick="kirimUlasan()">Kirim Ulasan</button>
                    <button type="button" class="btn-batal" onclick="window.history.back()">Batal</button>
                </div>

            </form>
        </div>
    </div>
</div>
<!-- TENTANG KAMI -->
<section style="background:#416251; padding:80px 40px; color:white;" id="tentang">
    <div style="max-width:1100px; margin:0 auto; display:flex; gap:60px; align-items:center; flex-wrap:wrap;">
        <div style="flex:1; min-width:300px;">
            <h2 style="font-size:32px; margin-bottom:20px; font-weight:800;">Tentang PICEK</h2>
            <p style="font-size:16px; line-height:1.8; opacity:0.9;">PICEK (Perpustakaan Indonesia dan Cek Eksistensi Karya) adalah platform literasi yang membantu masyarakat menemukan, mengeksplorasi, dan mengakses berbagai buku dengan lebih mudah. Kami menghadirkan informasi buku, ulasan dari pembaca, serta layanan peminjaman dalam satu sistem yang terintegrasi.</p>
        </div>
        <div style="width:340px; height:340px; background:rgba(255,255,255,0.1); border-radius:20px; display:flex; align-items:center; justify-content:center; border:1px dashed rgba(255,255,255,0.3); font-size:14px; opacity:0.7;">
            Ilustrasi Literasi
        </div>
    </div>
</section>
<!-- FOOTER -->
<div class="footer" id="kontak">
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
</div>

<script>
    // ── BINTANG ──
    const stars = document.querySelectorAll('.star');
    let rating = 0;

    stars.forEach(star => {
        star.addEventListener('mouseover', () => {
            const val = parseInt(star.getAttribute('data-v'));
            stars.forEach(s => s.classList.toggle('hovered', parseInt(s.getAttribute('data-v')) <= val));
        });
        star.addEventListener('mouseout', () => {
            stars.forEach(s => {
                s.classList.remove('hovered');
                s.classList.toggle('active', parseInt(s.getAttribute('data-v')) <= rating);
            });
        });
        star.addEventListener('click', () => {
            rating = parseInt(star.getAttribute('data-v'));
            stars.forEach(s => s.classList.toggle('active', parseInt(s.getAttribute('data-v')) <= rating));
        });
    });

    // ── COUNTER KATA ──
    const textarea = document.getElementById('ulasan');
    const counter = document.getElementById('counter');

    textarea.addEventListener('input', () => {
        let words = textarea.value.trim().split(/\s+/).filter(w => w.length > 0);
        if (words.length > 200) {
            textarea.value = words.slice(0, 200).join(' ');
            words = words.slice(0, 200);
        }
        counter.textContent = (textarea.value.trim() === '' ? 0 : words.length) + ' / 200 kata';
    });

    // ── KIRIM ──
   function kirimUlasan() {
    if (rating === 0) {
        alert("Harap berikan rating bintang terlebih dahulu!");
        return;
    }
    if (textarea.value.trim() === "") {
        alert("Ulasan tidak boleh kosong!");
        return;
    }
    document.getElementById('ratingInput').value = rating;

    // Kirim form via fetch supaya popup bisa muncul
    const form = document.getElementById('formUlasan');
    const formData = new FormData(form);

    fetch(form.action, {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: formData
    })
    .then(res => {
        if (res.ok || res.redirected) {
            // Tampilkan popup
            const overlay = document.getElementById('popupOverlay');
            overlay.style.display = 'flex';
        } else {
            alert('Gagal mengirim ulasan. Coba lagi.');
        }
    })
    .catch(() => {
        alert('Gagal mengirim ulasan. Coba lagi.');
    });
}

function tutupPopup() {
    document.getElementById('popupOverlay').style.display = 'none';
    window.location.href = "{{ url('ulasan') }}";
}

    // ── DROPDOWN ──
    function toggleProfileDropdown(event) {
        event.stopPropagation();
        document.getElementById('avatarWrap').classList.toggle('open');
    }
    document.addEventListener('click', function(e) {
        const wrap = document.getElementById('avatarWrap');
        if (wrap && !wrap.contains(e.target)) wrap.classList.remove('open');
    });
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') document.getElementById('avatarWrap')?.classList.remove('open');
    });
</script>
<!-- POPUP SUKSES -->
<div id="popupOverlay" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">
    <div style="background:white; border-radius:16px; padding:40px 36px; max-width:400px; width:90%; text-align:center; box-shadow:0 20px 60px rgba(0,0,0,0.2);">
<div style="width:64px; height:64px; background:#337047; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 20px;">
    <svg width="28" height="28" viewBox="0 0 24 24" fill="none">
        <path d="M5 13l4 4L19 7" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
</div>
        <h3 style="font-size:20px; font-weight:800; color:#111; margin-bottom:8px;">Ulasan Terkirim!</h3>
        <p style="font-size:14px; color:#666; line-height:1.6; margin-bottom:28px;">Ulasan kamu sedang menunggu persetujuan admin. Terima kasih sudah berkontribusi!</p>
        <button onclick="tutupPopup()" style="width:100%; padding:12px; background:#337047; color:white; border:none; border-radius:8px; font-size:14px; font-weight:700; cursor:pointer; font-family:inherit;">Oke</button>
    </div>
</div>
</body>
</html>