<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PICEK – Perpustakaan Indonesia dan Cek Eksistensi Karya</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&family=Lora:ital,wght@0,600;1,600&display=swap" rel="stylesheet">

  <style>
    :root {
      --green-primary: #337047;
      --green-dark:    #256239;
      --green-mid:     #3c7b52;
      --green-soft:    #eef5f0;
      --green-footer:  #28543c;
      --green-accent:  #4d9966;
      --orange:        #f58220;
      --white:         #ffffff;
      --text-dark:     #111111;
      --text-body:     #3a3a3a;
      --text-muted:    #666666;
      --text-light:    rgba(255,255,255,0.78);
      --border:        #dde8e0;
      --card-shadow:   0 10px 32px rgba(18,43,26,0.10);
    }

    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

    html { scroll-behavior: smooth; }

    body {
      font-family: "Plus Jakarta Sans", system-ui, sans-serif;
      background: #fff;
      color: var(--text-dark);
      overflow-x: hidden;
    }

    a { text-decoration: none; color: inherit; }
    img { display: block; max-width: 100%; }

    /* ==============================
       NAVBAR
    ============================== */
    .navbar {
      background: var(--green-primary);
      height: 70px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 24px;
      padding: 0 60px;
      color: var(--white);
      position: sticky;
      top: 0;
      z-index: 300;
      box-shadow: 0 2px 14px rgba(0,0,0,0.18);
    }

    .navbar-logo { display: flex; align-items: center; gap: 12px; }
    .navbar-logo img { height: 40px; width: auto; object-fit: contain; }
    .logo-text { display: flex; flex-direction: column; }
    .logo-text strong { font-size: 18px; font-weight: 800; }
    .logo-text small { font-size: 9px; color: rgba(255,255,255,0.72); max-width: 180px; line-height: 1.4; }

    .nav-links { display: flex; gap: 2px; }
    .nav-links a {
      color: rgba(255,255,255,0.88);
      font-size: 14px;
      font-weight: 500;
      padding: 8px 14px;
      border-radius: 8px;
      transition: background .18s, color .18s;
      white-space: nowrap;
    }
    .nav-links a:hover { background: rgba(255,255,255,0.12); color: #fff; }
    .nav-links a.active { background: #fff; color: var(--green-primary); font-weight: 700; }

    .nav-right { display: flex; gap: 10px; }
    .btn-daftar {
      padding: 8px 20px;
      border: 1.5px solid rgba(255,255,255,0.6);
      background: transparent;
      color: #fff;
      border-radius: 8px;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      transition: .18s;
      font-family: inherit;
    }
    .btn-daftar:hover { border-color: #fff; background: rgba(255,255,255,0.1); }
    .btn-masuk {
      padding: 8px 20px;
      border: none;
      background: #fff;
      color: var(--green-primary);
      border-radius: 8px;
      font-size: 13px;
      font-weight: 700;
      cursor: pointer;
      transition: .18s;
      font-family: inherit;
    }
    .btn-masuk:hover { opacity: .88; }

    /* ==============================
       HERO
    ============================== */
    .hero {
      background: linear-gradient(135deg, var(--green-primary) 0%, #2a6040 55%, #1e4d32 100%);
      min-height: 88vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 80px 60px;
      position: relative;
      overflow: hidden;
    }

    .hero::before {
      content: "";
      position: absolute;
      width: 600px; height: 600px;
      border-radius: 50%;
      border: 1px solid rgba(255,255,255,0.08);
      top: -160px; right: -100px;
      pointer-events: none;
    }
    .hero::after {
      content: "";
      position: absolute;
      width: 360px; height: 360px;
      border-radius: 50%;
      border: 1px solid rgba(255,255,255,0.06);
      bottom: -80px; left: -60px;
      pointer-events: none;
    }

    .hero-inner {
      max-width: 760px;
      width: 100%;
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      position: relative;
      z-index: 1;
    }

    .hero-text { width: 100%; color: #fff; }
    .hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: rgba(255,255,255,0.14);
      border: 1px solid rgba(255,255,255,0.22);
      border-radius: 100px;
      padding: 6px 16px;
      font-size: 12px;
      font-weight: 600;
      letter-spacing: 0.06em;
      color: rgba(255,255,255,0.9);
      margin-bottom: 28px;
    }
    .hero-badge span { width: 6px; height: 6px; border-radius: 50%; background: #6deba0; display: block; }

    .hero-text h1 {
      font-family: "Lora", Georgia, serif;
      font-size: clamp(32px, 4.5vw, 56px);
      font-weight: 600;
      line-height: 1.18;
      margin-bottom: 22px;
      color: #fff;
    }
    .hero-text h1 em { font-style: italic; color: #a3f0c0; }

    .hero-text p {
      font-size: 16px;
      line-height: 1.75;
      color: rgba(255,255,255,0.82);
      max-width: 560px;
      margin: 0 auto 36px;
    }

    .hero-cta { display: flex; gap: 14px; flex-wrap: wrap; justify-content: center; }
    .cta-primary {
      padding: 14px 32px;
      background: var(--orange);
      color: #fff;
      border: none;
      border-radius: 10px;
      font-size: 15px;
      font-weight: 700;
      cursor: pointer;
      transition: .2s;
      font-family: inherit;
    }
    .cta-primary:hover { background: #e0721a; transform: translateY(-1px); }
    .cta-secondary {
      padding: 14px 32px;
      background: rgba(255,255,255,0.12);
      color: #fff;
      border: 1.5px solid rgba(255,255,255,0.35);
      border-radius: 10px;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      transition: .2s;
      font-family: inherit;
    }
    .cta-secondary:hover { background: rgba(255,255,255,0.2); }

    /* ==============================
       SEARCH BAR
    ============================== */
    .search-section {
      background: var(--green-soft);
      padding: 36px 60px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-bottom: 1px solid var(--border);
    }
    .search-wrap {
      max-width: 700px;
      width: 100%;
      display: flex;
      gap: 0;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 20px rgba(51,112,71,0.14);
    }
    .search-wrap select {
      padding: 14px 18px;
      border: none;
      background: #fff;
      font-family: inherit;
      font-size: 13px;
      font-weight: 600;
      color: var(--text-dark);
      border-right: 1px solid var(--border);
      cursor: pointer;
      outline: none;
    }
    .search-wrap input {
      flex: 1;
      padding: 14px 18px;
      border: none;
      font-family: inherit;
      font-size: 14px;
      outline: none;
      color: var(--text-dark);
    }
    .search-wrap button {
      padding: 14px 28px;
      background: var(--orange);
      color: #fff;
      border: none;
      font-family: inherit;
      font-size: 14px;
      font-weight: 700;
      cursor: pointer;
      transition: .18s;
    }
    .search-wrap button:hover { background: #e0721a; }

    /* ==============================
       STATS STRIP
    ============================== */
    .stats-strip {
      background: var(--green-primary);
      padding: 40px 60px;
      display: flex;
      justify-content: center;
      gap: 0;
    }
    .stat-item {
      flex: 1;
      max-width: 220px;
      text-align: center;
      color: #fff;
      padding: 0 24px;
      position: relative;
    }
    .stat-item + .stat-item::before {
      content: "";
      position: absolute;
      left: 0; top: 10%; height: 80%;
      width: 1px;
      background: rgba(255,255,255,0.2);
    }
    .stat-item strong { display: block; font-size: 36px; font-weight: 800; line-height: 1; margin-bottom: 8px; }
    .stat-item span { font-size: 13px; color: rgba(255,255,255,0.75); font-weight: 500; }

    /* ==============================
       FITUR / LAYANAN
    ============================== */
    .section {
      padding: 88px 60px;
      max-width: 1200px;
      margin: 0 auto;
    }

    .section-label {
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--green-primary);
      margin-bottom: 10px;
    }
    .section-heading {
      font-family: "Lora", Georgia, serif;
      font-size: clamp(24px, 3vw, 38px);
      font-weight: 600;
      color: var(--text-dark);
      line-height: 1.25;
      margin-bottom: 14px;
    }
    .section-sub {
      font-size: 16px;
      color: var(--text-muted);
      line-height: 1.7;
      max-width: 520px;
      margin-bottom: 56px;
    }

    .fitur-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
    }

    .fitur-card {
      background: #fff;
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 32px 28px;
      transition: transform .2s, box-shadow .2s;
      position: relative;
      overflow: hidden;
    }
    .fitur-card::after {
      content: "";
      position: absolute;
      bottom: 0; left: 0; right: 0;
      height: 3px;
      background: var(--green-primary);
      transform: scaleX(0);
      transform-origin: left;
      transition: transform .25s ease;
    }
    .fitur-card:hover { transform: translateY(-4px); box-shadow: var(--card-shadow); }
    .fitur-card:hover::after { transform: scaleX(1); }

    .fitur-icon {
      width: 54px; height: 54px;
      border-radius: 14px;
      background: var(--green-soft);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 26px;
      margin-bottom: 20px;
    }
    .fitur-card h3 { font-size: 17px; font-weight: 700; margin-bottom: 10px; color: var(--text-dark); }
    .fitur-card p { font-size: 14px; color: var(--text-muted); line-height: 1.7; }

    /* ==============================
       CARA KERJA
    ============================== */
    .cara-kerja-wrap {
      background: var(--green-soft);
      padding: 88px 60px;
    }
    .cara-kerja-inner { max-width: 1100px; margin: 0 auto; }

    .steps {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 0;
      position: relative;
      margin-top: 56px;
    }
    .steps::before {
      content: "";
      position: absolute;
      top: 36px;
      left: calc(12.5%);
      right: calc(12.5%);
      height: 2px;
      background: linear-gradient(90deg, var(--green-primary), var(--green-accent));
      z-index: 0;
    }

    .step {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      padding: 0 16px;
      position: relative;
      z-index: 1;
    }
    .step-num {
      width: 72px; height: 72px;
      border-radius: 50%;
      background: var(--green-primary);
      color: #fff;
      font-size: 22px;
      font-weight: 800;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 20px;
      box-shadow: 0 6px 20px rgba(51,112,71,0.3);
      flex-shrink: 0;
    }
    .step h4 { font-size: 15px; font-weight: 700; margin-bottom: 8px; color: var(--text-dark); }
    .step p { font-size: 13px; color: var(--text-muted); line-height: 1.65; }

    /* ==============================
       KOLEKSI HIGHLIGHT
    ============================== */
    .koleksi-section {
      padding: 88px 60px;
      max-width: 1200px;
      margin: 0 auto;
    }

    .kategori-tabs {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      margin-bottom: 40px;
    }
    .kategori-tabs button {
      padding: 9px 22px;
      border-radius: 100px;
      border: 1.5px solid var(--border);
      background: #fff;
      color: var(--text-muted);
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      transition: .18s;
      font-family: inherit;
    }
    .kategori-tabs button:hover { border-color: var(--green-primary); color: var(--green-primary); }
    .kategori-tabs button.active {
      background: var(--green-primary);
      border-color: var(--green-primary);
      color: #fff;
    }

    .buku-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 22px;
    }
    .buku-card {
      background: #fff;
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 20px 16px 18px;
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      transition: transform .2s, box-shadow .2s;
      box-shadow: 0 4px 16px rgba(18,43,26,0.06);
    }
    .buku-card:hover { transform: translateY(-4px); box-shadow: var(--card-shadow); }

    .buku-cover {
      width: 120px; height: 170px;
      border-radius: 8px;
      background: #d9d9d9;
      margin-bottom: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 11px;
      color: #999;
      box-shadow: 2px 4px 12px rgba(0,0,0,0.12);
      overflow: hidden;
      flex-shrink: 0;
    }
    .buku-cover img { width: 100%; height: 100%; object-fit: cover; }
    .buku-cat {
      font-size: 10px;
      font-weight: 700;
      color: var(--green-primary);
      letter-spacing: 0.08em;
      text-transform: uppercase;
      margin-bottom: 6px;
    }
    .buku-title {
      font-size: 13px;
      font-weight: 700;
      color: var(--text-dark);
      line-height: 1.4;
      margin-bottom: 6px;
      min-height: 40px;
    }
    .buku-author { font-size: 11px; color: var(--text-muted); margin-bottom: 14px; }
    .buku-pinjam {
      width: 100%;
      padding: 9px 0;
      background: var(--green-primary);
      color: #fff;
      border: none;
      border-radius: 8px;
      font-size: 12px;
      font-weight: 700;
      cursor: pointer;
      transition: .18s;
      font-family: inherit;
      margin-top: auto;
    }
    .buku-pinjam:hover { background: var(--green-dark); }

    .lihat-semua-wrap { text-align: center; margin-top: 48px; }
    .btn-lihat-semua {
      padding: 13px 40px;
      border: 2px solid var(--green-primary);
      background: transparent;
      color: var(--green-primary);
      border-radius: 10px;
      font-size: 14px;
      font-weight: 700;
      cursor: pointer;
      transition: .2s;
      font-family: inherit;
    }
    .btn-lihat-semua:hover { background: var(--green-primary); color: #fff; }

    /* ==============================
       TESTIMONI
    ============================== */
    .testimoni-wrap {
      background: linear-gradient(135deg, #1e4d32 0%, var(--green-primary) 100%);
      padding: 88px 60px;
      position: relative;
      overflow: hidden;
    }
    .testimoni-wrap::before {
      content: "❝";
      position: absolute;
      font-size: 300px;
      color: rgba(255,255,255,0.04);
      top: -40px;
      left: 40px;
      font-family: Georgia, serif;
      line-height: 1;
      pointer-events: none;
    }
    .testimoni-inner { max-width: 1100px; margin: 0 auto; }
    .testimoni-inner .section-label { color: #a3f0c0; }
    .testimoni-inner .section-heading { color: #fff; }

    .testi-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 22px;
      margin-top: 48px;
    }
    .testi-card {
      background: rgba(255,255,255,0.1);
      border: 1px solid rgba(255,255,255,0.15);
      border-radius: 16px;
      padding: 28px 24px;
      backdrop-filter: blur(6px);
    }
    .testi-stars { color: #ffc542; font-size: 14px; margin-bottom: 14px; }
    .testi-text {
      font-size: 14px;
      color: rgba(255,255,255,0.88);
      line-height: 1.75;
      margin-bottom: 20px;
      font-style: italic;
    }
    .testi-user { display: flex; align-items: center; gap: 12px; }
    .testi-avatar {
      width: 42px; height: 42px;
      border-radius: 50%;
      background: rgba(255,255,255,0.2);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      flex-shrink: 0;
    }
    .testi-name { font-size: 13px; font-weight: 700; color: #fff; }
    .testi-role { font-size: 11px; color: rgba(255,255,255,0.6); margin-top: 2px; }

    /* ==============================
       TENTANG
    ============================== */
    .tentang-section {
      background: #416251;
      padding: 88px 60px;
      color: #fff;
    }
    .tentang-inner {
      max-width: 1100px;
      margin: 0 auto;
      display: flex;
      gap: 72px;
      align-items: center;
      flex-wrap: wrap;
    }
    .tentang-text { flex: 1; min-width: 300px; }
    .tentang-text .section-label { color: #a3f0c0; }
    .tentang-text h2 {
      font-family: "Lora", Georgia, serif;
      font-size: clamp(26px, 3vw, 40px);
      font-weight: 600;
      margin-bottom: 20px;
      line-height: 1.2;
      color: #fff;
    }
    .tentang-text p { font-size: 16px; line-height: 1.8; color: rgba(255,255,255,0.85); margin-bottom: 16px; }
    .tentang-text ul {
      list-style: none;
      margin-top: 24px;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }
    .tentang-text ul li {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      font-size: 14px;
      color: rgba(255,255,255,0.85);
      line-height: 1.6;
    }
    .tentang-text ul li::before {
      content: "✓";
      width: 22px; height: 22px;
      border-radius: 50%;
      background: rgba(163,240,192,0.25);
      color: #a3f0c0;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 12px;
      font-weight: 700;
      flex-shrink: 0;
      margin-top: 1px;
    }
    .tentang-visual { width: 380px; flex-shrink: 0; }
    .visi-misi-card {
      background: rgba(255,255,255,0.1);
      border: 1px solid rgba(255,255,255,0.18);
      border-radius: 18px;
      padding: 32px;
      backdrop-filter: blur(6px);
    }
    .vm-item { margin-bottom: 28px; }
    .vm-item:last-child { margin-bottom: 0; }
    .vm-label {
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: #a3f0c0;
      margin-bottom: 8px;
    }
    .vm-item p { font-size: 14px; color: rgba(255,255,255,0.85); line-height: 1.7; }

    /* ==============================
       CTA BANNER
    ============================== */
    .cta-banner {
      background: var(--green-soft);
      padding: 88px 60px;
      text-align: center;
    }
    .cta-banner h2 {
      font-family: "Lora", Georgia, serif;
      font-size: clamp(26px, 3.5vw, 44px);
      font-weight: 600;
      color: var(--text-dark);
      margin-bottom: 16px;
      line-height: 1.2;
    }
    .cta-banner h2 em { font-style: italic; color: var(--green-primary); }
    .cta-banner p {
      font-size: 16px;
      color: var(--text-muted);
      max-width: 480px;
      margin: 0 auto 40px;
      line-height: 1.7;
    }
    .cta-buttons { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }
    .cta-banner .cta-primary { padding: 15px 40px; font-size: 15px; }
    .cta-outline {
      padding: 15px 40px;
      border: 2px solid var(--green-primary);
      background: transparent;
      color: var(--green-primary);
      border-radius: 10px;
      font-size: 15px;
      font-weight: 700;
      cursor: pointer;
      transition: .2s;
      font-family: inherit;
    }
    .cta-outline:hover { background: var(--green-primary); color: #fff; }

    /* ==============================
       FOOTER
    ============================== */
    .footer {
      background: var(--green-footer);
      color: #fff;
      padding: 56px 60px 28px;
    }
    .footer-inner { max-width: 1100px; margin: 0 auto; }
    .footer-top {
      display: grid;
      grid-template-columns: 1.6fr 1fr 1fr 1fr;
      gap: 48px;
      margin-bottom: 48px;
    }
    .footer-brand strong { font-size: 20px; font-weight: 800; display: block; margin-bottom: 8px; }
    .footer-brand p { font-size: 13px; color: rgba(255,255,255,0.7); line-height: 1.7; max-width: 260px; margin-bottom: 20px; }
    .footer-socials { display: flex; gap: 10px; flex-wrap: wrap; }
    .social-icon {
      width: 38px; height: 38px;
      background: rgba(255,255,255,0.12);
      border-radius: 8px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 11px;
      font-weight: 600;
      color: #fff;
      text-decoration: none;
      transition: background .18s;
    }
    .social-icon:hover { background: rgba(255,255,255,0.24); }
    .footer-col h5 { font-size: 13px; font-weight: 700; margin-bottom: 16px; color: rgba(255,255,255,0.9); }
    .footer-col a, .footer-col p {
      display: block;
      font-size: 13px;
      color: rgba(255,255,255,0.65);
      line-height: 1.6;
      margin-bottom: 10px;
      text-decoration: none;
      transition: color .18s;
    }
    .footer-col a:hover { color: #fff; }
    .footer-bottom {
      border-top: 1px solid rgba(255,255,255,0.12);
      padding-top: 24px;
      font-size: 13px;
      color: rgba(255,255,255,0.5);
      text-align: center;
    }

    /* ==============================
       ANIMATIONS
    ============================== */
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(24px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    .hero-text { animation: fadeUp .7s ease both; }
    .hero-visual { animation: fadeUp .7s .2s ease both; }

    .reveal {
      opacity: 0;
      transform: translateY(28px);
      transition: opacity .6s ease, transform .6s ease;
    }
    .reveal.visible { opacity: 1; transform: none; }

    /* ==============================
       RESPONSIVE
    ============================== */
    @media (max-width: 1100px) {
      .navbar { padding: 0 28px; }
      .hero { padding: 60px 28px; }
      .stats-strip { padding: 40px 28px; }
      .fitur-grid { grid-template-columns: repeat(2, 1fr); }
      .buku-grid { grid-template-columns: repeat(3, 1fr); }
      .testi-grid { grid-template-columns: repeat(2, 1fr); }
      .footer-top { grid-template-columns: 1fr 1fr; gap: 32px; }
      .section, .koleksi-section { padding-inline: 28px; }
      .cara-kerja-wrap, .testimoni-wrap, .tentang-section, .cta-banner { padding-inline: 28px; }
      .footer { padding-inline: 28px; }
      .search-section { padding-inline: 28px; }
    }

    @media (max-width: 720px) {
      .nav-links { display: none; }
      .hero { padding: 48px 20px; min-height: auto; }
      .stats-strip { flex-wrap: wrap; gap: 24px; padding: 32px 20px; }
      .stat-item + .stat-item::before { display: none; }
      .fitur-grid { grid-template-columns: 1fr; }
      .steps { grid-template-columns: repeat(2, 1fr); }
      .steps::before { display: none; }
      .buku-grid { grid-template-columns: repeat(2, 1fr); }
      .testi-grid { grid-template-columns: 1fr; }
      .tentang-inner { flex-direction: column; }
      .tentang-visual { width: 100%; }
      .footer-top { grid-template-columns: 1fr; }
      .section, .koleksi-section { padding-inline: 20px; }
      .cara-kerja-wrap, .testimoni-wrap, .tentang-section, .cta-banner { padding-inline: 20px; }
      .footer { padding-inline: 20px; }
      .search-section { padding-inline: 20px; }
      .search-wrap { flex-direction: column; border-radius: 12px; }
      .search-wrap select, .search-wrap input, .search-wrap button { border-radius: 0; border-right: none; }
    }
  </style>
</head>

<body>

  <!-- ===== NAVBAR ===== -->
  <header class="navbar">
    <div class="navbar-logo">
      <img src="img/logo-PICEK-dengan-buku-terbuka-1.png" alt="PICEK" onerror="this.style.display='none'">
      <div class="logo-text">
        <strong>PICEK</strong>
        <small>Perpustakaan Indonesia dan Cek Eksistensi Karya</small>
      </div>
    </div>

    <nav class="nav-links">
      <a href="#" class="active" data-nav="landing">Landing</a>
      <a href="#ulasan" data-nav="ulasan">Ulasan</a>
      <a href="#koleksi" data-nav="buku">Buku</a>
      <a href="#tentang" data-nav="tentang">Tentang Kami</a>
      <a href="#kontak" data-nav="kontak">Kontak</a>
    </nav>

    <div class="nav-right">
      <!-- DAFTAR → daftar.blade.php -->
      <button class="btn-daftar" type="button" onclick="window.location.href='{{ url('daftar') }}'">Daftar</button>
      <!-- MASUK → login.blade.php -->
      <button class="btn-masuk" type="button" onclick="window.location.href='{{ url('login') }}'">Masuk</button>
    </div>
  </header>

  <!-- ===== HERO ===== -->
  <section class="hero">
    <div class="hero-inner">
      <div class="hero-text">
        <div class="hero-badge">
          <span></span>
          Platform Literasi Digital Indonesia
        </div>
        <h1>Temukan Buku yang <em>Mengubah</em> Cara Pandangmu</h1>
        <p>
          PICEK hadir sebagai jembatan antara kamu dan ribuan koleksi buku pilihan. Pinjam, baca, dan ulas — semua dalam satu platform yang mudah diakses oleh seluruh masyarakat Indonesia.
        </p>
        <div class="hero-cta">
          <button class="cta-primary" onclick="window.location.href='#koleksi'">Jelajahi Koleksi</button>
          <button class="cta-secondary" onclick="window.location.href='#cara-kerja'">Cara Meminjam</button>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== SEARCH ===== -->
  <div class="search-section">
    <div style="max-width:700px;width:100%;position:relative;">
      <div class="search-wrap">
        <select id="search-kategori" aria-label="Kategori">
          <option value="">Semua Kategori</option>
          <option value="bisnis">Bisnis &amp; Ekonomi</option>
          <option value="politik">Politik</option>
          <option value="memoar">Memoar Pribadi</option>
          <option value="filsafat">Filsafat</option>
        </select>
        <input id="search-input" type="text" placeholder="Cari judul buku atau penulis...">
        <button type="button" id="search-btn">Cari</button>
      </div>
      <div id="search-results" style="display:none;position:absolute;top:calc(100% + 6px);left:0;right:0;background:#fff;border-radius:12px;box-shadow:0 8px 32px rgba(18,43,26,0.16);border:1px solid var(--border);z-index:500;max-height:320px;overflow-y:auto;"></div>
    </div>
  </div>

  <!-- ===== STATS ===== -->
  <div class="stats-strip">
    <div class="stat-item reveal">
      <strong>4.800+</strong>
      <span>Koleksi Buku</span>
    </div>
    <div class="stat-item reveal">
      <strong>12.000+</strong>
      <span>Pengguna Aktif</span>
    </div>
    <div class="stat-item reveal">
      <strong>8.500+</strong>
      <span>Peminjaman Selesai</span>
    </div>
    <div class="stat-item reveal">
      <strong>4</strong>
      <span>Kategori Pilihan</span>
    </div>
  </div>

  <!-- ===== FITUR ===== -->
  <div class="section reveal" id="fitur">
    <p class="section-label">Mengapa PICEK?</p>
    <h2 class="section-heading">Semua yang Kamu Butuhkan<br>Ada di Sini</h2>
    <p class="section-sub">Dari meminjam buku hingga membagikan ulasan — PICEK dirancang agar pengalaman literasimu terasa mudah dan menyenangkan.</p>

    <div class="fitur-grid">
      <div class="fitur-card reveal">
        <div class="fitur-icon">📚</div>
        <h3>Koleksi Beragam</h3>
        <p>Ribuan judul buku dari berbagai kategori — bisnis, politik, filsafat, hingga memoar pribadi — siap kamu jelajahi kapan saja.</p>
      </div>
      <div class="fitur-card reveal">
        <div class="fitur-icon">🔖</div>
        <h3>Peminjaman Mudah</h3>
        <p>Proses pinjam buku yang simpel dan cepat. Pilih buku, klik pinjam, dan nikmati bacaanmu tanpa antrian panjang.</p>
      </div>
      <div class="fitur-card reveal">
        <div class="fitur-icon">✍️</div>
        <h3>Ulasan Pembaca</h3>
        <p>Bagikan pendapatmu tentang buku yang sudah dibaca. Bantu komunitas menemukan bacaan terbaik lewat ulasan jujurmu.</p>
      </div>
      <div class="fitur-card reveal">
        <div class="fitur-icon">🔍</div>
        <h3>Pencarian Cerdas</h3>
        <p>Temukan buku yang kamu cari dengan mudah menggunakan fitur pencarian berdasarkan judul, penulis, atau kategori.</p>
      </div>
      <div class="fitur-card reveal">
        <div class="fitur-icon">📰</div>
        <h3>Artikel Literasi</h3>
        <p>Baca artikel dan berita seputar dunia literasi, rekomendasi bacaan, serta info penulis pilihan yang kami kurasi khusus.</p>
      </div>
      <div class="fitur-card reveal">
        <div class="fitur-icon">🌐</div>
        <h3>Akses Untuk Semua</h3>
        <p>PICEK bisa diakses dari mana saja. Cukup dengan koneksi internet, seluruh koleksi ada di ujung jarimu.</p>
      </div>
    </div>
  </div>

  <!-- ===== CARA KERJA ===== -->
  <div class="cara-kerja-wrap" id="cara-kerja">
    <div class="cara-kerja-inner">
      <p class="section-label reveal">Cara Kerja</p>
      <h2 class="section-heading reveal">Mulai Baca dalam<br>4 Langkah Mudah</h2>

      <div class="steps">
        <div class="step reveal">
          <div class="step-num">1</div>
          <h4>Daftar Akun</h4>
          <p>Buat akun PICEK secara gratis. Cukup isi data dasar dan kamu siap mulai.</p>
        </div>
        <div class="step reveal">
          <div class="step-num">2</div>
          <h4>Jelajahi Koleksi</h4>
          <p>Telusuri ribuan buku berdasarkan kategori atau gunakan pencarian.</p>
        </div>
        <div class="step reveal">
          <div class="step-num">3</div>
          <h4>Pinjam Buku</h4>
          <p>Klik tombol "Pinjam Buku" dan buku akan langsung bisa kamu akses.</p>
        </div>
        <div class="step reveal">
          <div class="step-num">4</div>
          <h4>Beri Ulasan</h4>
          <p>Setelah selesai membaca, bagikan ulasanmu untuk membantu pembaca lain.</p>
        </div>
      </div>
    </div>
  </div>

  <!-- ===== KOLEKSI HIGHLIGHT ===== -->
  <div class="koleksi-section" id="koleksi">
    <p class="section-label reveal">Koleksi Pilihan</p>
    <h2 class="section-heading reveal">Buku Terpopuler<br>Minggu Ini</h2>

    <div class="kategori-tabs reveal">
      <button class="active" type="button" data-filter="semua">Semua</button>
      <button type="button" data-filter="bisnis">Bisnis &amp; Ekonomi</button>
      <button type="button" data-filter="politik">Politik</button>
      <button type="button" data-filter="filsafat">Filsafat</button>
      <button type="button" data-filter="memoar">Memoar Pribadi</button>
    </div>

    <div class="buku-grid" id="buku-grid">

      <!-- BISNIS & EKONOMI -->
      <div class="buku-card reveal" data-kategori="bisnis">
        <div class="buku-cover">
          <img src="img/image.png" alt="Mikroekonomi" onerror="this.parentElement.innerHTML='Cover Buku'">
        </div>
        <p class="buku-cat">Bisnis &amp; Ekonomi</p>
        <p class="buku-title">Mikroekonomi: Pengantar, Konsep Dasar, dan Penerapan</p>
        <p class="buku-author">Anugerah Surya Pramana</p>
        <button class="buku-pinjam" onclick="window.location.href='{{ url('bukupinjam') }}'">Pinjam</button>
      </div>

      <div class="buku-card reveal" data-kategori="bisnis">
        <div class="buku-cover">Cover Buku</div>
        <p class="buku-cat">Bisnis &amp; Ekonomi</p>
        <p class="buku-title">Pengantar Ilmu Ekonomi</p>
        <p class="buku-author">Aswanto SE ME, H. Yurnal Edward</p>
        <button class="buku-pinjam" onclick="window.location.href='{{ url('bukupinjam') }}'">Pinjam</button>
      </div>

      <div class="buku-card reveal" data-kategori="bisnis">
        <div class="buku-cover">
          <img src="img/screenshot-2026-04-14-073131-1-2.png" alt="Same as Ever" onerror="this.parentElement.innerHTML='Cover Buku'">
        </div>
        <p class="buku-cat">Bisnis &amp; Ekonomi</p>
        <p class="buku-title">Same as Ever</p>
        <p class="buku-author">Morgan Housel</p>
        <button class="buku-pinjam" onclick="window.location.href='{{ url('bukupinjam') }}'">Pinjam</button>
      </div>

      <!-- POLITIK -->
      <div class="buku-card reveal" data-kategori="politik">
        <div class="buku-cover">Cover Buku</div>
        <p class="buku-cat">Politik</p>
        <p class="buku-title">Politik</p>
        <p class="buku-author">Aristoteles</p>
        <button class="buku-pinjam" onclick="window.location.href='{{ url('bukupinjam') }}'">Pinjam</button>
      </div>

      <div class="buku-card reveal" data-kategori="politik">
        <div class="buku-cover">Cover Buku</div>
        <p class="buku-cat">Politik</p>
        <p class="buku-title">Kritik Atas Nalar Yang Mempengaruhi Kebijakan</p>
        <p class="buku-author">—</p>
        <button class="buku-pinjam" onclick="window.location.href='{{ url('bukupinjam') }}'">Pinjam</button>
      </div>

      <div class="buku-card reveal" data-kategori="politik">
        <div class="buku-cover">Cover Buku</div>
        <p class="buku-cat">Politik</p>
        <p class="buku-title">Septictank: Pengalaman Menampung Di Kolam Politik</p>
        <p class="buku-author">—</p>
        <button class="buku-pinjam" onclick="window.location.href='{{ url('bukupinjam') }}'">Pinjam</button>
      </div>

      <!-- MEMOAR PRIBADI -->
      <div class="buku-card reveal" data-kategori="memoar">
        <div class="buku-cover">Cover Buku</div>
        <p class="buku-cat">Memoar Pribadi</p>
        <p class="buku-title">Spirit Kemanusiaan</p>
        <p class="buku-author">—</p>
        <button class="buku-pinjam" onclick="window.location.href='{{ url('bukupinjam') }}'">Pinjam</button>
      </div>

      <div class="buku-card reveal" data-kategori="memoar">
        <div class="buku-cover">Cover Buku</div>
        <p class="buku-cat">Memoar Pribadi</p>
        <p class="buku-title">Gameplan</p>
        <p class="buku-author">—</p>
        <button class="buku-pinjam" onclick="window.location.href='{{ url('bukupinjam') }}'">Pinjam</button>
      </div>

      <div class="buku-card reveal" data-kategori="memoar">
        <div class="buku-cover">Cover Buku</div>
        <p class="buku-cat">Memoar Pribadi</p>
        <p class="buku-title">Kitab Pink: Jalan Kami (Jalan Sakti)</p>
        <p class="buku-author">—</p>
        <button class="buku-pinjam" onclick="window.location.href='{{ url('bukupinjam') }}'">Pinjam</button>
      </div>

      <!-- FILSAFAT -->
      <div class="buku-card reveal" data-kategori="filsafat">
        <div class="buku-cover">Cover Buku</div>
        <p class="buku-cat">Filsafat</p>
        <p class="buku-title">Filsafat Umum</p>
        <p class="buku-author">—</p>
        <button class="buku-pinjam" onclick="window.location.href='{{ url('bukupinjam') }}'">Pinjam</button>
      </div>

      <div class="buku-card reveal" data-kategori="filsafat">
        <div class="buku-cover">Cover Buku</div>
        <p class="buku-cat">Filsafat</p>
        <p class="buku-title">Pengantar Filsafat Barat</p>
        <p class="buku-author">—</p>
        <button class="buku-pinjam" onclick="window.location.href='{{ url('bukupinjam') }}'">Pinjam</button>
      </div>

      <div class="buku-card reveal" data-kategori="filsafat">
        <div class="buku-cover">Cover Buku</div>
        <p class="buku-cat">Filsafat</p>
        <p class="buku-title">Filsafat Pendidikan: Manusia, Filsafat, &amp; Pendidikan</p>
        <p class="buku-author">—</p>
        <button class="buku-pinjam" onclick="window.location.href='{{ url('bukupinjam') }}'">Pinjam</button>
      </div>

    </div>

    <div class="lihat-semua-wrap reveal">
      <button class="btn-lihat-semua" onclick="window.location.href='{{ url('buku') }}'">Lihat Semua Koleksi →</button>
    </div>
  </div>

  <!-- ===== TESTIMONI ===== -->
  <div class="testimoni-wrap" id="ulasan">
    <div class="testimoni-inner">
      <p class="section-label reveal">Kata Mereka</p>
      <h2 class="section-heading reveal">Apa yang Pembaca Katakan<br>tentang PICEK</h2>

      <div class="testi-grid">
        <div class="testi-card reveal">
          <div class="testi-stars">★★★★★</div>
          <p class="testi-text">"PICEK benar-benar memudahkan saya menemukan dan meminjam buku yang ingin saya baca. Koleksinya lengkap, prosesnya cepat, dan ulasan dari pembaca lain sangat membantu saya memilih."</p>
          <div class="testi-user">
            <div class="testi-avatar">👤</div>
            <div>
              <p class="testi-name">Rina Kusuma</p>
              <p class="testi-role">Mahasiswi, Universitas Indonesia</p>
            </div>
          </div>
        </div>
        <div class="testi-card reveal">
          <div class="testi-stars">★★★★★</div>
          <p class="testi-text">"Sebagai guru, saya sering merekomendasikan PICEK ke murid-murid saya. Kategori bukunya beragam dan sangat relevan untuk pembelajaran. Platform literasi terbaik yang pernah saya pakai."</p>
          <div class="testi-user">
            <div class="testi-avatar">👤</div>
            <div>
              <p class="testi-name">Bapak Hendra</p>
              <p class="testi-role">Guru SMA, Bandung</p>
            </div>
          </div>
        </div>
        <div class="testi-card reveal">
          <div class="testi-stars">★★★★☆</div>
          <p class="testi-text">"Fitur ulasan di PICEK bikin saya lebih percaya diri memilih buku. Saya bisa tahu pendapat pembaca lain sebelum memutuskan untuk meminjam. Sangat berguna!"</p>
          <div class="testi-user">
            <div class="testi-avatar">👤</div>
            <div>
              <p class="testi-name">Dian Rahayu</p>
              <p class="testi-role">Karyawan Swasta, Jakarta</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ===== TENTANG ===== -->
  <section class="tentang-section" id="tentang">
    <div class="tentang-inner">
      <div class="tentang-text reveal">
        <p class="section-label">Tentang Kami</p>
        <h2>Perpustakaan Indonesia<br>untuk Semua</h2>
        <p>PICEK (Perpustakaan Indonesia dan Cek Eksistensi Karya) adalah platform literasi digital yang hadir untuk mendekatkan masyarakat dengan buku. Kami percaya bahwa akses terhadap ilmu pengetahuan adalah hak semua orang.</p>
        <p>Dengan teknologi dan semangat literasi, kami membangun ekosistem baca yang inklusif, terjangkau, dan menyenangkan bagi seluruh lapisan masyarakat Indonesia.</p>
        <ul>
          <li>Koleksi lebih dari 4.800 judul buku pilihan</li>
          <li>Sistem peminjaman digital yang mudah dan cepat</li>
          <li>Komunitas pembaca aktif dengan ulasan berkualitas</li>
          <li>Artikel literasi dan rekomendasi buku terkurasi</li>
          <li>Akses gratis untuk semua pengguna terdaftar</li>
        </ul>
      </div>
      <div class="tentang-visual reveal">
        <div class="visi-misi-card">
          <div class="vm-item">
            <p class="vm-label">🎯 Visi</p>
            <p>Menjadi platform literasi digital terdepan yang memperluas akses buku bagi seluruh masyarakat Indonesia demi generasi yang lebih cerdas dan berbudaya membaca.</p>
          </div>
          <div class="vm-item">
            <p class="vm-label">🚀 Misi</p>
            <p>Menyediakan koleksi buku yang beragam dan berkualitas, memudahkan proses peminjaman secara digital, serta membangun komunitas pembaca yang aktif dan saling menginspirasi.</p>
          </div>
          <div class="vm-item">
            <p class="vm-label">💡 Nilai</p>
            <p>Inklusivitas, keterbukaan, dan komitmen terhadap peningkatan literasi menjadi fondasi setiap layanan yang kami hadirkan.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== CTA BANNER ===== -->
  <div class="cta-banner">
    <h2 class="reveal">Siap Mulai<br><em>Petualangan Literasimu?</em></h2>
    <p class="reveal">Bergabung bersama ribuan pembaca yang sudah merasakan manfaat PICEK. Daftar gratis sekarang dan akses ribuan koleksi buku pilihan.</p>
    <div class="cta-buttons reveal">
      <!-- DAFTAR SEKARANG → daftar.blade.php -->
      <button class="cta-primary" type="button" onclick="window.location.href='{{ url('daftar') }}'">Daftar Sekarang — Gratis</button>
      <!-- JELAJAHI BUKU → scroll ke #koleksi -->
      <button class="cta-outline" type="button" onclick="document.getElementById('koleksi').scrollIntoView({ behavior: 'smooth' })">Jelajahi Buku</button>
    </div>
  </div>

  <!-- ===== FOOTER ===== -->
  <footer class="footer" id="kontak">
    <div class="footer-inner">
      <div class="footer-top">
        <div class="footer-brand">
          <strong>PICEK</strong>
          <p>Perpustakaan Indonesia dan Cek Eksistensi Karya — platform literasi digital untuk semua.</p>
          <div class="footer-socials">
            <a class="social-icon" href="#" aria-label="Instagram">IG</a>
            <a class="social-icon" href="#" aria-label="YouTube">YT</a>
            <a class="social-icon" href="#" aria-label="Twitter">TW</a>
            <a class="social-icon" href="#" aria-label="Facebook">FB</a>
          </div>
        </div>
        <div class="footer-col">
          <h5>Navigasi</h5>
          <a href="#">Landing</a>
          <a href="#">Buku</a>
          <a href="#">Ulasan</a>
          <a href="#">Artikel</a>
          <a href="#tentang">Tentang Kami</a>
        </div>
        <div class="footer-col">
          <h5>Layanan</h5>
          <a href="#">Pinjam Buku</a>
          <a href="#">Tulis Ulasan</a>
          <a href="#">Cari Buku</a>
          <!-- DAFTAR AKUN → daftar.blade.php -->
          <a href="{{ url('daftar') }}">Daftar Akun</a>
        </div>
        <div class="footer-col" id="kontak-detail">
          <h5>Kontak</h5>
          <p>6238392738264817391</p>
          <a href="mailto:ndajhuwahuewan@gmail.com">ndajhuwahuewan@gmail.com</a>
          <p>Gedung Literasi Nusantara Lt. 5, Unit 502, Jl. Jend. Sudirman Kav. 21-22, Jakarta Selatan 12920</p>
        </div>
      </div>
      <div class="footer-bottom">
        Hak Cipta Dilindungi Undang-undang © 2026 PICEK
      </div>
    </div>
  </footer>

  <script>
    // ===== SCROLL REVEAL =====
    const reveals = document.querySelectorAll('.reveal');
    const revealObs = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (e.isIntersecting) { e.target.classList.add('visible'); revealObs.unobserve(e.target); }
      });
    }, { threshold: 0.12 });
    reveals.forEach(el => revealObs.observe(el));

    // ===== NAVBAR ACTIVE STATE =====
    document.querySelectorAll('.nav-links a').forEach(link => {
      link.addEventListener('click', () => {
        document.querySelectorAll('.nav-links a').forEach(l => l.classList.remove('active'));
        link.classList.add('active');
      });
    });

    // ===== KATEGORI TABS + FILTER =====
    document.querySelectorAll('.kategori-tabs button').forEach(btn => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('.kategori-tabs button').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const filter = btn.dataset.filter;
        document.querySelectorAll('#buku-grid .buku-card').forEach(card => {
          if (filter === 'semua' || card.dataset.kategori === filter) {
            card.style.display = '';
          } else {
            card.style.display = 'none';
          }
        });
      });
    });

    // ===== DATA BUKU UNTUK SEARCH =====
    const semuaBuku = [
      { judul: "Mikroekonomi: Pengantar, Konsep Dasar, dan Penerapan", penulis: "Anugerah Surya Pramana", kategori: "bisnis" },
      { judul: "Pengantar Ilmu Ekonomi", penulis: "Aswanto SE ME, H. Yurnal Edward", kategori: "bisnis" },
      { judul: "Same as Ever", penulis: "Morgan Housel", kategori: "bisnis" },
      { judul: "Politik", penulis: "Aristoteles", kategori: "politik" },
      { judul: "Kritik Atas Nalar Yang Mempengaruhi Kebijakan", penulis: "—", kategori: "politik" },
      { judul: "Septictank: Pengalaman Menampung Di Kolam Politik", penulis: "—", kategori: "politik" },
      { judul: "Spirit Kemanusiaan", penulis: "—", kategori: "memoar" },
      { judul: "Gameplan", penulis: "—", kategori: "memoar" },
      { judul: "Kitab Pink: Jalan Kami (Jalan Sakti)", penulis: "—", kategori: "memoar" },
      { judul: "Filsafat Umum", penulis: "—", kategori: "filsafat" },
      { judul: "Pengantar Filsafat Barat", penulis: "—", kategori: "filsafat" },
      { judul: "Filsafat Pendidikan: Manusia, Filsafat, & Pendidikan", penulis: "—", kategori: "filsafat" },
    ];

    const labelKategori = { bisnis: "Bisnis & Ekonomi", politik: "Politik", memoar: "Memoar Pribadi", filsafat: "Filsafat" };

    const searchInput    = document.getElementById('search-input');
    const searchKategori = document.getElementById('search-kategori');
    const searchResults  = document.getElementById('search-results');
    const searchBtn      = document.getElementById('search-btn');

    function renderSearchResults() {
      const query = searchInput.value.trim().toLowerCase();
      const kat   = searchKategori.value;

      if (!query) { searchResults.style.display = 'none'; return; }

      const filtered = semuaBuku.filter(b => {
        const matchKat   = !kat || b.kategori === kat;
        const matchQuery = b.judul.toLowerCase().includes(query) || b.penulis.toLowerCase().includes(query);
        return matchKat && matchQuery;
      });

      if (filtered.length === 0) {
        searchResults.innerHTML = `<div style="padding:18px 20px;font-size:14px;color:#888;">Tidak ada buku yang ditemukan.</div>`;
      } else {
        searchResults.innerHTML = filtered.map(b => `
          <div onclick="window.location.href='{{ url('ulasandetail') }}'"
               style="padding:14px 20px;cursor:pointer;border-bottom:1px solid #f0f0f0;transition:background .15s;"
               onmouseover="this.style.background='#f5faf7'" onmouseout="this.style.background=''"
          >
            <div style="font-size:13px;font-weight:700;color:#111;margin-bottom:3px;">${b.judul}</div>
            <div style="font-size:11px;color:#888;">${b.penulis} &nbsp;·&nbsp; <span style="color:var(--green-primary);font-weight:600;">${labelKategori[b.kategori]}</span></div>
          </div>
        `).join('');
      }

      searchResults.style.display = 'block';
    }

    searchInput.addEventListener('input', renderSearchResults);
    searchKategori.addEventListener('change', renderSearchResults);
    searchBtn.addEventListener('click', renderSearchResults);

    document.addEventListener('click', (e) => {
      if (!e.target.closest('#search-results') && !e.target.closest('.search-wrap')) {
        searchResults.style.display = 'none';
      }
    });
  </script>

</body>
</html>