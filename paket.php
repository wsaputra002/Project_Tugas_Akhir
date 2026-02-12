<?php include 'includes/header.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Paket Wisata Lembah Hijau</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: #333;
      line-height: 1.6;
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 100px 20px 60px;
    }

    /* HEADER SECTION */
    .page-header {
      text-align: center;
      margin-bottom: 50px;
    }

    .page-header h1 {
      font-size: 2.5rem;
      color: #2c5f2d;
      font-weight: 700;
      margin-bottom: 10px;
    }

    .page-header p {
      color: #666;
      font-size: 1.1rem;
      max-width: 700px;
      margin: 0 auto;
    }

    /* TAB NAVIGATION */
    .tab-navigation {
      display: flex;
      justify-content: center;
      gap: 20px;
      margin-bottom: 40px;
      border-bottom: 2px solid #e0e0e0;
      padding-bottom: 0;
    }

    .tab-btn {
      padding: 15px 40px;
      border: none;
      background: transparent;
      color: #666;
      font-weight: 600;
      font-size: 1rem;
      cursor: pointer;
      transition: all 0.3s ease;
      border-bottom: 3px solid transparent;
      position: relative;
      bottom: -2px;
    }

    .tab-btn:hover {
      color: #2c5f2d;
    }

    .tab-btn.active {
      color: #2c5f2d;
      border-bottom-color: #2c5f2d;
    }

    /* CONTENT SECTIONS */
    .tab-content {
      animation: fadeIn 0.4s ease;
    }

    .section-box {
      background: #fff;
      border-radius: 8px;
      padding: 30px;
      margin-bottom: 30px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }

    .section-title {
      font-size: 1.5rem;
      color: #2c5f2d;
      font-weight: 700;
      margin-bottom: 25px;
      padding-bottom: 15px;
      border-bottom: 3px solid #2c5f2d;
      display: inline-block;
    }

    /* PRICE GRID - FIXED */
    .price-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }

    .price-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 20px;
      background: #f8f9fa;
      border-radius: 6px;
      border-left: 4px solid #2c5f2d;
      min-height: 60px;
    }

    .price-item span:first-child {
      color: #333;
      font-weight: 500;
      flex: 1;
      padding-right: 15px;
      line-height: 1.4;
    }

    .price-item span:last-child {
      color: #2c5f2d;
      font-weight: 700;
      font-size: 1.1rem;
      white-space: nowrap;
      flex-shrink: 0;
    }

    /* TWO COLUMN LAYOUT */
    .two-column {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
    }

    /* LIST STYLES */
    .info-list {
      list-style: none;
    }

    .info-list li {
      padding: 12px 0;
      padding-left: 30px;
      position: relative;
      color: #555;
      border-bottom: 1px solid #f0f0f0;
    }

    .info-list li:last-child {
      border-bottom: none;
    }

    .info-list li::before {
      content: '•';
      position: absolute;
      left: 10px;
      color: #2c5f2d;
      font-size: 1.5rem;
      line-height: 1;
    }

    /* TABLE */
    .comparison-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    .comparison-table thead {
      background: #2c5f2d;
      color: #fff;
    }

    .comparison-table th {
      padding: 15px;
      text-align: left;
      font-weight: 600;
    }

    .comparison-table tbody tr {
      border-bottom: 1px solid #e0e0e0;
    }

    .comparison-table tbody tr:hover {
      background: #f8f9fa;
    }

    .comparison-table td {
      padding: 15px;
      color: #555;
    }

    .table-price {
      font-weight: 700;
      color: #2c5f2d;
    }

    .discount-badge {
      background: #ff6b6b;
      color: #fff;
      padding: 3px 10px;
      border-radius: 12px;
      font-size: 0.75rem;
      font-weight: 600;
      margin-left: 8px;
    }

    /* ALERT BOX */
    .alert-box {
      background: #e8f5e9;
      border-left: 4px solid #2c5f2d;
      padding: 20px;
      border-radius: 6px;
      margin-top: 30px;
    }

    .alert-box h5 {
      color: #2c5f2d;
      font-size: 1.2rem;
      margin-bottom: 15px;
      font-weight: 700;
    }

    /* CTA SECTION */
    .cta-section {
      text-align: center;
      margin-top: 50px;
      padding: 40px 30px;
      background: linear-gradient(135deg, #2c5f2d, #3d7c3f);
      border-radius: 8px;
      color: #fff;
    }

    .cta-section h3 {
      font-size: 1.8rem;
      margin-bottom: 10px;
      font-weight: 700;
    }

    .cta-section p {
      font-size: 1rem;
      margin-bottom: 25px;
      opacity: 0.95;
    }

    .btn-cta {
      display: inline-block;
      padding: 14px 35px;
      background: #fff;
      color: #2c5f2d;
      border-radius: 6px;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.3s ease;
      margin: 0 10px;
    }

    .btn-cta:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }

    .btn-cta-outline {
      background: transparent;
      color: #fff;
      border: 2px solid #fff;
    }

    .btn-cta-outline:hover {
      background: #fff;
      color: #2c5f2d;
    }

    /* ANIMATIONS */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
      .container {
        padding: 80px 15px 40px;
      }

      .page-header h1 {
        font-size: 1.8rem;
      }

      .tab-navigation {
        flex-direction: column;
        gap: 0;
      }

      .tab-btn {
        width: 100%;
        padding: 15px;
        border-bottom: 1px solid #e0e0e0;
        border-left: 3px solid transparent;
      }

      .tab-btn.active {
        border-bottom-color: #e0e0e0;
        border-left-color: #2c5f2d;
      }

      .section-box {
        padding: 20px;
      }

      .price-grid {
        grid-template-columns: 1fr;
      }

      .price-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
        min-height: auto;
      }

      .price-item span:first-child {
        padding-right: 0;
      }

      .price-item span:last-child {
        font-size: 1.2rem;
      }

      .comparison-table {
        font-size: 0.85rem;
      }

      .comparison-table th,
      .comparison-table td {
        padding: 10px 8px;
      }

      .btn-cta {
        display: block;
        margin: 10px 0;
      }
    }
  </style>
