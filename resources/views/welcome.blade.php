<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>SmartDoor Sistem Pintu Otomatis QR Code</title>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --ink: #0e0e0e;
      --ink-soft: #444;
      --ink-muted: #888;
      --surface: #f8f6f1;
      --white: #ffffff;
      --accent: #1a3c2e;
      --accent-light: #2d6b4f;
      --accent-pale: #e8f2ec;
      --gold: #2ad2c7;
      --border: #e2ddd5;
      --font-display: 'DM Serif Display', Georgia, serif;
      --font-body: 'DM Sans', system-ui, sans-serif;
    }

    html { scroll-behavior: smooth; }

    body {
      font-family: var(--font-body);
      background: var(--surface);
      color: var(--ink);
      line-height: 1.6;
      overflow-x: hidden;
    }

    /* NAV */
    nav {
      position: fixed;
      top: 0; left: 0; right: 0;
      z-index: 100;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 1.2rem 5%;
      background: rgba(248,246,241,0.9);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid var(--border);
    }
    .nav-logo {
      font-family: var(--font-display);
      font-size: 1.4rem;
      color: var(--accent);
      text-decoration: none;
      letter-spacing: -0.5px;
    }
    .nav-logo span { color: var(--gold); }
    .nav-links { display: flex; gap: 2rem; list-style: none; }
    .nav-links a {
      font-size: 0.875rem;
      font-weight: 400;
      color: var(--ink-soft);
      text-decoration: none;
      letter-spacing: 0.02em;
      transition: color 0.2s;
    }
    .nav-links a:hover { color: var(--accent); }
    .nav-cta {
      background: var(--accent);
      color: white !important;
      padding: 0.5rem 1.2rem;
      border-radius: 100px;
      transition: background 0.2s !important;
    }
    .nav-cta:hover { background: var(--accent-light) !important; }

    /* HERO */
    .hero {
      min-height: 100vh;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 0;
      padding-top: 80px;
    }
    .hero-left {
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: 5% 5% 5% 8%;
    }
    .hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: var(--accent-pale);
      color: var(--accent-light);
      font-size: 0.78rem;
      font-weight: 500;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      padding: 0.4rem 0.9rem;
      border-radius: 100px;
      margin-bottom: 1.5rem;
      width: fit-content;
    }
    .hero-badge::before {
      content: '';
      width: 6px; height: 6px;
      background: var(--accent-light);
      border-radius: 50%;
    }
    .hero-title {
      font-family: var(--font-display);
      font-size: clamp(2.8rem, 4.5vw, 4.2rem);
      line-height: 1.1;
      color: var(--ink);
      letter-spacing: -1.5px;
      margin-bottom: 1.5rem;
    }
    .hero-title em {
      font-style: italic;
      color: var(--accent);
    }
    .hero-desc {
      font-size: 1.05rem;
      color: var(--ink-soft);
      max-width: 480px;
      line-height: 1.75;
      margin-bottom: 2.5rem;
      font-weight: 300;
    }
    .hero-actions { display: flex; gap: 1rem; align-items: center; flex-wrap: wrap; }
    .btn-primary {
      background: var(--accent);
      color: white;
      text-decoration: none;
      padding: 0.85rem 1.8rem;
      border-radius: 100px;
      font-size: 0.9rem;
      font-weight: 500;
      letter-spacing: 0.02em;
      transition: background 0.2s, transform 0.15s;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }
    .btn-primary:hover { background: var(--accent-light); transform: translateY(-1px); }
    .btn-secondary {
      color: var(--ink-soft);
      text-decoration: none;
      font-size: 0.9rem;
      font-weight: 400;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      transition: color 0.2s;
    }
    .btn-secondary:hover { color: var(--accent); }

    .hero-right {
      background: var(--accent);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 5%;
      position: relative;
      overflow: hidden;
    }
    .hero-right::before {
      content: '';
      position: absolute;
      width: 400px; height: 400px;
      background: rgba(255,255,255,0.04);
      border-radius: 50%;
      top: -100px; right: -100px;
    }
    .hero-right::after {
      content: '';
      position: absolute;
      width: 250px; height: 250px;
      background: rgba(255,255,255,0.04);
      border-radius: 50%;
      bottom: 50px; left: -50px;
    }
    .hero-illustration {
      position: relative;
      z-index: 2;
    }
    .device-card {
      background: rgba(255,255,255,0.1);
      border: 1px solid rgba(255,255,255,0.15);
      border-radius: 24px;
      padding: 2rem;
      width: 280px;
      text-align: center;
      backdrop-filter: blur(10px);
    }
    .device-icon {
      width: 80px; height: 80px;
      background: rgba(255,255,255,0.15);
      border-radius: 50%;
      margin: 0 auto 1.2rem;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .device-icon svg { width: 40px; height: 40px; stroke: white; fill: none; }
    .device-title {
      font-family: var(--font-display);
      font-size: 1.5rem;
      color: white;
      margin-bottom: 0.5rem;
    }
    .device-subtitle {
      font-size: 0.85rem;
      color: rgba(255,255,255,0.6);
      margin-bottom: 1.5rem;
    }
    .device-status {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: rgba(90, 202, 182, 0.1);
      color: #3ca2ea;
      font-size: 0.8rem;
      font-weight: 500;
      padding: 0.4rem 1rem;
      border-radius: 100px;
    }
    .device-status::before {
      content: '';
      width: 6px; height: 6px;
      background: #3ca2ea;
      border-radius: 50%;
      animation: pulse 2s infinite;
    }
    @keyframes pulse {
      0%, 100% { opacity: 1; }
      50% { opacity: 0.3; }
    }
    .floating-stat {
      position: absolute;
      background: white;
      border-radius: 16px;
      padding: 0.75rem 1.1rem;
      display: flex;
      align-items: center;
      gap: 10px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.15);
      animation: float 3s ease-in-out infinite;
    }
    .floating-stat.top-left {
      top: 15%; left: -30px;
      animation-delay: 0s;
    }
    .floating-stat.bottom-right {
      bottom: 20%; right: -30px;
      animation-delay: 1.5s;
    }
    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-8px); }
    }
    .stat-num {
      font-family: var(--font-display);
      font-size: 1.4rem;
      color: var(--accent);
      line-height: 1;
    }
    .stat-label {
      font-size: 0.72rem;
      color: var(--ink-muted);
      line-height: 1.3;
    }

    /* SECTION COMMON */
    section { padding: 6rem 8%; }
    .section-label {
      font-size: 0.78rem;
      font-weight: 500;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--accent-light);
      margin-bottom: 1rem;
    }
    .section-title {
      font-family: var(--font-display);
      font-size: clamp(2rem, 3vw, 2.8rem);
      letter-spacing: -1px;
      line-height: 1.2;
      color: var(--ink);
      max-width: 560px;
    }
    .section-title em { font-style: italic; color: var(--accent); }

    /* HOW IT WORKS */
    #how-it-works { background: var(--white); }
    .how-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-end;
      margin-bottom: 4rem;
      gap: 2rem;
    }
    .how-desc {
      max-width: 420px;
      color: var(--ink-soft);
      font-size: 1rem;
      font-weight: 300;
      line-height: 1.75;
    }
    .steps-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 0;
      position: relative;
    }
    .steps-grid::before {
      content: '';
      position: absolute;
      top: 40px;
      left: 12%;
      right: 12%;
      height: 1px;
      background: linear-gradient(to right, transparent, var(--border), var(--border), transparent);
    }
    .step {
      padding: 2rem 2rem 2rem 0;
      position: relative;
    }
    .step:not(:last-child) { border-right: 1px solid var(--border); padding-right: 2.5rem; }
    .step:not(:first-child) { padding-left: 2.5rem; }
    .step-num {
      width: 48px; height: 48px;
      background: var(--accent);
      color: white;
      font-family: var(--font-display);
      font-size: 1.2rem;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 1.5rem;
      position: relative;
      z-index: 2;
    }
    .step-title {
      font-family: var(--font-display);
      font-size: 1.25rem;
      margin-bottom: 0.75rem;
      color: var(--ink);
    }
    .step-text {
      font-size: 0.9rem;
      color: var(--ink-soft);
      line-height: 1.7;
      font-weight: 300;
    }

    /* COMPONENTS */
    #components { background: var(--surface); }
    .comp-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 1.5rem;
      margin-top: 3rem;
    }
    .comp-card {
      background: var(--white);
      border: 1px solid var(--border);
      border-radius: 20px;
      padding: 1.75rem;
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .comp-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 12px 32px rgba(0,0,0,0.08);
    }
    .comp-icon {
      width: 52px; height: 52px;
      border-radius: 14px;
      background: var(--accent-pale);
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 1.1rem;
    }
    .comp-icon svg { width: 26px; height: 26px; stroke: var(--accent-light); fill: none; }
    .comp-name {
      font-family: var(--font-display);
      font-size: 1.1rem;
      margin-bottom: 0.4rem;
      color: var(--ink);
    }
    .comp-role {
      font-size: 0.82rem;
      font-weight: 500;
      color: var(--accent-light);
      text-transform: uppercase;
      letter-spacing: 0.06em;
      margin-bottom: 0.6rem;
    }
    .comp-desc {
      font-size: 0.87rem;
      color: var(--ink-soft);
      line-height: 1.65;
      font-weight: 300;
    }

    /* FLOW DIAGRAM */
    #flow { background: var(--accent); color: white; }
    #flow .section-label { color: rgba(255,255,255,0.5); }
    #flow .section-title { color: white; }
    .flow-content {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 5rem;
      margin-top: 3.5rem;
      align-items: center;
    }
    .flow-diagram {
      display: flex;
      flex-direction: column;
      gap: 0;
    }
    .flow-item {
      display: flex;
      gap: 1.2rem;
      align-items: flex-start;
    }
    .flow-line {
      display: flex;
      flex-direction: column;
      align-items: center;
      flex-shrink: 0;
    }
    .flow-dot {
      width: 12px; height: 12px;
      border-radius: 50%;
      background: var(--gold);
      flex-shrink: 0;
      margin-top: 4px;
    }
    .flow-connector {
      width: 1px;
      flex: 1;
      min-height: 28px;
      background: rgba(255,255,255,0.15);
      margin: 4px 0;
    }
    .flow-text-group { padding-bottom: 1.5rem; }
    .flow-item-title {
      font-weight: 500;
      font-size: 0.95rem;
      color: white;
      margin-bottom: 0.3rem;
    }
    .flow-item-desc {
      font-size: 0.85rem;
      color: rgba(255,255,255,0.55);
      line-height: 1.6;
      font-weight: 300;
    }
    .flow-story {
      background: rgba(255,255,255,0.07);
      border: 1px solid rgba(255,255,255,0.1);
      border-radius: 24px;
      padding: 2.5rem;
    }
    .flow-story-label {
      font-size: 0.78rem;
      font-weight: 500;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: rgba(255,255,255,0.4);
      margin-bottom: 1.5rem;
    }
    .flow-story-title {
      font-family: var(--font-display);
      font-size: 1.6rem;
      color: white;
      line-height: 1.25;
      margin-bottom: 1.2rem;
      font-style: italic;
    }
    .flow-story-text {
      font-size: 0.9rem;
      color: rgba(255,255,255,0.65);
      line-height: 1.8;
      font-weight: 300;
    }
    .flow-story-text p + p { margin-top: 0.75rem; }

    /* ADVANTAGES */
    #advantages { background: var(--white); }
    .adv-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 0;
      margin-top: 3.5rem;
      border: 1px solid var(--border);
      border-radius: 24px;
      overflow: hidden;
    }
    .adv-item {
      padding: 2.2rem 2.5rem;
      border-right: 1px solid var(--border);
      border-bottom: 1px solid var(--border);
      transition: background 0.2s;
    }
    .adv-item:hover { background: var(--accent-pale); }
    .adv-item:nth-child(2n) { border-right: none; }
    .adv-item:nth-last-child(-n+2) { border-bottom: none; }
    .adv-num {
      font-family: var(--font-display);
      font-size: 2.5rem;
      color: var(--border);
      line-height: 1;
      margin-bottom: 1rem;
    }
    .adv-title {
      font-family: var(--font-display);
      font-size: 1.15rem;
      color: var(--ink);
      margin-bottom: 0.5rem;
    }
    .adv-text {
      font-size: 0.88rem;
      color: var(--ink-soft);
      line-height: 1.7;
      font-weight: 300;
    }

    /* SPECS */
    #specs { background: var(--surface); }
    .specs-layout {
      display: grid;
      grid-template-columns: 1fr 1.5fr;
      gap: 5rem;
      margin-top: 3.5rem;
      align-items: start;
    }
    .specs-text {
      font-size: 1rem;
      color: var(--ink-soft);
      line-height: 1.8;
      font-weight: 300;
      margin-bottom: 2rem;
    }
    .spec-table {
      border: 1px solid var(--border);
      border-radius: 16px;
      overflow: hidden;
      background: var(--white);
    }
    .spec-row {
      display: grid;
      grid-template-columns: 1fr 1.5fr;
      border-bottom: 1px solid var(--border);
      font-size: 0.88rem;
    }
    .spec-row:last-child { border-bottom: none; }
    .spec-key {
      padding: 1rem 1.25rem;
      color: var(--ink-muted);
      font-weight: 400;
      background: var(--surface);
      border-right: 1px solid var(--border);
    }
    .spec-val {
      padding: 1rem 1.25rem;
      color: var(--ink);
      font-weight: 400;
    }

    /* FOOTER */
    footer {
      background: var(--ink);
      color: rgba(255,255,255,0.5);
      padding: 3rem 8%;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 1rem;
    }
    .footer-logo {
      font-family: var(--font-display);
      font-size: 1.3rem;
      color: white;
    }
    .footer-logo span { color: var(--gold); }
    .footer-credit {
      font-size: 0.82rem;
      text-align: center;
    }
    .footer-credit a { color: rgba(255,255,255,0.3); text-decoration: none; }

    /* RESPONSIVE */
    @media (max-width: 900px) {
      .hero { grid-template-columns: 1fr; }
      .hero-right { min-height: 400px; }
      .how-header { flex-direction: column; align-items: flex-start; }
      .steps-grid { grid-template-columns: 1fr; }
      .steps-grid::before { display: none; }
      .step:not(:last-child) { border-right: none; border-bottom: 1px solid var(--border); padding-right: 0; padding-bottom: 2rem; }
      .step:not(:first-child) { padding-left: 0; }
      .flow-content { grid-template-columns: 1fr; }
      .adv-grid { grid-template-columns: 1fr; }
      .adv-item { border-right: none; }
      .adv-item:nth-last-child(-n+2) { border-bottom: 1px solid var(--border); }
      .adv-item:last-child { border-bottom: none; }
      .specs-layout { grid-template-columns: 1fr; gap: 2rem; }
      nav .nav-links { display: none; }
    }

    /* SCROLL ANIMATION */
    .reveal {
      opacity: 0;
      transform: translateY(24px);
      transition: opacity 0.6s ease, transform 0.6s ease;
    }
    .reveal.visible {
      opacity: 1;
      transform: translateY(0);
    }
  </style>
