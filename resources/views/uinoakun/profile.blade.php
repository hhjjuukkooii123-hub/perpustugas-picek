<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Profil - PICEK</title>

  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: system-ui; }
    body { background: #f4f6f4; min-height: 100vh; }

    .navbar {
      background: #337047;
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

    .navbar-logo {
      display: flex;
      align-items: center;
      gap: 12px;
      font-weight: bold;
      font-size: 20px;
      text-decoration: none;
      color: white;
    }

    .navbar-logo .logo-placeholder {
      width: 40px;
      height: 40px;
      background: rgba(255,255,255,0.2);
      border-radius: 6px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 10px;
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

    .nav-right {
      display: flex;
      align-items: center;
      gap: 14px;
    }

    .hidden { display: none !important; }
    .toast-notif.success { background: #2d6a4f; }
    .toast-notif.error   { background: #922b21; }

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

    .nav-chevron {
      color: white;
      display: flex;
      align-items: center;
    }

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

    .container {
      max-width: 1100px;
      margin: 40px auto 0;
      padding: 0 40px 60px;
    }

    .profile-card {
      background: #337047;
      border-radius: 12px;
      display: grid;
      grid-template-columns: 220px 1px 1fr 1px 260px;
      overflow: hidden;
      margin-bottom: 48px;
      box-shadow: 0 4px 16px rgba(0,0,0,0.12);
    }

    .profile-left {
      padding: 32px 24px;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 12px;
    }

    .profile-photo {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      background: #D9D9D9;
      border: 3px solid rgba(255,255,255,0.4);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 11px;
      color: #888;
      overflow: hidden;
      position: relative;
      cursor: pointer;
    }

    .profile-photo-overlay {
      display: none;
      position: absolute;
      inset: 0;
      background: rgba(0,0,0,0.4);
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      color: white;
      font-size: 12px;
    }

    .profile-photo:hover .profile-photo-overlay { display: flex; }

    .profile-name { color: white; font-size: 16px; font-weight: 600; text-align: center; }
    .profile-email-small { color: rgba(255,255,255,0.7); font-size: 12px; text-align: center; word-break: break-all; }

    .v-divider { background: rgba(255,255,255,0.25); width: 1px; }

    .profile-info {
      padding: 32px 28px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      gap: 20px;
    }

    .info-row { display: flex; align-items: center; gap: 14px; }
    .info-icon { flex-shrink: 0; opacity: 0.85; display: flex; align-items: center; }
    .info-label { color: rgba(255,255,255,0.65); font-size: 11px; margin-bottom: 2px; }
    .info-value { color: white; font-size: 14px; font-weight: 500; }

    .profile-actions {
      padding: 32px 28px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      gap: 20px;
    }

    .action-item {
      display: flex;
      align-items: flex-start;
      gap: 14px;
      cursor: pointer;
      transition: opacity 0.2s;
      text-decoration: none;
      border: none;
      background: transparent;
      text-align: left;
    }

    .action-item:hover { opacity: 0.8; }

    .action-icon {
      flex-shrink: 0;
      margin-top: 2px;
      opacity: 0.85;
      display: flex;
      align-items: center;
    }

    .action-title { color: white; font-size: 14px; font-weight: 600; margin-bottom: 3px; }
    .action-sub { color: rgba(255,255,255,0.6); font-size: 12px; }
    .action-divider { border: none; border-top: 1px solid rgba(255,255,255,0.2); }

    .section-title {
      font-size: 18px;
      font-weight: 600;
      color: #111;
      text-align: center;
      margin-bottom: 6px;
    }

    .section-underline {
      width: 100%;
      border: none;
      border-top: 1px solid #ccc;
      margin-bottom: 28px;
    }

    .borrow-card {
      background: #337047;
      border-radius: 10px;
      display: flex;
      align-items: stretch;
      margin-bottom: 18px;
      overflow: hidden;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      min-height: 110px;
    }

    .borrow-thumb {
      width: 80px;
      height: 112px;
      flex-shrink: 0;
      background: #e2e8e4;
      border-radius: 8px;
      margin: 12px 16px 12px 20px;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .borrow-thumb img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center;
      border-radius: 8px;
      border: 1.5px solid #ffffff;
      box-shadow: 0 2px 6px rgba(0,0,0,0.15);
      display: block;
    }

    .borrow-info {
      flex: 1;
      padding: 16px 20px;
      border-right: 1px solid rgba(255,255,255,0.2);
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .borrow-publisher { font-size: 11px; color: rgba(255,255,255,0.6); margin-bottom: 4px; }
    .borrow-title { font-size: 14px; font-weight: 600; color: white; line-height: 1.4; }

    .borrow-dates {
      display: flex;
      gap: 40px;
      padding: 16px 24px;
      align-items: center;
      border-right: 1px solid rgba(255,255,255,0.2);
      min-width: 240px;
    }

    .date-col label { display: block; font-size: 11px; color: rgba(255,255,255,0.6); margin-bottom: 4px; }
    .date-col span { font-size: 13px; color: white; }

    .borrow-status {
      display: flex;
      flex-direction: column;
      justify-content: center;
      gap: 10px;
      padding: 16px 20px;
      min-width: 190px;
    }

    .btn-status {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      padding: 9px 16px;
      border-radius: 7px;
      font-size: 13px;
      font-weight: 600;
      border: none;
      cursor: pointer;
      width: 100%;
    }

    .btn-waiting { background: rgba(255,255,255,0.15); color: white; }
    .btn-approved { background: rgba(255,255,255,0.2); color: white; }
    .btn-print { background: rgba(255,255,255,0.15); color: white; }
    .btn-print:hover { background: rgba(255,255,255,0.25); }
    .btn-cek {
      background: #2c5a3a;
      color: white;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }
    .btn-cek:hover { background: #1f4530; }
    .btn-return {
      background: #ff8a00;
      color: white;
      border: none;
    }
    .btn-return:hover {
      background: #e07b00;
    }

    .tentang-section {
      background: #416251;
      padding: 80px 40px;
      color: white;
      margin-top: 60px;
    }

    .tentang-inner {
      max-width: 1100px;
      margin: 0 auto;
      display: flex;
      gap: 60px;
      align-items: center;
      flex-wrap: wrap;
    }

    .tentang-text { flex: 1; min-width: 300px; }
    .tentang-text h2 { font-size: 32px; margin-bottom: 20px; }
    .tentang-text p { font-size: 16px; line-height: 1.8; opacity: 0.9; }

    .tentang-img {
      width: 340px;
      height: 340px;
      background: rgba(255,255,255,0.1);
      border-radius: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      border: 1px dashed rgba(255,255,255,0.3);
      font-size: 14px;
      color: rgba(255,255,255,0.5);
    }

    .footer { background: #28543C; color: white; padding: 48px 40px 24px; margin-top: 0; }
    .footer-grid { display: flex; gap: 60px; margin-bottom: 32px; }
    .footer-col h4 { font-size: 15px; margin-bottom: 14px; }
    .footer-col p { font-size: 13px; opacity: 0.8; margin-bottom: 8px; line-height: 1.6; }
    .footer-socials { display: flex; gap: 16px; margin-top: 8px; }

    .social-icon {
      width: 32px;
      height: 32px;
      background: rgba(255,255,255,0.15);
      border-radius: 6px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 10px;
      cursor: pointer;
      transition: 0.2s;
    }

    .social-icon:hover { background: rgba(255,255,255,0.3); }

    .footer-bottom {
      border-top: 1px solid rgba(255,255,255,0.15);
      padding-top: 20px;
      font-size: 13px;
      opacity: 0.7;
      text-align: center;
    }

    /* ===== MODAL ===== */
    .modal {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.45);
      z-index: 9999;
      align-items: center;
      justify-content: center;
      padding: 24px;
    }

    .modal.show { display: flex; }

    .modal-box {
      width: 680px;
      max-width: 100%;
      max-height: 92vh;
      overflow-y: auto;
      background: white;
      border-radius: 14px;
      box-shadow: 0 16px 48px rgba(0,0,0,0.22);
      padding: 26px;
      animation: popIn 0.18s ease;
    }

    @keyframes popIn {
      from { transform: scale(0.95); opacity: 0; }
      to { transform: scale(1); opacity: 1; }
    }

    .modal-head {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 18px;
      margin-bottom: 22px;
    }

    .modal-head h3 { font-size: 20px; color: #111; }

    .modal-close {
      width: 34px;
      height: 34px;
      border: none;
      border-radius: 50%;
      background: #f1f3f2;
      cursor: pointer;
      color: #333;
      font-size: 20px;
      line-height: 1;
    }

    .edit-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
    }

    .form-field { display: flex; flex-direction: column; gap: 7px; }
    .form-field.full { grid-column: 1 / -1; }
    .form-field label { font-size: 13px; font-weight: 700; color: #26332b; }
    .form-field small { font-size: 12px; color: #6d766f; line-height: 1.45; }

    .form-field input {
      border: 1px solid #d5ddd8;
      border-radius: 8px;
      padding: 11px 12px;
      font-size: 14px;
      outline: none;
      transition: border 0.15s, box-shadow 0.15s;
    }

    .form-field input:focus {
      border-color: #337047;
      box-shadow: 0 0 0 3px rgba(51,112,71,0.12);
    }

    .modal-actions {
      display: flex;
      justify-content: flex-end;
      gap: 12px;
      margin-top: 24px;
      border-top: 1px solid #edf0ee;
      padding-top: 18px;
    }

    .modal-actions button {
      padding: 10px 16px;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 700;
      cursor: pointer;
    }

    .btn-cancel {
      background: #f2f4f3;
      border: 1px solid #e0e0e0;
      color: #333;
    }

    .btn-save {
      background: #337047;
      border: 1px solid #337047;
      color: white;
    }

    .form-message {
      display: none;
      margin-top: 14px;
      padding: 11px 12px;
      border-radius: 8px;
      background: #e9f7ee;
      color: #237a42;
      font-size: 13px;
      font-weight: 700;
    }

    .form-message.show { display: block; }
    .form-message.error { background: #feeaea; color: #e53935; }

    .logout-box {
      width: 360px;
      max-width: 100%;
      background: white;
      border-radius: 14px;
      box-shadow: 0 16px 48px rgba(0,0,0,0.22);
      padding: 28px;
      text-align: center;
      animation: popIn 0.18s ease;
    }

    .logout-icon {
      width: 54px;
      height: 54px;
      border-radius: 50%;
      background: #fff1f1;
      color: #e53935;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 16px;
    }

    .logout-box h3 {
      font-size: 20px;
      color: #111;
      margin-bottom: 8px;
    }

    .logout-box p {
      font-size: 14px;
      color: #666;
      line-height: 1.5;
      margin-bottom: 22px;
    }

    .logout-actions { display: flex; gap: 12px; }

    .logout-actions button,
    .logout-actions a {
      flex: 1;
      padding: 10px 14px;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      text-align: center;
    }

    .btn-no {
      background: #f2f4f3;
      border: 1px solid #e0e0e0;
      color: #333;
    }

    .btn-yes {
      background: #e53935;
      border: 1px solid #e53935;
      color: white;
    }

    .print-area { display: none; }

    @media (max-width: 900px) {
      .navbar { height: auto; min-height: 70px; padding: 14px 20px; flex-wrap: wrap; gap: 14px; }
      .nav-links { order: 3; width: 100%; overflow-x: auto; }
      .container { padding: 0 20px 60px; }
      .profile-card { grid-template-columns: 1fr; }
      .v-divider { display: none; }
      .profile-left, .profile-info, .profile-actions { padding: 26px 24px; }
      .profile-info, .profile-actions { border-top: 1px solid rgba(255,255,255,0.22); }
      .borrow-card { flex-direction: column; }
      .borrow-thumb { width: 100%; height: 140px; margin: 12px 20px 0 20px; }
      .borrow-info, .borrow-dates { border-right: none; border-bottom: 1px solid rgba(255,255,255,0.2); }
      .borrow-dates { min-width: 0; justify-content: space-between; }
      .edit-grid { grid-template-columns: 1fr; }
    }

    @media print {
      body { background: white; }
      body * { visibility: hidden; }
      .print-area, .print-area * { visibility: visible; }

      .print-area {
        display: block;
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        background: white;
        color: #111;
        padding: 48px 58px;
        font-family: Georgia, serif;
      }

      .print-title { text-align: center; font-family: system-ui; font-size: 22px; font-weight: 800; margin-bottom: 28px; }
      .print-line { border: none; border-top: 2px solid #333; margin-bottom: 18px; }
      .print-top { display: flex; justify-content: space-between; gap: 40px; margin-bottom: 72px; }
      .print-code-title, .print-section-title { font-size: 19px; font-weight: 500; margin-bottom: 8px; }
      .print-code { display: inline-block; background: #337047; color: white; padding: 12px 30px; border-radius: 4px; font-family: system-ui; font-weight: 700; margin-bottom: 14px; }
      .print-user p { font-size: 14px; line-height: 1.8; }
      .print-date-box { background: #337047; color: white; border-radius: 5px; width: 190px; padding: 22px 18px; font-family: system-ui; }
      .print-date-box p { font-size: 12px; font-weight: 700; margin-bottom: 18px; line-height: 1.25; }
      .print-book { display: flex; gap: 30px; align-items: center; margin-top: 28px; font-family: system-ui; }
      .print-cover { width: 170px; height: 230px; background: #f4f4f4; border-radius: 4px; box-shadow: 0 3px 12px rgba(0,0,0,0.2); display: flex; align-items: center; justify-content: center; text-align: center; color: #777; font-weight: 700; }
      .print-book-info { flex: 1; }
      .print-book-info p { font-size: 12px; font-weight: 700; margin-bottom: 12px; }
      .print-warning { font-size: 20px; line-height: 1.25; margin: 20px 0 56px; font-weight: 800; }
      .print-status { background: #ff8a00; color: white; text-align: center; padding: 9px; border-radius: 6px; font-size: 14px; font-weight: 700; }

      @page { size: A4; margin: 0; }
    }
  </style>
</head>

<body>

<input type="file" id="photoFileInput" accept="image/*" style="display:none;" onchange="handlePhotoUpload(event)">

<div class="navbar">
  <a href="{{ url('/') }}" class="navbar-logo">
    <div class="logo-placeholder">XXXXX</div>
    PICEK
  </a>

  <div class="nav-links">
    <a href="{{ url('/beranda') }}">Beranda</a>
    <a href="{{ url('ulasansemua') }}">Ulasan</a>
    <a href="{{ url('buku') }}">Buku</a>
    <a href="#tentang">Tentang Kami</a>
    <a href="#kontak">Kontak</a>
  </div>

  <div class="nav-right">
    <div class="nav-avatar-wrap" id="avatarWrap">
      <div class="nav-avatar" onclick="toggleProfileDropdown(event)">
        @if(auth()->check() && auth()->user()->photo)
          <img id="navAvatar" src="{{ asset('storage/' . auth()->user()->photo) }}" alt="" style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0;border-radius:50%;">
          <span id="navAvatarText" style="display:none;">FOTO</span>
        @else
          <img id="navAvatar" src="" alt="" style="display:none;width:100%;height:100%;object-fit:cover;position:absolute;inset:0;">
          <span id="navAvatarText">FOTO</span>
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

<div class="container">
  <div class="profile-card">
    <div class="profile-left">
      <div class="profile-photo" onclick="document.getElementById('photoFileInput').click()">
        @if(auth()->user()->photo)
          <img src="{{ asset('storage/' . auth()->user()->photo) }}" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;border-radius:50%;">
          <span style="display:none;">FOTO</span>
        @else
          <span>FOTO</span>
        @endif
        <div class="profile-photo-overlay">Edit</div>
      </div>
      <p class="profile-name">{{ auth()->user()->name }}</p>
      <p class="profile-email-small">{{ auth()->user()->email }}</p>
    </div>

    <div class="v-divider"></div>

    <div class="profile-info">
      <div class="info-row">
        <span class="info-icon">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="8" r="4"/>
            <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
          </svg>
        </span>
        <div>
          <p class="info-label">Nama</p>
          <p class="info-value">{{ auth()->user()->name }}</p>
        </div>
      </div>
      <div class="info-row">
        <span class="info-icon">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <rect x="2" y="4" width="20" height="16" rx="2"/>
            <path d="M2 7l10 7 10-7"/>
          </svg>
        </span>
        <div>
          <p class="info-label">Gmail</p>
          <p class="info-value">{{ auth()->user()->email }}</p>
        </div>
      </div>
      <div class="info-row">
        <span class="info-icon">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 2C8.686 2 6 4.686 6 8c0 5.25 6 14 6 14s6-8.75 6-14c0-3.314-2.686-6-6-6z"/>
            <circle cx="12" cy="8" r="2"/>
          </svg>
        </span>
        <div>
          <p class="info-label">Lokasi</p>
          <p class="info-value">{{ auth()->user()->location ?? '' }}</p>
        </div>
      </div>
    </div>

    <div class="v-divider"></div>

    <div class="profile-actions">
      <button type="button" class="action-item" onclick="openEditProfileModal(event)">
        <span class="action-icon">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 20h9"/>
            <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"/>
          </svg>
        </span>
        <div>
          <p class="action-title">Edit Profil</p>
          <p class="action-sub">Nama, Gmail, password, lokasi</p>
        </div>
      </button>
   
    </div>
  </div>

 <p class="section-title">Riwayat Peminjaman</p>
<hr class="section-underline">

@php
    $riwayat = \App\Models\Peminjaman::with('buku')
        ->where('user_id', auth()->id())
        ->latest()
        ->get();
@endphp

@if($riwayat->isEmpty())
    <div style="text-align:center;padding:50px 20px;color:#888;font-size:15px;background:white;border-radius:10px;">
        Belum ada riwayat peminjaman.
    </div>
@else
    @foreach($riwayat as $item)
    <div class="borrow-card">

      <div class="borrow-thumb">
          @if($item->buku->cover)
              <img src="{{ asset('storage/' . $item->buku->cover) }}" alt="Cover">
          @else
              COVER
          @endif
      </div>

        <div class="borrow-info">
            <p class="borrow-publisher">{{ $item->buku->penerbit ?? 'Penerbit' }}</p>
            <p class="borrow-title">{{ $item->buku->judul }}</p>
        </div>

        <div class="borrow-dates">
            <div class="date-col">
                <label>Tanggal dipinjam</label>
                <span>{{ \Carbon\Carbon::parse($item->tgl_pinjam)->format('d/m/Y') }}</span>
            </div>
            <div class="date-col">
                <label>Tanggal pengembalian</label>
                <span>{{ \Carbon\Carbon::parse($item->tgl_kembali_jadwal)->format('d/m/Y') }}</span>
            </div>
        </div>

        <div class="borrow-status">
            @if($item->status == 'aktif' || $item->status == 'dipinjam')
                <button class="btn-status btn-waiting">Dipinjam</button>

            @elseif($item->status == 'terlambat')
                <button class="btn-status btn-waiting" style="background:#e53935;">Terlambat</button>

            @elseif($item->status == 'dikembalikan' && $item->status_approval == 'pending')
                <span class="btn-status" style="background:transparent; border:1px solid #c87941; color:#c87941; cursor:default;">
                    Menunggu Konfirmasi
                </span>

            @elseif($item->status == 'dikembalikan' && $item->status_approval == 'approved')
                <button class="btn-status btn-approved">Dikembalikan</button>

            @elseif($item->status == 'dikembalikan')
                <button class="btn-status btn-approved">Dikembalikan</button>

            @endif

            <button class="btn-status btn-print" type="button" onclick="cetakBukti(this)">Cetak Bukti</button>

            <!-- TOMBOL CEK BUKTI (BARU) -->
            <a href="{{ route('peminjaman.bukti', $item->id) }}" class="btn-status btn-cek">Cek Bukti</a>

            @if(in_array($item->status, ['dipinjam', 'aktif', 'terlambat']))
                <button class="btn-status btn-return" type="button" onclick="kembalikanBuku({{ $item->id }})">Kembalikan</button>
            @endif
        </div>

    </div>
    @endforeach
@endif
</div>

<section class="tentang-section" id="tentang">
  <div class="tentang-inner">
    <div class="tentang-text">
      <h2>Tentang PICEK</h2>
      <p>PICEK (Perpustakaan Indonesia dan Cek Eksistensi Karya) adalah platform literasi yang membantu masyarakat menemukan, mengeksplorasi, dan mengakses berbagai buku dengan lebih mudah. Kami menghadirkan informasi buku, ulasan dari pembaca, serta layanan peminjaman dalam satu sistem yang terintegrasi.</p>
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
  <div class="footer-bottom">
    Hak Cipta Dilindungi Undang-undang ©2026
  </div>
</div>

{{-- Template cetak --}}
<div class="print-area">
  <h1 class="print-title">Bukti Peminjaman</h1>
  <hr class="print-line">
  <div class="print-top">
    <div class="print-user">
      <p class="print-code-title">Kode Peminjaman</p>
      <div class="print-code">PICEK-2k2k2k</div>
      <p class="print-section-title">Data Peminjam</p>
      <p>Nama: <span data-print-name>Jan Roberts</span></p>
      <p>Gmail: <span data-print-email>wlwlwlwlwlwlw@gmail.com</span></p>
      <p>Lokasi: <span data-print-location>Jakarta, Indonesia</span></p>
    </div>
    <div class="print-date-box">
      <p>Tanggal Peminjaman<br>18/6/2026</p>
      <p>Tanggal Pengembalian<br>25/6/2026</p>
      <p>Waktu<br>09:00-12:00 WIB</p>
    </div>
  </div>
  <hr class="print-line">
  <div class="print-book">
    <div class="print-cover">COVER<br>MIKROEKONOMI</div>
    <div class="print-book-info">
      <p>anugerah-surya-pramana-strstat</p>
      <p>Mikroekonomi : Pengantar, Konsep<br>Dasar, dan Penerapan</p>
      <p>ISBN: 938193828732</p>
      <p>Penerbit: Anak Hebat Indonesia.</p>
      <div class="print-warning">
        Jangan telat balikin lebih dari 3 hari.<br>
        kalau langgar, akun mu diblock
      </div>
      <div class="print-status">Dipinjam</div>
    </div>
  </div>
</div>

{{-- Modals --}}
<div class="modal" id="editProfileModal">
  <div class="modal-box">
    <div class="modal-head">
      <h3>Edit Profil</h3>
      <button type="button" class="modal-close" onclick="closeEditProfileModal()" aria-label="Tutup">&times;</button>
    </div>
    <div class="edit-grid">
      <div class="form-field">
        <label for="editName">Nama</label>
        <input type="text" id="editName" name="name">
      </div>
      <div class="form-field">
        <label for="editEmail">Gmail</label>
        <input type="email" id="editEmail" name="email">
      </div>
      <div class="form-field">
        <label for="editPassword">Password baru</label>
        <input type="password" id="editPassword" name="password" minlength="6" placeholder="Kosongkan jika tidak diganti">
      </div>
      <div class="form-field">
        <label for="editPasswordConfirm">Konfirmasi password</label>
        <input type="password" id="editPasswordConfirm" name="passwordConfirm" minlength="6" placeholder="Ulangi password baru">
      </div>
      <div class="form-field full">
        <label for="editLocation">Lokasi</label>
        <input type="text" id="editLocation" name="location" placeholder="Contoh: Jakarta, Indonesia">
      </div>
    </div>
    <div class="form-message" id="formMessage"></div>
    <div class="modal-actions">
      <button type="button" class="btn-cancel" onclick="closeEditProfileModal()">Batal</button>
      <button type="button" class="btn-save" onclick="submitEditProfile()">Simpan Perubahan</button>
    </div>
  </div>
</div>

<div class="modal" id="logoutModal">
  <div class="logout-box">
    <div class="logout-icon">
      <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#e53935" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
        <polyline points="16 17 21 12 16 7"/>
        <line x1="21" y1="12" x2="9" y2="12"/>
      </svg>
    </div>
    <h3>Yakin mau keluar?</h3>
    <p>Kamu akan keluar dari akun PICEK dan kembali ke halaman login.</p>
    <div class="logout-actions">
      <button type="button" class="btn-no" onclick="closeLogoutModal()">No</button>
      <form action="{{ route('logout') }}" method="POST" style="flex:1;">
    @csrf
    <button type="submit" class="btn-yes" style="width:100%;">
        Yes
    </button>
</form>
    </div>
  </div>
</div>

<script>
  // ======================== DROPDOWN ========================
  function toggleProfileDropdown(event) {
    event.stopPropagation();
    document.getElementById('avatarWrap')?.classList.toggle('open');
  }

  // ======================== MODAL EDIT PROFIL ========================
  function openEditProfileModal(event) {
    if (event) { event.preventDefault(); event.stopPropagation(); }
    document.getElementById('avatarWrap')?.classList.remove('open');
    document.getElementById('editName').value = "{{ auth()->user()->name }}";
    document.getElementById('editEmail').value = "{{ auth()->user()->email }}";
    document.getElementById('editLocation').value = "{{ auth()->user()->location ?? '' }}";
    document.getElementById('editPassword').value = '';
    document.getElementById('editPasswordConfirm').value = '';
    const msgDiv = document.getElementById('formMessage');
    msgDiv.innerHTML = '';
    msgDiv.classList.remove('show', 'error');
    document.getElementById('editProfileModal').classList.add('show');
  }

  function closeEditProfileModal() {
    document.getElementById('editProfileModal').classList.remove('show');
  }

  function showMessage(msg, isError = false) {
    const msgDiv = document.getElementById('formMessage');
    msgDiv.innerHTML = msg;
    msgDiv.classList.add('show');
    if (isError) {
      msgDiv.classList.add('error');
    } else {
      msgDiv.classList.remove('error');
    }
    setTimeout(() => {
      msgDiv.classList.remove('show', 'error');
    }, 5000);
  }

  // ======================== SUBMIT EDIT PROFIL ========================
  function submitEditProfile() {
    const name = document.getElementById('editName').value.trim();
    const email = document.getElementById('editEmail').value.trim();
    const location = document.getElementById('editLocation').value.trim();
    const password = document.getElementById('editPassword').value;
    const passwordConfirm = document.getElementById('editPasswordConfirm').value;

    if (!name || !email) {
      showMessage('Nama dan Gmail harus diisi.', true);
      return;
    }
    if (password && password.length < 6) {
      showMessage('Password minimal 6 karakter.', true);
      return;
    }
    if (password !== passwordConfirm) {
      showMessage('Password dan konfirmasi tidak sama.', true);
      return;
    }

    const formData = new FormData();
    formData.append('name', name);
    formData.append('email', email);
    formData.append('location', location || '');
    if (password) formData.append('password', password);
    formData.append('_token', '{{ csrf_token() }}');
    formData.append('_method', 'PUT');

    const saveBtn = document.querySelector('#editProfileModal .btn-save');
    const originalText = saveBtn.innerText;
    saveBtn.innerText = 'Menyimpan...';
    saveBtn.disabled = true;

    fetch('/profile/update', {
      method: 'POST',
      body: formData,
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
      }
    })
    .then(async response => {
      let data;
      const contentType = response.headers.get('content-type');
      if (contentType && contentType.includes('application/json')) {
        data = await response.json();
      } else {
        const text = await response.text();
        throw new Error(`Server tidak mengembalikan JSON. Status ${response.status}. Response: ${text.substring(0, 200)}`);
      }
      if (!response.ok) {
        let errorMsg = data.message || 'Terjadi kesalahan.';
        if (data.errors) errorMsg = Object.values(data.errors).flat().join(', ');
        throw new Error(errorMsg);
      }
      return data;
    })
    .then(data => {
      saveBtn.innerText = originalText;
      saveBtn.disabled = false;
      if (data.success) {
        showMessage('Profil berhasil diperbarui!', false);
        setTimeout(() => location.reload(), 700);
      } else {
        showMessage(data.message || 'Gagal memperbarui profil.', true);
      }
    })
    .catch(error => {
      saveBtn.innerText = originalText;
      saveBtn.disabled = false;
      console.error('Fetch error detail:', error);
      let userMsg = error.message || 'Gagal terhubung ke server. Periksa koneksi Anda.';
      if (error.message.includes('Failed to fetch') || error.message.includes('NetworkError')) {
        userMsg = 'Tidak dapat terhubung ke server. Pastikan server Laravel berjalan dan URL "/profile/update" dapat diakses.';
      }
      showMessage(userMsg, true);
    });
  }

  // ======================== UPLOAD FOTO ========================
  function handlePhotoUpload(event) {
    const file = event.target.files[0];
    if (!file) return;

    const allowed = ['image/jpeg','image/png','image/jpg','image/gif'];
    if (!allowed.includes(file.type)) {
      alert('Format file tidak didukung (JPG, PNG, GIF).');
      event.target.value = '';
      return;
    }
    if (file.size > 2 * 1024 * 1024) {
      alert('Ukuran foto maksimal 2MB.');
      event.target.value = '';
      return;
    }

    const formData = new FormData();
    formData.append('photo', file);
    formData.append('_token', '{{ csrf_token() }}');

    const btn = document.querySelector('.profile-photo');
    const originalText = btn.innerText;
    btn.innerText = 'Upload...';

    fetch('/profile/upload-photo', {
      method: 'POST',
      body: formData,
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    })
    .then(res => res.json())
    .then(data => {
      btn.innerText = originalText;
      if (data.success) location.reload();
      else alert(data.message || 'Upload gagal');
    })
    .catch(err => {
      btn.innerText = originalText;
      console.error(err);
      alert('Gagal upload foto: ' + err.message);
    });
    event.target.value = '';
  }

  // ======================== MODAL LOGOUT ========================
  function openLogoutModal(event) {
    event.preventDefault();
    event.stopPropagation();
    document.getElementById('avatarWrap')?.classList.remove('open');
    document.getElementById('logoutModal').classList.add('show');
  }
  function closeLogoutModal() {
    document.getElementById('logoutModal').classList.remove('show');
  }

  // ======================== CETAK BUKTI ========================
  function cetakBukti(button) {
    const card = button.closest('.borrow-card');
    if (!card) return;

    const judul = card.querySelector('.borrow-title').textContent.trim();
    const penerbit = card.querySelector('.borrow-publisher').textContent.trim();
    const dates = card.querySelectorAll('.date-col span');
    const tglPinjam = dates[0].textContent.trim();
    const tglKembali = dates[1].textContent.trim();
    const statusElem = card.querySelector('.borrow-status .btn-status');
    const status = statusElem ? statusElem.textContent.trim() : '';

    const userName = document.querySelector('.profile-name').textContent.trim();
    const userEmail = document.querySelector('.profile-email-small').textContent.trim();
    const userLocationElem = document.querySelector('.info-row:last-child .info-value');
    const userLocation = userLocationElem ? userLocationElem.textContent.trim() : '';

    document.querySelector('[data-print-name]').textContent = userName;
    document.querySelector('[data-print-email]').textContent = userEmail;
    document.querySelector('[data-print-location]').textContent = userLocation;
    document.querySelector('.print-date-box p:nth-child(1)').innerHTML = 'Tanggal Peminjaman<br>' + tglPinjam;
    document.querySelector('.print-date-box p:nth-child(2)').innerHTML = 'Tanggal Pengembalian<br>' + tglKembali;

    const printBookInfo = document.querySelector('.print-book-info');
    printBookInfo.innerHTML = `
        <p>${penerbit}</p>
        <p>${judul}</p>
        <p>Penerbit: ${penerbit}</p>
        <div class="print-warning">Jangan telat balikin lebih dari 3 hari.<br>kalau langgar, akun mu diblock</div>
        <div class="print-status">${status}</div>
    `;

    window.print();
  }

  // ======================== KEMBALIKAN BUKU ========================
  document.addEventListener('DOMContentLoaded', function () {

    function kembalikanBuku(id) {
        document.getElementById('modal-kembalikan').classList.remove('hidden');
        document.getElementById('modal-kembalikan').dataset.id = id;
    }

    window.kembalikanBuku = kembalikanBuku;

    document.getElementById('btn-konfirmasi-kembali').addEventListener('click', function () {
        const id = document.getElementById('modal-kembalikan').dataset.id;
        document.getElementById('modal-kembalikan').classList.add('hidden');

        fetch(`/peminjaman/${id}/kembalikan`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('Buku berhasil dikembalikan. Menunggu konfirmasi petugas.', 'success');
                setTimeout(() => location.reload(), 1500);
            } else {
                showToast(data.message || 'Gagal mengembalikan buku.', 'error');
            }
        })
        .catch(error => {
            console.error(error);
            showToast('Terjadi kesalahan saat menghubungi server.', 'error');
        });
    });

    document.getElementById('btn-batal-kembali').addEventListener('click', function () {
        document.getElementById('modal-kembalikan').classList.add('hidden');
    });

    function showToast(message, type) {
        const toast = document.getElementById('toast-notif');
        toast.textContent = message;
        toast.className = 'toast-notif ' + type;
        toast.classList.remove('hidden');
        setTimeout(() => toast.classList.add('hidden'), 2500);
    }

  });

  function showToast(message, type) {
      const toast = document.getElementById('toast-notif');
      toast.textContent = message;
      toast.className = 'toast-notif ' + type;
      toast.classList.remove('hidden');
      setTimeout(() => toast.classList.add('hidden'), 2500);
  }

  // ======================== GLOBAL CLICK & ESCAPE ========================
  document.addEventListener('click', function(e) {
    const avatarWrap = document.getElementById('avatarWrap');
    if (avatarWrap && !avatarWrap.contains(e.target)) avatarWrap.classList.remove('open');
    const logoutModal = document.getElementById('logoutModal');
    if (logoutModal && e.target === logoutModal) closeLogoutModal();
    const editModal = document.getElementById('editProfileModal');
    if (editModal && e.target === editModal) closeEditProfileModal();
  });
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      closeLogoutModal();
      closeEditProfileModal();
    }
  });
</script>

{{-- Modal Konfirmasi Kembalikan --}}
<div id="modal-kembalikan" class="hidden" style="
    position:fixed; inset:0; background:rgba(0,0,0,0.6);
    display:flex; align-items:center; justify-content:center; z-index:9999;">
    <div style="
        background:#1a3a2a; border:1px solid #2d6a4f;
        border-radius:12px; padding:32px; max-width:380px; width:90%; text-align:center;">
        <p style="color:#fff; font-size:15px; margin-bottom:24px;">
            Kembalikan buku ini?<br>
            <span style="color:#a8d5b5; font-size:13px;">Anda harus mengembalikan buku kepada pihak PICEK.</span>
        </p>
        <div style="display:flex; gap:12px; justify-content:center;">
            <button id="btn-batal-kembali" style="
                padding:10px 28px; border-radius:8px;
                background:transparent; border:1px solid #aaa;
                color:#ccc; cursor:pointer; font-size:14px;">
                Batal
            </button>
            <button id="btn-konfirmasi-kembali" style="
                padding:10px 28px; border-radius:8px;
                background:#c87941; border:none;
                color:#fff; cursor:pointer; font-size:14px; font-weight:600;">
                Ya, Kembalikan
            </button>
        </div>
    </div>
</div>

{{-- Toast Notifikasi --}}
<div id="toast-notif" class="hidden" style="
    position:fixed; bottom:32px; right:32px;
    padding:14px 24px; border-radius:10px;
    font-size:14px; color:#fff; z-index:99999;
    transition:opacity 0.3s;">
</div>
</body>
</html>