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
        <h1 class="page-title">Carousel</h1>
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
                        Selamat datang di Carousel Taman Satwa Lembah Hijau! Rasakan pengalaman komidi putar klasik yang penuh nostalgia dengan kuda-kuda kayu yang cantik dan berwarna-warni, diiringi musik klasik yang merdu.
                    </p>
                </div>
                
                <!-- Featured Images -->
                <div class="featured-images">
                    <img src="https://images.unsplash.com/photo-1513151233558-d860c5398176?w=500&h=400&fit=crop" alt="Carousel 1" class="featured-image">
                    <img src="https://images.unsplash.com/photo-1518898331595-0de1f86df0e3?w=500&h=400&fit=crop" alt="Carousel 2" class="featured-image">
                </div>
                
                <p class="content-text">
                    Carousel atau komidi putar adalah wahana yang sangat digemari oleh putra putri Anda. Wahana klasik yang tidak pernah lekang oleh waktu ini memiliki 12 kuda kayu yang dirancang dengan detail yang memukau, dilengkapi dengan pelana yang nyaman dan aman.
                </p>
                
                <p class="content-text">
                    Setiap kuda memiliki desain unik dengan warna-warni yang menarik dan detail ukiran yang cantik. Dengan gerakan naik turun yang lembut, anak-anak akan merasakan sensasi menunggang kuda yang menyenangkan. Carousel kami juga dilengkapi dengan ribuan lampu LED yang berkilauan indah, menciptakan suasana magis terutama saat sore hari.
                </p>
                
                <p class="content-text">
                    Wahana ini sangat cocok untuk segala usia - dari balita hingga dewasa. Orang tua dapat menemani anak-anak mereka atau bahkan ikut menaiki carousel untuk merasakan nostalgia masa kecil. Area sekitar carousel juga sangat instagramable, sempurna untuk mengabadikan momen kebersamaan keluarga.
                </p>
                
                <div class="highlight-section">
                    <p>
                        Carousel di Taman Satwa Lembah Hijau memberikan pengalaman nostalgia yang indah bagi orang tua sambil menciptakan kenangan baru yang berharga bagi anak-anak. Diiringi musik klasik carousel yang autentik, wahana ini akan membawa Anda dan keluarga dalam perjalanan magis yang penuh kegembiraan.
                    </p>
                </div>
                
                <p class="content-text">
                    Jadikan kunjungan Anda lebih berkesan dengan wahana carousel yang klasik namun timeless. Dengan durasi 5 menit per putaran, Anda memiliki waktu yang cukup untuk berfoto-foto dan menikmati setiap momen berharga bersama keluarga.
                </p>
                
                <div class="info-box">
                    <h3>🎠 KEISTIMEWAAN CAROUSEL KAMI</h3>
                    <div class="info-list">
                        <div class="info-item-box">
                            <span>🐴</span>
                            <p><strong>12 Kuda Premium</strong></p>
                        </div>
                        <div class="info-item-box">
                            <span>🎨</span>
                            <p><strong>Desain Warna-Warni</strong></p>
                        </div>
                        <div class="info-item-box">
                            <span>💡</span>
                            <p><strong>Lampu LED Berkilauan</strong></p>
                        </div>
                        <div class="info-item-box">
                            <span>🎵</span>
                            <p><strong>Musik Klasik Autentik</strong></p>
                        </div>
                        <div class="info-item-box">
                            <span>🛡️</span>
                            <p><strong>Pegangan Aman</strong></p>
                        </div>
                        <div class="info-item-box">
                            <span>📸</span>
                            <p><strong>Spot Foto Instagramable</strong></p>
                        </div>
                    </div>
                    <p style="text-align: center; margin-top: 20px; color: #1565C0; font-weight: 600;">
                        Wahana klasik yang menghadirkan kenangan indah untuk seluruh keluarga
                    </p>
                </div>
            </div>
            
            <!-- Sidebar -->
            <aside class="sidebar">
                <!-- Quick Info -->
                <div class="sidebar-card">
                    <h3 class="sidebar-title">Informasi Penting</h3>
                    <div class="info-item">
                        <div class="info-icon">🐴</div>
                        <div class="info-content">
                            <h4>Jumlah Kuda</h4>
                            <p>12 kuda premium</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">⏱️</div>
                        <div class="info-content">
                            <h4>Durasi Putaran</h4>
                            <p>5 menit per sesi</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">👨‍👩‍👧‍👦</div>
                        <div class="info-content">
                            <h4>Usia Penumpang</h4>
                            <p>Semua usia (balita-dewasa)</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">💰</div>
                        <div class="info-content">
                            <h4>Harga Tiket</h4>
                            <p>Rp 15.000/orang</p>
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
        <h2 class="section-title">Fitur & Keunggulan Carousel</h2>
        
        <div class="activities-grid">
            <div class="activity-item">
                <img src="https://images.unsplash.com/photo-1513151233558-d860c5398176?w=500&h=400&fit=crop" alt="Desain Klasik">
                <h3 class="activity-title">Desain Klasik</h3>
            </div>
            
            <div class="activity-item">
                <img src="https://images.unsplash.com/photo-1518898331595-0de1f86df0e3?w=500&h=400&fit=crop" alt="Lampu Hias">
                <h3 class="activity-title">Lampu Hias LED</h3>
            </div>
            
            <div class="activity-item">
                <img src="https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=500&h=400&fit=crop" alt="Kuda Cantik">
                <h3 class="activity-title">Kuda Warna-Warni</h3>
            </div>
            
            <div class="activity-item">
                <img src="https://images.unsplash.com/photo-1529310399831-ed472b81d589?w=500&h=400&fit=crop" alt="Musik Klasik">
                <h3 class="activity-title">Musik Klasik</h3>
            </div>
            
            <div class="activity-item">
                <img src="https://images.unsplash.com/photo-1511632765486-a01980e01a18?w=500&h=400&fit=crop" alt="Keamanan">
                <h3 class="activity-title">Sangat Aman</h3>
            </div>
            
            <div class="activity-item">
                <img src="https://images.unsplash.com/photo-1452421822248-d4c2b47f0c81?w=500&h=400&fit=crop" alt="Photo Spot">
                <h3 class="activity-title">Photo Friendly</h3>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <h2 class="cta-title">Ciptakan Kenangan Indah Bersama Keluarga</h2>
        <p class="cta-description">
            Rasakan keajaiban carousel yang tak lekang oleh waktu!
        </p>
        <a href="paket.php" class="cta-button">Pesan Tiket Sekarang</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>