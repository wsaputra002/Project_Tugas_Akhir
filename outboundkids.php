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
        
        .info-list {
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
        
        .info-list {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Title Section -->
<section class="title-section">
    <div class="container">
        <h1 class="page-title">Outbound Kids & Children Playground</h1>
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
                        Selamat datang di Outbound Kids & Children Playground Taman Satwa Lembah Hijau! Nikmati pengalaman belajar sambil bermain di alam terbuka dengan konsep experiential learning yang menghubungkan aktivitas anak dengan pembelajaran melalui permainan edukatif.
                    </p>
                </div>
                
                <!-- Featured Images -->
                <div class="featured-images">
                    <img src="https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?w=500&h=400&fit=crop" alt="Kids Outbound 1" class="featured-image">
                    <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=500&h=400&fit=crop" alt="Kids Outbound 2" class="featured-image">
                </div>
                
                <p class="content-text">
                    Program kami dirancang khusus untuk anak usia 5-15 tahun dengan berbagai aktivitas yang menyenangkan sekaligus mendidik. Setiap kegiatan dipandu oleh instruktur berpengalaman yang telah terlatih dalam pendekatan child-friendly untuk mengembangkan karakter yang baik, kebiasaan positif, dan melatih kemandirian.
                </p>
                
                <p class="content-text">
                    Kunjungan belajar di alam terbuka menimbulkan kepercayaan yang sangat menarik bagi anak-anak. Dengan Kids Wall Climbing khusus untuk anak dengan pegangan besar dan tinggi yang aman (3-5 meter), serta Low Rope Course yang melatih keseimbangan dan keberanian, anak-anak akan mendapatkan pengalaman yang tak terlupakan.
                </p>
                
                <p class="content-text">
                    Setiap program dirancang untuk meningkatkan kepercayaan diri, kerjasama tim, problem solving, dan kemandirian anak. Dari team games yang menyenangkan hingga nature exploration yang edukatif, setiap aktivitas memberikan pengalaman belajar yang bermakna sambil menikmati keindahan alam.
                </p>
                
                <div class="highlight-section">
                    <p>
                        Outbound Kids & Children Playground di Taman Satwa Lembah Hijau juga memberikan kesempatan bagi sekolah dan lembaga pendidikan untuk mengadakan kegiatan edukatif outdoor dengan fasilitas lengkap. Melalui program ini, kami berharap dapat membantu perkembangan optimal anak dalam suasana yang menyenangkan dan aman.
                    </p>
                </div>
                
                <p class="content-text">
                    Jadikan Outbound Kids sebagai bagian dari program pengembangan karakter anak. Dengan kombinasi aktivitas outdoor yang menyenangkan dan pembelajaran yang mendalam, anak-anak akan mendapatkan pengalaman yang membentuk kepribadian positif dan keterampilan hidup yang berguna untuk masa depan mereka.
                </p>
                
                <div class="info-box">
                    <h3>📋 FASILITAS & KEUNGGULAN</h3>
                    <div class="info-list">
                        <div class="info-item-box">
                            <span>👨‍🏫</span>
                            <p><strong>Instruktur Child-Friendly</strong></p>
                        </div>
                        <div class="info-item-box">
                            <span>🛡️</span>
                            <p><strong>Peralatan Aman untuk Anak</strong></p>
                        </div>
                        <div class="info-item-box">
                            <span>📸</span>
                            <p><strong>Dokumentasi Kegiatan</strong></p>
                        </div>
                        <div class="info-item-box">
                            <span>🍽️</span>
                            <p><strong>Snack & Meals Sehat</strong></p>
                        </div>
                        <div class="info-item-box">
                            <span>🎮</span>
                            <p><strong>Permainan Edukatif</strong></p>
                        </div>
                        <div class="info-item-box">
                            <span>🎖️</span>
                            <p><strong>Sertifikat Peserta</strong></p>
                        </div>
                    </div>
                    <p style="text-align: center; margin-top: 20px; color: #1565C0; font-weight: 600;">
                        Program dapat disesuaikan dengan kelompok usia anak
                    </p>
                </div>
            </div>
            
            <!-- Sidebar -->
            <aside class="sidebar">
                <!-- Quick Info -->
                <div class="sidebar-card">
                    <h3 class="sidebar-title">Informasi Penting</h3>
                    <div class="info-item">
                        <div class="info-icon">👶</div>
                        <div class="info-content">
                            <h4>Rentang Usia</h4>
                            <p>5-15 tahun</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">👥</div>
                        <div class="info-content">
                            <h4>Kapasitas Grup</h4>
                            <p>Minimum 15 anak</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">⏱️</div>
                        <div class="info-content">
                            <h4>Durasi Program</h4>
                            <p>2-3 jam hingga Full Day</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">🎯</div>
                        <div class="info-content">
                            <h4>Target Peserta</h4>
                            <p>Sekolah & Komunitas Anak</p>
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
                        <div style="margin-top: 20px; font-size: 0.9rem; opacity: 0.9;">
                            *Reservasi minimal H-3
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
        <h2 class="section-title">Aktivitas Seru untuk Anak</h2>
        
        <div class="activities-grid">
            <div class="activity-item">
                <img src="https://images.unsplash.com/photo-1522163182402-834f871fd851?w=500&h=400&fit=crop" alt="Kids Wall Climbing">
                <h3 class="activity-title">Kids Wall Climbing</h3>
            </div>
            
            <div class="activity-item">
                <img src="https://images.unsplash.com/photo-1519904981063-b0cf448d479e?w=500&h=400&fit=crop" alt="Low Rope Course">
                <h3 class="activity-title">Low Rope Course</h3>
            </div>
            
            <div class="activity-item">
                <img src="https://images.unsplash.com/photo-1552674605-db6ffd4facb5?w=500&h=400&fit=crop" alt="Team Games">
                <h3 class="activity-title">Team Games</h3>
            </div>
            
            <div class="activity-item">
                <img src="https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=500&h=400&fit=crop" alt="Nature Exploration">
                <h3 class="activity-title">Nature Exploration</h3>
            </div>
            
            <div class="activity-item">
                <img src="https://images.unsplash.com/photo-1513364776144-60967b0f800f?w=500&h=400&fit=crop" alt="Creative Activities">
                <h3 class="activity-title">Creative Activities</h3>
            </div>
            
            <div class="activity-item">
                <img src="https://images.unsplash.com/photo-1464207687429-7505649dae38?w=500&h=400&fit=crop" alt="Obstacle Course">
                <h3 class="activity-title">Obstacle Course</h3>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <h2 class="cta-title">Daftarkan Anak Anda Sekarang!</h2>
        <p class="cta-description">
            Berikan pengalaman belajar yang menyenangkan dan berkesan untuk perkembangan optimal anak Anda
        </p>
        <a href="paket.php" class="cta-button">Lihat Paket Wisata</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>