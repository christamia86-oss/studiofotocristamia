<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Tentang Saya — Cristamia</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">

  <style>
    :root {
      --bg:#0f172a;--card:#0b1220;--muted:#9aa4b2;
      --accent:#4f46e5;--accent-2:#06b6d4;
      --glass:rgba(255,255,255,0.04);--radius:14px;
      color-scheme:dark;
      font-family:'Inter',system-ui,-apple-system,"Segoe UI",Roboto,"Helvetica Neue",Arial;
    }
    *{box-sizing:border-box}
    html,body{height:100%;margin:0}
    body{background:linear-gradient(180deg,#071029 0%, #071422 60%);color:#e6eef8;min-height:100vh}
    a{color:inherit}
    .container{max-width:1100px;margin:28px auto;padding:24px}
    header{display:flex;justify-content:space-between;align-items:center;gap:16px}
    .brand{display:flex;align-items:center;gap:12px}
    .logo{width:48px;height:48px;border-radius:12px;background:linear-gradient(135deg,var(--accent),var(--accent-2));display:flex;align-items:center;justify-content:center;font-weight:800}
    nav{display:flex;gap:12px}
    nav a{padding:8px 12px;border-radius:10px;font-weight:600;color:var(--muted);text-decoration:none}
    nav a.cta{background:linear-gradient(90deg,var(--accent),var(--accent-2));color:#fff}
    .card{background:linear-gradient(180deg,rgba(255,255,255,0.03),rgba(255,255,255,0.01));padding:18px;border-radius:var(--radius);box-shadow:0 8px 40px rgba(2,6,23,0.6)}
    footer{margin:30px 0 80px;text-align:center;color:var(--muted)}
    @media (max-width:980px){nav{display:none}}
  </style>
</head>
<body>
  <div class="container">
    <header>
      <div class="brand">
        <div class="logo">ME</div>
        <div>
          <div style="font-weight:800">Nama Anda</div>
          <div style="font-size:0.85rem;color:var(--muted)">Desainer • Developer • Pembuat Solusi</div>
        </div>
      </div>
      <nav>
        <a href="projects.html">Proyek</a>
        <a href="index.html">Tentang</a>
        <a href="contact.html" class="cta">Hubungi</a>
      </nav>
    </header>

    <main>
      <section id="about">
        <div class="section-head">
          <h2>Tentang Saya</h2>
          <div style="color:var(--muted)">Sedikit cerita</div>
        </div>
        <div class="card" style="margin-top:12px">
          <p style="color:var(--muted);margin:0">
            Saya seorang pembuat produk digital yang berfokus pada kemudahan penggunaan dan solusi nyata.
            Saat ini saya aktif belajar teknologi web modern dan menerapkan prinsip desain yang sederhana.
            Saya terbuka untuk proyek freelance maupun kerja tim.
          </p>
        </div>
      </section>
    </main>

    <footer>
      © <span id="year"></span> Cristamia — Dibuat dengan sederhana & desain modern
    </footer>
  </div>

  <script>
    document.getElementById('year').textContent = new Date().getFullYear();
  </script>
</body>
</html>