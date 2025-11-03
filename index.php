<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Portal Keamanan Data — Tugas(2) Kelompok 2</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <link rel="icon" href="https://cdn-icons-png.flaticon.com/512/3135/3135715.png">
  <style>
    body {
      background: radial-gradient(circle at top left, #0d1b2a, #000);
      color: #e6e6e6;
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      overflow-x: hidden;
    }
    .container {
      flex-grow: 1;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .card {
      background: rgba(255, 255, 255, 0.08);
      border: 1px solid rgba(255,255,255,0.1);
      border-radius: 16px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.3);
      transition: transform 0.4s, box-shadow 0.4s;
      backdrop-filter: blur(10px);
      color: #fff;
    }
    .card:hover {
      transform: translateY(-8px) scale(1.02);
      box-shadow: 0 15px 30px rgba(0,0,0,0.5);
    }
    .card a {
      text-decoration: none;
      color: #00c9ff;
      font-weight: 500;
    }
    .card a:hover {
      color: #00eaff;
    }
    .icon {
      font-size: 3rem;
      margin-bottom: 15px;
    }
    footer {
      text-align: center;
      padding: 15px;
      font-size: 0.9rem;
      color: #aaa;
    }
    .logo {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      box-shadow: 0 0 15px #00c9ff;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="row text-center justify-content-center">
      <div data-aos="fade-down" data-aos-duration="1000">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Logo" class="logo mb-3">
        <h1 class="fw-bold text-light">🛡️ Portal Keamanan Data</h1>
        <h5 class="mb-5 text-secondary">Tugas(2) — Kelompok 2: 1. Nazal Hafidh Syahputra(C2C023118), 2. Alifah Dian Rahmawati(C2C023119), 3. Syampradana Rasyiid Prasetyo(C2C023135)</h5>
      </div>

      <!-- Baris pertama -->
      <div class="col-md-4 mb-4" data-aos="zoom-in" data-aos-delay="100">
        <div class="card p-4">
          <div class="icon">🧩</div>
          <h3>SQL Injection</h3>
          <p>Simulasi serangan dan proteksi terhadap celah SQL Injection.</p>
          <a href="sqlinjection/" class="btn btn-outline-info mt-2">Masuk</a>
        </div>
      </div>

      <div class="col-md-4 mb-4" data-aos="zoom-in" data-aos-delay="200">
        <div class="card p-4">
          <div class="icon">📂</div>
          <h3>Upload Vulnerability</h3>
          <p>Eksperimen celah upload file dan penerapan filter keamanan.</p>
          <a href="upload-vul/" class="btn btn-outline-info mt-2">Masuk</a>
        </div>
      </div>

      <div class="col-md-4 mb-4" data-aos="zoom-in" data-aos-delay="300">
        <div class="card p-4">
          <div class="icon">⚔️</div>
          <h3>XSS</h3>
          <p>Simulasi dan pembelajaran eksploitasi XSS serta pencegahannya.</p>
          <a href="xss/" class="btn btn-outline-info mt-2">Masuk</a>
        </div>
      </div>

      <!-- Baris kedua (Broken Access di tengah) -->
      <div class="col-md-4 mb-4 d-flex justify-content-center" data-aos="zoom-in" data-aos-delay="400">
        <div class="card p-4">
          <div class="icon">🔓</div>
          <h3>Broken Access Control</h3>
          <p>Sistem gagal menerapkan mekanisme kontrol akses yang tepat.</p>
          <a href="broken-access-control/" class="btn btn-outline-info mt-2">Masuk</a>
        </div>
      </div>

    </div>
  </div>

  <footer data-aos="fade-up" data-aos-duration="2000">
    © 2025 | Praktikum Keamanan Data — <b>Kelompok 2</b>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    AOS.init();
  </script>
</body>
</html>
