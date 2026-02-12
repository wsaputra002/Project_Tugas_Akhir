<?php include 'includes/header.php'; ?>

<style>
    .hero-section {
        background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('assets/images/outbound.jpeg');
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
        font-size: 4.5rem;
        font-weight: bold;
        text-shadow: 3px 3px 6px rgba(0,0,0,0.7);
        letter-spacing: 4px;
    }
    
    .content-section {
        padding: 70px 0;
        background-color: #f5f5f5;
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
    
    .activity-section {
        margin-bottom: 45px;
    }
    
    .activity-title {
        font-size: 1.6rem;
        color: #2c3e50;
        margin-bottom: 20px;
        font-weight: bold;
        border-left: 5px solid #7ed957;
        padding-left: 15px;
    }
    
    .activity-description {
        font-size: 1.05rem;
        line-height: 1.9;
        color: #444;
        text-align: justify;
        margin-bottom: 20px;
    }
    
    .gallery-section {
        margin-top: 60px;
        padding: 50px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    }
    
    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
        margin-top: 30px;
    }
    
    .gallery-item {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        transition: all 0.3s;
    }
    
    .gallery-item:hover {
        transform: translateY(-8px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.25);
    }
    
    .gallery-item img {
        width: 100%;
        height: 250px;
        object-fit: cover;
    }
    
    @media (max-width: 992px) {
        .content-wrapper {
            grid-template-columns: 1fr;
        }
        
        .sidebar {
            flex-direction: row;
        }
        
        .gallery-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    
    @media (max-width: 768px) {
        .hero-section h1 {
            font-size: 2.5rem;
        }
        
        .hero-subtitle {
            font-size: 1.3rem;
        }
        
        .main-content {
            padding: 30px 20px;
        }
        
        .gallery-grid {
            grid-template-columns: 1fr;
        }
        
        .sidebar {
            flex-direction: column;
        }
    }
</style>

<div class="hero-section">
    <p class="hero-subtitle">Lembah Hijau</p>
    <h1>OUTDOOR ACTIVITY</h1>
</div>

<div class="content-section">
    <div class="content-wrapper">
        <div class="main-content">
            <!-- Outbound Training Center -->
            <div class="activity-section">
                <h2 class="activity-title">Outbound Training Center</h2>
                <p class="activity-description">
                    Mendukung program pelatihan outbound seperti team building. Outing berdasarkan experiential learning, company gathering, 
                    outdoor leadership program, achievement motivation training dan lain-lain melalui games-games menantang dan tentu saja berbau 
                    petualang. Serta rasakan suatu astu fasilitas outbound yang kami miliki yaitu flying fox dengan sensasi meluncur dari ketinggian 30 
                    m didukung kapasitas tim yang berpengalaman, anda tidak ada lagi alasan untuk mencoba wahana ini.
                </p>
            </div>
            
            <!-- Outbound Kids & Childrens Playground -->
            <div class="activity-section">
                <h2 class="activity-title">Outbound Kids & Childrens Playground</h2>
                <p class="activity-description">
                    Kegiatan belajar di alam terbuka menaditkan kegiatan yang sangat menarik bagi anak yang bara akan memulai masuki kegiatan 
                    belajar. Konsep belajar sambil bermain menjadikan seorang anak akan lebih dapat bisa menerima pelajaran dengan menyenangkan 
                    sehingga seorang anak dapat lebih mudah menerima pelajaran. Upaya Membangun sumber daya manusia harus dibangun sejak awal 
                    seorang anak mendapatkan pendidikan, untuk itu usaha yang bangus terlebih dahulu adalah membangun karakter yang tangguh, 
                    berbudt pekerti luhur, bertanggung jawab, berdisiplin dan mandiri.
                </p>
            </div>
            
            <!-- Camping Ground -->
            <div class="activity-section">
                <h2 class="activity-title">Camping Ground</h2>
                <p class="activity-description">
                    Jangan sia-siakan suasana kebersamaan anda dengan rekan atau kelompok sepagi terlupakan dimalam hari, fasilitas camping 
                    ground seluas 1 ha yang terletak hanya beberapa langkah dari pintu masuk taman wisata lembah hijau ini bisa menjadi bagian anda 
                    berpetualang; ditaman wisata lembah hijau, tak perlu khawatir untuk memulahkan anda kami telah siagkan 20 unit tenda dome dan 
                    perlengkapan api unggun untuk menambah semangaatnya suasana kebersamaan anda dimalam hari.
                </p>
            </div>
            
            <!-- Paint ball & Air Soft Guns -->
            <div class="activity-section">
                <h2 class="activity-title">Paint ball & Air Soft Guns</h2>
                <p class="activity-description">
                    Untuk melihih sebuah kerja sama tim yang bisa ditandikan tak ada salahnya jika anda mencoba fasilits world game menggunakan 
                    air soft guns dengan peralapat sebanyak 10 tempat untuk 2 tim, selain menaiki kemahiran menagar scenartis bertingat secara tim 
                    permainan ini juga dijamin dapat memberikan keceriaan tersendiri dusta pengettiya aktivitas sehat-hari.
                </p>
            </div>
        </div>
        
        <!-- Sidebar Images -->
        <div class="sidebar">
            <div class="sidebar-image" style="height: 300px;">
                <img src="assets/images/outbound.jpeg" alt="Outdoor Activity">
            </div>
            <div class="sidebar-image" style="height: 300px;">
                <img src="assets/images/waterboom.jpg" alt="Waterboom">
            </div>
        </div>
    </div>
    
    <!-- Gallery Section -->
    <div class="content-wrapper">
        <div class="gallery-section" style="grid-column: 1 / -1;">
            <div class="gallery-grid">
                <div class="gallery-item">
                    <img src="assets/images/outbound.jpeg" alt="Outbound 1">
                </div>
                <div class="gallery-item">
                    <img src="assets/images/outbound.jpeg" alt="Outbound 2">
                </div>
                <div class="gallery-item">
                    <img src="assets/images/outbound.jpeg" alt="Outbound 3">
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>