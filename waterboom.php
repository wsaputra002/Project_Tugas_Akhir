<?php include 'includes/header.php'; ?>

<style>
    .hero-section {
        background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('assets/images/waterboom.jpg');
        background-size: cover;
        background-position: center;
        height: 400px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        text-align: center;
    }
    
    .hero-section h1 {
        font-size: 4rem;
        font-weight: bold;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        letter-spacing: 3px;
    }
    
    .content-section {
        padding: 60px 0;
        background-color: #f8f9fa;
    }
    
    .content-wrapper {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 15px;
    }
    
    .info-card {
        background: white;
        padding: 40px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }
    
    .intro-text {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #333;
        text-align: justify;
        margin-bottom: 30px;
    }
    
    .description-text {
        font-size: 1rem;
        line-height: 1.8;
        color: #555;
        text-align: justify;
        margin-bottom: 25px;
    }
    
    .facilities-list {
        list-style: none;
        padding: 0;
        margin: 30px 0;
    }
    
    .facilities-list li {
        padding: 12px 0;
        padding-left: 30px;
        position: relative;
        font-size: 1.05rem;
        color: #333;
    }
    
    .facilities-list li:before {
        content: "✓";
        position: absolute;
        left: 0;
        color: #28a745;
        font-weight: bold;
        font-size: 1.3rem;
    }
    
    .image-gallery {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 30px;
    }
    
    .gallery-item {
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 3px 10px rgba(0,0,0,0.2);
        transition: transform 0.3s;
    }
    
    .gallery-item:hover {
        transform: translateY(-5px);
    }
    
    .gallery-item img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }
    
    .highlight-box {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 30px;
        border-radius: 10px;
        margin: 30px 0;
        text-align: center;
    }
    
    .highlight-box h3 {
        font-size: 1.8rem;
        margin-bottom: 15px;
    }
    
    .highlight-box p {
        font-size: 1.1rem;
        margin: 0;
    }
</style>

<div class="hero-section">
    <h1>WATERBOOM</h1>
</div>

<div class="content-section">
    <div class="content-wrapper">
        <div class="info-card">
            <h2 style="color: #333; margin-bottom: 25px; font-size: 2rem;">Tentang Waterboom Lembah Hijau</h2>
            
            <p class="intro-text">
                Sejak awal didirikan 14 April 2007 Taman Wisata Lembah Hijau menyajikan kolam renang waterboom sebagai salah satu 
                wahana andalan rekreasi bermuatan air. Kolam waterboom terdiri dari 5 buah kolam seluas 1.3 ha dengan kedalaman 50 
                cm sampai 150 cm, berbagaifasilitas pendukung disajikan di 5 kolam ini berbagai fasilitas tersebut adalah water splash, 
                gelas tumpah, kolam ares, water canon, spiral slide serta torpedo slide yang selia siap dapat memanajkan anda dan 
                keluarga dengan kebersinan dan debit air yang semilhasa terjaga sepanjang waktu karena sistem sirkulasi dan 
                penyaringan yang maksimal.
            </p>
            
            <div class="highlight-box">
                <h3>Luas Area: 1.3 Hektar</h3>
                <p>5 Kolam dengan berbagai kedalaman dari 50 cm - 150 cm</p>
            </div>
            
            <h3 style="color: #333; margin-top: 40px; margin-bottom: 20px; font-size: 1.6rem;">Lokasi dan Fasilitas</h3>
            <p class="description-text">
                Sebagai tempat wisata terkemuka di Lampung, Taman Wisata Lembah Hijau selain ingin memberikan yang terbaik 
                kepada pengunjungan. Salah satunya dilakukan dengan menghadirkan wahana Twins Boomerang, Rasakan sensasi 
                ketegangan luar biasa di wahana ini, dengan 2 jalur slide dengan sepanjang 160 m, dan tower setinggi 32 m. Lintasan 
                slide yang meliuk berbentuk terowongan spiral, turunan curam dan menukik naik di ujung lintasan benar-benar 
                membuat jantung anda berdebar.
            </p>
            
            <h3 style="color: #333; margin-top: 30px; margin-bottom: 15px; font-size: 1.5rem;">Wahana Utama:</h3>
            <ul class="facilities-list">
                <li>Twins Boomerang</li>
                <li>Torpedo Slide</li>
                <li>Spiral Slide</li>
                <li>Kolam Arus</li>
                <li>Water Splash</li>
                <li>Gelas Tumpah</li>
                <li>Water Canon</li>
            </ul>
            
            <div class="image-gallery">
                <div class="gallery-item">
                    <img src="assets/images/waterboom.jpg" alt="Waterboom Lembah Hijau">
                </div>
                <div class="gallery-item">
                    <img src="assets/images/hero.jpg" alt="Area Kolam">
                </div>
            </div>
        </div>
        
        <div class="info-card" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white;">
            <h3 style="font-size: 1.8rem; margin-bottom: 15px;">Sistem Sirkulasi Air Terjaga</h3>
            <p style="font-size: 1.1rem; line-height: 1.7;">
                Dengan sistem sirkulasi dan penyaringan yang maksimal, kebersihan dan debit air terjaga sepanjang waktu 
                untuk kenyamanan dan keamanan pengunjung.
            </p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>