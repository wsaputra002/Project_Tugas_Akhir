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
    
    /* Warning Section */
    .warning-section {
        background: #fff8e1;
        padding: 40px;
        margin: 40px 0;
        border-radius: 15px;
        border: 3px solid #ffc107;
    }
    
    .warning-section h3 {
        color: #f57c00;
        margin-bottom: 25px;
        font-size: 1.5rem;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
    }
    
    .warning-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    
    .warning-item {
        background: white;
        padding: 20px;
        border-radius: 10px;
        display: flex;
        align-items: start;
        gap: 15px;
    }
    
    .warning-item .icon {
        font-size: 2em;
        min-width: 40px;
    }
    
    .warning-item div strong {
        color: #f57c00;
        display: block;
        margin-bottom: 5px;
        font-size: 1rem;
    }
    
    .warning-item div p {
        color: #666;
        margin: 0;
        line-height: 1.5;
    }
    
    .warning-footer {
        text-align: center;
        margin-top: 25px;
        color: #f57c00;
        font-weight: bold;
        font-size: 1.1em;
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
        
        .warning-grid {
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
        <h1 class="page-title">Paint Ball & Air Soft Gun</h1>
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
                        Selamat datang di Arena Paint Ball & Air Soft Gun Taman Satwa Lembah Hijau! Rasakan sensasi pertempuran simulasi yang mendebarkan dengan strategi, kerjasama tim, dan aksi penuh adrenalin di medan perang seluas 2 hektar.
                    </p>
                </div>
                
                <!-- Featured Images -->
                <div class="featured-images">
                    <img src="https://images.unsplash.com/photo-1565891741441-64926e441838?w=500&h=400&fit=crop" alt="Paintball 1" class="featured-image">
                    <img src="https://images.unsplash.com/photo-1511632765486-a01980e01a18?w=500&h=400&fit=crop" alt="Paintball 2" class="featured-image">
                </div>
                
                <p class="content-text">
                    Untuk mereka yang suka tantangan dan permainan strategi, kami menyediakan fasilitas war game yang mengesankan. Permainan ini cocok untuk team building perusahaan dengan minimum 10 orang. Bersiaplah untuk pengalaman pertempuran simulasi yang seru dan mendebarkan!
                </p>
                
                <p class="content-text">
                    Arena kami dirancang dengan medan yang menantang, dilengkapi dengan bunker, rintangan alami, dan area strategis yang membuat permainan semakin seru. Setiap sesi permainan dipandu oleh marshal berpengalaman yang memastikan permainan berjalan fair dan aman.
                </p>
                
                <p class="content-text">
                    Dengan berbagai mode permainan seperti Team Deathmatch, Capture The Flag, King of The Hill, dan Search & Destroy, setiap pertandingan memberikan pengalaman yang berbeda. Peralatan premium dengan marker standar internasional dan safety gear lengkap memastikan pengalaman bermain yang optimal.
                </p>
                
                <div class="highlight-section">
                    <p>
                        Arena Paint Ball & Air Soft Gun di Taman Satwa Lembah Hijau juga memberikan kesempatan bagi perusahaan untuk mengadakan team building yang menguji strategi dan kerjasama tim. Dengan kapasitas hingga 50 pemain per sesi, pengalaman war game ini akan meninggalkan kesan mendalam untuk tim Anda.
                    </p>
                </div>
                
                <p class="content-text">
                    Jadikan Paint Ball & Air Soft Gun sebagai bagian dari program team building perusahaan Anda. Dengan kombinasi strategi, aksi, dan kerjasama tim yang solid, pengalaman ini akan membentuk tim yang lebih kompak dan komunikatif di lingkungan kerja.
                </p>
                
                <div class="info-box">
                    <h3>📋 SPESIFIKASI ARENA</h3>
                    <div class="info-list">
                        <div class="info-item-box">
                            <span>📐</span>
                            <p><strong>Luas Arena 2 Hektar</strong></p>
                        </div>
                        <div class="info-item-box">
                            <span>🎯</span>
                            <p><strong>Marker Premium Internasional</strong></p>
                        </div>
                        <div class="info-item-box">
                            <span>👥</span>
                            <p><strong>Kapasitas 50 Pemain/Sesi</strong></p>
                        </div>
                        <div class="info-item-box">
                            <span>🛡️</span>
                            <p><strong>Safety Gear Lengkap</strong></p>
                        </div>
                        <div class="info-item-box">
                            <span>👨‍✈️</span>
                            <p><strong>Marshal Profesional</strong></p>
                        </div>
                        <div class="info-item-box">
                            <span>🏕️</span>
                            <p><strong>Base Camp Nyaman</strong></p>
                        </div>
                    </div>
                    <p style="text-align: center; margin-top: 20px; color: #1565C0; font-weight: 600;">
                        Semua peserta wajib mengikuti safety briefing sebelum bermain
                    </p>
                </div>
                
                <!-- Warning Section -->
                <div class="warning-section">
                    <h3><span>⚠️</span> Persyaratan Keselamatan</h3>
                    <div class="warning-grid">
                        <div class="warning-item">
                            <span class="icon">👤</span>
                            <div>
                                <strong>Usia Minimum</strong>
                                <p>12 tahun untuk paintball, 14 tahun untuk airsoft gun</p>
                            </div>
                        </div>
                        <div class="warning-item">
                            <span class="icon">❌</span>
                            <div>
                                <strong>Tidak Untuk</strong>
                                <p>Ibu hamil dan penderita jantung</p>
                            </div>
                        </div>
                        <div class="warning-item">
                            <span class="icon">👕</span>
                            <div>
                                <strong>Pakaian</strong>
                                <p>Pakai pakaian lengan panjang dan celana panjang</p>
                            </div>
                        </div>
                        <div class="warning-item">
                            <span class="icon">📝</span>
                            <div>
                                <strong>Waiver Form</strong>
                                <p>Wajib mengisi formulir persetujuan sebelum bermain</p>
                            </div>
                        </div>
                    </div>
                    <p class="warning-footer">
                        Semua peserta wajib mengikuti safety briefing sebelum memasuki arena!
                    </p>
                </div>
            </div>
            
            <!-- Sidebar -->
            <aside class="sidebar">
                <!-- Quick Info -->
                <div class="sidebar-card">
                    <h3 class="sidebar-title">Informasi Penting</h3>
                    <div class="info-item">
                        <div class="info-icon">👥</div>
                        <div class="info-content">
                            <h4>Kapasitas Arena</h4>
                            <p>Minimum 10 pemain</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">⏱️</div>
                        <div class="info-content">
                            <h4>Durasi Permainan</h4>
                            <p>2 - 5 jam per sesi</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">🎯</div>
                        <div class="info-content">
                            <h4>Target Peserta</h4>
                            <p>Team Building & Group</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">📍</div>
                        <div class="info-content">
                            <h4>Luas Arena</h4>
                            <p>2 hektar medan perang</p>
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
                            *Reservasi minimal H-7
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
        <h2 class="section-title">Mode Permainan Tersedia</h2>
        
        <div class="activities-grid">
            <div class="activity-item">
                <img src="https://images.unsplash.com/photo-1565891741441-64926e441838?w=500&h=400&fit=crop" alt="Team Deathmatch">
                <h3 class="activity-title">Team Deathmatch</h3>
            </div>
            
            <div class="activity-item">
                <img src="https://images.unsplash.com/photo-1511632765486-a01980e01a18?w=500&h=400&fit=crop" alt="Capture The Flag">
                <h3 class="activity-title">Capture The Flag</h3>
            </div>
            
            <div class="activity-item">
                <img src="https://images.unsplash.com/photo-1622547748225-3fc4abd2cca0?w=500&h=400&fit=crop" alt="King of The Hill">
                <h3 class="activity-title">King of The Hill</h3>
            </div>
            
            <div class="activity-item">
                <img src="https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?w=500&h=400&fit=crop" alt="Search & Destroy">
                <h3 class="activity-title">Search & Destroy</h3>
            </div>
            
            <div class="activity-item">
                <img src="https://images.unsplash.com/photo-1553877522-43269d4ea984?w=500&h=400&fit=crop" alt="VIP Escort">
                <h3 class="activity-title">VIP Escort</h3>
            </div>
            
            <div class="activity-item">
                <img src="https://images.unsplash.com/photo-1579952363873-27f3bade9f55?w=500&h=400&fit=crop" alt="Free For All">
                <h3 class="activity-title">Free For All</h3>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <h2 class="cta-title">Siap Untuk Pertempuran?</h2>
        <p class="cta-description">
            Ajak tim Anda dan buktikan strategi terbaik di arena perang kami!
        </p>
        <a href="paket.php" class="cta-button">Lihat Paket Wisata</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>