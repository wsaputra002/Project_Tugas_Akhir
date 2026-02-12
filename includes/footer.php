<style>
  /* ============================================
     🌿 FOOTER MODERN & PROFESSIONAL
  ============================================ */
  .footer {
    background: linear-gradient(135deg, #0a2f23 0%, #1a5c45 50%, #0f3d2e 100%);
    color: #ffffff;
    padding: 70px 0 0;
    position: relative;
    overflow: hidden;
    font-family: 'Poppins', sans-serif;
  }

  .footer::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(52, 211, 153, 0.5), transparent);
  }

  .footer-container {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 32px;
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1.3fr;
    gap: 60px;
    margin-bottom: 50px;
  }

  /* Footer Brand Column */
  .footer-brand {
    padding-right: 20px;
  }

  .footer-logo {
    width: 200px;
    margin-bottom: 20px;
    filter: brightness(1.1);
  }

  .footer-tagline {
    font-size: 0.95rem;
    color: #a7f3d0;
    line-height: 1.7;
    margin-bottom: 25px;
  }

  .footer-certifications {
    display: flex;
    gap: 12px;
    margin-top: 20px;
  }

  .cert-badge {
    background: rgba(255, 255, 255, 0.1);
    padding: 6px 14px;
    border-radius: 6px;
    font-size: 0.75rem;
    color: #34d399;
    font-weight: 500;
    border: 1px solid rgba(52, 211, 153, 0.3);
  }

  /* Footer Columns */
  .footer-column h4 {
    color: #ffffff;
    margin-bottom: 24px;
    font-size: 1.1rem;
    font-weight: 600;
    position: relative;
    padding-bottom: 12px;
  }

  .footer-column h4::after {
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 35px;
    height: 3px;
    background: linear-gradient(90deg, #34d399, transparent);
    border-radius: 2px;
  }

  /* Links Styling */
  .footer-column ul {
    list-style: none;
    padding: 0;
    margin: 0;
  }

  .footer-column ul li {
    margin-bottom: 14px;
  }

  .footer-column a {
    color: #d1fae5;
    text-decoration: none;
    font-size: 0.93rem;
    display: inline-flex;
    align-items: center;
    transition: all 0.3s ease;
    position: relative;
    padding-left: 0;
  }

  .footer-column a::before {
    content: '→';
    position: absolute;
    left: -20px;
    opacity: 0;
    transition: all 0.3s ease;
    color: #34d399;
  }

  .footer-column a:hover {
    color: #34d399;
    padding-left: 20px;
  }

  .footer-column a:hover::before {
    opacity: 1;
    left: 0;
  }

  /* Contact Info */
  .contact-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 16px;
    font-size: 0.9rem;
    line-height: 1.6;
    color: #d1fae5;
  }

  .contact-item i {
    color: #34d399;
    font-size: 1.1rem;
    margin-top: 3px;
    min-width: 20px;
  }

  /* Operating Hours */
  .hours-info {
    background: rgba(52, 211, 153, 0.1);
    padding: 16px;
    border-radius: 10px;
    margin-top: 20px;
    border-left: 3px solid #34d399;
  }

  .hours-info p {
    font-size: 0.85rem;
    color: #d1fae5;
    margin-bottom: 8px;
  }

  .hours-info p:last-child {
    margin-bottom: 0;
  }

  .hours-info strong {
    color: #34d399;
  }

  /* Social Media */
  .footer-social {
    display: flex;
    gap: 12px;
    margin-top: 24px;
  }

  .footer-social a {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 10px;
    color: #ffffff;
    font-size: 1.1rem;
    transition: all 0.3s ease;
    border: 1px solid rgba(255, 255, 255, 0.1);
    text-decoration: none;
  }

  .footer-social a:hover {
    background: #34d399;
    transform: translateY(-4px) scale(1.05);
    box-shadow: 0 8px 20px rgba(52, 211, 153, 0.3);
    border-color: #34d399;
  }

  /* Footer Bottom */
  .footer-bottom {
    background: rgba(0, 0, 0, 0.2);
    padding: 28px 32px;
    display: flex;
    justify-content: center;   /* 🔹 agar teks di tengah secara horizontal */
    align-items: center;       /* 🔹 agar vertikalnya juga rapi */
    text-align: center;        /* 🔹 memastikan teks paragraf ikut rata tengah */
    border-top: 1px solid rgba(255, 255, 255, 0.08);
}


  .footer-bottom p {
    font-size: 0.87rem;
    color: #a7f3d0;
    margin: 0;
  }

  .footer-links-bottom {
    display: flex;
    gap: 24px;
  }

  .footer-links-bottom a {
    color: #d1fae5;
    text-decoration: none;
    font-size: 0.87rem;
    transition: color 0.3s ease;
  }

  .footer-links-bottom a:hover {
    color: #34d399;
  }

  /* ============================================
     📱 RESPONSIVE DESIGN
  ============================================ */
  @media (max-width: 1024px) {
    .footer-container {
      grid-template-columns: 1fr 1fr;
      gap: 40px;
    }
  }

  @media (max-width: 768px) {
    .footer-container {
      grid-template-columns: 1fr;
      gap: 40px;
      padding: 0 20px;
      text-align: left;
    }

    .footer-brand {
      padding-right: 0;
    }

    .footer-logo {
      width: 180px;
    }

    .footer-certifications {
      justify-content: flex-start;
    }

    .footer-column h4::after {
      left: 0;
    }

    .footer-social {
      justify-content: flex-start;
    }

    .footer-bottom {
      text-align: right;
      padding: 24px 20px;
    }

    .footer-links-bottom {
      flex-wrap: wrap;
      justify-content: center;
    }
  }

  @media (max-width: 480px) {
    .footer-certifications {
      flex-direction: column;
      gap: 8px;
    }

    .cert-badge {
      text-align: center;
    }
  }