</head>
<body>

<div class="container">
  <!-- HEADER -->
  <div class="page-header">
    <h1>Paket Wisata Lembah Hijau</h1>
    <p>Nikmati berbagai pilihan paket wisata untuk pengalaman liburan yang tak terlupakan</p>
  </div>

  <!-- TAB NAVIGATION -->
  <div class="tab-navigation">
    <button class="tab-btn active" id="btnUmum">Paket Umum</button>
    <button class="tab-btn" id="btnSekolah">Paket Sekolah</button>
  </div>

  <!-- PAKET UMUM -->
  <div id="paketUmum" class="tab-content">
    <!-- TICKETING -->
    <div class="section-box">
      <h2 class="section-title">TICKETING</h2>
      <div class="price-grid">
        <div class="price-item">
          <span>Tiket Masuk</span>
          <span>Rp 15.000/Orang</span>
        </div>
        <div class="price-item">
          <span>Tiket Waterboom</span>
          <span>Rp 25.000/Orang</span>
        </div>
        <div class="price-item">
          <span>Tiket Taman Satwa</span>
          <span>Rp 50.000/Orang</span>
        </div>
        <div class="price-item">
          <span>Tiket Taman Satwa + Waterboom</span>
          <span>Rp 60.000/Orang</span>
        </div>
        <div class="price-item">
          <span>Tiket Mobil</span>
          <span>Rp 5000/Unit</span>
        </div>
        <div class="price-item">
          <span>Tiket Motor</span>
          <span>Rp 3000/Unit</span>
        </div>
      </div>
    </div>

    <!-- LUNCHBOX & BUFFET -->
    <div class="section-box">
      <h2 class="section-title">LUNCHBOX & BUFFET</h2>
      <div class="price-grid">
        <div class="price-item">
          <span>Ayam goreng / Bakar</span>
          <span>Rp 29.000/box</span>
        </div>
        <div class="price-item">
          <span>Rendang</span>
          <span>Rp 32.000/box</span>
        </div>
        <div class="price-item">
          <span>Snack box (3 kue 1 air mineral)</span>
          <span>Rp 18.000/box</span>
        </div>
        <div class="price-item">
          <span>Coffe break (2 kue, kopi dan teh)</span>
          <span>Rp 18.000/box</span>
        </div>
        <div class="price-item">
          <span>Buffet Mawar A</span>
          <span>Rp 70.000/box</span>
        </div>
        <div class="price-item">
          <span>Buffet Kenanga A</span>
          <span>Rp 80.000/box</span>
        </div>
        <div class="price-item">
          <span>Buffet Asoka A</span>
          <span>Rp 85.000/box</span>
        </div>
        <div class="price-item">
          <span>Buffet Asoka B</span>
          <span>Rp 90.000/box</span>
        </div>
        <div class="price-item">
          <span>Bakso</span>
          <span>Rp 20.000/box</span>
        </div>
      </div>
      <p style="margin-top: 20px; color: #666; font-style: italic;">
        * Menu buffet silahkan menghubungi kontak admin
      </p>
    </div>

    <!-- PAKET OUTBOUND -->
    <div class="section-box">
      <h2 class="section-title">PAKET OUTBOUND</h2>
      <div style="background: #f8f9fa; padding: 25px; border-radius: 6px; border-left: 4px solid #2c5f2d;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
          <h3 style="color: #2c5f2d; font-size: 1.3rem;">Paket Outbound</h3>
          <span style="font-size: 1.5rem; font-weight: 700; color: #2c5f2d;">Rp 150.000/Orang</span>
        </div>
        <p style="color: #666; margin-bottom: 15px;"><strong>Ket :</strong></p>
        <p style="color: #555; line-height: 1.8;">
          Minimal 30 Orang peserta ( areal ekslusif, tiket masuk orang dan kendaraan, trainer games dan operator, 1x lunchbox menu rames ayam goreng / bakar, dan waterboom)
        </p>
      </div>
    </div>

    <!-- AREAL -->
    <div class="section-box">
      <h2 class="section-title">AREAL</h2>
      <div class="price-item">
        <span>Sewa lapangan / areal lesehan</span>
        <span>Mulai dari Rp 1.200.000</span>
      </div>
    </div>
  </div>

  <!-- PAKET SEKOLAH -->
  <div id="paketSekolah" class="tab-content" style="display:none;">
    <div class="section-box">
      <h2 class="section-title">PENAWARAN PAKET KHUSUS SEKOLAH</h2>
      
      <h3 style="color: #2c5f2d; font-size: 1.2rem; margin-bottom: 20px; font-weight: 700;">PILIHAN PAKET</h3>
      <table class="comparison-table">
        <thead>
          <tr>
            <th>Pilihan Paket</th>
            <th>Harga Paket Sekolah</th>
            <th>Harga Umum</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Paket Tiket Masuk + Waterboom</td>
            <td class="table-price">Rp 25.000/Orang</td>
            <td>Rp 25.000/Orang</td>
          </tr>
          <tr>
            <td>Paket Tiket Masuk + Taman Satwa</td>
            <td class="table-price">Rp 50.000/Orang</td>
            <td>Rp 50.000/Orang</td>
          </tr>
          <tr>
            <td>Paket Promo: Waterboom + Taman Satwa</td>
            <td class="table-price">Rp 55.000/Orang <span class="discount-badge">HEMAT!</span></td>
            <td style="text-decoration: line-through; opacity: 0.6;">Rp 60.000/Orang</td>
          </tr>
        </tbody>
      </table>

      <div class="alert-box" style="margin-top: 30px;">
        <h5>RESERVASI / WAJIB DAFTAR MAKSIMAL H-3 SEBELUM KEGIATAN</h5>
        
        <h6 style="color: #2c5f2d; margin-top: 20px; margin-bottom: 10px; font-weight: 700;">Syarat & Ketentuan</h6>
        <ul class="info-list">
          <li>Harga paket berlaku perorang</li>
          <li>Ada <em>Cashback</em> menarik</li>
          <li>Minimal peserta 30 orang</li>
          <li>Free Guru 20:1 berlaku untuk TK & SD dituar jumlah minimal</li>
          <li>Free Guru 30:1 berlaku untuk SMP & SMA</li>
          <li>Anak usia diatas 1 tahun sudah dikenakan paket yang sama</li>
          <li>Harga paket diluar tiket masuk kendaraan
            <ul style="margin-left: 20px; margin-top: 5px;">
              <li>Mobil : Rp. 5000,-</li>
              <li>Motor : Rp. 3000,-</li>
              <li>Bus : Rp. 15.000,-</li>
            </ul>
          </li>
        </ul>

        <h6 style="color: #2c5f2d; margin-top: 20px; margin-bottom: 10px; font-weight: 700;">PERHATIAN</h6>
        <ul class="info-list">
          <li>Dilarang membawa makanan dan minuman ke dalam areal waterboom</li>
          <li>Hindari membawa makanan unsur ketak/steroform/mika karena ada terkena biaya tambahan Rp. 5000,- /kotak</li>
          <li>Supir free berlaku untuk kendaraan bus dan angkutan umum (hanya untuk tiket masuk, jika masuk ke wahana dikenakan paket yang sama)</li>
          <li>Dihimbau sekolah sediakan kupon untuk dibagikan kepada peserta untuk memudahkan perhitungan atau didampingi petugas saat penghitungan peserta</li>
        </ul>
      </div>

      <div class="alert-box" style="margin-top: 20px; background: #fff3cd; border-left-color: #ffc107;">
        <h5 style="color: #856404;">FORMAT DAFTAR VIA WA</h5>
        <ul class="info-list">
          <li>Nama Sekolah :</li>
          <li>Nama Koordinator :</li>
          <li>Alamat Sekolah :</li>
          <li>Hari / Tanggal Kunjungan :</li>
          <li>Jumlah Seluruh Peserta :</li>
          <li>Paket yang diambil :</li>
        </ul>
      </div>
    </div>
  </div>

  <!-- CTA SECTION -->
  <div class="cta-section">
    <h3>Butuh Bantuan atau Konsultasi Paket?</h3>
    <p>Hubungi kami untuk informasi lebih lanjut dan pemesanan paket wisata</p>
    <a href="https://wa.me/62811xxxxxxx?text=Halo, saya ingin konsultasi paket wisata" class="btn-cta">
      Hubungi Via WhatsApp
    </a>
    <a href="kontak.php" class="btn-cta btn-cta-outline">
      Kirim Email
    </a>
  </div>
</div>

<script>
  const btnUmum = document.getElementById("btnUmum");
  const btnSekolah = document.getElementById("btnSekolah");
  const paketUmum = document.getElementById("paketUmum");
  const paketSekolah = document.getElementById("paketSekolah");

  btnUmum.addEventListener("click", () => {
    paketUmum.style.display = "block";
    paketSekolah.style.display = "none";
    btnUmum.classList.add("active");
    btnSekolah.classList.remove("active");
  });

  btnSekolah.addEventListener("click", () => {
    paketUmum.style.display = "none";
    paketSekolah.style.display = "block";
    btnSekolah.classList.add("active");
    btnUmum.classList.remove("active");
  });
</script>

</body>
</html>
<?php include 'includes/footer.php'; ?>