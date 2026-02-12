<?php include 'includes/header.php'; ?>

<style>
    .hero-section {
        background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('assets/images/resto.jpg');
        background-size: cover;
        background-position: center;
        height: 450px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        color: white;
        text-align: center;
    }
    
    .hero-subtitle {
        font-size: 1.8rem;
        font-family: 'Brush Script MT', cursive;
        font-style: italic;
        color: #7ed957;
        margin-bottom: 10px;
        text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
    }
    
    .hero-section h1 {
        font-size: 5rem;
        font-weight: bold;
        text-shadow: 3px 3px 6px rgba(0,0,0,0.7);
        letter-spacing: 4px;
    }
    
    .content-section {
        padding: 70px 0;
        background-color: #f8f9fa;
    }
    
    .content-wrapper {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 15px;
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 40px;
    }
    
    .main-content {
        background: white;
        padding: 50px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    }
    
    .sidebar {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    
    .sidebar-image {
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.15);
        transition: transform 0.3s;
    }
    
    .sidebar-image:hover {
        transform: scale(1.03);
    }
    
    .sidebar-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .intro-text {
        font-size: 1.1rem;
        line-height: 1.9;
        color: #333;
        text-align: justify;
        margin-bottom: 30px;
    }
    
    .description-text {
        font-size: 1.05rem;
        line-height: 1.9;
        color: #444;
        text-align: justify;
        margin-bottom: 25px;
    }
    
    .restaurant-gallery {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 30px;
        margin: 40px 0;
    }
    
    .gallery-item {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.15);
        transition: all 0.3s;
    }
    
    .gallery-item:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.25);
    }
    
    .gallery-item img {
        width: 100%;
        height: 280px;
        object-fit: cover;
    }
    
    .gallery-caption {
        padding: 15px;
        background: #fff;
        text-align: center;
        font-size: 0.95rem;
        color: #555;
    }
    
    .cta-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 60px;
        border-radius: 15px;
        text-align: center;
        color: white;
        margin-top: 50px;
        grid-column: 1 / -1;
    }
    
    .cta-subtitle {
        font-size: 1.5rem;
        font-family: 'Brush Script MT', cursive;
        font-style: italic;
        margin-bottom: 15px;
        color: #7ed957;
    }
    
    .cta-title {
        font-size: 2.5rem;
        font-weight: bold;
        margin-bottom: 25px;
        text-transform: uppercase;
    }
    
    .cta-contact {
        font-size: 1.3rem;
        margin-top: 20px;
    }
    
    .cta-contact a {
        color: white;
        text-decoration: none;
        font-weight: bold;
        border-bottom: 2px solid white;
        padding-bottom: 3px;
        transition: all 0.3s;
    }
    
    .cta-contact a:hover {
        color: #7ed957;
        border-color: #7ed957;
    }
    
    @media (max-width: 992px) {
        .content-wrapper {
            grid-template-columns: 1fr;
        }
        
        .sidebar {
            flex-direction: row;
        }
        
        .restaurant-gallery {
            grid-template-columns: 1fr;
        }
    }
    
    @media (max-width: 768px) {
        .hero-section h1 {
            font-size: 3rem;
        }
        
        .hero-subtitle {
            font-size: 1.3rem;
        }
        
        .main-content {
            padding: 30px 20px;
        }
        
        .cta-section {
            padding: 40px 20px;
        }
        
        .cta-title {
            font-size: 1.8rem;
        }
        
        .sidebar {
            flex-direction: column;
        }
    }
</style>

<div class="hero-section">
    <p class="hero-subtitle">Lembah Hijau</p>
    <h1>RESTAURANT</h1>
</div>

<div class="content-section">
    <div class="content-wrapper">
        <div class="main-content">
            <p class="intro-text">
                Resto yang berada di lokasi Taman wisata dan Taman Satwa ini cukup luas dengan kapasitas sekitar 400 orang.
            </p>
            
            <p class="description-text">
                Lokasi resto ini berada tepat di samping area Taman Satwa. Dengan suasananya yang asri dan sejuk, santap kuliner di 
                tempat ini bakal makin terasa nyaman.
            </p>
            
            <p class="description-text">
                Sejumlah menu makanan dan minuman juga bisa Anda nikmati di Resto Lembah Hijau yang berada di Jalan Raden 
                Intan Kasuma Ratu, Sukadana Ham, Bandar Lampung, ini. Di antaranya ada sup ikan hingga nasi goreng ala Lembah 
                Hijau. Selain itu, juga ada hidangan seafood seperti udang, dan camit, hingga menu olahan ikan Gurame.
            </p>
            
            <p class="description-text">
                Selain tempatnya yang nyaman dan sejuk, ceria rasa menu kulinernya yang maknyus, area parkir di Resto ini pun 
                sangat luas. Tak cuma itu, tersantap kuliner disini juga membuat Anda dan keluarga bisa sekaliyus berwisata.
            </p>
            
            <div class="restaurant-gallery">
                <div class="gallery-item">
                    <img src="assets/images/resto.jpg" alt="Restaurant Indoor">
                    <div class="gallery-caption">
                        Tawarnya udara hingga tempat duduk tentara rapi di area depan Garden Resto Lembah Hijau
                    </div>
                </div>
                <div class="gallery-item">
                    <img src="assets/images/resto.jpg" alt="Restaurant Outdoor">
                    <div class="gallery-caption">
                        Anrirnya suasana di Garden Resto Lembah Hijau Lampung
                    </div>
                </div>
                <div class="gallery-item">
                    <img src="assets/images/resto.jpg" alt="Restaurant Interior">
                    <div class="gallery-caption">
                        Pengunjung saat menikmati kuliner di Garden Resto Lembah Hijau
                    </div>
                </div>
                <div class="gallery-item">
                    <img src="assets/images/resto.jpg" alt="Garden Area">
                    <div class="gallery-caption">
                        Pengunjung dapat bersantap kuliner sambil melihat satwa di Garden Resto Lembah Hijau
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Sidebar Images -->
        <div class="sidebar">
            <div class="sidebar-image" style="height: 300px;">
                <img src="assets/images/waterboom.jpg" alt="Waterboom">
            </div>
            <div class="sidebar-image" style="height: 300px;">
                <img src="assets/images/outbound.jpeg" alt="Outdoor Activity">
            </div>
        </div>
        
       
    </div>
</div>

<?php include 'includes/footer.php'; ?>