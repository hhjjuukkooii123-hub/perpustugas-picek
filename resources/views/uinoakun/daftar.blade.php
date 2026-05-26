<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PICEK - Daftar</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: system-ui; }

    body {
      min-height: 100vh;
      background: #f0f2f0;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .login-card {
      display: flex;
      width: 860px;
      min-height: 520px;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 8px 32px rgba(0,0,0,0.18);
      border: 3px solid rgba(0,0,0,1);
    }

  
    .login-left {
      width: 380px;
      flex-shrink: 0;
      overflow: hidden;
      background: #2a5c3a;
    }
    .login-left img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

   
    .login-right {
      flex: 1;
      background: #337047;
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: 48px 52px;
    }

    .login-title {
      color: white;
      font-size: 28px;
      font-weight: 700;
      text-align: center;
      margin-bottom: 8px;
      letter-spacing: 0.5px;
    }

    .login-subtitle {
      color: rgba(255,255,255,0.8);
      font-size: 14px;
      text-align: center;
      margin-bottom: 28px;
    }


    .input-group {
      position: relative;
      margin-bottom: 14px;
    }
    .input-group input {
      width: 100%;
      padding: 12px 16px;
      background: #D9D9D9;
      border: none;
      border-radius: 10px;
      font-size: 14px;
      color: #222;
      outline: none;
      transition: background 0.2s;
    }
    .input-group input::placeholder { color: #888; }
    .input-group input:focus { background: #ccc; }
    .input-group .toggle-pw {
      position: absolute;
      right: 14px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      user-select: none;
      display: flex;
      align-items: center;
    }


    .btn-daftar {
      width: 100%;
      padding: 12px;
      background: #F08B13;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      margin-bottom: 10px;
      transition: background 0.2s;
    }
    .btn-daftar:hover { background: #d97a0d; }

    /* ===== MASUK LINK ===== */
    .masuk-row {
      text-align: center;
      font-size: 13px;
      color: rgba(255,255,255,0.8);
      margin-top: 6px;
    }
    .masuk-row a {
      color: #65DB8C;
      font-weight: 700;
      text-decoration: none;
      margin-left: 4px;
    }
    .masuk-row a:hover { text-decoration: underline; }
  </style>
</head>
<body>

<div class="login-card">

  
  <div class="login-left">
<img src="/gambar/loginpage.png">
  </div>


  <div class="login-right">
    <h1 class="login-title">Akun baru yee?</h1>
    <p class="login-subtitle">Catat password jika anda takut lupa</p>

    
    <form method="POST" action="{{ route('daftar.proses') }}">
    @csrf

    <div class="input-group">
        <input type="text" name="name" placeholder="Username" required>
    </div>

    <div class="input-group">
        <input type="email" name="email" placeholder="Email" required>
    </div>

    <div class="input-group">
        <input type="password" name="password" id="pw-input" placeholder="Password" required>
        <span class="toggle-pw" onclick="togglePw()">
            <svg id="icon-eye-off" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#666" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                <line x1="1" y1="1" x2="23" y2="23"/>
            </svg>
            <svg id="icon-eye" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#666" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                <circle cx="12" cy="12" r="3"/>
            </svg>
        </span>
    </div>

    <button type="submit" class="btn-daftar">Daftar</button>
</form>

    <div class="masuk-row">
     Udah punya akun? <a href="login">MASUK</a>
    </div>
  </div> </div>
<script>
  function togglePw() {
    const input = document.getElementById('pw-input');
    const eyeOff = document.getElementById('icon-eye-off');
    const eye = document.getElementById('icon-eye');
    if (input.type === 'password') {
      input.type = 'text';
      eyeOff.style.display = 'none';
      eye.style.display = 'block';
    } else {
      input.type = 'password';
      eyeOff.style.display = 'block';
      eye.style.display = 'none';
    }
  }
</script>

</body>
</html>
