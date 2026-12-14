<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - TINTA</title>
<link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  :root{
    --navy-900: #0b1220;
    --navy-800: #101a30;
    --navy-700: #16223d;
    --blue-500: #2f63bd;
    --blue-600: #1a4fa0;
    --blue-glow: #4a7cd4;
    --ivory: #ffffff;
    --muted-on-dark: rgba(255,255,255,0.62);
    --muted-on-dark-soft: rgba(255,255,255,0.42);
    --text-dark: #16295a;
    --text-dark-muted: #6b7590;
    --page-bg: #eef2fb;
    --danger-bg: #fdecec;
    --danger-border: #f3c6c6;
    --danger-text: #c0392b;
  }

  *{ margin:0; padding:0; box-sizing:border-box; font-family:'Poppins','Segoe UI',sans-serif; }

  html, body{
    max-width: 100%;
    overflow-x: hidden;
  }

  body{
    min-height:100vh;
    display:flex;
    background: var(--page-bg);
  }

  .split{
    display:flex;
    width:100%;
    min-height:100vh;
  }

  /* ================= LEFT PANEL ================= */
  .left-panel{
    position:relative;
    flex:1 1 46%;
    min-width: 340px;
    background:
      radial-gradient(1100px 500px at 15% 10%, rgba(74,124,212,0.20), transparent 60%),
      radial-gradient(900px 500px at 90% 90%, rgba(26,79,160,0.35), transparent 55%),
      linear-gradient(160deg, var(--navy-900) 0%, var(--navy-800) 55%, var(--navy-700) 100%);
    color: var(--ivory);
    padding: 56px 64px;
    display:flex;
    flex-direction:column;
    justify-content:space-between;
    overflow:hidden;
  }

  .left-panel::before{
    content:"";
    position:absolute;
    inset:0;
    background-image:
      linear-gradient(rgba(255,255,255,0.035) 1px, transparent 1px),
      linear-gradient(90deg, rgba(255,255,255,0.035) 1px, transparent 1px);
    background-size: 42px 42px;
    -webkit-mask-image: linear-gradient(180deg, rgba(0,0,0,0.6), transparent 70%);
            mask-image: linear-gradient(180deg, rgba(0,0,0,0.6), transparent 70%);
    pointer-events:none;
  }

  .brand{
    display:flex;
    align-items:center;
    gap:14px;
    position:relative;
    z-index:2;
  }

  .brand-mark{
    width:44px;
    height:44px;
    border-radius:12px;
    display:flex;
    align-items:center;
    justify-content:center;
    background: linear-gradient(135deg, var(--blue-glow), var(--blue-600));
    box-shadow: 0 8px 22px rgba(26,79,160,0.45);
    flex-shrink:0;
  }

  .brand-mark i{ font-size: 1.35rem; color:#fff; }

  .brand-name{
    font-size: 1.5rem;
    font-weight: 800;
    letter-spacing: 3px;
  }

  .brand-tagline{
    margin-top: 6px;
    color: var(--muted-on-dark);
    font-size: 0.85rem;
    max-width: 260px;
    line-height:1.5;
  }

  .brand-block{ margin-bottom: 10px; }

  .middle-block{
    position:relative;
    z-index:2;
  }

  .eyebrow{
    display:flex;
    align-items:center;
    gap:12px;
    color: var(--blue-glow);
    font-size: 0.72rem;
    font-weight:700;
    letter-spacing: 3px;
    text-transform:uppercase;
    margin-bottom: 20px;
  }

  .eyebrow::before{
    content:"";
    width: 30px;
    height: 2px;
    background: var(--blue-glow);
    display:inline-block;
  }

  .headline{
    font-size: 2.4rem;
    font-weight: 700;
    line-height:1.2;
    letter-spacing: -0.5px;
  }

  .headline .accent{
    color: var(--blue-glow);
    font-weight: 700;
  }

  .subcopy{
    margin-top: 18px;
    max-width: 420px;
    color: var(--muted-on-dark);
    font-size: 0.95rem;
    line-height:1.7;
  }

  .badges{
    display:flex;
    flex-wrap:wrap;
    gap: 10px;
    margin-top: 30px;
    position:relative;
    z-index:2;
  }

  .badge{
    display:flex;
    align-items:center;
    gap:6px;
    padding: 7px 14px;
    border-radius: 30px;
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.12);
    color: rgba(255,255,255,0.85);
    font-size: 0.78rem;
    font-weight: 500;
  }

  .badge i{ color: #6fdc8c; font-size: 0.95rem; }

  .left-footer{
    position:relative;
    z-index:2;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding-top: 20px;
    border-top: 1px solid rgba(255,255,255,0.10);
    color: var(--muted-on-dark-soft);
    font-size: 0.78rem;
  }

  .left-footer span{
    display:flex;
    align-items:center;
    gap:6px;
  }

  /* ================= RIGHT PANEL ================= */
  .right-panel{
    flex:1 1 54%;
    width: 100%;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    padding: 40px 24px;
    background: var(--page-bg);
  }

  .card{
    position:relative;
    width: 100%;
    max-width: 400px;
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 20px 55px rgba(16,26,48,0.14), 0 0 0 1px rgba(16,26,48,0.03);
    padding: 40px 36px 30px;
    overflow:hidden;
  }

  .card-top-bar{
    position:absolute;
    top:0; left:0; right:0;
    height: 4px;
    background: linear-gradient(90deg, var(--blue-600), var(--blue-glow) 60%, #8fc7ff);
  }

  .card-brand{
    display:flex;
    align-items:center;
    gap:12px;
    margin-bottom: 26px;
  }

  .card-brand .brand-mark{ width:38px; height:38px; border-radius:10px; }
  .card-brand .brand-mark i{ font-size:1.1rem; }
  .card-brand .brand-name{ font-size:1.15rem; color: var(--text-dark); letter-spacing:2.5px; }

  .card h2{
    color: var(--text-dark);
    font-size: 1.55rem;
    font-weight: 800;
    margin-bottom: 6px;
  }

  .card .subtitle{
    color: var(--text-dark-muted);
    font-size: 0.88rem;
    margin-bottom: 22px;
  }

  .alert-error{
    display:flex;
    gap:10px;
    align-items:flex-start;
    background: var(--danger-bg);
    border: 1px solid var(--danger-border);
    color: var(--danger-text);
    padding: 12px 14px;
    border-radius: 10px;
    font-size: 0.85rem;
    line-height:1.4;
    margin-bottom: 20px;
  }

  .alert-error i{ font-size: 1.05rem; margin-top:1px; flex-shrink:0; }

  .field{ margin-bottom: 20px; }

  .field label{
    display:block;
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: var(--text-dark-muted);
    margin-bottom: 8px;
  }

  .field-input{
    position:relative;
    display:flex;
    align-items:center;
    border: 1.5px solid #e3e7f1;
    border-radius: 10px;
    background: #fbfcff;
    padding: 0 14px;
    height: 46px;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
  }

  .field-input:focus-within{
    border-color: var(--blue-600);
    box-shadow: 0 0 0 3px rgba(26,79,160,0.12);
    background:#fff;
  }

  .field-input i.left-icon{
    color: #9aa3ba;
    font-size: 1.05rem;
    margin-right: 10px;
    flex-shrink:0;
  }

  .field-input input{
    flex:1;
    min-width: 0;
    border:none;
    outline:none;
    background:transparent;
    font-size: 0.92rem;
    color: var(--text-dark);
    height:100%;
  }

  .field-input input::placeholder{ color:#b3bad0; }

  .toggle-pass{
    background:none;
    border:none;
    cursor:pointer;
    color:#9aa3ba;
    font-size: 1.05rem;
    display:flex;
    align-items:center;
    padding:0;
    flex-shrink: 0;
  }

  .toggle-pass:hover{ color: var(--blue-600); }

  .row-between{
    display:flex;
    align-items:center;
    justify-content:space-between;
    margin-bottom: 22px;
    font-size: 0.85rem;
    flex-wrap: wrap;
    gap: 8px;
  }

  .remember{
    display:flex;
    align-items:center;
    gap:8px;
    color: var(--text-dark-muted);
    cursor:pointer;
    user-select:none;
  }

  .remember input{
    width:16px;
    height:16px;
    accent-color: var(--blue-600);
    cursor:pointer;
  }

  .forgot-link{
    color: var(--blue-600);
    text-decoration:none;
    font-weight:600;
  }

  .forgot-link:hover{ text-decoration:underline; }

  .btn-login{
    width:100%;
    height: 48px;
    border:none;
    border-radius: 10px;
    cursor:pointer;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    background: linear-gradient(90deg, var(--blue-600) 0%, var(--blue-500) 100%);
    color: #fff;
    font-weight:700;
    font-size: 0.95rem;
    letter-spacing: 0.02em;
    box-shadow: 0 10px 24px rgba(26,79,160,0.32);
    transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
  }

  .btn-login:hover{
    transform: translateY(-2px);
    box-shadow: 0 12px 28px rgba(74,124,212,0.4);
    filter: brightness(1.06);
  }

  .btn-login i{ font-size: 1.05rem; }

  .card-secure{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:6px;
    margin-top: 20px;
    padding-top: 16px;
    border-top: 1px dashed #e3e7f1;
    color: #8890a8;
    font-size: 0.78rem;
    text-align: center;
  }

  .card-secure i{ color: var(--blue-600); flex-shrink: 0; }

  .under-card-footer{
    margin-top: 18px;
    text-align:center;
    color: #9099b3;
    font-size: 0.78rem;
    padding: 0 12px;
  }

  /* ============ RESPONSIVE ============ */
  @media (max-width: 900px){
    .left-panel{ display:none; }
    .right-panel{ flex: 1 1 100%; }
  }

  @media (max-width: 480px){
    .right-panel{ padding: 28px 16px; }
    .card{ padding: 30px 22px 24px; border-radius: 14px; }
    .card h2{ font-size: 1.35rem; }
    .card-brand .brand-name{ font-size: 1.05rem; letter-spacing: 2px; }
    .field-input{ padding: 0 12px; height: 44px; }
    .btn-login{ height: 46px; font-size: 0.9rem; }
  }

  @media (max-width: 360px){
    .right-panel{ padding: 22px 12px; }
    .card{ padding: 26px 18px 20px; }
  }
</style>
</head>
<body>

<div class="split">

  <!-- ================= LEFT PANEL ================= -->
  <div class="left-panel">

    <div class="brand-block">
      <div class="brand">
        <div class="brand-mark"><i class='bx bxs-edit-alt'></i></div>
        <div class="brand-name">TINTA</div>
      </div>
      <div class="brand-tagline">Sistem Informasi Terpadu untuk operasional yang lebih terarah.</div>
    </div>

    <div class="middle-block">
      <div class="eyebrow">Precision in every process</div>
      <div class="headline">
        Satu ruang kerja.<br>
        <span class="accent">Lebih banyak kepastian.</span>
      </div>
      <p class="subcopy">
        Kelola informasi penting dengan alur yang aman, sederhana, dan siap mendukung keputusan terbaik tim Anda.
      </p>

      <div class="badges">
        <div class="badge"><i class='bx bxs-check-shield'></i> Enkripsi 256-bit</div>
        <div class="badge"><i class='bx bxs-check-shield'></i> Ketersediaan 99,9%</div>
        <div class="badge"><i class='bx bxs-check-shield'></i> SSO Ready</div>
      </div>
    </div>

    <div class="left-footer">
      <span>Platform Internal TINTA</span>
      <span><i class='bx bxs-shield-alt-2'></i> Secure access</span>
    </div>

  </div>

  <!-- ================= RIGHT PANEL ================= -->
  <div class="right-panel">

    <div class="card">
      <div class="card-top-bar"></div>

      <div class="card-brand">
        <div class="brand-mark"><i class='bx bxs-edit-alt'></i></div>
        <div class="brand-name">TINTA</div>
      </div>

      <h2>Selamat Datang</h2>
      <p class="subtitle">Masuk ke Sistem Informasi Terpadu TINTA</p>

      @if ($errors->any())
      <div class="alert-error">
        <i class='bx bxs-error-circle'></i>
        <span>{{ $errors->first() }}</span>
      </div>
      @endif

      <form method="POST" action="/login">
        @csrf

        <div class="field">
          <label for="li-user">Username atau Email</label>
          <div class="field-input">
            <i class='bx bxs-user left-icon'></i>
            <input id="li-user" type="text" name="username" placeholder="operator@tinta.id" required autofocus>
          </div>
        </div>

        <div class="field">
          <label for="li-pass">Password</label>
          <div class="field-input">
            <i class='bx bxs-lock-alt left-icon'></i>
            <input id="li-pass" type="password" name="password" placeholder="Masukkan password" required>
            <button type="button" class="toggle-pass" onclick="togglePassword()">
              <i class='bx bx-hide' id="toggle-icon"></i>
            </button>
          </div>
        </div>

        <button type="submit" class="btn-login">
          Login <i class='bx bx-right-arrow-alt'></i>
        </button>
      </form>

      <div class="card-secure">
        <i class='bx bxs-shield-alt-2'></i> Akses aman dan terenkripsi
      </div>
    </div>

    <div class="under-card-footer">
      &copy; {{ date('Y') }} TINTA &middot; Sistem Informasi Terpadu
    </div>

  </div>

</div>

<script>
  function togglePassword(){
    const input = document.getElementById('li-pass');
    const icon = document.getElementById('toggle-icon');
    if(input.type === 'password'){
      input.type = 'text';
      icon.classList.remove('bx-hide');
      icon.classList.add('bx-show');
    } else {
      input.type = 'password';
      icon.classList.remove('bx-show');
      icon.classList.add('bx-hide');
    }
  }
</script>

</body>
</html>