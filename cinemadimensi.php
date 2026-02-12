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
        <h1 class="page-title">Cinema 4 Dimensi</h1>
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
                        Selamat datang di Cinema 4 Dimensi Taman Satwa Lembah Hijau! Rasakan pengalaman menonton yang melampaui imajinasi dengan teknologi 4D terkini yang menggabungkan visual 3D berkualitas tinggi dengan efek fisik yang memukau.
                    </p>
                </div>
                
                <!-- Featured Images -->
                <div class="featured-images">
                    <img src="https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=500&h=400&fit=crop" alt="Cinema 4D 1" class="featured-image">
                    <img src="https://images.unsplash.com/photo-1598899134739-24c46f58b8c0?w=500&h=400&fit=crop" alt="Cinema 4D 2" class="featured-image">
                </div>
                
                <p class="content-text">
                    Wahana dengan luas hampir 5 meter x 3 meter ini memiliki daya tampung enam orang. Ketika kacamata 3D dikenakan, penonton akan menjadi bagian dari pertunjukan yang mengagumkan dari film yang diputar. Penonton seolah-olah berada dalam perjalanan melawan bahaya, menyeramkan, dan penuh rintangan yang menantang.
                </p>
                
                <p class="content-text">
                    Teknologi 4D kami menggabungkan visual 3D berkualitas tinggi dengan efek fisik seperti gerakan kursi, semburan angin, percikan air, dan aroma khusus yang sinkron dengan alur cerita. Setiap adegan dirancang untuk memberikan sensasi yang realistis dan mendebarkan.
                </p>
                
                <p class="content-text">
                    Studio kami dirancang dengan tata ruang yang nyaman dan akustik sempurna untuk pengalaman menonton yang optimal. Dengan kapasitas 6 orang per sesi, Cinema 4D sangat cocok untuk keluarga atau kelompok kecil yang ingin merasakan pengalaman menonton privat yang mengesankan.
                </p>
                
                <div class="highlight-section">
                    <p>
                        Cinema 4 Dimensi di Taman Satwa Lembah Hijau memberikan pengalaman imersif yang membuat Anda benar-benar masuk ke dalam film. Dengan berbagai pilihan film dari petualangan dinosaurus hingga eksplorasi antariksa, setiap kunjungan akan memberikan sensasi yang berbeda dan tak terlupakan.
                    </p>
                </div>
                
                <p class="content-text">
                    Jadikan kunjungan Anda lebih berkesan dengan pengalaman Cinema 4D yang spektakuler. Teknologi motion seats, wind effects, water spray, dan scent system akan membawa Anda merasakan setiap momen dalam film dengan intensitas yang luar biasa.
                </p>
                
                <div class="info-box">
                    <h3>🎬 TEKNOLOGI 4D TERKINI</h3>
                    <div class="info-list">
                        <div class="info-item-box">
                            <span>👓</span>
                            <p><strong>3D Glasses Premium</strong></p>
                        </div>
                        <div class="info-item-box">
                            <span>💺</span>
                            <p><strong>Motion Seats Technology</strong></p>
                        </div>
                        <div class="info-item-box">
                            <span>💨</span>
                            <p><strong>Wind Effects System</strong></p>
                        </div>
                        <div class="info-item-box">
                            <span>💦</span>
                            <p><strong>Water Spray Effects</strong></p>
                        </div>
                        <div class="info-item-box">
                            <span>🌺</span>
                            <p><strong>Scent System</strong></p>
                        </div>
                        <div class="info-item-box">
                            <span>⚡</span>
                            <p><strong>Dynamic Lighting FX</strong></p>
                        </div>
                    </div>
                    <p style="text-align: center; margin-top: 20px; color: #1565C0; font-weight: 600;">
                        Pengalaman menonton yang tidak akan pernah Anda lupakan
                    </p>
                </div>
            </div>
            
            <!-- Sidebar -->
            <aside class="sidebar">
                <!-- Quick Info -->
                <div class="sidebar-card">
                    <h3 class="sidebar-title">Informasi Penting</h3>
                    <div class="info-item">
                        <div class="info-icon">📐</div>
                        <div class="info-content">
                            <h4>Ukuran Studio</h4>
                            <p>5 meter x 3 meter</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">👥</div>
                        <div class="info-content">
                            <h4>Kapasitas</h4>
                            <p>6 orang per sesi</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">⏱️</div>
                        <div class="info-content">
                            <h4>Durasi Film</h4>
                            <p>15-30 menit</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">💰</div>
                        <div class="info-content">
                            <h4>Harga Tiket</h4>
                            <p>Rp 50.000/orang</p>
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
                            *Booking private session tersedia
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
        <h2 class="section-title">Pilihan Film 4D</h2>
        
        <div class="activities-grid">
            <div class="activity-item">
                <img src="https://images.unsplash.com/photo-1518709268805-4e9042af9f23?w=500&h=400&fit=crop" alt="Dinosaur Adventure">
                <h3 class="activity-title">Dinosaur Adventure</h3>
            </div>
            
            <div class="activity-item">
                <img src="https://images.unsplash.com/photo-1446776653964-20c1d3a81b06?w=500&h=400&fit=crop" alt="Space Journey">
                <h3 class="activity-title">Space Journey</h3>
            </div>
            
            <div class="activity-item">
                <img src="https://images.unsplash.com/photo-1559827260-dc66d52bef19?w=500&h=400&fit=crop" alt="Ocean Deep">
                <h3 class="activity-title">Ocean Deep</h3>
            </div>
            
            <div class="activity-item">
                <img src="https://images.unsplash.com/photo-1513106580091-1d82408b8cd6?w=500&h=400&fit=crop" alt="Roller Coaster Thrill">
                <h3 class="activity-title">Roller Coaster Thrill</h3>
            </div>
            
            <div class="activity-item">
                <img src="https://images.unsplash.com/photo-1518709268805-4e9042af9f23?w=500&h=400&fit=crop" alt="Fantasy Kingdom">
                <h3 class="activity-title">Fantasy Kingdom</h3>
            </div>
            
            <div class="activity-item">
                <img src="https://images.unsplash.com/photo-1552820728-8b83bb6b773f?w=500&h=400&fit=crop" alt="Race Track">
                <h3 class="activity-title">Race Track</h3>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <h2 class="cta-title">Siap Merasakan Pengalaman 4D?</h2>
        <p class="cta-description">
            Rasakan sensasi menonton yang tidak akan pernah Anda lupakan!
        </p>
        <a href="paket.php" class="cta-button">Lihat Paket Wisata</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>