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
        background: linear-gradient(90deg, #4CAF50, #2E7D32);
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
    
    .highlight-section p {
        font-size: 1rem;
        line-height: 1.8;
        color: white;
        margin: 0;
    }
    
    /* Info Box */
    .info-box {
        background: #E3F2FD;
        border: 3px solid #2196F3;
        border-radius: 15px;
        padding: 30px;
        margin: 40px 0;
    }
    
    .info-box h3 {
        color: #1565C0;
        font-size: 1.5rem;
        margin-bottom: 20px;
        text-align: center;
    }
    
    .info-list {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }
    
    .info-item-box {
        background: white;
        padding: 15px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .info-item-box span {
        font-size: 1.8rem;
    }
    
    .info-item-box p {
        margin: 0;
        font-size: 0.95rem;
        color: #666;
    }
    
    /* Safety Warning Box */
    .safety-warning-box {
        background: #fff8e1;
        border: 3px solid #ffc107;
        border-radius: 15px;
        padding: 30px;
        margin: 40px 0;
    }
    
    .safety-warning-box h3 {
        color: #f57c00;
        font-size: 1.5rem;
        margin-bottom: 20px;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }
    
    .safety-list {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }
    
    .safety-item-box {
        background: white;
        padding: 15px;
        border-radius: 10px;
        display: flex;
        align-items: start;
        gap: 12px;
    }
    
    .safety-item-box span:first-child {
        font-size: 1.5rem;
        min-width: 30px;
    }
    
    .safety-item-box div strong {
        display: block;
        color: #2c3e50;
        margin-bottom: 5px;
        font-size: 0.95rem;
    }
    
    .safety-item-box div p {
        margin: 0;
        font-size: 0.85rem;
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
    
    /* Activities Section */
    .activities-section {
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
    
    .activities-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .activity-item {
        text-align: center;
        padding: 0;
        background: white;
        border-radius: 15px;
        transition: all 0.3s ease;
        border: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    
    .activity-item:hover {
        background: white;
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    }
    
    .activity-item img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }
    
    .activity-title {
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
    
    .cta-button:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.3);
    }
    
    /* Responsive */
    @media (max-width: 1024px) {
        .content-grid {
            grid-template-columns: 1fr;
        }
        
        .info-list, .safety-list {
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
        
        .activities-grid {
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
        
        .info-list, .safety-list {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Title Section -->
<section class="title-section">
    <div class="container">
        <h1 class="page-title">Boom Boom Car</h1>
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
                        Selamat datang di Boom Boom Car Taman Satwa Lembah Hijau! Rasakan sensasi seru mobil tabrak listrik yang aman dan mengasyikkan dalam arena super luas dengan 10 unit mobil modern dan warna-warni.
                    </p>
                </div>
                
                <!-- Featured Images -->
                <div class="featured-images">
                    <img src="https://images.unsplash.com/photo-1580273916550-e323be2ae537?w=500&h=400&fit=crop" alt="Boom Boom Car 1" class="featured-image">
                    <img src="https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?w=500&h=400&fit=crop" alt="Boom Boom Car 2" class="featured-image">
                </div>
                
                <p class="content-text">
                    Wahana yang memiliki 10 mobil untuk dimainkan, setiap unit mobil bisa dimuat 2 orang, dengan arena yang cukup luas 30 m x 30 m yang tentunya dapat memberikan keleluasaan dan kenyamanan dalam bermain. Boom Boom Car adalah wahana mobil tabrak listrik yang aman dan menyenangkan untuk semua usia.
                </p>
                
                <p class="content-text">
                    Rasakan sensasi menabrak dan ditabrak dalam arena luas dengan bantalan pelindung di sekeliling mobil. Sistem kontrol yang mudah membuat siapa saja bisa langsung bermain tanpa kesulitan! Setiap mobil dilengkapi dengan sabuk pengaman dan bantalan lembut yang membuat tabrakan terasa menyenangkan tanpa rasa sakit.
                </p>
                
                <p class="content-text">
                    Arena seluas 900 meter persegi memberikan ruang yang sangat luas untuk bermanuver, menabrak, dan menghindari lawan. Dengan lantai yang rata dan licin, mobil dapat bergerak dengan sangat responsif. Musik energik yang menghentak membuat suasana permainan semakin seru dan mendebarkan.
                </p>
                
                <div class="highlight-section">
                    <p>
                        Boom Boom Car di Taman Satwa Lembah Hijau memberikan pengalaman bermain yang tidak hanya seru tetapi juga aman. Dengan operator berpengalaman yang selalu mengawasi setiap sesi permainan, Anda dapat bermain dengan tenang sambil menikmati sensasi tabrakan yang mengasyikkan bersama keluarga dan teman.
                    </p>
                </div>
                
                <p class="content-text">
                    Jadikan kunjungan Anda lebih berkesan dengan wahana Boom Boom Car yang spektakuler. Sistem kelistrikan yang efisien dan ramah lingkungan, desain mobil yang ergonomis, serta arena yang luas akan membawa Anda merasakan pengalaman mobil tabrak terbaik yang pernah ada.
                </p>
                
                <div class="info-box">
                    <h3>🚗 KEUNGGULAN BOOM CAR KAMI</h3>
                    <div class="info-list">
                        <div class="info-item-box">
                            <span>🚙</span>
                            <p><strong>10 Unit Mobil Modern</strong></p>
                        </div>
                        <div class="info-item-box">
                            <span>📐</span>
                            <p><strong>Arena Luas 30m x 30m</strong></p>
                        </div>
                        <div class="info-item-box">
                            <span>🛡️</span>
                            <p><strong>Bantalan Pengaman Lengkap</strong></p>
                        </div>
                        <div class="info-item-box">
                            <span>⚡</span>
                            <p><strong>Sistem Listrik Aman</strong></p>
                        </div>
                        <div class="info-item-box">
                            <span>🎵</span>
                            <p><strong>Musik Arena Energik</strong></p>
                        </div>
                        <div class="info-item-box">
                            <span>👨‍✈️</span>
                            <p><strong>Operator Berpengalaman</strong></p>
                        </div>
                    </div>
                    <p style="text-align: center; margin-top: 20px; color: #1565C0; font-weight: 600;">
                        Pengalaman mobil tabrak yang aman, seru, dan tak terlupakan
                    </p>
                </div>
                
                <div class="safety-warning-box">
                    <h3><span>⚠️</span> PERATURAN KESELAMATAN WAJIB</h3>
                    <div class="safety-list">
                        <div class="safety-item-box">
                            <span>✓</span>
                            <div>
                                <strong>Tinggi Minimum</strong>
                                <p>120 cm atau didampingi dewasa</p>
                            </div>
                        </div>
                        <div class="safety-item-box">
                            <span>✓</span>
                            <div>
                                <strong>Sabuk Pengaman</strong>
                                <p>Wajib dikenakan selama bermain</p>
                            </div>
                        </div>
                        <div class="safety-item-box">
                            <span>✓</span>
                            <div>
                                <strong>Ikuti Instruksi Operator</strong>
                                <p>Patuhi arahan untuk keamanan</p>
                            </div>
                        </div>
                        <div class="safety-item-box">
                            <span>✓</span>
                            <div>
                                <strong>Tidak Untuk Ibu Hamil</strong>
                                <p>Demi keamanan dan kesehatan</p>
                            </div>
                        </div>
                        <div class="safety-item-box">
                            <span>✓</span>
                            <div>
                                <strong>Tetap Duduk</strong>
                                <p>Jangan berdiri selama permainan</p>
                            </div>
                        </div>
                        <div class="safety-item-box">
                            <span>✓</span>
                            <div>
                                <strong>Bermain Sportif</strong>
                                <p>No rough play, mainkan dengan fair</p>
                            </div>
                        </div>
                    </div>
                    <p style="text-align: center; margin-top: 20px; color: #f57c00; font-weight: 600;">
                        💡 Tips: Datang di weekday untuk antrian lebih singkat!
                    </p>
                </div>
            </div>
            
            <!-- Sidebar -->
            <aside class="sidebar">
                <!-- Quick Info -->
                <div class="sidebar-card">
                    <h3 class="sidebar-title">Informasi Penting</h3>
                    <div class="info-item">
                        <div class="info-icon">🚗</div>
                        <div class="info-content">
                            <h4>Jumlah Mobil</h4>
                            <p>10 unit mobil listrik</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">👥</div>
                        <div class="info-content">
                            <h4>Kapasitas Mobil</h4>
                            <p>2 orang per mobil</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">📐</div>
                        <div class="info-content">
                            <h4>Ukuran Arena</h4>
                            <p>30 meter x 30 meter</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">⏱️</div>
                        <div class="info-content">
                            <h4>Durasi Bermain</h4>
                            <p>10 menit per sesi</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">💰</div>
                        <div class="info-content">
                            <h4>Harga Tiket</h4>
                            <p>Rp 30.000/orang</p>
                        </div>
                    </div>
                </div>
                
                <!-- Hours -->
                <div class="hours-card">
                    <h3 class="hours-title">⏰ Jam Operasional</h3>
                    <div class="hours-content">
                        <div style="margin-bottom: 20px;">
                            <strong style="font-size: 1.1rem;">Senin - Jumat:</strong><br>
                            <span style="font-size: 1.2rem;">09.00 - 17.00 WIB</span>
                        </div>
                        <div>
                            <strong style="font-size: 1.1rem;">Sabtu - Minggu:</strong><br>
                            <span style="font-size: 1.2rem;">09.00 - 18.00 WIB</span>
                        </div>
                        <div style="margin-top: 20px; font-size: 0.9rem; opacity: 0.9;">
                            *Beroperasi setiap hari
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

<!-- Activities Section -->
<section class="activities-section">
    <div class="container">
        <h2 class="section-title">Cara Bermain Boom Boom Car</h2>
        
        <div class="activities-grid">
            <div class="activity-item">
                <img src="https://images.unsplash.com/photo-1580273916550-e323be2ae537?w=500&h=400&fit=crop" alt="Pilih Mobil">
                <h3 class="activity-title">1. Pilih Mobil Favorit</h3>
            </div>
            
            <div class="activity-item">
                <img src="https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?w=500&h=400&fit=crop" alt="Kenakan Sabuk">
                <h3 class="activity-title">2. Kenakan Sabuk Pengaman</h3>
            </div>
            
            <div class="activity-item">
                <img src="https://images.unsplash.com/photo-1560807707-8cc77767d783?w=500&h=400&fit=crop" alt="Dengar Instruksi">
                <h3 class="activity-title">3. Dengar Instruksi Operator</h3>
            </div>
            
            <div class="activity-item">
                <img src="https://images.unsplash.com/photo-1533106497176-45ae19e68ba2?w=500&h=400&fit=crop" alt="Mulai Bermain">
                <h3 class="activity-title">4. Mulai Bermain Saat Musik</h3>
            </div>
            
            <div class="activity-item">
                <img src="https://images.unsplash.com/photo-1558981852-426c6c22a060?w=500&h=400&fit=crop" alt="Tabrak Hindari">
                <h3 class="activity-title">5. Tabrak & Hindari Lawan</h3>
            </div>
            
            <div class="activity-item">
                <img src="https://images.unsplash.com/photo-1464207687429-7505649dae38?w=500&h=400&fit=crop" alt="Finish">
                <h3 class="activity-title">6. Finish dengan Aman</h3>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <h2 class="cta-title">Siap Merasakan Serunya Boom Car?</h2>
        <p class="cta-description">
            Ajak teman dan keluarga untuk pengalaman yang tak terlupakan!
        </p>
        <a href="paket.php" class="cta-button">Pesan Tiket Sekarang</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>