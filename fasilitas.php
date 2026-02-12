<?php include 'includes/header.php'; ?>

<style>
  /* 🌿 STYLE HALAMAN FASILITAS - MODERN & CLEAN */
  body {
    font-family: 'Poppins', sans-serif;
    color: #2e3b2e;
    background: #f9fff9;
    margin: 0;
    padding: 0;
  }

  .fasilitas-section {
    padding: 100px 0 80px;
    background: linear-gradient(180deg, #f9fff9 0%, #e3f2e1 100%);
  }

  /* === HEADER === */
  .section-header {
    text-align: center;
    margin-bottom: 70px;
    animation: fadeInDown 0.8s ease;
  }

  .section-header h2 {
    font-size: 2.6rem;
    color: #1f5d32;
    font-weight: 700;
    margin-bottom: 15px;
  }

  .section-header p {
    color: #4e644e;
    max-width: 720px;
    margin: 0 auto;
    line-height: 1.7;
    font-size: 1rem;
  }

  /* === GRID === */
  .fasilitas-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 35px;
    width: 90%;
    max-width: 1200px;
    margin: 0 auto 50px;
  }

  /* === CARD UTAMA (dengan gambar & detail) === */
  .fasilitas-card-main {
    position: relative;
    border-radius: 18px;
    overflow: hidden;
    background: #fff;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
    transition: transform 0.4s ease, box-shadow 0.4s ease;
  }

  .fasilitas-card-main:hover {
    transform: translateY(-10px);
    box-shadow: 0 10px 28px rgba(0, 0, 0, 0.15);
  }

  .card-image {
    position: relative;
    overflow: hidden;
  }

  .card-image img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    transition: transform 0.5s ease;
  }

  .fasilitas-card-main:hover .card-image img {
    transform: scale(1.08);
  }

  .card-content-main {
    padding: 22px 25px 35px;
    text-align: center;
  }

  .card-content-main h3 {
    font-size: 1.35rem;
    color: #1f5d32;
    font-weight: 600;
    margin-bottom: 10px;
  }

  .card-content-main p {
    font-size: 0.95rem;
    color: #4a4a4a;
    line-height: 1.6;
    margin-bottom: 20px;
  }

  .btn-detail {
    display: inline-block;
    background: linear-gradient(135deg, #1f5d32, #267f42);
    color: #fff;
    border: none;
    border-radius: 50px;
    padding: 10px 24px;
    font-size: 0.9rem;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(31, 93, 50, 0.3);
  }

  .btn-detail:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(31, 93, 50, 0.4);
  }

  /* === CARD SEDERHANA (tanpa detail) === */
  .fasilitas-card {
    position: relative;
    border-radius: 18px;
    overflow: hidden;
    background: #fff;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
    transition: transform 0.4s ease, box-shadow 0.4s ease;
    display: flex;
    align-items: center;
    padding: 30px;
    gap: 25px;
  }

  .fasilitas-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 10px 28px rgba(0, 0, 0, 0.15);
  }

  .card-icon {
    font-size: 3.5rem;
    min-width: 80px;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #1f5d32, #267f42);
    border-radius: 16px;
    color: #fff;
    box-shadow: 0 4px 12px rgba(31, 93, 50, 0.3);
  }

  .card-content {
    flex: 1;
  }

  .card-content h3 {
    font-size: 1.35rem;
    color: #1f5d32;
    font-weight: 600;
    margin-bottom: 8px;
  }

  .card-content p {
    font-size: 0.95rem;
    color: #4a4a4a;
    line-height: 1.6;
    margin: 0;
  }

  /* === SECTION DIVIDER === */
  .section-divider {
    text-align: center;
    margin: 60px auto 40px;
    width: 90%;
    max-width: 1200px;
  }

  .section-divider h3 {
    font-size: 1.8rem;
    color: #1f5d32;
    font-weight: 600;
    margin-bottom: 10px;
  }

  .section-divider p {
    color: #4e644e;
    font-size: 1rem;
  }

  /* === CTA SECTION === */
  .cta-section {
    text-align: center;
    margin-top: 60px;
    padding: 40px 20px;
    background: #fff;
    border-radius: 20px;
    width: 90%;
    max-width: 800px;
    margin: 60px auto 0;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
  }

  .cta-section h3 {
    font-size: 1.8rem;
    color: #1f5d32;
    margin-bottom: 15px;
  }

  .cta-section p {
    color: #4e644e;
    margin-bottom: 25px;
    font-size: 1rem;
  }

  .btn-destinasi {
    display: inline-block;
    background: linear-gradient(135deg, #1f5d32, #267f42);
    color: #fff;
    border: none;
    border-radius: 50px;
    padding: 14px 35px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(31, 93, 50, 0.3);
  }

  .btn-destinasi:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(31, 93, 50, 0.4);
  }

  /* === ANIMASI === */
  @keyframes fadeInDown {
    from {
      opacity: 0;
      transform: translateY(-20px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  /* === RESPONSIVE === */
  @media (max-width: 768px) {
    .section-header h2 {
      font-size: 2rem;
    }

    .fasilitas-card {
      flex-direction: column;
      text-align: center;
      padding: 25px;
    }

    .card-icon {
      min-width: 70px;
      height: 70px;
      font-size: 3rem;
    }

    .card-content h3 {
      font-size: 1.2rem;
    }

    .card-content p {
      font-size: 0.9rem;
    }

    .card-content-main h3 {
      font-size: 1.2rem;
    }

    .card-content-main p {
      font-size: 0.9rem;
    }

    .section-divider h3 {
      font-size: 1.5rem;
    }

    .cta-section h3 {
      font-size: 1.5rem;
    }
  }
</style>

<section class="fasilitas-section">
  <div class="section-header">
    <h2> Fasilitas Lembah Hijau</h2>
    <p>Berbagai fasilitas lengkap dan modern untuk kenyamanan pengunjung selama berwisata di Lembah Hijau Lampung.</p>
  </div>

  <!-- Fasilitas Utama dengan Gambar & Detail -->
  <div class="fasilitas-grid">

    <!-- Meeting Room -->
    <div class="fasilitas-card-main">
      <div class="card-image">
        <img src="assets/images/meeting.jpg" alt="Meeting Room">
      </div>
      <div class="card-content-main">
        <h3>Meeting Room & Ruang Rapat</h3>
        <p>Ruang pertemuan modern dengan fasilitas lengkap, cocok untuk acara gathering, meeting, dan seminar dengan
          kapasitas besar.</p>
        <a href="meetingroom.php" class="btn-detail">Lihat Detail →</a>
      </div>
    </div>

    <!-- Restoran -->
    <div class="fasilitas-card-main">
      <div class="card-image">
        <img src="assets/images/resto.jpg" alt="Restoran">
      </div>
      <div class="card-content-main">
        <h3>Restoran & Cafetaria</h3>
        <p>Nikmati berbagai pilihan kuliner khas Lampung dan nusantara dengan suasana alam yang asri, sejuk dan
          pemandangan indah.</p>
        <a href="restaurant.php" class="btn-detail">Lihat Detail →</a>
      </div>
    </div>

    <!-- Cottage -->
    <div class="fasilitas-card-main">
      <div class="card-image">
        <img src="assets/images/villaa.png" alt="Cottage">
      </div>
      <div class="card-content-main">
        <h3>Cottage & Penginapan</h3>
        <p>Akomodasi nyaman dengan suasana alam pegunungan yang sejuk, ideal untuk menginap bersama keluarga atau grup
          wisata.</p>
        <a href="cottage.php" class="btn-detail">Lihat Detail →</a>
      </div>
    </div>

  </div>

  <!-- Divider -->
  <div class="section-divider">
    <h3>Fasilitas Pendukung Lainnya</h3>
    <p>Fasilitas penunjang untuk kenyamanan Anda selama berkunjung</p>
  </div>

  <!-- Fasilitas Pendukung (Tanpa Detail) -->
  <div class="fasilitas-grid">

    <!-- Area Parkir -->
    <div class="fasilitas-card">
      <div class="card-icon">🅿️</div>
      <div class="card-content">
        <h3>Area Parkir Luas</h3>
        <p>Tersedia area parkir yang luas dan aman untuk kendaraan roda dua maupun roda empat dengan kapasitas besar.
        </p>
      </div>
    </div>

    <!-- Toilet -->
    <div class="fasilitas-card">
      <div class="card-icon">🚻</div>
      <div class="card-content">
        <h3>Toilet Bersih</h3>
        <p>Fasilitas toilet bersih dan terawat tersedia di berbagai titik lokasi untuk kenyamanan pengunjung.</p>
      </div>
    </div>

    <!-- Mushola -->
    <div class="fasilitas-card">
      <div class="card-icon">🕌</div>
      <div class="card-content">
        <h3>Mushola/Masjid</h3>
        <p>Tempat ibadah yang nyaman dan bersih tersedia untuk kemudahan beribadah bagi pengunjung muslim.</p>
      </div>
    </div>

  </div>

  <!-- CTA ke Destinasi -->
  <div class="cta-section">
    <h3>Jelajahi Destinasi Wisata Kami</h3>
    <p>Temukan berbagai wahana seru dan destinasi wisata menarik di Lembah Hijau untuk pengalaman liburan yang tak
      terlupakan!</p>
    <a href="destinasi.php" class="btn-destinasi">🎢 Lihat Destinasi Wisata</a>
  </div>
</section>

<?php include 'includes/footer.php'; ?>