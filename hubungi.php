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

/* === HERO HEADER === */
.contact-hero {
  position: relative;
  text-align: center;
  padding: 140px 20px 100px;
  background: linear-gradient(135deg, #1f5d32, #267f42, #2d8659);
  color: white;
  overflow: hidden;
}

.contact-hero::before {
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

.contact-hero-content {
  position: relative;
  z-index: 2;
  animation: fadeInDown 1s ease;
}

.contact-hero h1 {
  font-size: 3.5rem;
  margin-bottom: 20px;
  font-weight: 800;
  text-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
  letter-spacing: -1px;
}

.contact-hero p {
  font-size: 1.25rem;
  opacity: 0.95;
  max-width: 750px;
  margin: 0 auto;
  line-height: 1.7;
  font-weight: 300;
}

/* === QUICK CONTACT BAR === */
.quick-contact-bar {
  max-width: 1200px;
  margin: -50px auto 60px;
  padding: 0 20px;
  position: relative;
  z-index: 10;
}

.quick-contact-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 20px;
  background: white;
  padding: 30px;
  border-radius: 24px;
  box-shadow: 0 10px 40px rgba(0, 0, 0, 0.12);
}

.quick-contact-item {
  display: flex;
  align-items: center;
  gap: 15px;
  padding: 15px;
  border-radius: 16px;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  cursor: pointer;
}

.quick-contact-item:hover {
  background: linear-gradient(135deg, #f0fdf4, #dcfce7);
  transform: translateY(-3px);
}

.quick-contact-icon {
  width: 60px;
  height: 60px;
  background: linear-gradient(135deg, #1f5d32, #267f42);
  border-radius: 16px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.8rem;
  color: white;
  flex-shrink: 0;
  box-shadow: 0 4px 12px rgba(31, 93, 50, 0.3);
}

.quick-contact-info h4 {
  font-size: 0.9rem;
  color: #666;
  margin-bottom: 5px;
  font-weight: 500;
}

.quick-contact-info p {
  font-size: 1rem;
  color: #1f5d32;
  font-weight: 700;
  margin: 0;
}

/* === MAIN CONTENT === */
.contact-section {
  padding: 60px 20px 80px;
  max-width: 1200px;
  margin: auto;
}

.contact-content {
  display: grid;
  grid-template-columns: 1fr 1.2fr;
  gap: 40px;
  margin-bottom: 70px;
}

/* === INFO CARDS === */
.contact-info-wrapper {
  display: flex;
  flex-direction: column;
  gap: 25px;
}

.contact-info-card {
  background: white;
  border-radius: 24px;
  padding: 35px;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  border: 2px solid transparent;
}

.contact-info-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
  border-color: #1f5d32;
}

.contact-info-card h3 {
  color: #1f5d32;
  font-size: 1.5rem;
  margin-bottom: 25px;
  font-weight: 700;
  display: flex;
  align-items: center;
  gap: 12px;
}

.contact-info-card h3 i {
  font-size: 1.8rem;
}

.info-item {
  display: flex;
  align-items: flex-start;
  gap: 15px;
  padding: 15px;
  margin-bottom: 12px;
  border-radius: 12px;
  transition: all 0.3s ease;
}

.info-item:hover {
  background: #f0fdf4;
}

.info-item-icon {
  width: 45px;
  height: 45px;
  background: linear-gradient(135deg, #dcfce7, #bbf7d0);
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.info-item-icon i {
  font-size: 1.3rem;
  color: #1f5d32;
}

.info-item-content {
  flex: 1;
}

.info-item-content h4 {
  font-size: 0.85rem;
  color: #666;
  margin-bottom: 5px;
  font-weight: 500;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.info-item-content p {
  margin: 0;
  color: #333;
  font-size: 1.05rem;
  font-weight: 600;
  line-height: 1.5;
}

.info-item-content a {
  color: #1f5d32;
  text-decoration: none;
  transition: all 0.3s ease;
}

.info-item-content a:hover {
  color: #267f42;
  text-decoration: underline;
}

/* === SOCIAL MEDIA === */
.social-links {
  display: flex;
  gap: 12px;
  margin-top: 20px;
}

.social-link {
  width: 50px;
  height: 50px;
  background: linear-gradient(135deg, #1f5d32, #267f42);
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-size: 1.4rem;
  text-decoration: none;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  box-shadow: 0 4px 12px rgba(31, 93, 50, 0.3);
}

.social-link:hover {
  transform: translateY(-5px) scale(1.05);
  box-shadow: 0 8px 20px rgba(31, 93, 50, 0.4);
}

/* === CONTACT FORM === */
.contact-form-wrapper {
  background: white;
  border-radius: 24px;
  padding: 40px;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
}

.contact-form-wrapper h3 {
  color: #1f5d32;
  font-size: 1.8rem;
  margin-bottom: 15px;
  font-weight: 700;
}

.contact-form-wrapper .subtitle {
  color: #666;
  margin-bottom: 30px;
  font-size: 1rem;
  line-height: 1.6;
}

.form-group {
  margin-bottom: 25px;
}

.form-group label {
  display: block;
  margin-bottom: 10px;
  color: #333;
  font-weight: 600;
  font-size: 0.95rem;
}

.form-group label span {
  color: #ef4444;
}

.form-control {
  width: 100%;
  padding: 15px 18px;
  border: 2px solid #e5e7eb;
  border-radius: 12px;
  font-size: 1rem;
  font-family: 'Poppins', sans-serif;
  transition: all 0.3s ease;
  background: #fafafa;
}

.form-control:focus {
  outline: none;
  border-color: #1f5d32;
  background: white;
  box-shadow: 0 0 0 4px rgba(31, 93, 50, 0.1);
}

.form-control::placeholder {
  color: #9ca3af;
}

textarea.form-control {
  resize: vertical;
  min-height: 140px;
}

.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
}

.btn-submit {
  width: 100%;
  padding: 16px 32px;
  background: linear-gradient(135deg, #1f5d32, #267f42);
  color: white;
  border: none;
  border-radius: 12px;
  font-size: 1.1rem;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  box-shadow: 0 6px 20px rgba(31, 93, 50, 0.3);
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
}

.btn-submit:hover {
  transform: translateY(-3px);
  box-shadow: 0 10px 30px rgba(31, 93, 50, 0.4);
}

.btn-submit:active {
  transform: translateY(-1px);
}

.btn-submit i {
  font-size: 1.2rem;
}

/* === SUCCESS MESSAGE === */
.success-message {
  display: none;
  background: linear-gradient(135deg, #10b981, #059669);
  color: white;
  padding: 20px;
  border-radius: 12px;
  margin-bottom: 25px;
  animation: slideDown 0.5s ease;
  box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
}

.success-message.show {
  display: flex;
  align-items: center;
  gap: 15px;
}

.success-message i {
  font-size: 1.8rem;
}

/* === MAP SECTION === */
.map-section {
  margin-top: 70px;
}

.map-header {
  text-align: center;
  margin-bottom: 40px;
}

.map-header h3 {
  font-size: 2.2rem;
  color: #1f5d32;
  font-weight: 800;
  margin-bottom: 15px;
}

.map-header p {
  color: #666;
  font-size: 1.1rem;
  max-width: 600px;
  margin: 0 auto;
}

.map-container {
  border-radius: 24px;
  overflow: hidden;
  box-shadow: 0 10px 40px rgba(0, 0, 0, 0.12);
  position: relative;
}

.map-container::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  border: 3px solid #1f5d32;
  border-radius: 24px;
  pointer-events: none;
  z-index: 1;
}

.map-container iframe {
  width: 100%;
  height: 500px;
  border: 0;
  display: block;
}

/* === FAQ SECTION === */
.faq-section {
  margin-top: 70px;
  background: white;
  border-radius: 24px;
  padding: 50px 40px;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
}

.faq-header {
  text-align: center;
  margin-bottom: 40px;
}

.faq-header h3 {
  font-size: 2rem;
  color: #1f5d32;
  font-weight: 800;
  margin-bottom: 10px;
}

.faq-item {
  border-bottom: 2px solid #f0f0f0;
  padding: 20px 0;
  cursor: pointer;
  transition: all 0.3s ease;
}

.faq-item:last-child {
  border-bottom: none;
}

.faq-question {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 20px;
}

.faq-question h4 {
  font-size: 1.1rem;
  color: #333;
  font-weight: 600;
  margin: 0;
}

.faq-icon {
  width: 35px;
  height: 35px;
  background: #f0fdf4;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #1f5d32;
  font-size: 1.3rem;
  transition: all 0.3s ease;
  flex-shrink: 0;
}

.faq-answer {
  max-height: 0;
  overflow: hidden;
  transition: max-height 0.3s ease;
}

.faq-answer p {
  padding-top: 15px;
  color: #666;
  line-height: 1.7;
  margin: 0;
}

.faq-item.active .faq-icon {
  background: linear-gradient(135deg, #1f5d32, #267f42);
  color: white;
  transform: rotate(45deg);
}

.faq-item.active .faq-answer {
  max-height: 500px;
}

/* === ANIMATIONS === */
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

@keyframes slideDown {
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
@media (max-width: 1024px) {
  .contact-content {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 768px) {
  .contact-hero {
    padding: 120px 20px 80px;
  }

  .contact-hero h1 {
    font-size: 2.5rem;
  }

  .contact-hero p {
    font-size: 1.05rem;
  }

  .quick-contact-bar {
    margin: -35px auto 40px;
  }

  .quick-contact-grid {
    grid-template-columns: 1fr;
    padding: 25px;
    gap: 15px;
  }

  .quick-contact-item {
    padding: 12px;
  }

  .quick-contact-icon {
    width: 50px;
    height: 50px;
    font-size: 1.5rem;
  }

  .contact-section {
    padding: 40px 15px 60px;
  }

  .contact-info-card {
    padding: 25px;
  }

  .contact-form-wrapper {
    padding: 30px 25px;
  }

  .form-row {
    grid-template-columns: 1fr;
    gap: 0;
  }

  .map-container iframe {
    height: 350px;
  }

  .faq-section {
    padding: 35px 25px;
  }

  .map-header h3,
  .faq-header h3 {
    font-size: 1.8rem;
  }
}

@media (max-width: 480px) {
  .contact-hero h1 {
    font-size: 2rem;
  }

  .contact-hero p {
    font-size: 0.95rem;
  }

  .quick-contact-grid {
    padding: 20px;
  }

  .social-links {
    justify-content: center;
  }
}
</style>

<!-- === HERO HEADER === -->
<section class="contact-hero">
  <div class="contact-hero-content">
    <h1>📞 Hubungi Kami</h1>
    <p>Kami siap membantu Anda dengan pertanyaan, reservasi, atau kerja sama. Hubungi kami melalui berbagai channel yang tersedia.</p>
  </div>
</section>

<!-- === QUICK CONTACT BAR === -->
<section class="quick-contact-bar">
  <div class="quick-contact-grid">
    <a href="tel:08123456789" class="quick-contact-item" style="text-decoration: none;">
      <div class="quick-contact-icon">
        <i class="bi bi-telephone-fill"></i>
      </div>
      <div class="quick-contact-info">
        <h4>Telepon</h4>
        <p>0812-3456-7890</p>
      </div>
    </a>

    <a href="mailto:info@lembahhijau.com" class="quick-contact-item" style="text-decoration: none;">
      <div class="quick-contact-icon">
        <i class="bi bi-envelope-fill"></i>
      </div>
      <div class="quick-contact-info">
        <h4>Email</h4>
        <p>info@lembahhijau.com</p>
      </div>
    </a>

    <div class="quick-contact-item">
      <div class="quick-contact-icon">
        <i class="bi bi-clock-fill"></i>
      </div>
      <div class="quick-contact-info">
        <h4>Jam Operasional</h4>
        <p>08.00 - 17.00 WIB</p>
      </div>
    </div>
  </div>
</section>

<!-- === MAIN CONTENT === -->
<section class="contact-section">
  <div class="contact-content">
    <!-- === CONTACT INFO === -->
    <div class="contact-info-wrapper">
      <!-- Info Card -->
      <div class="contact-info-card">
        <h3><i class="bi bi-info-circle-fill"></i> Informasi Kontak</h3>
        
        <div class="info-item">
          <div class="info-item-icon">
            <i class="bi bi-geo-alt-fill"></i>
          </div>
          <div class="info-item-content">
            <h4>Alamat</h4>
            <p>Jl. Lembah Hijau No. 99<br>Bandar Lampung, Lampung</p>
          </div>
        </div>

        <div class="info-item">
          <div class="info-item-icon">
            <i class="bi bi-telephone-fill"></i>
          </div>
          <div class="info-item-content">
            <h4>Telepon</h4>
            <p><a href="tel:08123456789">0812-3456-7890</a><br>
            <a href="tel:0721567890">(0721) 567-890</a></p>
          </div>
        </div>

        <div class="info-item">
          <div class="info-item-icon">
            <i class="bi bi-envelope-fill"></i>
          </div>
          <div class="info-item-content">
            <h4>Email</h4>
            <p><a href="mailto:info@lembahhijau.com">info@lembahhijau.com</a></p>
          </div>
        </div>

        <div class="info-item">
          <div class="info-item-icon">
            <i class="bi bi-clock-fill"></i>
          </div>
          <div class="info-item-content">
            <h4>Jam Buka</h4>
            <p>Setiap Hari<br>08.00 - 17.00 WIB</p>
          </div>
        </div>
      </div>

      <!-- Social Media Card -->
      <div class="contact-info-card">
        <h3><i class="bi bi-share-fill"></i> Media Sosial</h3>
        <p style="color: #666; margin-bottom: 20px;">Ikuti kami untuk update terbaru dan penawaran menarik!</p>
        
        <div class="social-links">
          <a href="#" class="social-link" title="Facebook">
            <i class="bi bi-facebook"></i>
          </a>
          <a href="#" class="social-link" title="Instagram">
            <i class="bi bi-instagram"></i>
          </a>
          <a href="#" class="social-link" title="Twitter">
            <i class="bi bi-twitter"></i>
          </a>
          <a href="#" class="social-link" title="WhatsApp">
            <i class="bi bi-whatsapp"></i>
          </a>
          <a href="#" class="social-link" title="YouTube">
            <i class="bi bi-youtube"></i>
          </a>
        </div>
      </div>
    </div>

    <!-- === CONTACT FORM === -->
    <div class="contact-form-wrapper">
      <h3>✉️ Kirim Pesan</h3>
      <p class="subtitle">Isi formulir di bawah ini dan kami akan merespons secepat mungkin. Semua informasi akan dijaga kerahasiaannya.</p>

      <div id="successMessage" class="success-message">
        <i class="bi bi-check-circle-fill"></i>
        <div>
          <strong>Pesan Berhasil Dikirim!</strong>
          <p style="margin: 5px 0 0 0;">Terima kasih telah menghubungi kami. Tim kami akan segera merespons pesan Anda.</p>
        </div>
      </div>

      <form id="contactForm" action="#" method="POST">
        <div class="form-row">
          <div class="form-group">
            <label>Nama Lengkap <span>*</span></label>
            <input type="text" class="form-control" name="nama" placeholder="Masukkan nama lengkap" required>
          </div>

          <div class="form-group">
            <label>Email <span>*</span></label>
            <input type="email" class="form-control" name="email" placeholder="contoh@email.com" required>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Nomor Telepon <span>*</span></label>
            <input type="tel" class="form-control" name="telepon" placeholder="0812-xxxx-xxxx" required>
          </div>

          <div class="form-group">
            <label>Subjek <span>*</span></label>
            <input type="text" class="form-control" name="subjek" placeholder="Topik pesan Anda" required>
          </div>
        </div>

        <div class="form-group">
          <label>Pesan <span>*</span></label>
          <textarea class="form-control" name="pesan" placeholder="Tulis pesan Anda di sini..." required></textarea>
        </div>

        <button type="submit" class="btn-submit">
          <i class="bi bi-send-fill"></i>
          Kirim Pesan
        </button>
      </form>
    </div>
  </div>

  <!-- === MAP SECTION === -->
  <div class="map-section">
    <div class="map-header">
      <h3>📍 Lokasi Kami</h3>
      <p>Temukan kami di lokasi yang mudah dijangkau dengan pemandangan alam yang indah</p>
    </div>
    <div class="map-container">
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3972.217401234567!2d105.228152!3d-5.4157651!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e40db6d4df733a9%3A0xeaef0ced763a7763!2sLembah%20Hijau!5e0!3m2!1sid!2sid!4v1234567890123!5m2!1sid!2sid" allowfullscreen="" loading="lazy"></iframe>
    </div>
  </div>

  <!-- === FAQ SECTION === -->
  <div class="faq-section">
    <div class="faq-header">
      <h3>❓ Pertanyaan Umum</h3>
    </div>

    <div class="faq-item">
      <div class="faq-question">
        <h4>Apakah perlu reservasi untuk berkunjung?</h4>
        <div class="faq-icon"><i class="bi bi-plus"></i></div>
      </div>
      <div class="faq-answer">
        <p>Untuk kunjungan individu atau keluarga, tidak perlu reservasi. Namun, untuk rombongan lebih dari 20 orang atau program khusus, kami sarankan untuk melakukan reservasi terlebih dahulu.</p>
      </div>
    </div>

    <div class="faq-item">
      <div class="faq-question">
        <h4>Berapa lama waktu yang dibutuhkan untuk mengunjungi seluruh area?</h4>
        <div class="faq-icon"><i class="bi bi-plus"></i></div>
      </div>
      <div class="faq-answer">
        <p>Rata-rata pengunjung menghabiskan waktu 3-4 jam untuk menjelajahi seluruh area. Namun, Anda bebas mengatur waktu kunjungan sesuai keinginan.</p>
      </div>
    </div>

    <div class="faq-item">
      <div class="faq-question">
        <h4>Apakah tersedia fasilitas untuk anak-anak?</h4>
        <div class="faq-icon"><i class="bi bi-plus"></i></div>
      </div>
      <div class="faq-answer">
        <p>Ya, kami memiliki berbagai fasilitas ramah anak termasuk playground, kolam anak, dan area edukasi khusus. Semua area diawasi dan aman untuk anak-anak.</p>
      </div>
    </div>

    <div class="faq-item">
      <div class="faq-question">
        <h4>Apakah boleh membawa makanan dari luar?</h4>
        <div class="faq-icon"><i class="bi bi-plus"></i></div>
      </div>
      <div class="faq-answer">
        <p>Ya, pengunjung diperbolehkan membawa makanan dan minuman dari luar. Kami juga menyediakan area piknik yang nyaman. Namun, kami mohon untuk menjaga kebersihan area.</p>
      </div>
    </div>

    <div class="faq-item">
      <div class="faq-question">
        <h4>Bagaimana cara mendapatkan diskon grup atau paket wisata sekolah?</h4>
        <div class="faq-icon"><i class="bi bi-plus"></i></div>
      </div>
      <div class="faq-answer">
        <p>Untuk diskon grup (minimal 30 orang) atau paket wisata sekolah, silakan hubungi kami melalui telepon atau email. Tim kami akan memberikan penawaran terbaik sesuai kebutuhan Anda.</p>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<script>
  // === FORM SUBMISSION ===
  document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Get form data
    const formData = new FormData(this);
    
    // Simulate form submission (replace with actual AJAX call)
    const submitBtn = this.querySelector('.btn-submit');
    const originalText = submitBtn.innerHTML;
    
    // Show loading state
    submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Mengirim...';
    submitBtn.disabled = true;
    
    // Simulate API call
    setTimeout(() => {
      // Show success message
      const successMessage = document.getElementById('successMessage');
      successMessage.classList.add('show');
      
      // Reset form
      this.reset();
      
      // Reset button
      submitBtn.innerHTML = originalText;
      submitBtn.disabled = false;
      
      // Hide success message after 5 seconds
      setTimeout(() => {
        successMessage.classList.remove('show');
      }, 5000);
      
      // Scroll to success message
      successMessage.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }, 1500);
    
    /* 
    // Actual AJAX implementation example:
    fetch('process_contact.php', {
      method: 'POST',
      body: formData
    })
    .then(response => response.json())
    .then(data => {
      if(data.success) {
        document.getElementById('successMessage').classList.add('show');
        this.reset();
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('Terjadi kesalahan. Silakan coba lagi.');
    })
    .finally(() => {
      submitBtn.innerHTML = originalText;
      submitBtn.disabled = false;
    });
    */
  });

  // === FAQ ACCORDION ===
  document.querySelectorAll('.faq-item').forEach(item => {
    item.addEventListener('click', function() {
      // Close all other items
      document.querySelectorAll('.faq-item').forEach(otherItem => {
        if (otherItem !== this) {
          otherItem.classList.remove('active');
        }
      });
      
      // Toggle current item
      this.classList.toggle('active');
    });
  });

  // === SMOOTH SCROLL FOR QUICK CONTACT ===
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
      const href = this.getAttribute('href');
      if (href !== '#' && href.length > 1) {
        e.preventDefault();
        const target = document.querySelector(href);
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      }
    });
  });

  // === FORM VALIDATION ENHANCEMENT ===
  const formInputs = document.querySelectorAll('.form-control');
  
  formInputs.forEach(input => {
    // Add focus animation
    input.addEventListener('focus', function() {
      this.parentElement.style.transform = 'translateY(-2px)';
    });
    
    input.addEventListener('blur', function() {
      this.parentElement.style.transform = 'translateY(0)';
      
      // Simple validation
      if (this.required && !this.value.trim()) {
        this.style.borderColor = '#ef4444';
      } else {
        this.style.borderColor = '#1f5d32';
      }
    });
    
    // Reset border color on input
    input.addEventListener('input', function() {
      if (this.value.trim()) {
        this.style.borderColor = '#1f5d32';
      }
    });
  });

  // === PHONE NUMBER FORMATTING ===
  const phoneInput = document.querySelector('input[name="telepon"]');
  if (phoneInput) {
    phoneInput.addEventListener('input', function(e) {
      let value = e.target.value.replace(/\D/g, '');
      
      // Format: 0812-3456-7890
      if (value.length > 4 && value.length <= 8) {
        value = value.slice(0, 4) + '-' + value.slice(4);
      } else if (value.length > 8) {
        value = value.slice(0, 4) + '-' + value.slice(4, 8) + '-' + value.slice(8, 12);
      }
      
      e.target.value = value;
    });
  }

  // === ANIMATE ON SCROLL ===
  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
  };

  const observer = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.animation = 'fadeInUp 0.8s ease forwards';
        observer.unobserve(entry.target);
      }
    });
  }, observerOptions);

  // Observe elements
  document.querySelectorAll('.contact-info-card, .contact-form-wrapper, .faq-item').forEach(el => {
    el.style.opacity = '0';
    observer.observe(el);
  });

  // === REAL-TIME CHARACTER COUNT FOR TEXTAREA ===
  const textarea = document.querySelector('textarea[name="pesan"]');
  if (textarea) {
    const maxLength = 500;
    
    // Create counter element
    const counter = document.createElement('div');
    counter.style.cssText = 'text-align: right; font-size: 0.85rem; color: #666; margin-top: 5px;';
    counter.innerHTML = `<span id="charCount">0</span> / ${maxLength} karakter`;
    textarea.parentElement.appendChild(counter);
    
    // Set max length
    textarea.setAttribute('maxlength', maxLength);
    
    // Update counter
    textarea.addEventListener('input', function() {
      const count = this.value.length;
      const countSpan = document.getElementById('charCount');
      countSpan.textContent = count;
      
      // Change color when approaching limit
      if (count > maxLength * 0.9) {
        countSpan.style.color = '#ef4444';
      } else if (count > maxLength * 0.7) {
        countSpan.style.color = '#f59e0b';
      } else {
        countSpan.style.color = '#1f5d32';
      }
    });
  }

  // === EMAIL VALIDATION ===
  const emailInput = document.querySelector('input[name="email"]');
  if (emailInput) {
    emailInput.addEventListener('blur', function() {
      const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      
      if (this.value && !emailPattern.test(this.value)) {
        this.style.borderColor = '#ef4444';
        
        // Show error message if not exists
        if (!this.nextElementSibling || !this.nextElementSibling.classList.contains('error-message')) {
          const errorMsg = document.createElement('small');
          errorMsg.className = 'error-message';
          errorMsg.style.cssText = 'color: #ef4444; font-size: 0.85rem; display: block; margin-top: 5px;';
          errorMsg.textContent = 'Format email tidak valid';
          this.parentElement.appendChild(errorMsg);
        }
      } else {
        this.style.borderColor = '#1f5d32';
        
        // Remove error message if exists
        const errorMsg = this.parentElement.querySelector('.error-message');
        if (errorMsg) {
          errorMsg.remove();
        }
      }
    });
  }

  // === PREVENT DOUBLE SUBMISSION ===
  let isSubmitting = false;
  document.getElementById('contactForm').addEventListener('submit', function(e) {
    if (isSubmitting) {
      e.preventDefault();
      return false;
    }
    isSubmitting = true;
    
    setTimeout(() => {
      isSubmitting = false;
    }, 3000);
  });

  // === ADD LOADING ANIMATION TO MAP ===
  const mapIframe = document.querySelector('.map-container iframe');
  if (mapIframe) {
    const mapLoader = document.createElement('div');
    mapLoader.style.cssText = `
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      font-size: 2rem;
      color: #1f5d32;
      z-index: 10;
    `;
    mapLoader.innerHTML = '<i class="bi bi-hourglass-split"></i>';
    mapIframe.parentElement.style.position = 'relative';
    mapIframe.parentElement.appendChild(mapLoader);
    
    mapIframe.addEventListener('load', function() {
      mapLoader.style.display = 'none';
    });
  }

  // === SOCIAL MEDIA CLICK TRACKING (Optional) ===
  document.querySelectorAll('.social-link').forEach(link => {
    link.addEventListener('click', function(e) {
      const platform = this.getAttribute('title');
      console.log(`Social media clicked: ${platform}`);
      
      // Add analytics tracking here if needed
      // gtag('event', 'social_click', { platform: platform });
    });
  });

  // === ADD COPY TO CLIPBOARD FOR CONTACT INFO ===
  document.querySelectorAll('.info-item').forEach(item => {
    item.addEventListener('click', function() {
      const text = this.querySelector('p').textContent.trim();
      
      // Try to copy to clipboard
      if (navigator.clipboard) {
        navigator.clipboard.writeText(text).then(() => {
          // Show feedback
          const originalBg = this.style.background;
          this.style.background = 'linear-gradient(135deg, #dcfce7, #bbf7d0)';
          
          setTimeout(() => {
            this.style.background = originalBg;
          }, 500);
        });
      }
    });
  });

  // === ANIMATE STATS ON SCROLL (If you want to add stats) ===
  function animateValue(element, start, end, duration) {
    let startTimestamp = null;
    const step = (timestamp) => {
      if (!startTimestamp) startTimestamp = timestamp;
      const progress = Math.min((timestamp - startTimestamp) / duration, 1);
      element.textContent = Math.floor(progress * (end - start) + start);
      if (progress < 1) {
        window.requestAnimationFrame(step);
      }
    };
    window.requestAnimationFrame(step);
  }

  // === KEYBOARD NAVIGATION FOR FAQ ===
  document.addEventListener('keydown', function(e) {
    if (e.target.closest('.faq-item')) {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        e.target.closest('.faq-item').click();
      }
    }
  });

  // === ADD ENTRANCE ANIMATION ===
  window.addEventListener('load', function() {
    document.querySelector('.contact-hero-content').style.animation = 'fadeInDown 1s ease';
    document.querySelector('.quick-contact-grid').style.animation = 'fadeInUp 0.8s ease 0.2s both';
  });
</script>

<style>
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
</style>