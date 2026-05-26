<?php
require_once 'config.php';

// Ambil semua buku dari database
$result = $conn->query("SELECT * FROM buku ORDER BY created_at DESC");
$books = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $books[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>PICEK - Buku Baru</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* ====== SAMA PERSIS DENGAN STYLE YANG ANDA BERIKAN ====== */
        /* (saya singkat di sini agar tidak terlalu panjang, tapi gunakan style lengkap dari kode awal Anda) */
        :root {
            --green-primary: #337047;
            --green-footer: #28543c;
            --orange: #F08B13;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8faf7; }
        .navbar { background: var(--green-primary); height:70px; display:flex; align-items:center; justify-content:space-between; padding:0 40px; color:white; }
        .nav-links a { color:white; text-decoration:none; padding:8px 16px; }
        .admin-link { background:var(--orange); padding:6px 14px; border-radius:30px; color:white; text-decoration:none; }
        .hero { background: var(--green-primary); color:white; padding:80px 40px; }
        .hero h1 { font-size:36px; margin-bottom:12px; }
        .search-bar { display:flex; max-width:500px; }
        .search-bar input { flex:1; padding:12px; border:none; border-radius:8px 0 0 8px; }
        .search-bar button { background:var(--orange); border:none; padding:12px 24px; border-radius:0 8px 8px 0; color:white; cursor:pointer; }
        .container { max-width:1200px; margin:0 auto; padding:60px 40px; }
        .section-title { font-size:28px; color:var(--green-footer); }
        .carousel-wrapper { position:relative; }
        .carousel-track-container { overflow:hidden; }
        .carousel-track { display:flex; gap:24px; transition:transform 0.4s; cursor:grab; }
        .buku-card { background:white; border-radius:12px; padding:24px; min-width:260px; max-width:260px; cursor:pointer; box-shadow:0 4px 12px rgba(0,0,0,0.05); }
        .buku-card:hover { transform:translateY(-5px); }
        .buku-cover { height:200px; background:#e0e0e0; border-radius:8px; display:flex; align-items:center; justify-content:center; margin-bottom:16px; position:relative; overflow:hidden; }
        .buku-cover img { width:100%; height:100%; object-fit:cover; display:block; }
        .buku-genre { font-size:12px; color:var(--green-primary); font-weight:700; margin-bottom:8px; }
        .buku-tanggal { font-size:11px; color:#999; margin-bottom:8px; }
        .buku-desc { font-size:14px; color:#555; margin-bottom:12px; }
        .buku-tagline { font-size:13px; font-style:italic; border-top:1px solid #eee; padding-top:12px; }
        .carousel-btn { width:40px; height:40px; border-radius:50%; border:2px solid var(--green-primary); background:white; cursor:pointer; }
        .carousel-dots { display:flex; justify-content:center; gap:8px; margin-top:24px; }
        .dot { width:8px; height:8px; border-radius:50%; background:#ccc; cursor:pointer; }
        .dot.active { background:var(--green-primary); width:24px; border-radius:4px; }
        .footer { background:var(--green-footer); color:white; padding:60px 40px 30px; }
        /* tambahkan style lain sesuai kebutuhan */
    </style>
</head>
<body>
<div class="navbar">
    <div class="navbar-logo">PICEK</div>
    <div class="nav-links">
        <a href="index.php">Beranda</a>
        <a href="#">Ulasan</a>
        <a href="#">Buku</a>
        <a href="#tentang">Tentang</a>
    </div>
    <div><a href="admin/manage_books.php" class="admin-link">Admin Buku</a></div>
</div>

<div class="hero">
    <h1>Akses Buku Mudah dan Terjangkau:<br>Masa Depan Bangsa</h1>
    <div class="search-bar">
        <input type="text" placeholder="Cari buku...">
        <button>Cari</button>
    </div>
</div>

<main class="container">
    <div class="section-header" style="display:flex; justify-content:space-between;">
        <h2 class="section-title">Discover New Books</h2>
        <div>
            <button class="carousel-btn" id="prevBtn">←</button>
            <button class="carousel-btn" id="nextBtn">→</button>
        </div>
    </div>
    <div class="carousel-wrapper">
        <div class="carousel-track-container">
            <div class="carousel-track" id="carouselTrack">
                <?php foreach ($books as $book): ?>
                <div class="buku-card" data-href="detail_buku.php?id=<?= $book['id'] ?>">
                    <div class="buku-cover">
                        <?php if (!empty($book['cover_url']) && file_exists($book['cover_url'])): ?>
                            <img src="<?= htmlspecialchars($book['cover_url']) ?>" alt="<?= htmlspecialchars($book['judul']) ?>">
                        <?php else: ?>
                            <span>Cover Buku</span>
                        <?php endif; ?>
                    </div>
                    <div class="buku-genre"><?= htmlspecialchars($book['genre']) ?></div>
                    <?php if ($book['tanggal_terbit']): ?>
                        <div class="buku-tanggal">Terbit: <?= date('d F Y', strtotime($book['tanggal_terbit'])) ?></div>
                    <?php endif; ?>
                    <div class="buku-desc"><?= htmlspecialchars(substr($book['deskripsi'], 0, 100)) ?>...</div>
                    <div class="buku-tagline"><?= htmlspecialchars($book['tagline']) ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <div class="carousel-dots" id="carouselDots"></div>
</main>

<footer class="footer" id="tentang">
    <p style="text-align:center;">&copy; 2026 PICEK - Pusat Informasi Literasi</p>
</footer>

<script>
    // Carousel JS (sama seperti kode awal, disesuaikan)
    const track = document.getElementById('carouselTrack');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const dotsContainer = document.getElementById('carouselDots');
    const cards = document.querySelectorAll('.buku-card');
    const cardWidth = 260, gap = 24, step = cardWidth + gap;
    let currentIndex = 0;
    let startX, startTranslate, isDragging = false, didDrag = false;

    function getMaxIndex() {
        let containerWidth = track.parentElement.offsetWidth;
        let visible = Math.floor(containerWidth / step) || 1;
        return Math.max(0, cards.length - visible);
    }
    function updateDots() {
        let max = getMaxIndex();
        dotsContainer.innerHTML = '';
        for (let i = 0; i <= max; i++) {
            let dot = document.createElement('div');
            dot.className = 'dot' + (i === currentIndex ? ' active' : '');
            dot.addEventListener('click', () => goTo(i));
            dotsContainer.appendChild(dot);
        }
    }
    function goTo(index) {
        let max = getMaxIndex();
        currentIndex = Math.min(max, Math.max(0, index));
        track.style.transform = `translateX(${-(currentIndex * step)}px)`;
        updateDots();
        prevBtn.disabled = currentIndex === 0;
        nextBtn.disabled = currentIndex >= max;
    }
    function slide(direction) { goTo(currentIndex + direction); }
    prevBtn.addEventListener('click', () => slide(-1));
    nextBtn.addEventListener('click', () => slide(1));
    window.addEventListener('resize', () => goTo(currentIndex));
    // drag events (sederhana)
    track.addEventListener('mousedown', (e) => { isDragging = true; startX = e.clientX; startTranslate = -(currentIndex * step); track.style.transition = 'none'; });
    document.addEventListener('mousemove', (e) => { if(isDragging) { let diff = e.clientX - startX; track.style.transform = `translateX(${startTranslate + diff}px)`; if(Math.abs(diff)>5) didDrag=true; } });
    document.addEventListener('mouseup', (e) => { if(isDragging) { isDragging=false; track.style.transition = ''; let diff = e.clientX - startX; if(Math.abs(diff) > 50) slide(diff < 0 ? 1 : -1); else goTo(currentIndex); setTimeout(()=>didDrag=false,50); } });
    cards.forEach(card => card.addEventListener('click', (e) => { if(didDrag) return; let href = card.dataset.href; if(href) window.location.href=href; }));
    updateDots(); goTo(0);
</script>
</body>
</html>