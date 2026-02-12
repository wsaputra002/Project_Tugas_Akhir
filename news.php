<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Berita - Lembah Hijau Lampung</title>
  <link rel="stylesheet" href="assets/style.css">
  <style>
    /* ======= BERITA PAGE STYLE ======= */
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      background-color: #f6faf7;
      color: #333;
    }

    .news-header {
      background: linear-gradient(rgba(20,83,45,0.8), rgba(20,83,45,0.8)), 
                  url('assets/images/banner-news.jpg') center/cover no-repeat;
      color: #fff;
      text-align: center;
      padding: 100px 20px 80px;
    }

    .news-header h1 {
      font-size: 2.8rem;
      font-weight: 700;
      margin-bottom: 10px;
    }

    .news-header p {
      font-size: 1.1rem;
      opacity: 0.9;
    }

    .news-section {
      padding: 80px 8%;
    }

    .news-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
      gap: 30px;
    }

    .news-card {
      background: #fff;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      transition: all 0.3s ease;
      display: flex;
      flex-direction: column;
    }

    .news-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 10px 20px rgba(0,0,0,0.12);
    }

    .news-card img {
      width: 100%;
      height: 220px;
      object-fit: cover;
      transition: transform 0.3s ease;
    }

    .news-card:hover img {
      transform: scale(1.05);
    }

    .news-content {
      padding: 22px;
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    .news-content h3 {
      font-size: 1.25rem;
      color: #14532d;
      margin-bottom: 8px;
      font-weight: 600;
      transition: color 0.3s ease;
    }

    .news-card:hover .news-content h3 {
      color: #16a34a;
    }

    .news-date {
      font-size: 0.9rem;
      color: #6b7280;
      margin-bottom: 12px;
    }

    .news-desc {
      font-size: 0.95rem;
      color: #374151;
      flex-grow: 1;
      margin-bottom: 20px;
      line-height: 1.6;
    }

    .read-more {
      align-self: flex-start;
      padding: 8px 18px;
      background-color: #16a34a;
      color: #fff;
      border-radius: 8px;
      font-weight: 500;
      text-decoration: none;
      transition: background 0.3s ease;
    }

    .read-more:hover {
      background-color: #15803d;
    }

    @media (max-width: 768px) {
      .news-header h1 {
        font-size: 2.2rem;
      }
      .news-section {
        padding: 60px 5%;
      }
    }
  </style>
</head>
<body>
  <?php include 'includes/header.php'; ?>

  <!-- ===== HEADER SECTION ===== -->
  <section class="news-header">
    <h1>Berita & Kegiatan Terbaru</h1>
    <p>Ikuti informasi terbaru seputar kegiatan, acara, dan promo di Taman Wisata Lembah Hijau Lampung</p>
  </section>

  <!-- ===== NEWS GRID ===== -->
  <section class="news-section">
    <div class="news-grid">

      <div class="news-card">
        <img src="assets/images/news1.jpg" alt="Outing Class di Lembah Hijau">
        <div class="news-content">
          <h3>Outing Class Taman Bermain Galaksi di Lembah Hijau</h3>
          <p class="news-date">18 September 2025</p>
          <p class="news-desc">Kegiatan wisata edukatif bersama siswa Taman Bermain Galaksi di Lembah Hijau Bandar Lampung, penuh keceriaan dan pembelajaran alam.</p>
          <a href="berita-detail1.php" class="read-more">Baca Selengkapnya</a>
        </div>
      </div>

      <div class="news-card">
        <img src="assets/images/news2.jpg" alt="UIN Raden Intan di Lembah Hijau">
        <div class="news-content">
          <h3>Lembah Hijau dan UIN Raden Intan: Sinergi Riset dan Edukasi Satwa</h3>
          <p class="news-date">3 September 2025</p>
          <p class="news-desc">Kolaborasi riset dan konservasi satwa antara UIN Raden Intan Lampung dengan Lembah Hijau menciptakan pengalaman belajar di alam terbuka.</p>
          <a href="berita-detail2.php" class="read-more">Baca Selengkapnya</a>
        </div>
      </div>

      <div class="news-card">
        <img src="assets/images/news3.jpg" alt="Kegiatan 17 Agustus">
        <div class="news-content">
          <h3>THLC Gelar Family Gathering Meriah Peringati HUT RI ke-80</h3>
          <p class="news-date">31 Agustus 2025</p>
          <p class="news-desc">Suasana kebersamaan dan kemeriahan dalam lomba 17-an yang diselenggarakan di area taman wisata Lembah Hijau.</p>
          <a href="berita-detail3.php" class="read-more">Baca Selengkapnya</a>
        </div>
      </div>

      <div class="news-card">
        <img src="assets/images/news4.jpg" alt="Polresta Family Gathering">
        <div class="news-content">
          <h3>Polresta Bandar Lampung Rayakan Family Gathering di Lembah Hijau</h3>
          <p class="news-date">20 Agustus 2025</p>
          <p class="news-desc">Dalam rangka HUT RI ke-80, Polresta Bandar Lampung mengadakan acara kebersamaan yang diikuti oleh seluruh keluarga besar.</p>
          <a href="berita-detail4.php" class="read-more">Baca Selengkapnya</a>
        </div>
      </div>

      <div class="news-card">
        <img src="assets/images/news5.jpg" alt="Field Trip TK">
        <div class="news-content">
          <h3>Field Trip Edukasi TK Kemala Bhayangkari di Taman Satwa</h3>
          <p class="news-date">22 Agustus 2025</p>
          <p class="news-desc">Anak-anak TK Kemala Bhayangkari belajar mengenal berbagai satwa dan pentingnya menjaga lingkungan di Taman Satwa Lembah Hijau.</p>
          <a href="berita-detail5.php" class="read-more">Baca Selengkapnya</a>
        </div>
      </div>

      <div class="news-card">
        <img src="assets/images/news6.jpg" alt="Kunjungan Walikota">
        <div class="news-content">
          <h3>Walikota Apresiasi Peningkatan Wisata Edukasi Satwa</h3>
          <p class="news-date">21 Agustus 2025</p>
          <p class="news-desc">Walikota Bandar Lampung, Hj. Eva Dwiana, memberikan apresiasi atas kontribusi Lembah Hijau dalam pendidikan lingkungan dan wisata edukatif.</p>
          <a href="berita-detail6.php" class="read-more">Baca Selengkapnya</a>
        </div>
      </div>

    </div>
  </section>

  <?php include 'includes/footer.php'; ?>
</body>
</html>
