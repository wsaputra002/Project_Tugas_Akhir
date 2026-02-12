<?php include 'includes/header.php'; ?>

<style>
  @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

  /* 🌿 RESET & BASE */
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  body {
    font-family: 'Poppins', sans-serif;
    color: #2e3b2e;
    background: #f9fff9;
    overflow-x: hidden;
  }

  /* 🌿 HERO SECTION dengan Background Image */
  .hero-section {
    position: relative;
    height: 400px;
    background-image: url('assets/images/hero-destinasi.jpg');
    /* Ganti dengan path gambar Anda */
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    display: flex;
    align-items: center;
    overflow: hidden;
  }

  /* Dark Overlay */
  .hero-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(26, 89, 40, 0.85) 0%, rgba(34, 139, 34, 0.75) 100%);
    z-index: 1;
  }

  /* Pattern Overlay */
  .hero-section::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image:
      repeating-linear-gradient(45deg, transparent, transparent 10px, rgba(255, 255, 255, .02) 10px, rgba(255, 255, 255, .02) 20px);
    z-index: 2;
    pointer-events: none;
  }

  .hero-content {
    position: relative;
    z-index: 3;
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 40px;
    width: 100%;
  }

  .hero-title-wrapper {
    text-align: left;
    max-width: 700px;
    animation: slideInLeft 1s ease;
  }

  .hero-subtitle {
    display: inline-block;
    background: rgba(255, 255, 255, 0.2);
    color: #ffffff;
    padding: 8px 20px;
    border-radius: 50px;
    font-size: 0.9rem;
    font-weight: 600;
    margin-bottom: 20px;
    letter-spacing: 1px;
    text-transform: uppercase;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.3);
  }

  .hero-title {
    font-size: 3.5rem;
    color: #ffffff;
    font-weight: 800;
    margin-bottom: 20px;
    line-height: 1.2;
    letter-spacing: -1px;
    text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
  }

  .hero-description {
    font-size: 1.15rem;
    color: rgba(255, 255, 255, 0.95);
    line-height: 1.8;
    margin-bottom: 0;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
  }

  /* Decorative Elements */
  .hero-decoration {
    position: absolute;
    bottom: -2px;
    left: 0;
    right: 0;
    height: 80px;
    background: linear-gradient(180deg, transparent 0%, #f0f9f0 100%);
    z-index: 3;
  }

  /* 🌿 DESTINASI SECTION dengan Background Hijau */
  .destinasi-section {
    padding: 60px 0 80px;
    background: #228b22;
    /* Warna hijau solid */
    position: relative;
  }

  .destinasi-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(180deg, rgba(26, 89, 40, 0.3) 0%, transparent 50%);
    pointer-events: none;
  }

  .container {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 20px;
    position: relative;
    z-index: 1;
  }

  /* === SEARCH & FILTER BAR === */
  .search-filter-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 50px;
    flex-wrap: wrap;
  }

  /* Search Box - Kiri */
  .search-box {
    flex: 1;
    min-width: 280px;
    max-width: 400px;
    position: relative;
  }

  .search-input-wrapper {
    position: relative;
    display: flex;
    align-items: center;
  }

  .search-icon {
    position: absolute;
    left: 18px;
    color: #1a5928;
    font-size: 1.1rem;
    pointer-events: none;
    z-index: 2;
  }

  .search-input {
    width: 100%;
    padding: 14px 20px 14px 50px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-radius: 50px;
    font-size: 0.95rem;
    font-family: 'Poppins', sans-serif;
    color: #1a5928;
    background: #ffffff;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  }

  .search-input:focus {
    outline: none;
    border-color: #ffffff;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
  }

  .search-input::placeholder {
    color: #8fa896;
  }

  /* Filter Buttons - Kanan */
  .filter-buttons {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    justify-content: flex-end;
    flex: 1;
  }

  .filter-btn {
    background: #ffffff;
    color: #1a5928;
    border: 2px solid rgba(255, 255, 255, 0.5);
    border-radius: 50px;
    padding: 12px 28px;
    font-size: 0.92rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    position: relative;
    overflow: hidden;
  }

  .filter-btn::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(26, 89, 40, 0.1);
    transform: translate(-50%, -50%);
    transition: width 0.5s, height 0.5s;
  }

  .filter-btn:hover::before {
    width: 300px;
    height: 300px;
  }

  .filter-btn:hover {
    border-color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
  }

  .filter-btn.active {
    background: #1a5928;
    color: #ffffff;
    border-color: #1a5928;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
  }

  .filter-btn.active::before {
    display: none;
  }

  /* Badge untuk menampilkan jumlah */
  .filter-badge {
    display: inline-block;
    background: rgba(26, 89, 40, 0.15);
    color: inherit;
    border-radius: 12px;
    padding: 2px 8px;
    font-size: 0.75rem;
    margin-left: 6px;
    font-weight: 700;
  }

  .filter-btn.active .filter-badge {
    background: rgba(255, 255, 255, 0.25);
  }

  /* === GRID DESTINASI === */
  .destinasi-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 30px;
    margin-bottom: 60px;
    animation: fadeInUp 0.8s ease;
  }

  /* === CARD DESIGN - Selaras dengan Beranda === */
  .destinasi-card {
    position: relative;
    border-radius: 20px;
    overflow: hidden;
    background: #ffffff;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid rgba(212, 232, 215, 0.5);
  }

  .destinasi-card:hover {
    transform: translateY(-12px);
    box-shadow: 0 16px 40px rgba(34, 139, 34, 0.15);
    border-color: rgba(34, 139, 34, 0.2);
  }

  /* Card Image */
  .card-image {
    position: relative;
    overflow: hidden;
    height: 240px;
  }

  .card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
  }

  .destinasi-card:hover .card-image img {
    transform: scale(1.1);
  }

  /* Category Badge */
  .category-badge {
    position: absolute;
    top: 16px;
    right: 16px;
    background: rgba(26, 89, 40, 0.92);
    color: #ffffff;
    padding: 6px 16px;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 600;
    backdrop-filter: blur(10px);
    z-index: 2;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  /* Card Content */
  .card-content {
    padding: 26px 28px 32px;
  }

  .card-content h3 {
    font-size: 1.45rem;
    color: #1a5928;
    font-weight: 700;
    margin-bottom: 12px;
    line-height: 1.3;
    transition: color 0.3s ease;
  }

  .destinasi-card:hover .card-content h3 {
    color: #228b22;
  }

  .card-content p {
    font-size: 0.95rem;
    color: #5a6f62;
    line-height: 1.7;
    margin-bottom: 22px;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  .btn-detail {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, #228b22 0%, #1a5928 100%);
    color: #ffffff;
    border: none;
    border-radius: 50px;
    padding: 12px 28px;
    font-size: 0.92rem;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 4px 15px rgba(34, 139, 34, 0.25);
  }

  .btn-detail:hover {
    transform: translateX(4px);
    box-shadow: 0 6px 20px rgba(34, 139, 34, 0.35);
  }

  .btn-detail::after {
    content: '→';
    transition: transform 0.3s ease;
  }

  .btn-detail:hover::after {
    transform: translateX(4px);
  }

  /* === NO RESULTS === */
  .no-results {
    text-align: center;
    padding: 80px 20px;
    color: #ffffff;
    display: none;
  }

  .no-results.show {
    display: block;
  }

  .no-results-icon {
    font-size: 4rem;
    margin-bottom: 20px;
    opacity: 0.5;
  }

  .no-results h3 {
    font-size: 1.5rem;
    color: #ffffff;
    margin-bottom: 10px;
  }

  .no-results p {
    font-size: 1rem;
    color: rgba(255, 255, 255, 0.8);
  }

  /* === CTA SECTION === */
  .cta-section {
    text-align: center;
    margin-top: 80px;
    padding: 60px 40px;
    background: #ffffff;
    border-radius: 24px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
    position: relative;
    overflow: hidden;
  }

  .cta-section::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -10%;
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, rgba(34, 139, 34, 0.05) 0%, transparent 70%);
    border-radius: 50%;
    pointer-events: none;
  }

  .cta-section::after {
    content: '';
    position: absolute;
    bottom: -50%;
    left: -10%;
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, rgba(144, 238, 144, 0.08) 0%, transparent 70%);
    border-radius: 50%;
    pointer-events: none;
  }

  .cta-content {
    position: relative;
    z-index: 1;
  }

  .cta-section h3 {
    font-size: 2.2rem;
    color: #1a5928;
    margin-bottom: 16px;
    font-weight: 800;
    letter-spacing: -0.5px;
  }

  .cta-section p {
    color: #4a6350;
    margin-bottom: 32px;
    font-size: 1.1rem;
    max-width: 700px;
    margin-left: auto;
    margin-right: auto;
    line-height: 1.7;
  }

  .cta-buttons {
    display: flex;
    gap: 16px;
    justify-content: center;
    flex-wrap: wrap;
  }

  .btn-fasilitas {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #ffffff;
    color: #1a5928;
    border: 2px solid #228b22;
    border-radius: 50px;
    padding: 16px 36px;
    font-size: 1.05rem;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 4px 16px rgba(34, 139, 34, 0.1);
  }

  .btn-fasilitas:hover {
    background: #228b22;
    color: #ffffff;
    transform: translateY(-3px);
    box-shadow: 0 8px 24px rgba(34, 139, 34, 0.2);
  }

  .btn-tiket {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: linear-gradient(135deg, #228b22 0%, #1a5928 100%);
    color: #ffffff;
    border: 2px solid transparent;
    border-radius: 50px;
    padding: 16px 36px;
    font-size: 1.05rem;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 4px 16px rgba(34, 139, 34, 0.25);
  }

  .btn-tiket:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 28px rgba(34, 139, 34, 0.35);
  }

  /* === ANIMATIONS === */
  @keyframes fadeInDown {
    from {
      opacity: 0;
      transform: translateY(-30px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  @keyframes fadeInUp {
    from {
      opacity: 0;
      transform: translateY(30px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  @keyframes slideInLeft {
    from {
      opacity: 0;
      transform: translateX(-50px);
    }

    to {
      opacity: 1;
      transform: translateX(0);
    }
  }

  /* Staggered animation untuk cards */
  .destinasi-card {
    animation: fadeInUp 0.6s ease backwards;
  }

  .destinasi-card:nth-child(1) {
    animation-delay: 0.1s;
  }

  .destinasi-card:nth-child(2) {
    animation-delay: 0.15s;
  }

  .destinasi-card:nth-child(3) {
    animation-delay: 0.2s;
  }

  .destinasi-card:nth-child(4) {
    animation-delay: 0.25s;
  }

  .destinasi-card:nth-child(5) {
    animation-delay: 0.3s;
  }

  .destinasi-card:nth-child(6) {
    animation-delay: 0.35s;
  }

  .destinasi-card:nth-child(7) {
    animation-delay: 0.4s;
  }

  .destinasi-card:nth-child(8) {
    animation-delay: 0.45s;
  }

  .destinasi-card:nth-child(9) {
    animation-delay: 0.5s;
  }

  .destinasi-card:nth-child(10) {
    animation-delay: 0.55s;
  }

  .destinasi-card:nth-child(11) {
    animation-delay: 0.6s;
  }

  /* === RESPONSIVE === */
  @media (max-width: 1024px) {
    .hero-section {
      height: 350px;
    }

    .hero-title {
      font-size: 2.8rem;
    }

    .destinasi-grid {
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 25px;
    }
  }

  @media (max-width: 768px) {
    .hero-section {
      height: 320px;
      background-attachment: scroll;
    }

    .hero-content {
      padding: 0 24px;
    }

    .hero-title {
      font-size: 2.2rem;
    }

    .hero-description {
      font-size: 1rem;
    }

    .destinasi-section {
      padding: 60px 0 60px;
    }

    .search-filter-bar {
      flex-direction: column;
      align-items: stretch;
    }

    .search-box {
      max-width: 100%;
    }

    .filter-buttons {
      justify-content: center;
    }

    .filter-btn {
      padding: 10px 22px;
      font-size: 0.85rem;
    }

    .destinasi-grid {
      grid-template-columns: 1fr;
      gap: 20px;
    }

    .card-content h3 {
      font-size: 1.3rem;
    }

    .card-content p {
      font-size: 0.9rem;
    }

    .cta-section {
      padding: 40px 24px;
      margin-top: 60px;
    }

    .cta-section h3 {
      font-size: 1.8rem;
    }

    .cta-section p {
      font-size: 0.95rem;
    }

    .cta-buttons {
      flex-direction: column;
      align-items: stretch;
    }

    .btn-fasilitas,
    .btn-tiket {
      width: 100%;
      justify-content: center;
    }
  }

  @media (max-width: 480px) {
    .hero-section {
      height: 280px;
    }

    .hero-content {
      padding: 0 20px;
    }

    .hero-subtitle {
      font-size: 0.75rem;
      padding: 6px 16px;
    }

    .hero-title {
      font-size: 1.8rem;
    }

    .hero-description {
      font-size: 0.9rem;
    }

    .filter-btn {
      flex: 1 1 calc(50% - 6px);
      min-width: 120px;
    }

    .card-image {
      height: 200px;
    }
  }
</style>

<!-- 🌿 HERO SECTION dengan Background Image -->
<section class="hero-section">
  <div class="hero-content">
    <div class="hero-title-wrapper">
     
      <h1 class="hero-title">Wahana Lembah Hijau</h1>
      <p class="hero-description">Temukan beragam wahana wisata alam, edukasi, dan rekreasi keluarga di Lembah Hijau
        Lampung — tempat terbaik untuk bersantai, belajar, dan berpetualang bersama orang tersayang.</p>
    </div>
  </div>
  <div class="hero-decoration"></div>
</section>

<!-- 🎯 DESTINASI SECTION dengan Background Hijau -->
<section class="destinasi-section">
  <div class="container">

    <!-- Search & Filter Bar -->
    <div class="search-filter-bar">

      <!-- Search Box - Kiri -->
      <div class="search-box">
        <div class="search-input-wrapper">
          <span class="search-icon">🔍</span>
          <input type="text" class="search-input" id="searchInput" placeholder="Cari destinasi wisata..."
            onkeyup="searchDestinasi()">
        </div>
      </div>

      <!-- Filter Buttons - Kanan -->
      <div class="filter-buttons">
        <button class="filter-btn active" onclick="filterDestinasi('semua')" data-count="11">
          Semua <span class="filter-badge">11</span>
        </button>
        <button class="filter-btn" onclick="filterDestinasi('umum')" data-count="3">
          Umum <span class="filter-badge">3</span>
        </button>
        <button class="filter-btn" onclick="filterDestinasi('anak')" data-count="5">
          Anak-anak <span class="filter-badge">5</span>
        </button>
        <button class="filter-btn" onclick="filterDestinasi('outbound')" data-count="3">
          Outbound <span class="filter-badge">3</span>
        </button>
      </div>
    </div>

    <!-- Grid Destinasi -->
    <div class="destinasi-grid" id="destinasiGrid">

      <!-- Waterboom -->
      <div class="destinasi-card" data-kategori="umum" data-nama="Waterboom">
        <div class="card-image">
          <img src="assets/images/waterboom.jpg" alt="Waterboom Lembah Hijau">
          <div class="category-badge">Umum</div>
        </div>
        <div class="card-content">
          <h3>Waterboom</h3>
          <p>Keseruan bermain air dengan berbagai wahana seperti kolam slide, gelas tumpah, kolam arus yang cocok untuk
            semua usia dan menjadi favorit pengunjung.</p>
          <a href="waterboom.php" class="btn-detail">Lihat Detail</a>
        </div>
      </div>

      <!-- Taman Satwa -->
      <div class="destinasi-card" data-kategori="umum" data-nama="Taman Satwa Edukatif">
        <div class="card-image">
          <img src="assets/images/satwa.jpeg" alt="Taman Satwa">
          <div class="category-badge">Umum</div>
        </div>
        <div class="card-content">
          <h3>Taman Satwa</h3>
          <p>Wisata edukatif dengan koleksi 465+ ekor satwa dari 65 jenis berbeda, mengenal satwa dari berbagai daerah
            dan benua dalam satu tempat.</p>
          <a href="taman-satwa.php" class="btn-detail">Lihat Detail</a>
        </div>
      </div>

      <!-- Camping -->
      <div class="destinasi-card" data-kategori="umum" data-nama="Camping Kemah">
        <div class="card-image">
          <img src="assets/images/camp.jpg" alt="Area Camping">
          <div class="category-badge">Umum</div>
        </div>
        <div class="card-content">
          <h3>Camping/Kemah</h3>
          <p>Area camping dengan suasana alam pegunungan yang sejuk dan asri, ideal untuk kegiatan kemah bersama
            keluarga atau kelompok.</p>
          <a href="camping.php" class="btn-detail">Lihat Detail</a>
        </div>
      </div>

      <!-- Mini Train -->
      <div class="destinasi-card" data-kategori="anak" data-nama="Mini Train Kereta Mini">
        <div class="card-image">
          <img src="assets/images/train.png" alt="Mini Train">
          <div class="category-badge">Anak-anak</div>
        </div>
        <div class="card-content">
          <h3>Mini Train</h3>
          <p>Wahana kereta mini yang cocok untuk anak berumur 2-8 tahun, memberikan pengalaman naik kereta yang
            menyenangkan dan edukatif.</p>
          <a href="minitrain.php" class="btn-detail">Lihat Detail</a>
        </div>
      </div>

      <!-- Carousel -->
      <div class="destinasi-card" data-kategori="anak" data-nama="Carousel Komidi Putar">
        <div class="card-image">
          <img src="assets/images/carousel.png" alt="Carousel">
          <div class="category-badge">Anak-anak</div>
        </div>
        <div class="card-content">
          <h3>Carousel</h3>
          <p>Wahana komidi putar yang tentunya sangat digemari oleh putra putri Anda, pengalaman bermain klasik yang
            menyenangkan dan penuh tawa.</p>
          <a href="minicourousel.php" class="btn-detail">Lihat Detail</a>
        </div>
      </div>

      <!-- Cinema 4D -->
      <div class="destinasi-card" data-kategori="anak" data-nama="Cinema 4 Dimensi">
        <div class="card-image">
          <img src="assets/images/4d.png" alt="Cinema 4 Dimensi">
          <div class="category-badge">Anak-anak</div>
        </div>
        <div class="card-content">
          <h3>Cinema 4 Dimensi</h3>
          <p>Wahana dengan ruangan 5m x 3m yang memiliki daya tampung 6 orang. Menonton film dengan petualangan yang
            mendebarkan seperti naik roller coaster.</p>
          <a href="cinemadimensi.php" class="btn-detail">Lihat Detail</a>
        </div>
      </div>

      <!-- Boom Boom Car -->
      <div class="destinasi-card" data-kategori="anak" data-nama="Boom Boom Car Mobil Bumper">
        <div class="card-image">
          <img src="assets/images/car.png" alt="Boom Boom Car">
          <div class="category-badge">Anak-anak</div>
        </div>
        <div class="card-content">
          <h3>Boom Boom Car</h3>
          <p>Wahana dengan 10 mobil untuk dimainkan, setiap mobil bisa dinaiki 2 orang dengan arena 30m x 30m yang cukup
            luas dan menyenangkan.</p>
          <a href="boomcar.php" class="btn-detail">Lihat Detail</a>
        </div>
      </div>

      <!-- Rumah Hantu -->
      <div class="destinasi-card" data-kategori="anak" data-nama="Rumah Hantu">
        <div class="card-image">
          <img src="assets/images/rumahantu.png" alt="Rumah Hantu">
          <div class="category-badge">Anak-anak</div>
        </div>
        <div class="card-content">
          <h3>Rumah Hantu</h3>
          <p>Wahana rumah hantu dengan sistem mekanis dilengkapi 6 kereta yang dapat mengantarkan pengunjung menelusuri
            ruang-ruang dengan efek suara dan gerakan hantu.</p>
          <a href="rumahhantu.php" class="btn-detail">Lihat Detail</a>
        </div>
      </div>

      <!-- Outbound Training -->
      <div class="destinasi-card" data-kategori="outbound" data-nama="Outbound Training Center">
        <div class="card-image">
          <img src="assets/images/outbound.jpeg" alt="Outbound Training">
          <div class="category-badge">Outbound</div>
        </div>
        <div class="card-content">
          <h3>Outbound Training Center</h3>
          <p>Program pelatihan outbound seperti team building, outing dengan experiential learning, flying fox 30m dan
            berbagai aktivitas outdoor leadership.</p>
          <a href="outboundtraining.php" class="btn-detail">Lihat Detail</a>
        </div>
      </div>

      <!-- Outbound Kids -->
      <div class="destinasi-card" data-kategori="outbound" data-nama="Outbound Kids Playground">
        <div class="card-image">
          <img src="assets/images/kids.png" alt="Outbound Kids">
          <div class="category-badge">Outbound</div>
        </div>
        <div class="card-content">
          <h3>Outbound Kids & Playground</h3>
          <p>Kegiatan belajar outdoor yang menarik bagi anak, konsep belajar sambil bermain yang menyenangkan untuk
            membangun karakter yang tangguh.</p>
          <a href="outboundkids.php" class="btn-detail">Lihat Detail</a>
        </div>
      </div>

      <!-- Paintball -->
      <div class="destinasi-card" data-kategori="outbound" data-nama="Paint Ball Air Soft Guns">
        <div class="card-image">
          <img src="assets/images/paint.png" alt="Paintball">
          <div class="category-badge">Outbound</div>
        </div>
        <div class="card-content">
          <h3>Paint Ball & Air Soft Guns</h3>
          <p>Permainan tim menggunakan air soft guns dengan 10 tempat untuk 2 tim. Aktivitas seru yang melatih kerjasama
            dan strategi tim.</p>
          <a href="paintball.php" class="btn-detail">Lihat Detail</a>
        </div>
      </div>

    </div>

    <!-- No Results Message -->
    <div class="no-results" id="noResults">
      <div class="no-results-icon">🔍</div>
      <h3>Tidak Ada Hasil Ditemukan</h3>
      <p>Coba kata kunci lain atau pilih kategori yang berbeda.</p>
    </div>

    <!-- CTA Section -->
    <div class="cta-section">
      <div class="cta-content">
        <h3>🎉 Siap Untuk Petualangan Seru?</h3>
        <p>Dapatkan pengalaman liburan tak terlupakan bersama keluarga di Lembah Hijau. Pesan tiket sekarang dan nikmati
          semua fasilitas yang tersedia!</p>
        <div class="cta-buttons">
          <a href="fasilitas.php" class="btn-fasilitas">
            <span>🏢</span> Lihat Fasilitas
          </a>
          <a href="paket.php" class="btn-tiket">
            <span>🎟️</span> Pesan Tiket Sekarang
          </a>
        </div>
      </div>
    </div>

  </div>
</section>

<script>
  // Filter berdasarkan kategori
  function filterDestinasi(kategori) {
    // Update active button
    const buttons = document.querySelectorAll('.filter-btn');
    buttons.forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');

    // Reset search input
    document.getElementById('searchInput').value = '';

    // Filter cards
    const cards = document.querySelectorAll('.destinasi-card');
    let visibleCount = 0;

    cards.forEach(card => {
      if (kategori === 'semua') {
        card.style.display = 'block';
        visibleCount++;
      } else {
        if (card.getAttribute('data-kategori') === kategori) {
          card.style.display = 'block';
          visibleCount++;
        } else {
          card.style.display = 'none';
        }
      }
    });

    // Show/hide no results message
    const noResults = document.getElementById('noResults');
    if (visibleCount === 0) {
      noResults.classList.add('show');
    } else {
      noResults.classList.remove('show');
    }
  }

  // Search function
  function searchDestinasi() {
    const searchInput = document.getElementById('searchInput').value.toLowerCase();
    const cards = document.querySelectorAll('.destinasi-card');
    let visibleCount = 0;

    // Reset filter buttons when searching
    if (searchInput.length > 0) {
      const buttons = document.querySelectorAll('.filter-btn');
      buttons.forEach(btn => btn.classList.remove('active'));
    }

    cards.forEach(card => {
      const nama = card.getAttribute('data-nama').toLowerCase();
      const kategori = card.getAttribute('data-kategori').toLowerCase();
      const judul = card.querySelector('h3').textContent.toLowerCase();
      const deskripsi = card.querySelector('p').textContent.toLowerCase();

      // Check if search term matches any field
      if (nama.includes(searchInput) ||
        kategori.includes(searchInput) ||
        judul.includes(searchInput) ||
        deskripsi.includes(searchInput)) {
        card.style.display = 'block';
        visibleCount++;
      } else {
        card.style.display = 'none';
      }
    });

    // Show/hide no results message
    const noResults = document.getElementById('noResults');
    if (visibleCount === 0 && searchInput.length > 0) {
      noResults.classList.add('show');
    } else {
      noResults.classList.remove('show');
    }

    // If search is cleared, activate "Semua" button
    if (searchInput.length === 0) {
      const semuaButton = document.querySelector('.filter-btn[onclick*="semua"]');
      semuaButton.classList.add('active');
      cards.forEach(card => card.style.display = 'block');
      noResults.classList.remove('show');
    }
  }

  // Real-time search feedback
  document.getElementById('searchInput').addEventListener('input', function () {
    const value = this.value;
    if (value.length === 0) {
      // Reset to show all when search is cleared
      const cards = document.querySelectorAll('.destinasi-card');
      cards.forEach(card => card.style.display = 'block');
      const noResults = document.getElementById('noResults');
      noResults.classList.remove('show');

      // Activate "Semua" button
      const buttons = document.querySelectorAll('.filter-btn');
      buttons.forEach(btn => btn.classList.remove('active'));
      const semuaButton = document.querySelector('.filter-btn[onclick*="semua"]');
      semuaButton.classList.add('active');
    }
  });

  // Smooth scroll for CTA buttons
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      e.preventDefault();
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        target.scrollIntoView({
          behavior: 'smooth',
          block: 'start'
        });
      }
    });
  });
</script>

<?php include 'includes/footer.php'; ?>