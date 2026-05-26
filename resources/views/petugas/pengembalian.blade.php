<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<title>PICEK — Pengembalian</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600&display=swap');

  :root {
    --gd:  #143a4a;
    --gm:  #1a5068;
    --gl:  #256e8c;
    --gp:  #e4f2f8;
    --acc: #38c9b0;
    --red: #e03c2a;
    --ln:  #cde4ee;
    --mu:  #637a84;
    --orange: #F08B13;
  }

  * { margin:0; padding:0; box-sizing:border-box; }
  body { background:#eef4f7; font-family:'Plus Jakarta Sans',sans-serif; min-height:100vh; }
  button { font:inherit; cursor:pointer; border:none; }

  /* ── NAVBAR ── */
  .navbar {
    width:100%; height:62px; background:var(--gm);
    display:flex; align-items:center; padding:0 28px;
    box-shadow:0 2px 12px rgba(0,0,0,.18);
    position:sticky; top:0; z-index:100;
  }

  .logo-pill { display:flex; align-items:center; gap:10px; margin-right:28px; flex-shrink:0; }
  .logo-wordmark { font-family:'Playfair Display',serif; font-size:19px; color:#fff; }

  .role-chip {
    background:rgba(56,201,176,.18); border:1px solid rgba(56,201,176,.4);
    color:var(--acc); font-size:10px; font-weight:700;
    border-radius:20px; padding:2px 8px; letter-spacing:.04em; text-transform:uppercase;
  }

  .nav-links { display:flex; align-items:center; gap:2px; flex:1; justify-content:center; }

  .nav-link {
    color:rgba(255,255,255,.65); font-size:13px; font-weight:500;
    text-decoration:none; padding:7px 13px; border-radius:8px;
    transition:color .18s, background .18s; white-space:nowrap;
  }

  .nav-link:hover { color:#fff; background:rgba(255,255,255,.08); }
  .nav-link.active { background:#fff; color:var(--gm); font-weight:600; }

  .nav-right { display:flex; align-items:center; gap:8px; flex-shrink:0; }

  .notif-wrap { position:relative; }

  .notif-btn {
    width:36px; height:36px; border-radius:50%;
    background:rgba(255,255,255,.1); border:1.5px solid rgba(255,255,255,.18);
    display:flex; align-items:center; justify-content:center;
    position:relative; transition:background .15s;
  }

  .notif-btn:hover { background:rgba(255,255,255,.2); }
  .notif-btn svg { width:18px; height:18px; color:#fff; }

  .notif-dot {
    position:absolute; top:6px; right:6px;
    width:8px; height:8px; border-radius:50%;
    background:#FBBF24; border:1.5px solid var(--gm);
  }

  .notif-dot.hidden { display:none; }

  .notif-panel {
    position:absolute; top:calc(100% + 10px); right:0;
    width:300px; background:#fff;
    border:1px solid var(--ln); border-radius:12px;
    box-shadow:0 14px 34px rgba(20,58,74,.18);
    overflow:hidden; display:none; z-index:200;
  }

  .notif-panel::before {
    content:""; position:absolute; top:-7px; right:14px;
    width:12px; height:12px; background:#fff;
    border-left:1px solid var(--ln); border-top:1px solid var(--ln);
    transform:rotate(45deg);
  }

  .notif-panel.open { display:block; }

  .notif-head {
    display:flex; align-items:center; justify-content:space-between;
    padding:12px 16px 10px; border-bottom:1px solid #e4f2f8;
  }

  .notif-head-title { font-size:13.5px; font-weight:700; color:#17231C; }
  .notif-clear-btn  { font-size:12px; font-weight:600; color:var(--gm); background:none; }
  .notif-clear-btn:hover { text-decoration:underline; }

  .notif-item {
    display:flex; align-items:flex-start; gap:10px;
    padding:11px 16px; border-bottom:1px solid #eef4f7;
    transition:background .12s;
  }

  .notif-item:last-child { border-bottom:none; }
  .notif-item:hover { background:#f4fafc; }
  .notif-item.unread { background:#F0F7FF; }

  .n-ic {
    width:32px; height:32px; border-radius:50%; flex-shrink:0;
    display:flex; align-items:center; justify-content:center;
  }

  .n-ic svg { width:15px; height:15px; }
  .n-ic.teal { background:#E0F7F3; color:#1a5068; }
  .n-ic.blue { background:#EFF4FF; color:#3B5FC0; }
  .n-ic.red  { background:#FDECEA; color:#E03C31; }

  .n-msg  { font-size:12.5px; color:#2C3A32; line-height:1.45; }
  .n-time { font-size:11px; color:var(--mu); margin-top:2px; }

  .av-wrap { position:relative; }

  .av-btn {
    display:flex; align-items:center; gap:8px;
    background:rgba(255,255,255,.1); border:1.5px solid rgba(255,255,255,.18);
    border-radius:100px; padding:4px 10px 4px 4px; transition:background .15s;
  }

  .av-btn:hover { background:rgba(255,255,255,.2); }

  .av-img {
    width:32px; height:32px; border-radius:50%;
    background:rgba(56,201,176,.25); color:var(--acc);
    display:flex; align-items:center; justify-content:center;
    font-size:12px; font-weight:700; border:1.5px solid rgba(56,201,176,.4);
    background-size:cover; background-position:center; flex-shrink:0;
  }

  .av-name { font-size:13px; font-weight:600; color:#fff; }

  .av-chevron {
    width:14px; height:14px; color:rgba(255,255,255,.7);
    transition:transform .18s; flex-shrink:0;
  }

  .av-wrap.open .av-chevron { transform:rotate(180deg); }

  .profile-menu {
    position:absolute; top:calc(100% + 10px); right:0;
    width:200px; background:#fff;
    border:1px solid var(--ln); border-radius:12px;
    box-shadow:0 14px 34px rgba(20,58,74,.18);
    padding:6px; display:none; z-index:200;
  }

  .av-wrap.open .profile-menu { display:block; }

  .profile-menu::before {
    content:""; position:absolute; top:-7px; right:22px;
    width:12px; height:12px; background:#fff;
    border-left:1px solid var(--ln); border-top:1px solid var(--ln);
    transform:rotate(45deg);
  }

  .pm-role-info {
    padding:10px 12px 8px; border-bottom:1px solid #e4f2f8; margin-bottom:4px;
  }

  .pm-role-label { font-size:10px; color:var(--mu); font-weight:600; text-transform:uppercase; letter-spacing:.05em; }
  .pm-role-name  { font-size:13px; font-weight:700; color:var(--gm); margin-top:1px; }
  .pm-role-chip  {
    display:inline-block; margin-top:4px;
    background:var(--gp); color:var(--gm);
    font-size:10px; font-weight:700; border-radius:20px; padding:2px 8px;
  }

  .pm-item {
    display:flex; align-items:center; gap:9px;
    padding:10px 12px; border-radius:8px;
    background:transparent; width:100%; text-align:left;
    font-size:13px; font-weight:600; color:#263c30;
    transition:background .12s; text-decoration:none;
  }

  .pm-item:hover { background:var(--gp); color:var(--gm); }
  .pm-item svg { width:16px; height:16px; flex-shrink:0; }
  .pm-item.danger { color:#B13326; }
  .pm-item.danger:hover { background:#FFF0EE; color:var(--red); }
  .pm-div { height:1px; background:#e4f2f8; margin:4px 0; }

  /* ── MODALS ── */
  .modal-overlay {
    position:fixed; inset:0; background:rgba(0,0,0,.55);
    display:flex; align-items:center; justify-content:center;
    z-index:1000; opacity:0; pointer-events:none; transition:opacity .2s; padding:20px;
  }
  .modal-overlay.open, .modal-overlay.show { opacity:1; pointer-events:all; }

  .modal-box {
    width:360px; padding:26px 28px; border-radius:14px;
    background:#fff; box-shadow:0 12px 40px rgba(0,0,0,.2);
  }

  .modal-box .modal-title {
    font-family:'Playfair Display',serif; font-size:18px; color:var(--gd); margin-bottom:16px;
  }

  .modal-input {
    width:100%; padding:10px 14px;
    border:1.5px solid #cde4ee; border-radius:8px;
    font-size:14px; color:#2a3a31; outline:none;
    font-family:'Plus Jakarta Sans',sans-serif;
  }

  .modal-input:focus { border-color:var(--gl); }
  .modal-actions { display:flex; gap:10px; margin-top:18px; justify-content:flex-end; }
  .modal-btn { padding:9px 20px; border-radius:8px; font-size:13px; font-weight:600; }
  .modal-cancel  { background:#eef2ef; color:#2a3a31; }
  .modal-confirm { background:var(--gm); color:#fff; }
  .modal-confirm:hover { background:var(--gl); }

  /* ── LOGOUT ── */
  .lo-overlay {
    position:fixed; inset:0; background:rgba(10,18,14,.52);
    display:none; align-items:center; justify-content:center; z-index:2100; padding:20px;
  }
  .lo-overlay.open { display:flex; }

  .lo-modal {
    width:min(380px,100%); background:#fff;
    border-radius:14px; padding:26px;
    box-shadow:0 20px 48px rgba(0,0,0,.22);
  }

  .lo-icon {
    width:44px; height:44px; border-radius:50%;
    background:#FFF0EE; color:var(--red);
    display:flex; align-items:center; justify-content:center; margin-bottom:16px;
  }

  .lo-icon svg { width:22px; height:22px; }
  .lo-modal h3 { font-size:17px; font-weight:700; color:#17231C; margin-bottom:7px; }
  .lo-modal p  { font-size:13.5px; color:#59645E; line-height:1.55; }
  .lo-actions  { display:flex; justify-content:flex-end; gap:9px; margin-top:22px; }
  .lo-btn      { border-radius:8px; min-height:38px; padding:0 16px; font-size:13px; font-weight:700; }
  .lo-cancel   { background:#EEF1EF; color:#344039; }
  .lo-confirm  { background:var(--red); color:#fff; }
  .lo-confirm:hover { opacity:.88; }

  /* ── TOAST ── */
  .toast {
    position:fixed; bottom:28px; right:28px; z-index:2000;
    background:var(--gd); color:#fff;
    padding:12px 22px; border-radius:10px; font-size:14px; font-weight:600;
    box-shadow:0 8px 24px rgba(0,0,0,.2);
    transform:translateY(60px); opacity:0; transition:all .3s ease;
    display:flex; align-items:center; gap:8px;
  }
  .toast.show { transform:translateY(0); opacity:1; }
  .toast-icon svg { width:16px; height:16px; display:block; }

  /* ════════════════════════════════════
     PAGE — PENGEMBALIAN
  ════════════════════════════════════ */
  .page { padding:24px 40px 40px; }

  .top-row {
    display:flex; justify-content:space-between; align-items:center; margin-bottom:18px;
  }

  .page-title { font-family:'Playfair Display',serif; font-size:22px; color:var(--gd); }

  .search-input {
    border:1.5px solid var(--ln); border-radius:8px;
    padding:9px 14px 9px 38px; font-size:13px; font-family:'Plus Jakarta Sans',sans-serif;
    color:#1e3828; outline:none; width:240px; background:#fff;
    transition:border-color .18s;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23637a84' stroke-width='2' stroke-linecap='round'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cline x1='21' y1='21' x2='16.65' y2='16.65'/%3E%3C/svg%3E");
    background-repeat:no-repeat; background-position:11px center;
  }

  .search-input:focus { border-color:var(--gl); }

  /* stat cards */
  .stat-row { display:flex; gap:14px; margin-bottom:20px; }

  .stat-card {
    flex:1; background:var(--gm); border-radius:12px; padding:18px 20px;
    box-shadow:0 2px 10px rgba(20,58,74,.15); position:relative; overflow:hidden;
  }

  .stat-card::after {
    content:""; position:absolute; right:-14px; top:-14px;
    width:70px; height:70px; border-radius:50%;
    background:rgba(255,255,255,.06);
  }

  .stat-label { font-size:11px; font-weight:700; color:rgba(255,255,255,.5); text-transform:uppercase; letter-spacing:.07em; margin-bottom:6px; }
  .stat-val   { font-size:26px; font-weight:700; color:#fff; font-family:'Playfair Display',serif; }
  .stat-sub   { font-size:12px; color:rgba(255,255,255,.5); margin-top:4px; }

  .stat-card.warn   .stat-val { color:#FBBF24; }
  .stat-card.danger .stat-val { color:#FF7A6B; }
  .stat-card.green  .stat-val { color:var(--acc); }

  /* filter tabs */
  .tab-row { display:flex; gap:8px; margin-bottom:16px; flex-wrap:wrap; }

  .tab-btn {
    padding:7px 18px; border-radius:32px; font-size:12.5px; font-weight:600;
    transition:all .18s; background:#cde4ee; color:var(--gm); border:none;
  }

  .tab-btn:hover { opacity:.85; }
  .tab-btn.active { background:var(--acc); color:var(--gd); box-shadow:0 3px 8px rgba(56,201,176,.3); }

  /* warning banner */
  .warning-banner {
    display:flex; align-items:center; gap:12px;
    background:rgba(224,60,42,.08); border:1px solid rgba(224,60,42,.22);
    border-radius:10px; padding:12px 18px; margin-bottom:18px;
    font-size:13px; color:#c0392b; font-weight:600;
  }

  .warning-banner svg { width:18px; height:18px; flex-shrink:0; color:var(--red); }
  .warning-banner.hidden { display:none; }

  /* table */
  .table-wrap {
    background:var(--gm); border-radius:12px;
    overflow:hidden; box-shadow:0 2px 12px rgba(20,58,74,.18);
    position:relative; margin-bottom:24px;
  }

  .table-wrap::before {
    content:""; position:absolute; left:0; top:0; bottom:0;
    width:3px; background:var(--acc);
  }

  table { width:100%; border-collapse:collapse; }
  thead tr { background:var(--gd); }

  th {
    padding:13px 16px; text-align:left; font-size:12px; font-weight:600;
    color:rgba(255,255,255,.6); text-transform:uppercase; letter-spacing:.07em; white-space:nowrap;
  }

  th:last-child { text-align:center; }
  tbody tr { border-bottom:1px solid rgba(255,255,255,.08); transition:background .14s; }
  tbody tr:last-child { border-bottom:none; }
  tbody tr:hover { background:rgba(255,255,255,.05); }
  td { padding:14px 16px; font-size:13.5px; color:#fff; vertical-align:middle; }
  td:last-child { text-align:center; }

  .empty-row td { text-align:center; padding:32px; color:rgba(255,255,255,.45); font-style:italic; font-size:14px; }

  /* kondisi badge */
  .cond-badge {
    display:inline-flex; align-items:center; gap:5px;
    padding:4px 11px; border-radius:20px; font-size:12px; font-weight:700; border:1px solid;
  }

  .cond-baik     { background:rgba(56,201,176,.15); color:var(--acc); border-color:rgba(56,201,176,.3); }
  .cond-rusak    { background:rgba(240,139,19,.15); color:#F08B13; border-color:rgba(240,139,19,.3); }
  .cond-hilang   { background:rgba(224,60,42,.15); color:#FF7A6B; border-color:rgba(224,60,42,.3); }

  /* status badge */
  .status-badge {
    display:inline-flex; align-items:center; gap:5px;
    padding:4px 11px; border-radius:20px; font-size:12px; font-weight:700;
  }

  .status-badge::before {
    content:""; width:6px; height:6px; border-radius:50%; flex-shrink:0;
  }

  .status-aktif     { background:rgba(56,201,176,.15); color:var(--acc); border:1px solid rgba(56,201,176,.3); }
  .status-aktif::before { background:var(--acc); }
  .status-terlambat { background:rgba(224,60,42,.15); color:#FF7A6B; border:1px solid rgba(224,60,42,.3); }
  .status-terlambat::before { background:#FF7A6B; }
  .status-selesai   { background:rgba(255,255,255,.08); color:rgba(255,255,255,.5); border:1px solid rgba(255,255,255,.15); }
  .status-selesai::before { background:rgba(255,255,255,.4); }

  /* blokir badge */
  .blocked-ok   { color:var(--acc); font-weight:500; }
  .blocked-yes  { color:#FF7A6B; font-weight:700; }

  /* action buttons */
  .btn-act {
    display:inline-flex; align-items:center; gap:4px;
    padding:6px 12px; border-radius:7px; font-size:12px; font-weight:600;
    transition:background .15s; margin:0 2px;
  }

  .btn-act svg { width:12px; height:12px; flex-shrink:0; }

  .btn-proses {
    background:rgba(56,201,176,.15); border:1px solid rgba(56,201,176,.3); color:var(--acc);
  }
  .btn-proses:hover { background:rgba(56,201,176,.28); }

  .btn-detail-tbl {
    background:rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.18); color:rgba(255,255,255,.7);
  }
  .btn-detail-tbl:hover { background:rgba(255,255,255,.15); }

  /* ── MODAL PENGEMBALIAN ── */
  .modal-lg {
    background:#fff; border-radius:16px; padding:32px 36px;
    width:540px; max-width:96vw;
    box-shadow:0 20px 60px rgba(0,0,0,.25);
    transform:translateY(20px); transition:transform .25s ease; position:relative;
    max-height:90vh; overflow-y:auto;
  }

  .modal-overlay.open .modal-lg { transform:translateY(0); }

  .modal-title-lg {
    font-family:'Playfair Display',serif; font-size:20px; color:var(--gd); margin-bottom:20px;
  }

  .modal-close {
    position:absolute; top:16px; right:18px;
    background:none; font-size:20px; color:#8aaa96; line-height:1;
  }
  .modal-close:hover { color:var(--red); }

  .detail-row { display:flex; gap:14px; margin-bottom:14px; flex-wrap:wrap; }
  .detail-field { flex:1; min-width:140px; }
  .detail-label { font-size:11px; font-weight:700; color:#4a6358; text-transform:uppercase; letter-spacing:.06em; margin-bottom:4px; }
  .detail-val   { font-size:14px; color:#1e3828; font-weight:500; }
  .detail-chip  {
    display:inline-block; padding:3px 12px;
    background:var(--gp); color:var(--gm);
    border-radius:20px; font-size:13px; font-weight:600;
  }

  .modal-divider { height:1px; background:#e4f2f8; margin:16px 0; }

  /* kondisi radio */
  .kondisi-group { display:flex; gap:10px; margin-top:6px; }

  .cond-radio { display:none; }

  .cond-label {
    flex:1; border:1.5px solid #cde4ee; border-radius:10px;
    padding:10px 12px; cursor:pointer; text-align:center;
    font-size:13px; font-weight:600; color:#4a6358; transition:all .18s;
    display:flex; flex-direction:column; align-items:center; gap:5px;
  }

  .cond-label svg { width:18px; height:18px; }

  .cond-radio:checked + .cond-label.lbl-baik   { border-color:var(--acc); background:#E0F7F3; color:var(--gm); }
  .cond-radio:checked + .cond-label.lbl-rusak  { border-color:#F08B13; background:#FEF3E2; color:#a05a00; }
  .cond-radio:checked + .cond-label.lbl-hilang { border-color:var(--red); background:#FDECEA; color:#b02318; }

  .cond-label:hover { border-color:#97c5d6; }

  /* blokir preview */
  .blokir-preview {
    background:#f4fafc; border:1.5px solid var(--ln); border-radius:10px;
    padding:14px 18px; margin-top:8px; display:none;
  }

  .blokir-preview.show { display:block; }
  .bp-row  { display:flex; justify-content:space-between; font-size:13px; color:#4a6358; padding:4px 0; }
  .bp-total{ font-weight:700; color:#b02318; font-size:14px; border-top:1px solid var(--ln); padding-top:8px; margin-top:4px; }

  /* catatan input */
  .note-input {
    width:100%; padding:10px 14px; border:1.5px solid #cde4ee; border-radius:8px;
    font-size:13.5px; color:#2a3a31; outline:none; resize:vertical;
    font-family:'Plus Jakarta Sans',sans-serif; min-height:72px;
    transition:border-color .18s;
  }
  .note-input:focus { border-color:var(--gl); }

  .modal-footer { margin-top:22px; display:flex; justify-content:flex-end; gap:10px; }
  .btn-tutup { padding:10px 22px; border-radius:8px; background:#eef4f7; border:1.5px solid var(--ln); color:#4a6358; font-size:14px; font-weight:600; }
  .btn-tutup:hover { background:#d8eaf3; }
  .btn-proses-modal { padding:10px 22px; border-radius:8px; background:var(--gm); color:#fff; font-size:14px; font-weight:600; border:none; }
  .btn-proses-modal:hover { background:var(--gl); }

  /* ── RIWAYAT PANEL ── */
  .bottom-panels { display:grid; grid-template-columns:1fr 1fr; gap:18px; }

  .panel {
    background:var(--gm); border-radius:12px;
    box-shadow:0 2px 10px rgba(20,58,74,.18); padding:22px 24px; color:#fff;
  }

  .panel-title {
    font-family:'Playfair Display',serif; font-size:17px; margin-bottom:16px;
    display:flex; justify-content:space-between; align-items:center;
  }

  .panel-badge {
    font-size:11px; font-weight:700; color:rgba(255,255,255,.45);
    background:rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.15);
    border-radius:20px; padding:4px 10px;
  }

  .riwayat-item {
    display:flex; justify-content:space-between; align-items:flex-start;
    padding:12px 0; border-bottom:1px solid rgba(255,255,255,.08); gap:12px;
  }

  .riwayat-item:last-child { border-bottom:none; }

  .ri-left { flex:1; min-width:0; }
  .ri-nama { font-size:13.5px; font-weight:600; color:#fff; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
  .ri-judul { font-size:12px; color:rgba(255,255,255,.5); margin-top:2px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
  .ri-tgl   { font-size:11.5px; color:rgba(255,255,255,.35); margin-top:4px; }

  .ri-right { text-align:right; flex-shrink:0; }
  .ri-blocked-yes { font-size:12px; color:#FF7A6B; font-weight:700; }
  .ri-blocked-no  { font-size:12px; color:var(--acc); font-weight:500; }

  /* summary blokir panel */
  .blocked-summary { display:flex; flex-direction:column; gap:10px; }

  .bs-item {
    display:flex; justify-content:space-between; align-items:center;
    padding:12px 14px; background:rgba(255,255,255,.06); border-radius:9px;
  }

  .bs-nama  { font-size:13px; font-weight:600; }
  .bs-reason { font-size:11.5px; color:rgba(255,255,255,.45); margin-top:2px; }
  .bs-status { font-size:13px; font-weight:700; color:#FF7A6B; }
  .bs-empty { font-size:13px; color:rgba(255,255,255,.35); font-style:italic; padding:6px 0; }

  @media (max-width:900px) {
    .navbar { padding:0 16px; }
    .nav-links { display:none; }
    .page { padding:18px 16px 32px; }
    .top-row { flex-direction:column; align-items:flex-start; gap:10px; }
    .stat-row { flex-wrap:wrap; }
    .stat-card { min-width:calc(50% - 7px); }
    .table-wrap { overflow-x:auto; }
    table { min-width:780px; }
    .bottom-panels { grid-template-columns:1fr; }
    .av-name { display:none; }
    .search-input { width:180px; }
  }
</style>
</head>
<body>

<!-- NAVBAR (identik) -->
<nav class="navbar">
  <div class="logo-pill">
    <span class="logo-wordmark">PICEK</span>
    <span class="role-chip">Petugas</span>
  </div>

  <div class="nav-links">
    <a class="nav-link" href="dashboord">Dashboard</a>
    <a class="nav-link" href="peminjaman">Peminjaman</a>
    <a class="nav-link active" href="pengembalian">Pengembalian</a>
    <a class="nav-link" href="katalogbuku">Katalog Buku</a>
    <a class="nav-link" href="ulasanjay">Ulasan</a>
  </div>

  <div class="nav-right">

    <!-- NOTIF -->
    <div class="notif-wrap" id="notifWrap">
      <button class="notif-btn" id="notifBtn" title="Notifikasi">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
          <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
        </svg>
        <span class="notif-dot" id="notifDot"></span>
      </button>

      <div class="notif-panel" id="notifPanel">
        <div class="notif-head">
          <span class="notif-head-title">Notifikasi</span>
          <button class="notif-clear-btn" id="notifClear">Tandai semua dibaca</button>
        </div>
        <div id="notifList">
          <div class="notif-item unread">
            <div class="n-ic teal">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 3h12l1 18H5L6 3z"/><path d="M12 3v10l-3-2-3 2"/></svg>
            </div>
            <div>
              <div class="n-msg">Permintaan peminjaman dari <b>Reza Pratama</b> menunggu konfirmasi.</div>
              <div class="n-time">5 menit lalu</div>
            </div>
          </div>
          <div class="notif-item unread">
            <div class="n-ic red">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            </div>
            <div>
              <div class="n-msg">Stok buku <b>Filsafat Ilmu</b> hampir habis (5 tersisa).</div>
              <div class="n-time">30 menit lalu</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- PROFIL -->
    <div class="av-wrap" id="avWrap">
      <button class="av-btn" id="avBtn" type="button">
        <div class="av-img" id="navAvatar">PT</div>
        <span class="av-name">Petugas</span>
        <svg class="av-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
          <polyline points="6 9 12 15 18 9"/>
        </svg>
      </button>

      <div class="profile-menu">
        <div class="pm-role-info">
          <div class="pm-role-label">Masuk sebagai</div>
          <div class="pm-role-name">Budi Santoso</div>
          <span class="pm-role-chip">Petugas</span>
        </div>

        <button class="pm-item" type="button" onclick="location.href='profile-petugas'">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <path d="M20 21a8 8 0 0 0-16 0"/><circle cx="12" cy="7" r="4"/>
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

<!-- PAGE -->
<div class="page">

  <div class="top-row">
    <span class="page-title">Pengembalian</span>
    <input class="search-input" id="searchInput" placeholder="Cari nama atau judul buku…" oninput="render()"/>
  </div>

  <!-- STAT CARDS -->
  <div class="stat-row" id="statRow"></div>

  <!-- WARNING BANNER (keterlambatan) -->
  <div class="warning-banner" id="warningBanner">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
      <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
    </svg>
    <span id="warningBannerMsg"></span>
  </div>

  <!-- FILTER TABS -->
  <div class="tab-row" id="tabRow"></div>

  <!-- TABLE -->
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Peminjam</th>
          <th>Judul Buku</th>
          <th>Tgl Pinjam</th>
          <th>Tgl Kembali</th>
          <th>Keterlambatan</th>
          <th>Status Akun</th>
          <th>Kondisi</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody id="tableBody"></tbody>
    </table>
  </div>

  <!-- BOTTOM PANELS -->
  <div class="bottom-panels">
    <!-- Riwayat terbaru -->
    <div class="panel">
      <div class="panel-title">
        Riwayat Pengembalian
        <span class="panel-badge">Terbaru</span>
      </div>
      <div id="riwayatList"></div>
    </div>

    <!-- Akun yang diblokir -->
    <div class="panel">
      <div class="panel-title">
        Akun Diblokir
        <span class="panel-badge" id="blockedCount">0</span>
      </div>
      <div class="blocked-summary" id="blockedSummary"></div>
    </div>
  </div>

</div>

<!-- MODAL PROSES PENGEMBALIAN -->
<div class="modal-overlay" id="prosesOverlay">
  <div class="modal-lg">
    <button class="modal-close" onclick="closeProses()">✕</button>
    <div class="modal-title-lg">Proses Pengembalian</div>

    <div class="detail-row">
      <div class="detail-field">
        <div class="detail-label">Peminjam</div>
        <div class="detail-val" id="pNama">—</div>
      </div>
      <div class="detail-field">
        <div class="detail-label">ID Anggota</div>
        <div class="detail-val" id="pId" style="font-family:monospace;font-size:13px">—</div>
      </div>
    </div>

    <div class="detail-row">
      <div class="detail-field" style="flex:unset;width:100%">
        <div class="detail-label">Judul Buku</div>
        <div class="detail-val" id="pJudul">—</div>
      </div>
    </div>

    <div class="detail-row">
      <div class="detail-field">
        <div class="detail-label">Tgl Pinjam</div>
        <div class="detail-val" id="pTglPinjam">—</div>
      </div>
      <div class="detail-field">
        <div class="detail-label">Tgl Kembali (Jadwal)</div>
        <div class="detail-val" id="pTglKembali">—</div>
      </div>
    </div>

    <div class="detail-row">
      <div class="detail-field">
        <div class="detail-label">Hari Terlambat</div>
        <div class="detail-val" id="pHariTerlambat">—</div>
      </div>
      <div class="detail-field">
        <div class="detail-label">Konsekuensi Blokir</div>
        <div class="detail-val" id="pBlokirInfo">—</div>
      </div>
    </div>

    <div class="modal-divider"></div>

    <!-- Kondisi buku -->
    <div class="detail-label" style="margin-bottom:8px">Kondisi Buku Dikembalikan</div>
    <div class="kondisi-group">
      <input type="radio" name="kondisi" id="kondBaik" class="cond-radio" value="baik" checked onchange="updateBlokirPreview()">
      <label for="kondBaik" class="cond-label lbl-baik">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
        Baik
      </label>

      <input type="radio" name="kondisi" id="kondRusak" class="cond-radio" value="rusak" onchange="updateBlokirPreview()">
      <label for="kondRusak" class="cond-label lbl-rusak">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
        Rusak
      </label>

      <input type="radio" name="kondisi" id="kondHilang" class="cond-radio" value="hilang" onchange="updateBlokirPreview()">
      <label for="kondHilang" class="cond-label lbl-hilang">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        Hilang
      </label>
    </div>

    <!-- Blokir preview -->
    <div class="blokir-preview" id="blokirPreview">
      <div class="bp-row"><span>Keterlambatan</span><span id="bpTerlambat">0 hari</span></div>
      <div class="bp-row" id="bpKondisiRow" style="display:none"><span id="bpKondisiLabel">Kondisi</span><span id="bpKondisiVal">—</span></div>
      <div class="bp-row bp-total"><span>Akun akan diblokir?</span><span id="bpTotal">Tidak</span></div>
    </div>

    <!-- Catatan -->
    <div style="margin-top:16px">
      <div class="detail-label" style="margin-bottom:6px">Catatan Petugas</div>
      <textarea class="note-input" id="prosesNote" placeholder="Opsional — tambahkan catatan kondisi, alasan blokir, dll."></textarea>
    </div>

    <div class="modal-footer">
      <button class="btn-tutup" onclick="closeProses()">Batal</button>
      <button class="btn-proses-modal" onclick="submitProses()">Selesaikan Pengembalian</button>
    </div>
  </div>
</div>

<!-- MODAL DETAIL (view-only setelah selesai) -->
<div class="modal-overlay" id="detailOverlay">
  <div class="modal-lg">
    <button class="modal-close" onclick="closeDetail()">✕</button>
    <div class="modal-title-lg">Detail Pengembalian</div>

    <div class="detail-row">
      <div class="detail-field">
        <div class="detail-label">Peminjam</div>
        <div class="detail-val" id="dNama">—</div>
      </div>
      <div class="detail-field">
        <div class="detail-label">ID Anggota</div>
        <div class="detail-val" id="dId" style="font-family:monospace;font-size:13px">—</div>
      </div>
    </div>

    <div class="detail-row">
      <div class="detail-field" style="flex:unset;width:100%">
        <div class="detail-label">Judul Buku</div>
        <div class="detail-val" id="dJudul">—</div>
      </div>
    </div>

    <div class="modal-divider"></div>

    <div class="detail-row">
      <div class="detail-field">
        <div class="detail-label">Tgl Pinjam</div>
        <div class="detail-val" id="dTglPinjam">—</div>
      </div>
      <div class="detail-field">
        <div class="detail-label">Tgl Kembali (Jadwal)</div>
        <div class="detail-val" id="dTglKembali">—</div>
      </div>
    </div>

    <div class="detail-row">
      <div class="detail-field">
        <div class="detail-label">Kondisi</div>
        <div class="detail-val" id="dKondisi">—</div>
      </div>
      <div class="detail-field">
        <div class="detail-label">Status Akun</div>
        <div class="detail-val" id="dBlokir">—</div>
      </div>
    </div>

    <div class="detail-row">
      <div class="detail-field" style="flex:unset;width:100%">
        <div class="detail-label">Catatan</div>
        <div class="detail-val" id="dCatatan">—</div>
      </div>
    </div>

    <div class="modal-footer">
      <button class="btn-tutup" onclick="closeDetail()">Tutup</button>
    </div>
  </div>
</div>

<!-- MODAL EDIT PROFIL -->
<div class="modal-overlay" id="editProfileModal">
  <div class="modal-box">
    <div class="modal-title">Edit Profil</div>
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px;">
      <div class="av-img" id="profilePreview" style="width:48px;height:48px;font-size:15px">PT</div>
      <input type="file" id="editPhotoInput" accept="image/*">
    </div>
    <input class="modal-input" id="editNameInput" placeholder="Nama…" value="Budi Santoso" style="margin-bottom:10px">
    <input class="modal-input" id="editEmailInput" type="email" placeholder="Gmail…" value="budi@gmail.com" style="margin-bottom:10px">
    <input class="modal-input" id="editPasswordInput" type="password" placeholder="Password baru…" style="margin-bottom:10px">
    <div class="modal-actions">
      <button class="modal-btn modal-cancel" id="btnEditProfileCancel">Batal</button>
      <button class="modal-btn modal-confirm" id="btnEditProfileSave">Simpan</button>
    </div>
  </div>
</div>

<!-- MODAL LOGOUT -->
<div class="lo-overlay" id="logoutOverlay">
  <div class="lo-modal">
    <div class="lo-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
        <polyline points="16 17 21 12 16 7"/>
        <line x1="21" y1="12" x2="9" y2="12"/>
      </svg>
    </div>
    <h3>Keluar dari Portal Petugas?</h3>
    <p>Sesi Anda akan diakhiri. Pastikan semua data peminjaman sudah disimpan sebelum keluar.</p>
    <div class="lo-actions">
      <button class="lo-btn lo-cancel" id="btnLogoutCancel">Batal</button>
      <button class="lo-btn lo-confirm" id="btnLogoutConfirm">Ya, Keluar</button>
    </div>
  </div>
</div>

<!-- TOAST -->
<div class="toast" id="toast">
  <span class="toast-icon" id="toastIcon"></span>
  <span id="toastMsg"></span>
</div>

<script>
/* ══════════════════════════════════
   DATA BLOKIR AKUN
══════════════════════════════════ */
let returns = [
  { id:1, nama:"Siti Nurhaliza",  anggotaId:"MBR-0034", judul:"Pengantar Ilmu Ekonomi",                    tglPinjam:"2025-04-20", tglKembali:"2025-05-04", tglKembaliAktual:null, status:"terlambat", kondisi:null,   blocked:false, blockReason:"", catatan:"Sudah dihubungi via WA." },
  { id:2, nama:"Andi Firmansyah", anggotaId:"MBR-0017", judul:"Same as Ever",                              tglPinjam:"2025-04-28", tglKembali:"2025-05-12", tglKembaliAktual:null, status:"aktif",     kondisi:null,   blocked:false, blockReason:"", catatan:"-" },
  { id:3, nama:"Linda Wulandari", anggotaId:"MBR-0061", judul:"Mikroekonomi: Pengantar, Konsep Dasar",     tglPinjam:"2025-05-02", tglKembali:"2025-05-16", tglKembaliAktual:null, status:"aktif",     kondisi:null,   blocked:false, blockReason:"", catatan:"-" },
  { id:4, nama:"Dewi Rahmawati",  anggotaId:"MBR-0055", judul:"Machiavelli: The Prince",                   tglPinjam:"2025-04-15", tglKembali:"2025-04-29", tglKembaliAktual:"2025-04-29", status:"selesai", kondisi:"baik",  blocked:false, blockReason:"", catatan:"Dikembalikan tepat waktu." },
  { id:5, nama:"Hendra Gunawan",  anggotaId:"MBR-0028", judul:"Same as Ever",                              tglPinjam:"2025-03-10", tglKembali:"2025-03-24", tglKembaliAktual:"2025-03-30", status:"selesai", kondisi:"rusak", blocked:true,  blockReason:"Rusak: sampul sobek.", catatan:"Sampul sobek." },
  { id:6, nama:"Bima Saputra",    anggotaId:"MBR-0042", judul:"Filsafat Ilmu: Sebuah Pengantar Populer",  tglPinjam:"2025-04-01", tglKembali:"2025-04-15", tglKembaliAktual:null, status:"terlambat", kondisi:null,   blocked:false, blockReason:"", catatan:"-" },
];

const TABS = ["Semua", "Aktif", "Terlambat", "Selesai"];
let activeTab = "Semua";
let prosesId   = null;
let selectedProfilePhoto = null;
const TODAY = new Date("2025-05-17");

/* ══════════════════════════════════
   UTILS
══════════════════════════════════ */
function esc(s){ return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }

function fmtDate(d) {
  if (!d || d === '-') return '-';
  const [y,m,dy] = d.split('-');
  const months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
  return `${+dy} ${months[+m-1]} ${y}`;
}

function hariTerlambat(tglKembali) {
  const due = new Date(tglKembali);
  const diff = Math.floor((TODAY - due) / 86400000);
  return Math.max(0, diff);
}

/* ══════════════════════════════════
   BLOKIR LOGIC
══════════════════════════════════ */
function hitungBlokirAlasan(item, kondisi) {
  const hari = hariTerlambat(item.tglKembali);
  let shouldBlock = false;
  let reasonParts = [];

 if (hari > 3) {   
  shouldBlock = true;
  reasonParts.push(`Terlambat ${hari} hari`);
}

  if (kondisi === 'rusak') {
    shouldBlock = true;
    reasonParts.push('Buku rusak');
  }

  if (kondisi === 'hilang') {
    shouldBlock = true;
    reasonParts.push('Buku hilang');
  }

  return {
    hariTerlambat: hari,
    shouldBlock,
    reason: reasonParts.join(' • ') || 'Tidak ada pelanggaran',
  };
}

/* ══════════════════════════════════
   STATS
══════════════════════════════════ */
function renderStats() {
  const aktif     = returns.filter(r => r.status === 'aktif').length;
  const terlambat = returns.filter(r => r.status === 'terlambat').length;
  const selesai   = returns.filter(r => r.status === 'selesai').length;
  const totalBlocked = returns.filter(r => r.blocked).length;

  document.getElementById('statRow').innerHTML = `
    <div class="stat-card">
      <div class="stat-label">Sedang Dipinjam</div>
      <div class="stat-val">${aktif}</div>
      <div class="stat-sub">Belum dikembalikan</div>
    </div>
    <div class="stat-card danger">
      <div class="stat-label">Terlambat</div>
      <div class="stat-val">${terlambat}</div>
      <div class="stat-sub">Melewati batas pengembalian</div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Sudah Dikembalikan</div>
      <div class="stat-val">${selesai}</div>
      <div class="stat-sub">Bulan ini</div>
    </div>
    <div class="stat-card ${totalBlocked > 0 ? 'danger' : 'green'}">
      <div class="stat-label">Akun Diblokir</div>
      <div class="stat-val">${totalBlocked}</div>
      <div class="stat-sub">${totalBlocked > 0 ? 'Akun dibekukan' : 'Semua akun aktif'}</div>
    </div>
  `;

  // warning banner keterlambatan
  const banner = document.getElementById('warningBanner');
  const terlambatItems = returns.filter(r => r.status === 'terlambat');
  if (terlambatItems.length > 0) {
    document.getElementById('warningBannerMsg').textContent =
      `${terlambatItems.length} peminjaman melewati batas waktu pengembalian. Segera hubungi anggota terkait.`;
    banner.classList.remove('hidden');
  } else {
    banner.classList.add('hidden');
  }
}

/* ══════════════════════════════════
   TABS
══════════════════════════════════ */
function renderTabs() {
  document.getElementById('tabRow').innerHTML = TABS.map(t => `
    <button class="tab-btn ${activeTab === t ? 'active' : ''}" onclick="setTab('${t}')">${t}</button>
  `).join('');
}

function setTab(t) { activeTab = t; render(); }

/* ══════════════════════════════════
   TABLE
══════════════════════════════════ */
function renderTable() {
  const tbody = document.getElementById('tableBody');
  const q = document.getElementById('searchInput').value.toLowerCase();

  let filtered = activeTab === 'Semua'
    ? returns
    : returns.filter(r => r.status === activeTab.toLowerCase());

  if (q) filtered = filtered.filter(r =>
    r.nama.toLowerCase().includes(q) ||
    r.judul.toLowerCase().includes(q) ||
    r.anggotaId.toLowerCase().includes(q)
  );

  if (filtered.length === 0) {
    tbody.innerHTML = '<tr class="empty-row"><td colspan="8">Tidak ada data ditemukan.</td></tr>';
    return;
  }

  tbody.innerHTML = filtered.map(r => {
    const hari = hariTerlambat(r.tglKembali);
    const belumSelesai = r.status !== 'selesai';

    const hariHtml = r.status === 'selesai'
      ? `<span style="color:rgba(255,255,255,.4);font-size:12px">—</span>`
      : hari > 0
        ? `<span style="color:#FF7A6B;font-weight:700">${hari} hari</span>`
        : `<span style="color:var(--acc);font-size:12px">Tepat waktu</span>`;

    const blokirHtml = r.status === 'selesai'
      ? (r.blocked
          ? `<span class="blocked-yes">Diblokir</span>`
          : `<span class="blocked-ok">Aktif</span>`)
      : `<span style="color:rgba(255,255,255,.35);font-size:12px">—</span>`;

    const kondisiHtml = r.kondisi
      ? `<span class="cond-badge cond-${r.kondisi}">${r.kondisi.charAt(0).toUpperCase()+r.kondisi.slice(1)}</span>`
      : `<span style="color:rgba(255,255,255,.35);font-size:12px">Belum dinilai</span>`;

    const stMap = {
      aktif:     { cls:'status-aktif',     label:'Aktif' },
      terlambat: { cls:'status-terlambat', label:'Terlambat' },
      selesai:   { cls:'status-selesai',   label:'Selesai' },
    };
    const sm = stMap[r.status] || { cls:'', label: r.status };
    const stHtml = `<span class="status-badge ${sm.cls}">${sm.label}</span>`;

    const aksiHtml = r.status !== 'selesai'
      ? `<div style="display:inline-flex;align-items:center;gap:4px">
           <button class="btn-act btn-proses" onclick="openProses(${r.id})">
             <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3"/></svg>
             Proses
           </button>
         </div>`
      : `<button class="btn-act btn-detail-tbl" onclick="openDetail(${r.id})">
           <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
           Detail
         </button>`;

    return `
      <tr>
        <td>
          <div style="font-weight:600">${esc(r.nama)}</div>
          <div style="font-size:11.5px;color:rgba(255,255,255,.45);margin-top:2px;font-family:monospace">${esc(r.anggotaId)}</div>
        </td>
        <td style="max-width:200px">
          <div style="font-weight:500;line-height:1.4">${esc(r.judul)}</div>
        </td>
        <td style="white-space:nowrap">${fmtDate(r.tglPinjam)}</td>
        <td style="white-space:nowrap">${fmtDate(r.tglKembali)}</td>
        <td>${hariHtml}</td>
        <td>${blokirHtml}</td>
        <td>${kondisiHtml}</td>
        <td>${aksiHtml}</td>
      </tr>`;
  }).join('');
}

/* ══════════════════════════════════
   BOTTOM PANELS
══════════════════════════════════ */
function renderPanels() {
  // Riwayat terbaru (yang sudah selesai)
  const selesai = returns.filter(r => r.status === 'selesai').slice(-5).reverse();
  const rList = document.getElementById('riwayatList');

  if (selesai.length === 0) {
    rList.innerHTML = '<div class="bs-empty">Belum ada pengembalian selesai.</div>';
  } else {
    rList.innerHTML = selesai.map(r => `
      <div class="riwayat-item">
        <div class="ri-left">
          <div class="ri-nama">${esc(r.nama)}</div>
          <div class="ri-judul">${esc(r.judul)}</div>
          <div class="ri-tgl">${fmtDate(r.tglKembaliAktual || r.tglKembali)}</div>
        </div>
        <div class="ri-right">
          ${r.blocked
            ? `<div class="ri-blocked-yes">Diblokir</div><div style="font-size:10.5px;color:rgba(255,255,255,.35);margin-top:2px">${r.blockReason}</div>`
            : `<div class="ri-blocked-no">Akun aktif</div>`}
        </div>
      </div>
    `).join('');
  }

  // Akun diblokir
  const blockedList = returns.filter(r => r.blocked);
  document.getElementById('blockedCount').textContent = blockedList.length;

  const bsList = document.getElementById('blockedSummary');
  if (blockedList.length === 0) {
    bsList.innerHTML = '<div class="bs-empty">Tidak ada akun yang diblokir.</div>';
  } else {
    bsList.innerHTML = blockedList.map(r => `
      <div class="bs-item">
        <div>
          <div class="bs-nama">${esc(r.nama)}</div>
          <div class="bs-reason">${esc(r.blockReason)}</div>
        </div>
        <div class="bs-status">Diblokir</div>
      </div>
    `).join('');
  }
}

/* ══════════════════════════════════
   MODAL PROSES
══════════════════════════════════ */
function openProses(id) {
  const r = returns.find(x => x.id === id);
  if (!r) return;
  prosesId = id;

  document.getElementById('pNama').textContent     = r.nama;
  document.getElementById('pId').textContent       = r.anggotaId;
  document.getElementById('pJudul').textContent    = r.judul;
  document.getElementById('pTglPinjam').textContent= fmtDate(r.tglPinjam);
  document.getElementById('pTglKembali').textContent= fmtDate(r.tglKembali);
  document.getElementById('prosesNote').value      = r.catatan === '-' ? '' : r.catatan;

  // reset kondisi ke baik
  document.getElementById('kondBaik').checked = true;
  updateBlokirPreview();

  document.getElementById('prosesOverlay').classList.add('open');
}

function closeProses() {
  document.getElementById('prosesOverlay').classList.remove('open');
  prosesId = null;
}

function updateBlokirPreview() {
  const r = returns.find(x => x.id === prosesId);
  if (!r) return;

  const kondisi = document.querySelector('input[name="kondisi"]:checked').value;
  const { hariTerlambat: hari, shouldBlock, reason } = hitungBlokirAlasan(r, kondisi);

  document.getElementById('pHariTerlambat').textContent = hari > 0 ? `${hari} hari` : 'Tidak terlambat';
  document.getElementById('pBlokirInfo').textContent = shouldBlock ? 'Ya, akun akan diblokir' : 'Tidak';

  const preview = document.getElementById('blokirPreview');
  const kondisiRow = document.getElementById('bpKondisiRow');

  document.getElementById('bpTerlambat').textContent = `${hari} hari`;
  document.getElementById('bpTotal').textContent = shouldBlock ? 'Ya' : 'Tidak';

  if (shouldBlock) {
    preview.classList.add('show');
    if (kondisi === 'rusak') {
      kondisiRow.style.display = 'flex';
      document.getElementById('bpKondisiLabel').textContent = 'Kerusakan';
      document.getElementById('bpKondisiVal').textContent = 'Ya';
    } else if (kondisi === 'hilang') {
      kondisiRow.style.display = 'flex';
      document.getElementById('bpKondisiLabel').textContent = 'Kehilangan';
      document.getElementById('bpKondisiVal').textContent = 'Ya';
    } else {
      kondisiRow.style.display = 'none';
    }
  } else {
    preview.classList.remove('show');
  }
}

function submitProses() {
  const r = returns.find(x => x.id === prosesId);
  if (!r) return;

  const kondisi = document.querySelector('input[name="kondisi"]:checked').value;
  const note    = document.getElementById('prosesNote').value.trim();
  const { shouldBlock, reason } = hitungBlokirAlasan(r, kondisi);

  r.status           = 'selesai';
  r.kondisi          = kondisi;
  r.tglKembaliAktual = TODAY.toISOString().split('T')[0];
  r.catatan          = note || '-';
  r.blocked          = shouldBlock;
  r.blockReason      = shouldBlock ? reason : '';

  closeProses();
  render();
  showToast(`Pengembalian ${r.nama} berhasil diproses.${shouldBlock ? ' Akun diblokir: ' + reason : ''}`);
}

/* ══════════════════════════════════
   MODAL DETAIL (selesai)
══════════════════════════════════ */
function openDetail(id) {
  const r = returns.find(x => x.id === id);
  if (!r) return;

  document.getElementById('dNama').textContent     = r.nama;
  document.getElementById('dId').textContent       = r.anggotaId;
  document.getElementById('dJudul').textContent    = r.judul;
  document.getElementById('dTglPinjam').textContent= fmtDate(r.tglPinjam);
  document.getElementById('dTglKembali').textContent= fmtDate(r.tglKembali);
  document.getElementById('dCatatan').textContent  = r.catatan || '-';

  const condMap = { baik:'Baik', rusak:'Rusak', hilang:'Hilang' };
  const condClass = { baik:'cond-baik', rusak:'cond-rusak', hilang:'cond-hilang' };
  document.getElementById('dKondisi').innerHTML = r.kondisi
    ? `<span class="cond-badge ${condClass[r.kondisi]}">${condMap[r.kondisi]}</span>` : '—';

  document.getElementById('dBlokir').innerHTML = r.blocked
    ? `<span style="color:#b02318;font-weight:700">Diblokir</span><div style="font-size:12px;color:#4a6358;margin-top:4px">${esc(r.blockReason)}</div>`
    : '<span style="color:#4a8065">Akun aktif</span>';

  document.getElementById('detailOverlay').classList.add('open');
}

function closeDetail() { document.getElementById('detailOverlay').classList.remove('open'); }

/* ══════════════════════════════════
   RENDER UTAMA
══════════════════════════════════ */
function render() {
  renderStats();
  renderTabs();
  renderTable();
  renderPanels();
}

/* ══════════════════════════════════
   NAVBAR LOGIC
══════════════════════════════════ */
const notifBtn   = document.getElementById('notifBtn');
const notifPanel = document.getElementById('notifPanel');
const notifWrap  = document.getElementById('notifWrap');

notifBtn.addEventListener('click', e => { e.stopPropagation(); notifPanel.classList.toggle('open'); });
document.getElementById('notifClear').addEventListener('click', () => {
  document.querySelectorAll('.notif-item.unread').forEach(el => el.classList.remove('unread'));
  document.getElementById('notifDot').classList.add('hidden');
});

const avWrap = document.getElementById('avWrap');
const avBtn  = document.getElementById('avBtn');
avBtn.addEventListener('click', e => { e.stopPropagation(); avWrap.classList.toggle('open'); });

document.addEventListener('click', e => {
  if (!notifWrap.contains(e.target)) notifPanel.classList.remove('open');
  if (!avWrap.contains(e.target)) avWrap.classList.remove('open');
});

// Edit Profil
const editProfileModal = document.getElementById('editProfileModal');
document.getElementById('btnEditProfile').addEventListener('click', () => {
  avWrap.classList.remove('open');
  editProfileModal.classList.add('show');
});
document.getElementById('btnEditProfileCancel').addEventListener('click', () => {
  editProfileModal.classList.remove('show');
});
editProfileModal.addEventListener('click', e => {
  if (e.target === editProfileModal) editProfileModal.classList.remove('show');
});

document.getElementById('editPhotoInput').addEventListener('change', () => {
  const file = document.getElementById('editPhotoInput').files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = e => {
    selectedProfilePhoto = e.target.result;
    paintAvatar(document.getElementById('profilePreview'), selectedProfilePhoto);
  };
  reader.readAsDataURL(file);
});

document.getElementById('btnEditProfileSave').addEventListener('click', () => {
  const name  = document.getElementById('editNameInput').value.trim();
  const email = document.getElementById('editEmailInput').value.trim();
  if (!name) { alert('Nama tidak boleh kosong'); return; }
  if (!email.endsWith('@gmail.com')) { alert('Email harus Gmail'); return; }
  document.querySelector('.av-name').textContent = name;
  if (selectedProfilePhoto) paintAvatar(document.getElementById('navAvatar'), selectedProfilePhoto);
  document.getElementById('editPasswordInput').value = '';
  editProfileModal.classList.remove('show');
  showToast('Profil berhasil diperbarui!');
});

// Logout
document.getElementById('btnLogout').addEventListener('click', () => {
  avWrap.classList.remove('open');
  document.getElementById('logoutOverlay').classList.add('open');
});
document.getElementById('btnLogoutCancel').addEventListener('click', () => {
  document.getElementById('logoutOverlay').classList.remove('open');
});
document.getElementById('btnLogoutConfirm').addEventListener('click', () => { location.href='login'; });
document.getElementById('logoutOverlay').addEventListener('click', e => {
  if (e.target === document.getElementById('logoutOverlay'))
    document.getElementById('logoutOverlay').classList.remove('open');
});

// Overlay tutup klik luar
document.getElementById('prosesOverlay').addEventListener('click', e => {
  if (e.target === document.getElementById('prosesOverlay')) closeProses();
});
document.getElementById('detailOverlay').addEventListener('click', e => {
  if (e.target === document.getElementById('detailOverlay')) closeDetail();
});

// ESC
document.addEventListener('keydown', e => {
  if (e.key === 'Escape') {
    closeProses(); closeDetail();
    editProfileModal.classList.remove('show');
    document.getElementById('logoutOverlay').classList.remove('open');
    notifPanel.classList.remove('open');
    avWrap.classList.remove('open');
  }
});

function paintAvatar(el, photo) {
  el.style.backgroundImage = `url('${photo}')`;
  el.style.backgroundSize = 'cover';
  el.style.backgroundPosition = 'center';
  el.textContent = '';
}

function showToast(msg, success = true) {
  const toast = document.getElementById('toast');
  document.getElementById('toastMsg').textContent = msg;
  document.getElementById('toastIcon').innerHTML = success
    ? `<svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.4" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>`
    : `<svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>`;
  toast.classList.add('show');
  setTimeout(() => toast.classList.remove('show'), 3000);
}

render();
</script>
</body>
</html>