</head>
<body>

  <!-- NAV -->
  <nav>
    <a href="#" class="nav-logo">Smart<span>Door</span></a>
    <ul class="nav-links">
      <li><a href="#how-it-works">Cara Kerja</a></li>
      <li><a href="#components">Komponen</a></li>
      <li><a href="#flow">Alur Sistem</a></li>
      <li><a href="#advantages">Keunggulan</a></li>
      <li><a href="#specs">Spesifikasi</a></li>
      <li><a href="#specs" class="nav-cta">Pelajari Lebih</a></li>
    </ul>
  </nav>

  <!-- HERO -->
  <section class="hero">
    <div class="hero-left reveal">
      <div class="hero-badge">Proyek Smart Door Barcode Scan</div>
      <h1 class="hero-title">Pintu Cerdas Berbasis <em>QR Code</em> & ESP32-CAM</h1>
      <p class="hero-desc">Sistem akses kontrol modern yang menggunakan kamera sebagai kunci. Pindai QR Code, pintu terbuka. Sesederhana itu tanpa kunci fisik, tanpa delay waktu.</p>
      <div class="hero-actions">
        <a href="#how-it-works" class="btn-primary">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 8 16 12 12 16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
          Lihat Cara Kerja
        </a>
        <a href="#components" class="btn-secondary">
          Komponen yang Digunakan
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </a>
      </div>
    </div>
    <div class="hero-right">
      <div class="hero-illustration">
        <div class="floating-stat top-left">
          <div>
            <div class="stat-num">&lt;1s</div>
            <div class="stat-label">Waktu scan<br>QR Code</div>
          </div>
        </div>
        <div class="device-card">
          <div class="device-icon">
            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="5" height="5"/><rect x="16" y="3" width="5" height="5"/><rect x="3" y="16" width="5" height="5"/><rect x="10" y="10" width="4" height="4"/><line x1="10" y1="3" x2="10" y2="8"/><line x1="14" y1="3" x2="21" y2="3"/><line x1="21" y1="7" x2="21" y2="10"/><line x1="14" y1="10" x2="18" y2="10"/><line x1="21" y1="14" x2="21" y2="21"/><line x1="18" y1="21" x2="14" y2="21"/><line x1="14" y1="14" x2="14" y2="18"/><line x1="10" y1="18" x2="13" y2="18"/><line x1="10" y1="14" x2="10" y2="21"/></svg>
          </div>
          <div class="device-title">ESP32-CAM</div>
          <div class="device-subtitle">QR Code Door Lock System</div>
          <div class="device-status">Sistem Aktif</div>
        </div>
        <div class="floating-stat bottom-right">
          <div>
            <div class="stat-num">100%</div>
            <div class="stat-label">Otomatis<br>mengunci</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- HOW IT WORKS -->
  <section id="how-it-works">
    <div class="how-header reveal">
      <div>
        <div class="section-label">Konsep Sistem</div>
        <h2 class="section-title">Bagaimana sistem ini <em>bekerja</em>?</h2>
      </div>
      <p class="how-desc">Sistem ini menggabungkan pemindai kamera, verifikasi data, dan kontrol kunci dalam satu alur yang sederhana namun andal.</p>
    </div>
    <div class="steps-grid">
      <div class="step reveal">
        <div class="step-num">1</div>
        <div class="step-title">Pindai QR Code</div>
        <p class="step-text">Pengguna menunjukkan QR Code ke kamera ESP32-CAM. Sistem langsung memproses gambar dan membaca data yang terkandung di dalam kode tersebut secara real-time.</p>
      </div>
      <div class="step reveal">
        <div class="step-num">2</div>
        <div class="step-title">Verifikasi & Cocokkan</div>
        <p class="step-text">ESP32-CAM menjalankan proses decoding dan mencocokkan hasil bacaan dengan data yang tersimpan di memori program. Validasi terjadi dalam hitungan milidetik.</p>
      </div>
      <div class="step reveal">
        <div class="step-num">3</div>
        <div class="step-title">Buka & Kunci Otomatis</div>
        <p class="step-text">Jika valid, relay aktif dan solenoid membuka kunci. Ketika sensor mendeteksi pintu kembali tertutup, sistem langsung mengunci sendiri — tanpa timer, berbasis kondisi nyata.</p>
      </div>
    </div>
  </section>

  <!-- COMPONENTS -->
  <section id="components">
    <div class="reveal">
      <div class="section-label">Daftar Alat</div>
      <h2 class="section-title">Komponen <em>Utama</em> Sistem</h2>
    </div>
    <div class="comp-grid">
      <div class="comp-card reveal">
        <div class="comp-icon">
          <svg viewBox="0 0 24 24"><rect x="4" y="4" width="16" height="16" rx="2"/><circle cx="12" cy="12" r="3"/><line x1="12" y1="4" x2="12" y2="7"/><line x1="12" y1="17" x2="12" y2="20"/><line x1="4" y1="12" x2="7" y2="12"/><line x1="17" y1="12" x2="20" y2="12"/></svg>
        </div>
        <div class="comp-role">Otak Sistem</div>
        <div class="comp-name">ESP32-CAM</div>
        <p class="comp-desc">Mikrokontroler sekaligus kamera. Bertugas memindai QR Code, melakukan decoding, dan mengambil keputusan akses secara mandiri tanpa server eksternal.</p>
      </div>
      <div class="comp-card reveal">
        <div class="comp-icon">
          <svg viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/><line x1="12" y1="12" x2="12" y2="16"/><line x1="10" y1="14" x2="14" y2="14"/></svg>
        </div>
        <div class="comp-role">Uploader Program</div>
        <div class="comp-name">Modul FTDI / USB to TTL</div>
        <p class="comp-desc">Digunakan untuk mengupload kode program ke ESP32-CAM melalui komputer. Diperlukan karena ESP32-CAM tidak memiliki port USB langsung.</p>
      </div>
      <div class="comp-card reveal">
        <div class="comp-icon">
          <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
        </div>
        <div class="comp-role">Pengunci Pintu</div>
        <div class="comp-name">Solenoid Door Lock 12V</div>
        <p class="comp-desc">Kunci listrik yang terbuka saat dialiri arus dan terkunci saat arus dimatikan. Memberikan keamanan mekanis yang handal pada sistem pintu.</p>
      </div>
      <div class="comp-card reveal">
        <div class="comp-icon">
          <svg viewBox="0 0 24 24"><path d="M18 20V10"/><path d="M12 20V4"/><path d="M6 20v-6"/></svg>
        </div>
        <div class="comp-role">Saklar Otomatis</div>
        <div class="comp-name">Relay Module 1 Channel</div>
        <p class="comp-desc">Berfungsi sebagai saklar otomatis yang dikontrol oleh sinyal digital dari ESP32-CAM untuk mengalirkan atau memutus arus ke solenoid door lock.</p>
      </div>
      <div class="comp-card reveal">
        <div class="comp-icon">
          <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        </div>
        <div class="comp-role">Sensor Kondisi</div>
        <div class="comp-name">Magnetic Door Sensor</div>
        <p class="comp-desc">Reed switch magnetis yang mendeteksi secara akurat apakah pintu dalam keadaan terbuka atau tertutup. Menjadi trigger untuk penguncian otomatis kembali.</p>
      </div>
      <div class="comp-card reveal">
        <div class="comp-icon">
          <svg viewBox="0 0 24 24"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
        </div>
        <div class="comp-role">Suplai Daya</div>
        <div class="comp-name">PSU 12V + Step-Down</div>
        <p class="comp-desc">Power supply 12V untuk menggerakkan solenoid, dikombinasikan dengan step-down converter yang menurunkan tegangan ke 5V sesuai kebutuhan ESP32-CAM.</p>
      </div>
    </div>
  </section>

  <!-- FLOW -->
  <section id="flow">
    <div class="reveal">
      <div class="section-label">Alur Kerja</div>
      <h2 class="section-title">Jalur sistem dari awal <em>hingga akhir</em></h2>
    </div>
    <div class="flow-content">
      <div class="flow-diagram reveal">
        <div class="flow-item">
          <div class="flow-line">
            <div class="flow-dot"></div>
            <div class="flow-connector"></div>
          </div>
          <div class="flow-text-group">
            <div class="flow-item-title">Sistem Siaga — Pintu Terkunci</div>
            <div class="flow-item-desc">ESP32-CAM aktif, kamera memantau area di depannya secara terus-menerus.</div>
          </div>
        </div>
        <div class="flow-item">
          <div class="flow-line">
            <div class="flow-dot"></div>
            <div class="flow-connector"></div>
          </div>
          <div class="flow-text-group">
            <div class="flow-item-title">QR Code Terdeteksi</div>
            <div class="flow-item-desc">Pengguna menunjukkan QR Code. Sistem langsung melakukan scanning dan decoding.</div>
          </div>
        </div>
        <div class="flow-item">
          <div class="flow-line">
            <div class="flow-dot"></div>
            <div class="flow-connector"></div>
          </div>
          <div class="flow-text-group">
            <div class="flow-item-title">Verifikasi Data</div>
            <div class="flow-item-desc">Data QR dibandingkan dengan database internal. Jika tidak valid, akses ditolak dan pintu tetap terkunci.</div>
          </div>
        </div>
        <div class="flow-item">
          <div class="flow-line">
            <div class="flow-dot"></div>
            <div class="flow-connector"></div>
          </div>
          <div class="flow-text-group">
            <div class="flow-item-title">Relay Aktif — Pintu Terbuka</div>
            <div class="flow-item-desc">QR valid. Relay mengaktifkan solenoid, bunyi klik terdengar, pintu bisa dibuka secara manual.</div>
          </div>
        </div>
        <div class="flow-item">
          <div class="flow-line">
            <div class="flow-dot"></div>
            <div class="flow-connector"></div>
          </div>
          <div class="flow-text-group">
            <div class="flow-item-title">Sensor Mendeteksi Penutupan</div>
            <div class="flow-item-desc">Magnetic door sensor membaca kondisi pintu. Ketika tertutup, sinyal dikirim ke sistem.</div>
          </div>
        </div>
        <div class="flow-item">
          <div class="flow-line">
            <div class="flow-dot"></div>
          </div>
          <div class="flow-text-group">
            <div class="flow-item-title">Kembali Terkunci Otomatis</div>
            <div class="flow-item-desc">Relay dimatikan, solenoid mengunci kembali. Sistem siap untuk siklus berikutnya.</div>
          </div>
        </div>
      </div>
      <div class="flow-story reveal">
        <div class="flow-story-label">Pengalaman Pengguna</div>
        <div class="flow-story-title">"Pulang ke rumah, tinggal tunjuk kode."</div>
        <div class="flow-story-text">
          <p>Bayangkan berdiri di depan pintu rumah sambil memegang belanjaan penuh. Dulu, harus mencari kunci di saku. Sekarang, cukup keluarkan kartu QR Code dari dompet dan arahkan ke kamera kecil di samping pintu.</p>
          <p>Dalam hitungan detik — bunyi klik. Pintu terbuka. Masuk, taruh belanjaan, tutup pintu. Tanpa perlu menekan tombol apapun, sistem langsung mengunci sendiri begitu pintu tertutup rapat.</p>
          <p>Modern, praktis, dan yang terpenting aman. Karena kunci digitalnya bisa diganti kapan saja, berbeda dengan kunci fisik yang mahal untuk diduplikasi ulang.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ADVANTAGES -->
  <section id="advantages">
    <div class="reveal">
      <div class="section-label">Keunggulan Sistem</div>
      <h2 class="section-title">Mengapa sistem ini <em>lebih baik</em>?</h2>
    </div>
    <div class="adv-grid">
      <div class="adv-item reveal">
        <div class="adv-num">01</div>
        <div class="adv-title">Tanpa Kunci Fisik</div>
        <p class="adv-text">Tidak ada kunci yang bisa hilang, tertinggal, atau diduplikasi tanpa izin. Akses sepenuhnya dikendalikan secara digital melalui QR Code yang bisa diperbarui kapan saja.</p>
      </div>
      <div class="adv-item reveal">
        <div class="adv-num">02</div>
        <div class="adv-title">Berbasis Kondisi, Bukan Timer</div>
        <p class="adv-text">Kunci tidak beroperasi dengan countdown timer yang kaku. Sistem mengunci kembali hanya ketika sensor memastikan pintu benar-benar sudah tertutup — lebih aman dan responsif.</p>
      </div>
      <div class="adv-item reveal">
        <div class="adv-num">03</div>
        <div class="adv-title">QR Code Mudah Diperbarui</div>
        <p class="adv-text">Keamanan dapat ditingkatkan sewaktu-waktu dengan mengganti QR Code aktif di database. Tidak perlu memanggil tukang kunci atau mengganti hardware sama sekali.</p>
      </div>
      <div class="adv-item reveal">
        <div class="adv-num">04</div>
        <div class="adv-title">Skalabel & Modular</div>
        <p class="adv-text">Arsitektur sistem dirancang modular — mudah untuk menambahkan fitur seperti RFID, fingerprint scanner, atau notifikasi smartphone tanpa mengganti komponen yang sudah ada.</p>
      </div>
    </div>
  </section>

  <!-- SPECS -->
  <section id="specs">
    <div class="specs-layout">
      <div class="reveal">
        <div class="section-label">Spesifikasi Teknis</div>
        <h2 class="section-title">Tiga fungsi, <em>satu sistem</em></h2>
        <p class="specs-text">Sistem ini memadukan tiga fungsi utama dalam sebuah rangkaian terpadu: input melalui kamera, pemrosesan oleh mikrokontroler, dan output berupa aktuator kunci pintu dengan feedback dari sensor kondisi.</p>
        <p class="specs-text">Seluruh komponen bekerja dalam ekosistem tegangan campuran (5V dan 12V) yang dijembatani oleh step-down converter dan relay module sebagai antarmuka daya.</p>
      </div>
      <div class="reveal">
        <div class="spec-table">
          <div class="spec-row">
            <div class="spec-key">Mikrokontroler</div>
            <div class="spec-val">ESP32-CAM (Xtensa LX6 dual-core)</div>
          </div>
          <div class="spec-row">
            <div class="spec-key">Resolusi Kamera</div>
            <div class="spec-val">OV2640, hingga 2MP</div>
          </div>
          <div class="spec-row">
            <div class="spec-key">Tegangan Solenoid</div>
            <div class="spec-val">12V DC</div>
          </div>
          <div class="spec-row">
            <div class="spec-key">Tegangan Kontrol</div>
            <div class="spec-val">5V (via step-down)</div>
          </div>
          <div class="spec-row">
            <div class="spec-key">Tipe Kunci</div>
            <div class="spec-val">Solenoid Door Lock (Normally Locked)</div>
          </div>
          <div class="spec-row">
            <div class="spec-key">Sensor Pintu</div>
            <div class="spec-val">Magnetic Reed Switch</div>
          </div>
          <div class="spec-row">
            <div class="spec-key">Kontrol Daya</div>
            <div class="spec-val">Relay Module 1 Channel 5V</div>
          </div>
          <div class="spec-row">
            <div class="spec-key">Input Program</div>
            <div class="spec-val">FTDI / USB to TTL Converter</div>
          </div>
          <div class="spec-row">
            <div class="spec-key">Mekanisme Kunci</div>
            <div class="spec-val">Berbasis kondisi sensor (bukan timer)</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer>
    <div class="footer-logo">Smart<span>Door</span></div>
    <div class="footer-credit">Proyek Tugas Akhir &mdash; ESP32-CAM QR Door Lock &mdash; 2026</div>
    <div style="font-size:0.82rem;">Sistem Pintu Otomatis Berbasis QR Code</div>
  </footer>

  <script>
    const reveals = document.querySelectorAll('.reveal');
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry, i) => {
        if (entry.isIntersecting) {
          setTimeout(() => entry.target.classList.add('visible'), i * 80);
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1 });
    reveals.forEach(el => observer.observe(el));
  </script>
</body>
</html>