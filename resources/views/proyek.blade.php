<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Proyek — Cristamia</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">

  <style>
    :root{--bg:#0f172a;--card:#0b1220;--muted:#9aa4b2;--accent:#4f46e5;--accent-2:#06b6d4;--radius:14px;color-scheme:dark;font-family:'Inter',system-ui;}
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
    .projects{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-top:14px}
    .project{padding:14px;border-radius:12px;background:linear-gradient(180deg,rgba(255,255,255,0.02),transparent);border:1px solid rgba(255,255,255,0.03);display:flex;flex-direction:column;gap:10px}
    .project .title{font-weight:700}
    .project .tags{display:flex;gap:8px;flex-wrap:wrap}
    .tag{font-size:0.8rem;padding:6px 8px;border-radius:999px;background:rgba(255,255,255,0.03);color:var(--muted);font-weight:700}
    footer{margin:30px 0 80px;text-align:center;color:var(--muted)}
    @media (max-width:980px){.projects{grid-template-columns:repeat(2,1fr)}nav{display:none}}
    @media (max-width:620px){.projects{grid-template-columns:1fr}}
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
      <section id="projects">
        <div class="section-head">
          <h2>Proyek Terbaru</h2>
          <div style="color:var(--muted)">Beberapa pekerjaan terpilih</div>
        </div>
        <div class="projects">
          <div class="project card">
            <div style="height:110px;border-radius:10px;overflow:hidden;background:linear-gradient(135deg,var(--accent),var(--accent-2))">&nbsp;</div>
            <div class="title">Aplikasi Manajemen Data</div>
            <div class="tags"><span class="tag">React</span><span class="tag">Node</span><span class="tag">SQL</span></div>
            <div style="margin-top:auto;color:var(--muted);font-size:0.9rem">Sistem untuk mengelola data inventaris dengan fitur laporan dan pencarian.</div>
          </div>

          <div class="project card">
            <div style="height:110px;border-radius:10px;overflow:hidden;background:linear-gradient(135deg,#f97316,#fb7185)">&nbsp;</div>
            <div class="title">Dashboard Analitik</div>
            <div class="tags"><span class="tag">D3</span><span class="tag">Design</span></div>
            <div style="margin-top:auto;color:var(--muted);font-size:0.9rem">Dashboard interaktif untuk visualisasi KPI organisasi.</div>
          </div>

          <div class="project card">
            <div style="height:110px;border-radius:10px;overflow:hidden;background:linear-gradient(135deg,#10b981,#06b6d4)">&nbsp;</div>
            <div class="title">Website Portofolio</div>
            <div class="tags"><span class="tag">HTML</span><span class="tag">CSS</span></div>
            <div style="margin-top:auto;color:var(--muted);font-size:0.9rem">Situs statis yang responsif dan mudah dikustom untuk menampilkan karya.</div>
          </div>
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