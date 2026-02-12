<?php include 'includes/header.php'; ?>

<style>
    /* Reset & Base */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    /* Title Section */
    .title-section {
        background: white;
        padding: 60px 20px 40px;
    }
    
    .page-title {
        text-align: center;
        color: #2c3e50;
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 20px;
    }
    
    .title-underline {
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, #FF6B6B, #C92A2A);
        margin: 0 auto;
    }
    
    /* Content Section */
    .content-section {
        padding: 40px 20px 80px;
        background: white;
    }
    
    .container {
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .content-grid {
        display: grid;
        grid-template-columns: 1fr 350px;
        gap: 40px;
        align-items: start;
    }
    
    /* Featured Images Section */
    .featured-images {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .featured-image {
        width: 100%;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    
    /* Main Content */
    .main-content {
        background: white;
        padding: 0;
        border-radius: 0;
        box-shadow: none;
    }
    
    /* Welcome Box */
    .welcome-box {
        background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
        border-left: 5px solid #4CAF50;
        padding: 25px;
        border-radius: 10px;
        margin-bottom: 30px;
    }
    
    .welcome-box p {
        font-size: 1.05rem;
        line-height: 1.8;
        color: #2c3e50;
        margin: 0;
    }
    
    .content-text {
        font-size: 1.05rem;
        line-height: 1.9;
        color: #555;
        margin-bottom: 30px;
        text-align: left;
    }
    
    .highlight-section {
        background: linear-gradient(135deg, #4CAF50, #2E7D32);
        padding: 30px;
        border-radius: 12px;
        margin: 30px 0;
        box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
    }
    
    .highlight-section h3 {
        color: white;
        font-size: 1.3rem;
        margin-bottom: 15px;
        font-weight: 600;
    }
    
    .highlight-section p {
        font-size: 1rem;
        line-height: 1.8;
        color: white;
        margin: 0;
    }
    
    /* Warning Box */
    .warning-box {
        background: #FFF3CD;
        border: 3px solid #FFC107;
        border-radius: 15px;
        padding: 30px;
        margin: 40px 0;
    }
    
    .warning-box h3 {
        color: #856404;
        font-size: 1.5rem;
        margin-bottom: 20px;
        text-align: center;
    }
    
    .warning-list {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }
    
    .warning-item {
        background: white;
        padding: 15px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .warning-item span {
        font-size: 1.8rem;
    }
    
    .warning-item p {
        margin: 0;
        font-size: 0.95rem;
        color: #666;
    }
    
    /* Sidebar */
    .sidebar {
        position: relative;
        align-self: start;
    }
    
    .sidebar-card {
        background: white;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        margin-bottom: 25px;
        transition: transform 0.3s ease;
    }
    
    .sidebar-card:hover {
        transform: translateY(-5px);
    }
    
    .sidebar-title {
        font-size: 1.4rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 20px;
        text-align: center;
    }
    
    .info-item {
        display: flex;
        align-items: center;
        padding: 15px 0;
        border-bottom: 1px solid #eee;
    }
    
    .info-item:last-child {
        border-bottom: none;
    }
    
    .info-icon {
        font-size: 2rem;
        margin-right: 15px;
        min-width: 40px;
    }
    
    .info-content h4 {
        font-size: 1rem;
        color: #2c3e50;
        margin-bottom: 5px;
        font-weight: 600;
    }
    
    .info-content p {
        font-size: 0.9rem;
        color: #666;
        margin: 0;
    }
    
    .hours-card {
        background: linear-gradient(135deg, #4CAF50, #2E7D32);
        border-radius: 15px;
        padding: 30px;
        color: white;
        text-align: center;
        box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
    }
    
    .hours-title {
        font-size: 1.4rem;
        font-weight: 700;
        margin-bottom: 20px;
    }
    
    .hours-content {
        font-size: 1.05rem;
        line-height: 2;
    }
    
    /* Zones Section */
    .zones-section {
        background: white;
        padding: 60px 20px;
    }
    
    .section-title {
        font-size: 2rem;
        font-weight: 700;
        color: #2c3e50;
        text-align: center;
        margin-bottom: 50px;
    }
    
    .zones-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .zone-item {
        text-align: center;
        padding: 0;
        background: white;
        border-radius: 15px;
        transition: all 0.3s ease;
        border: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    
    .zone-item:hover {
        background: white;
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    }
    
    .zone-item img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }
    
    .zone-title {
        font-size: 1.2rem;
        color: #2c3e50;
        font-weight: 700;
        margin-bottom: 0;
        padding: 20px;
    }
    
   /* CTA Section */
    .cta-section {
        background: linear-gradient(90deg, #4CAF50, #66BB6A);
        padding: 80px 20px;
        text-align: center;
    }
    
    .cta-title {
        color: white;
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 20px;
    }
    
    .cta-description {
        color: white;
        font-size: 1.2rem;
        margin-bottom: 30px;
    }
    
    .cta-button {
        display: inline-block;
        background: white;
        color: #4CAF50;
        padding: 15px 40px;
        border-radius: 30px;
        text-decoration: none;
        font-weight: 700;
        font-size: 1.1rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        transition: all 0.3s ease;
    }
    
    /* Responsive */
    @media (max-width: 1024px) {
        .content-grid {
            grid-template-columns: 1fr;
        }
        
        .warning-list {
            grid-template-columns: 1fr;
        }
    }
    
    @media (max-width: 768px) {
        .page-title {
            font-size: 2rem;
        }
        
        .featured-images {
            grid-template-columns: 1fr;
        }
        
        .zones-grid {
            grid-template-columns: 1fr;
        }
        
        .cta-title {
            font-size: 2rem;
        }
        
        .cta-description {
            font-size: 1rem;
        }
    }
    
    @media (max-width: 480px) {
        .page-title {
            font-size: 1.6rem;
        }
        
        .warning-list {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Title Section -->
<section class="title-section">
    <div class="container">
        <h1 class="page-title">Wahana Rumah Hantu Mencekam</h1>
        <div class="title-underline"></div>
    </div>
</section>

<!-- Main Content -->
<section class="content-section">
    <div class="container">
        <div class="content-grid">
            <!-- Main Content -->
            <div class="main-content">
                <!-- Welcome Box -->
                <div class="welcome-box">
                    <p>
                        Selamat datang di Rumah Hantu yang memukau di Taman Satwa Lembah Hijau! Nikmati petualangan menakjubkan di antara kengerian dan sensasi mencekam dari berbagai zona horror yang menanti Anda.
                    </p>
                </div>
                
                <!-- Featured Images -->
                <div class="featured-images">
                    <img src="assets/images/rumahantu.png" alt="Rumah Hantu 1" class="featured-image">
                    <img src="assets/images/rumahantu.png" alt="Rumah Hantu 2" class="featured-image">
                </div>
                
                <p class="content-text">
                    Wahana rumah hantu ini menggunakan sistem railway dilengkapi enam kereta dengan dua tempat duduk yang dapat mengantarkan pengunjung memasuki ruang-ruang gelap serta berhadapan dengan tata sarana seperti lampu, proyektor, kabut buatan, serta berbagai properti hantu yang siap membuat Anda merinding!
                </p>
                
                <p class="content-text">
                    Rasakan pengalaman mencekam dengan efek suara 3D, lighting dramatis, dan kejutan di setiap sudut. Aktor hantu profesional kami akan membuat jantung Anda berdebar kencang! Perjalanan sepanjang 200 meter ini akan membawa Anda melewati berbagai zona horror yang berbeda tema.
                </p>
                
                <p class="content-text">
                    Setiap zona dirancang khusus untuk memberikan pengalaman yang unik dan menegangkan. Dari ruang tamu terkutuk hingga lorong laba-laba raksasa, setiap sudut rumah hantu ini dipenuhi dengan kejutan yang akan menguji nyali Anda.
                </p>
                
                <div class="highlight-section">
                    <p>
                        Rumah Hantu di Taman Satwa Lembah Hijau juga memberikan kesempatan bagi para pengunjung untuk terlibat secara aktif dalam program konservasi dan edukasi horror. Melalui pengalaman ini, kami berharap dapat meningkatkan kesadaran akan pentingnya melindungi imajinasi dan kreativitas dalam hiburan.
                    </p>
                </div>
                
                <p class="content-text">
                    Jadikan Rumah Hantu sebagai bagian dari petualangan Anda di Taman Satwa Lembah Hijau. Dengan suasana yang mendebarkan dan interaktif, Anda dan keluarga dapat menikmati momen tak terlupakan bersama hantu-hantu kami di Rumah Hantu.
                </p>
                
                <div class="warning-box">
                    <h3>⚠️ PERINGATAN PENTING!</h3>
                    <div class="warning-list">
                        <div class="warning-item">
                            <span>🚫</span>
                            <p><strong>Usia minimum 12 tahun</strong></p>
                        </div>
                        <div class="warning-item">
                            <span>❤️</span>
                            <p><strong>Tidak untuk penderita jantung</strong></p>
                        </div>
                        <div class="warning-item">
                            <span>🤰</span>
                            <p><strong>Dilarang untuk ibu hamil</strong></p>
                        </div>
                        <div class="warning-item">
                            <span>💡</span>
                            <p><strong>Efek cahaya mendadak</strong></p>
                        </div>
                        <div class="warning-item">
                            <span>🔊</span>
                            <p><strong>Suara keras sepanjang perjalanan</strong></p>
                        </div>
                        <div class="warning-item">
                            <span>🙅</span>
                            <p><strong>Jangan sentuh properti</strong></p>
                        </div>
                    </div>
                    <p style="text-align: center; margin-top: 20px; color: #856404; font-weight: 600;">
                        Pengunjung masuk atas risiko sendiri. Kami tidak bertanggung jawab atas dampak psikologis.
                    </p>
                </div>
            </div>
            
            <!-- Sidebar -->
            <aside class="sidebar">
                <!-- Quick Info -->
                <div class="sidebar-card">
                    <h3 class="sidebar-title">Informasi Penting</h3>
                    <div class="info-item">
                        <div class="info-icon">🚂</div>
                        <div class="info-content">
                            <h4>System Railway</h4>
                            <p>6 kereta otomatis (12 seat)</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">⏱️</div>
                        <div class="info-content">
                            <h4>Durasi</h4>
                            <p>15-20 menit perjalanan</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">🎭</div>
                        <div class="info-content">
                            <h4>Aktor Profesional</h4>
                            <p>Hantu yang menakutkan</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">📏</div>
                        <div class="info-content">
                            <h4>Panjang Lintasan</h4>
                            <p>200 meter zona horror</p>
                        </div>
                    </div>
                </div>
                
                <!-- Hours -->
                <div class="hours-card">
                    <h3 class="hours-title">⏰ Jam Operasional</h3>
                    <div class="hours-content">
                        <div style="margin-bottom: 20px;">
                            <strong style="font-size: 1.1rem;">Senin - Jumat:</strong><br>
                            <span style="font-size: 1.2rem;">08.00 - 17.00 WIB</span>
                        </div>
                        <div>
                            <strong style="font-size: 1.1rem;">Sabtu - Minggu:</strong><br>
                            <span style="font-size: 1.2rem;">08.00 - 18.00 WIB</span>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

<!-- Zones Section -->
<section class="zones-section">
    <div class="container">
        <h2 class="section-title">Koleksi Horror Kami</h2>
        
        <div class="zones-grid">
            <div class="zone-item">
                <img src="assets/images/rumahantu.png" alt="Ruang Tamu Terkutuk">
                <h3 class="zone-title">Ruang Tamu Terkutuk</h3>
            </div>
            
            <div class="zone-item">
                <img src="assets/images/rumahantu.png" alt="Dapur Berdarah">
                <h3 class="zone-title">Dapur Berdarah</h3>
            </div>
            
            <div class="zone-item">
                <img src="assets/images/rumahantu.png" alt="Kamar Bayi Angker">
                <h3 class="zone-title">Kamar Bayi Angker</h3>
            </div>
            
            <div class="zone-item">
                <img src="assets/images/rumahantu.png" alt="Ruang Pemakaman">
                <h3 class="zone-title">Ruang Pemakaman</h3>
            </div>
            
            <div class="zone-item">
                <img src="assets/images/rumahantu.png" alt="Kamar Penyiksaan">
                <h3 class="zone-title">Kamar Penyiksaan</h3>
            </div>
            
            <div class="zone-item">
                <img src="assets/images/rumahantu.png" alt="Lorong Laba-laba">
                <h3 class="zone-title">Lorong Laba-laba</h3>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <h2 class="cta-title">Kunjungi Rumah Hantu Kami!</h2>
        <p class="cta-description">
            Nikmati pengalaman berinteraksi dengan berbagai zona horror yang mencekam
        </p>
        <a href="paket.php" class="cta-button">Lihat Paket Wisata</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>