</style>

<!-- ============================================
     FOOTER SECTION
============================================ -->
<footer class="footer">
  <div class="footer-container">

    <!-- Brand Column -->
    <div class="footer-column footer-brand">
      <img src="assets/images/LEMBAH HIJAU.png" alt="Logo Lembah Hijau Lampung" class="footer-logo">
      <p class="footer-tagline">Destinasi wisata alam terbaik di Lampung dengan pemandangan hijau yang memukau dan
        pengalaman tak terlupakan untuk seluruh keluarga.</p>

      <div class="footer-certifications">
        <span class="cert-badge">✓ Bersertifikat</span>
        <span class="cert-badge">★ Terpercaya</span>
      </div>

      <div class="footer-social">
        <a href="#" aria-label="Facebook" title="Facebook"><i class="fab fa-facebook-f"></i></a>
        <a href="#" aria-label="Instagram" title="Instagram"><i class="fab fa-instagram"></i></a>
        <a href="#" aria-label="YouTube" title="YouTube"><i class="fab fa-youtube"></i></a>
        <a href="#" aria-label="TikTok" title="TikTok"><i class="fab fa-tiktok"></i></a>
      </div>
    </div>

    <!-- Quick Links -->
    <div class="footer-column">
      <h4>Menu Cepat</h4>
      <ul>
        <li><a href="index.php">Beranda</a></li>
        <li><a href="destinasi.php">Destinasi Wisata</a></li>
        <li><a href="fasilitas.php">Fasilitas</a></li>
        <li><a href="paket.php">Paket & Tiket</a></li>
        <li><a href="galeri.php">Galeri Foto</a></li>
        <li><a href="news.php">Berita & Promo</a></li>
      </ul>
    </div>

    <!-- Informasi -->
    <div class="footer-column">
      <h4>Informasi</h4>
      <ul>
        <li><a href="tentang.php">Tentang Kami</a></li>
        <li><a href="hubungi.php">Hubungi Kami</a></li>
        <li><a href="#">Syarat & Ketentuan</a></li>
        <li><a href="#">Kebijakan Privasi</a></li>
        <li><a href="#">FAQ</a></li>
        <li><a href="#">Karir</a></li>
      </ul>
    </div>

    <!-- Contact & Hours -->
    <div class="footer-column">
      <h4>Kontak Kami</h4>

      <div class="contact-item">
        <i class="fas fa-map-marker-alt"></i>
        <span>Jl. Raden Imba Kusuma Ratu<br>Bandar Lampung, Lampung 35141</span>
      </div>

      <div class="contact-item">
        <i class="fas fa-phone"></i>
        <span>(0721) 123-456</span>
      </div>

      <div class="contact-item">
        <i class="fas fa-envelope"></i>
        <span>info@lembahhijau.id</span>
      </div>

      <div class="hours-info">
        <p><strong>Jam Operasional:</strong></p>
        <p>Senin - Jumat: 08.00 - 17.00 WIB</p>
        <p>Sabtu - Minggu: 07.00 - 18.00 WIB</p>
      </div>
    </div>
  </div>

  <div class="footer-bottom">
    <p>&copy; <?php echo date("Y"); ?> Lembah Hijau Lampung. Semua Hak Dilindungi.</p>
  </div>
</footer>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<script src="assets/script.js"></script>
</body>

</html>