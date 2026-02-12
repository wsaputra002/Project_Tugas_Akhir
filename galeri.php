<?php include 'includes/header.php'; ?>

<style>
  /* === RESET & BASE === */
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(180deg, #f9fff9 0%, #e8f5e9 100%);
    color: #333;
    overflow-x: hidden;
  }

  /* === HEADER GALERI === */
  .page-header {
    position: relative;
    text-align: center;
    padding: 140px 20px 100px;
    background: linear-gradient(135deg, #1f5d32, #267f42, #2d8659);
    color: white;
    overflow: hidden;
  }

  .page-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.1)" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,112C672,96,768,96,864,112C960,128,1056,160,1152,160C1248,160,1344,128,1392,112L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
    background-size: cover;
    opacity: 0.3;
  }

  .page-header-content {
    position: relative;
    z-index: 2;
    animation: fadeInDown 1s ease;
  }

  .page-header h1 {
    font-size: 3.5rem;
    margin-bottom: 20px;
    font-weight: 800;
    text-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
    letter-spacing: -1px;
  }

  .page-header p {
    font-size: 1.25rem;
    opacity: 0.95;
    max-width: 750px;
    margin: 0 auto;
    line-height: 1.7;
    font-weight: 300;
  }

  /* === FILTER SECTION === */
  .filter-section {
    max-width: 1200px;
    margin: -40px auto 50px;
    padding: 0 20px;
    position: relative;
    z-index: 10;
  }

  .filter-container {
    background: #fff;
    padding: 25px 30px;
    border-radius: 60px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.12);
  }

  .filter-buttons {
    display: flex;
    justify-content: center;
    gap: 15px;
    flex-wrap: wrap;
  }

  .filter-btn {
    padding: 14px 32px;
    border: 2px solid #e0e0e0;
    background: #fff;
    color: #555;
    border-radius: 50px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    font-size: 1rem;
    display: inline-flex;
    align-items: center;
    gap: 8px;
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
    background: linear-gradient(135deg, #1f5d32, #267f42);
    transform: translate(-50%, -50%);
    transition: width 0.4s ease, height 0.4s ease;
    z-index: -1;
  }

  .filter-btn:hover {
    color: #1f5d32;
    border-color: #1f5d32;
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(31, 93, 50, 0.25);
  }

  .filter-btn.active {
    background: linear-gradient(135deg, #1f5d32, #267f42);
    color: #fff;
    border-color: transparent;
    box-shadow: 0 6px 24px rgba(31, 93, 50, 0.4);
    transform: translateY(-3px);
  }

  .filter-btn.active::before {
    width: 300px;
    height: 300px;
  }

  /* === STATISTICS === */
  .stats-section {
    max-width: 1200px;
    margin: 0 auto 70px;
    padding: 0 20px;
  }

  .stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 30px;
  }

  .stat-card {
    background: linear-gradient(135deg, #1f5d32, #267f42);
    color: white;
    padding: 40px 30px;
    border-radius: 24px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(31, 93, 50, 0.25);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
  }

  .stat-card::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
    transition: transform 0.6s ease;
  }

  .stat-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 15px 40px rgba(31, 93, 50, 0.35);
  }

  .stat-card:hover::before {
    transform: translate(-25%, -25%);
  }

  .stat-number {
    font-size: 3rem;
    font-weight: 800;
    margin-bottom: 8px;
    position: relative;
    z-index: 1;
  }

  .stat-label {
    font-size: 1.05rem;
    opacity: 0.95;
    font-weight: 400;
    position: relative;
    z-index: 1;
  }

  /* === GALLERY SECTION === */
  .gallery-section {
    padding: 50px 20px 100px;
    max-width: 1300px;
    margin: auto;
  }

  .gallery-header {
    text-align: center;
    margin-bottom: 50px;
  }

  .gallery-count {
    display: inline-block;
    background: linear-gradient(135deg, #1f5d32, #267f42);
    color: white;
    padding: 12px 28px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 1rem;
    box-shadow: 0 4px 15px rgba(31, 93, 50, 0.3);
    animation: fadeInUp 0.6s ease;
  }

  .gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 30px;
    animation: fadeIn 0.8s ease;
  }

  .gallery-item {
    position: relative;
    border-radius: 24px;
    overflow: hidden;
    cursor: pointer;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    background: #fff;
    opacity: 0;
    transform: translateY(40px);
    animation: fadeInUp 0.7s ease forwards;
  }

  .gallery-item:nth-child(1) {
    animation-delay: 0.1s;
  }

  .gallery-item:nth-child(2) {
    animation-delay: 0.15s;
  }

  .gallery-item:nth-child(3) {
    animation-delay: 0.2s;
  }

  .gallery-item:nth-child(4) {
    animation-delay: 0.25s;
  }

  .gallery-item:nth-child(5) {
    animation-delay: 0.3s;
  }

  .gallery-item:nth-child(6) {
    animation-delay: 0.35s;
  }

  .gallery-item:hover {
    transform: translateY(-12px) scale(1.02);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.18);
  }

  .gallery-item.hidden {
    display: none;
  }

  .image-wrapper {
    position: relative;
    width: 100%;
    height: 320px;
    overflow: hidden;
    background: linear-gradient(135deg, #e0e0e0, #f5f5f5);
  }

  .gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
  }

  .gallery-item:hover img {
    transform: scale(1.12);
  }

  .gallery-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(0, 0, 0, 0.85) 0%, rgba(0, 0, 0, 0.3) 50%, transparent 100%);
    opacity: 0;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    align-items: center;
    padding: 30px;
    transition: opacity 0.4s ease;
  }

  .gallery-item:hover .gallery-overlay {
    opacity: 1;
  }

  .gallery-overlay-content {
    text-align: center;
    color: #fff;
    transform: translateY(25px);
    transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
  }

  .gallery-item:hover .gallery-overlay-content {
    transform: translateY(0);
  }

  .overlay-icon {
    font-size: 3.5rem;
    margin-bottom: 12px;
    color: #fff;
    animation: pulse 2s infinite;
    filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.3));
  }

  .overlay-title {
    font-size: 1.3rem;
    font-weight: 700;
    margin-bottom: 10px;
    text-shadow: 0 2px 8px rgba(0, 0, 0, 0.5);
  }

  .overlay-category {
    font-size: 0.9rem;
    opacity: 0.95;
    background: rgba(255, 255, 255, 0.25);
    padding: 6px 18px;
    border-radius: 25px;
    display: inline-block;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.3);
  }

  .gallery-info {
    padding: 24px;
    text-align: center;
    background: #fff;
  }

  .gallery-info h3 {
    font-size: 1.2rem;
    color: #1f5d32;
    font-weight: 700;
    margin-bottom: 10px;
    line-height: 1.4;
  }

  .gallery-info p {
    font-size: 0.95rem;
    color: #777;
    line-height: 1.5;
  }

  /* === LIGHTBOX === */
  .lightbox {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.96);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 9999;
    animation: fadeIn 0.3s ease;
    backdrop-filter: blur(10px);
  }

  .lightbox.active {
    display: flex;
  }

  .lightbox-content {
    position: relative;
    max-width: 95%;
    max-height: 90%;
    animation: zoomIn 0.5s cubic-bezier(0.4, 0, 0.2, 1);
  }

  .lightbox img {
    max-width: 100%;
    max-height: 88vh;
    border-radius: 16px;
    box-shadow: 0 20px 80px rgba(0, 0, 0, 0.8);
  }

  .lightbox-close {
    position: absolute;
    top: 25px;
    right: 35px;
    font-size: 3rem;
    color: white;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.12);
    border-radius: 50%;
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    z-index: 10001;
  }

  .lightbox-close:hover {
    background: rgba(255, 255, 255, 0.2);
    transform: rotate(90deg) scale(1.1);
  }

  .lightbox-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(255, 255, 255, 0.12);
    color: white;
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    backdrop-filter: blur(15px);
    font-size: 1.8rem;
    font-weight: bold;
    border: 1px solid rgba(255, 255, 255, 0.2);
    z-index: 10001;
  }

  .lightbox-nav:hover {
    background: rgba(255, 255, 255, 0.25);
    transform: translateY(-50%) scale(1.15);
  }

  .lightbox-prev {
    left: 35px;
  }

  .lightbox-next {
    right: 35px;
  }

  .lightbox-caption {
    position: absolute;
    bottom: 35px;
    left: 50%;
    transform: translateX(-50%);
    color: white;
    font-size: 1.3rem;
    font-weight: 600;
    background: rgba(0, 0, 0, 0.6);
    padding: 16px 40px;
    border-radius: 50px;
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    max-width: 90%;
    text-align: center;
  }

  /* === LOADING SKELETON === */
  .loading-skeleton {
    width: 100%;
    height: 320px;
    background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
    background-size: 200% 100%;
    animation: loading 1.5s infinite;
    border-radius: 24px 24px 0 0;
  }

  @keyframes loading {
    0% {
      background-position: 200% 0;
    }

    100% {
      background-position: -200% 0;
    }
  }

  /* === ANIMATIONS === */
  @keyframes fadeIn {
    from {
      opacity: 0;
    }

    to {
      opacity: 1;
    }
  }

  @keyframes fadeInDown {
    from {
      opacity: 0;
      transform: translateY(-40px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  @keyframes fadeInUp {
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  @keyframes zoomIn {
    from {
      transform: scale(0.85);
      opacity: 0;
    }

    to {
      transform: scale(1);
      opacity: 1;
    }
  }

  @keyframes pulse {

    0%,
    100% {
      transform: scale(1);
    }

    50% {
      transform: scale(1.12);
    }
  }

  /* === RESPONSIVE === */
  @media (max-width: 1024px) {
    .gallery-grid {
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 25px;
    }
  }

  @media (max-width: 768px) {
    .page-header {
      padding: 120px 20px 80px;
    }

    .page-header h1 {
      font-size: 2.5rem;
    }

    .page-header p {
      font-size: 1.05rem;
    }

    .filter-section {
      margin: -35px auto 40px;
    }

    .filter-container {
      padding: 20px;
      border-radius: 30px;
    }

    .filter-buttons {
      gap: 10px;
    }

    .filter-btn {
      padding: 12px 24px;
      font-size: 0.9rem;
    }

    .stats-grid {
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
    }

    .stat-card {
      padding: 30px 20px;
    }

    .stat-number {
      font-size: 2.5rem;
    }

    .stat-label {
      font-size: 0.95rem;
    }

    .gallery-grid {
      grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
      gap: 20px;
    }

    .image-wrapper {
      height: 260px;
    }

    .lightbox-close {
      top: 15px;
      right: 15px;
      font-size: 2.2rem;
      width: 50px;
      height: 50px;
    }

    .lightbox-nav {
      width: 50px;
      height: 50px;
      font-size: 1.5rem;
    }

    .lightbox-prev {
      left: 15px;
    }

    .lightbox-next {
      right: 15px;
    }

    .lightbox-caption {
      font-size: 1.05rem;
      padding: 12px 28px;
      bottom: 25px;
    }
  }

  @media (max-width: 480px) {
    .page-header h1 {
      font-size: 2rem;
    }

    .page-header p {
      font-size: 0.95rem;
    }

    .filter-btn {
      padding: 10px 20px;
      font-size: 0.85rem;
    }

    .stats-grid {
      grid-template-columns: 1fr;
    }

    .gallery-grid {
      grid-template-columns: 1fr;
    }

    .image-wrapper {
      height: 240px;
    }
  }
</style>

<!-- === HEADER HALAMAN === -->
<section class="page-header">
  <div class="page-header-content">
    <h1>📸 Galeri Lembah Hijau</h1>
    <p>Nikmati keindahan alam dan keseruan aktivitas wisata kami melalui foto-foto dokumentasi pengunjung dan momen tak
      terlupakan di Lembah Hijau.</p>
  </div>
</section>

<!-- === FILTER CATEGORIES === -->
<section class="filter-section">
  <div class="filter-container">
    <div class="filter-buttons">
      <button class="filter-btn active" data-filter="all">🌟 Semua</button>
      <button class="filter-btn" data-filter="waterboom">🌊 Waterboom</button>
      <button class="filter-btn" data-filter="satwa">🦁 Taman Satwa</button>
      <button class="filter-btn" data-filter="outbound">🧗 Outbound</button>
      <button class="filter-btn" data-filter="alam">🌿 Alam</button>
      <button class="filter-btn" data-filter="edukasi">🎓 Edukasi</button>
    </div>
  </div>
</section>

<!-- === GALERI === -->
<section class="gallery-section">
  <div class="gallery-header">
    <div class="gallery-count">
      <span id="photo-count">6</span> Foto Ditampilkan
    </div>
  </div>

  <div class="gallery-grid">
    <div class="gallery-item" data-category="waterboom" data-index="0">
      <div class="image-wrapper">
        <img src="assets/images/waterboom.jpg" alt="Waterboom Lembah Hijau" loading="lazy">
        <div class="gallery-overlay">
          <div class="gallery-overlay-content">
            <div class="overlay-icon">🔍</div>
            <div class="overlay-title">Waterboom Seru</div>
            <div class="overlay-category">Waterboom</div>
          </div>
        </div>
      </div>
      <div class="gallery-info">
        <h3>Waterboom Lembah Hijau</h3>
        <p>Wahana air yang menyegarkan untuk keluarga</p>
      </div>
    </div>

    <div class="gallery-item" data-category="outbound" data-index="1">
      <div class="image-wrapper">
        <img src="assets/images/outbound.jpeg" alt="Outbound Seru" loading="lazy">
        <div class="gallery-overlay">
          <div class="gallery-overlay-content">
            <div class="overlay-icon">🔍</div>
            <div class="overlay-title">Petualangan Outbound</div>
            <div class="overlay-category">Outbound</div>
          </div>
        </div>
      </div>
      <div class="gallery-info">
        <h3>Outbound Adventure</h3>
        <p>Tantangan seru untuk team building</p>
      </div>
    </div>

    <div class="gallery-item" data-category="satwa" data-index="2">
      <div class="image-wrapper">
        <img src="assets/images/satwa.jpeg" alt="Taman Satwa" loading="lazy">
        <div class="gallery-overlay">
          <div class="gallery-overlay-content">
            <div class="overlay-icon">🔍</div>
            <div class="overlay-title">Taman Satwa</div>
            <div class="overlay-category">Taman Satwa</div>
          </div>
        </div>
      </div>
      <div class="gallery-info">
        <h3>Taman Satwa Eksotis</h3>
        <p>Koleksi 465+ satwa dari 65 jenis berbeda</p>
      </div>
    </div>

    <div class="gallery-item" data-category="alam" data-index="3">
      <div class="image-wrapper">
        <img src="assets/images/tamanbunga.jpg" alt="Taman Bunga" loading="lazy">
        <div class="gallery-overlay">
          <div class="gallery-overlay-content">
            <div class="overlay-icon">🔍</div>
            <div class="overlay-title">Taman Bunga Indah</div>
            <div class="overlay-category">Alam</div>
          </div>
        </div>
      </div>
      <div class="gallery-info">
        <h3>Taman Bunga</h3>
        <p>Keindahan flora tropis yang menawan</p>
      </div>
    </div>

    <div class="gallery-item" data-category="edukasi" data-index="4">
      <div class="image-wrapper">
        <img src="assets/images/edukasi.jpg" alt="Edukasi Anak Sekolah" loading="lazy">
        <div class="gallery-overlay">
          <div class="gallery-overlay-content">
            <div class="overlay-icon">🔍</div>
            <div class="overlay-title">Wisata Edukasi</div>
            <div class="overlay-category">Edukasi</div>
          </div>
        </div>
      </div>
      <div class="gallery-info">
        <h3>Program Edukasi Sekolah</h3>
        <p>Pembelajaran interaktif tentang alam</p>
      </div>
    </div>

    <div class="gallery-item" data-category="alam" data-index="5">
      <div class="image-wrapper">
        <img src="assets/images/pemandangan.jpg" alt="Pemandangan Alam" loading="lazy">
        <div class="gallery-overlay">
          <div class="gallery-overlay-content">
            <div class="overlay-icon">🔍</div>
            <div class="overlay-title">Pemandangan Asri</div>
            <div class="overlay-category">Alam</div>
          </div>
        </div>
      </div>
      <div class="gallery-info">
        <h3>Pemandangan Alam</h3>
        <p>Suasana pegunungan yang sejuk dan asri</p>
      </div>
    </div>
  </div>
</section>

<!-- === LIGHTBOX === -->
<div id="lightbox" class="lightbox">
  <span class="lightbox-close" onclick="closeLightbox()" aria-label="Tutup">&times;</span>
  <span class="lightbox-nav lightbox-prev" onclick="changeImage(-1)" aria-label="Foto Sebelumnya">‹</span>
  <span class="lightbox-nav lightbox-next" onclick="changeImage(1)" aria-label="Foto Berikutnya">›</span>
  <div class="lightbox-content">
    <img id="lightbox-img" src="" alt="">
    <div id="lightbox-caption" class="lightbox-caption"></div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
  // Filter functionality with smooth transitions
  const filterBtns = document.querySelectorAll('.filter-btn');
  const galleryItems = document.querySelectorAll('.gallery-item');
  const photoCount = document.getElementById('photo-count');

  function updatePhotoCount() {
    const visibleItems = document.querySelectorAll('.gallery-item:not(.hidden)').length;
    photoCount.textContent = visibleItems;
  }

  filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      // Remove active class from all buttons
      filterBtns.forEach(b => b.classList.remove('active'));
      // Add active class to clicked button
      btn.classList.add('active');

      const filter = btn.getAttribute('data-filter');

      galleryItems.forEach((item, index) => {
        if (filter === 'all' || item.getAttribute('data-category') === filter) {
          item.classList.remove('hidden');
          item.style.animation = 'none';
          setTimeout(() => {
            item.style.animation = `fadeInUp 0.7s ease forwards ${index * 0.05}s`;
          }, 10);
        } else {
          item.classList.add('hidden');
        }
      });

      updatePhotoCount();
    });
  });

  // Lightbox functionality
  let currentIndex = 0;
  const images = [];
  const captions = [];

  // Collect all visible images and captions
  function collectImages() {
    images.length = 0;
    captions.length = 0;

    document.querySelectorAll('.gallery-item:not(.hidden)').forEach((item) => {
      const img = item.querySelector('img');
      const caption = item.querySelector('.gallery-info h3');
      images.push(img.src);
      captions.push(caption.textContent);
    });
  }

  // Add click event to gallery items
  galleryItems.forEach((item, index) => {
    item.addEventListener('click', () => {
      collectImages();
      currentIndex = Array.from(document.querySelectorAll('.gallery-item:not(.hidden)')).indexOf(item);
      openLightbox();
    });
  });

  function openLightbox() {
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxCaption = document.getElementById('lightbox-caption');

    lightbox.classList.add('active');
    lightboxImg.src = images[currentIndex];
    lightboxCaption.textContent = captions[currentIndex];
    document.body.style.overflow = 'hidden';
  }

  function closeLightbox() {
    const lightbox = document.getElementById('lightbox');
    lightbox.classList.remove('active');
    document.body.style.overflow = 'auto';
  }

  function changeImage(direction) {
    currentIndex += direction;
    if (currentIndex < 0) currentIndex = images.length - 1;
    if (currentIndex >= images.length) currentIndex = 0;

    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxCaption = document.getElementById('lightbox-caption');

    lightboxImg.style.animation = 'none';
    setTimeout(() => {
      lightboxImg.src = images[currentIndex];
      lightboxCaption.textContent = captions[currentIndex];
      lightboxImg.style.animation = 'zoomIn 0.5s cubic-bezier(0.4, 0, 0.2, 1)';
    }, 50);
  }

  // Keyboard navigation
  document.addEventListener('keydown', (e) => {
    const lightbox = document.getElementById('lightbox');
    if (lightbox.classList.contains('active')) {
      if (e.key === 'Escape') closeLightbox();
      if (e.key === 'ArrowLeft') changeImage(-1);
      if (e.key === 'ArrowRight') changeImage(1);
    }
  });

  // Close lightbox when clicking outside image
  document.getElementById('lightbox').addEventListener('click', (e) => {
    if (e.target.id === 'lightbox') {
      closeLightbox();
    }
  });

  // Touch swipe support for mobile
  let touchStartX = 0;
  let touchEndX = 0;

  document.getElementById('lightbox').addEventListener('touchstart', (e) => {
    touchStartX = e.changedTouches[0].screenX;
  }, false);

  document.getElementById('lightbox').addEventListener('touchend', (e) => {
    touchEndX = e.changedTouches[0].screenX;
    handleSwipe();
  }, false);

  function handleSwipe() {
    if (touchEndX < touchStartX - 50) {
      changeImage(1); // Swipe left
    }
    if (touchEndX > touchStartX + 50) {
      changeImage(-1); // Swipe right
    }
  }

  // Lazy loading images with Intersection Observer
  if ('IntersectionObserver' in window) {
    const imageObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const img = entry.target;
          img.src = img.getAttribute('src');
          img.classList.add('loaded');
          observer.unobserve(img);
        }
      });
    });

    document.querySelectorAll('.gallery-item img').forEach(img => {
      imageObserver.observe(img);
    });
  }

  // Smooth scroll to gallery when page loads
  window.addEventListener('load', () => {
    updatePhotoCount();
  });
</script>