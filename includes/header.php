<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lembah Hijau - Taman Wisata Keluarga Terbaik di Lampung</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js">
  </script>

  <link
    href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&family=Quicksand:wght@400;500;600;700&display=swap"
    rel="stylesheet">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Quicksand', sans-serif;
    }

    /* ============================================
       🌿 HEADER TRANSPARAN & BLUR
    ============================================ */
    .navbar {
      position: fixed;
      top: 0;
      width: 100%;
      background: transparent;
      z-index: 1000;
      transition: all 0.4s ease;
    }

    .navbar.scrolled {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .navbar .container {
      max-width: 1400px;
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 18px 40px;
      transition: padding 0.4s ease;
    }

    .navbar.scrolled .container {
      padding: 12px 40px;
    }

    /* Logo Section */
    .logo {
      display: flex;
      align-items: center;
      gap: 14px;
      text-decoration: none;
      transition: transform 0.3s ease;
    }

    .logo:hover {
      transform: translateY(-2px);
    }

    .logo img {
      height: 75px;
      width: auto;
      filter: drop-shadow(0 2px 10px rgba(255, 255, 255, 0.4));
      transition: all 0.3s ease;
    }

    .navbar.scrolled .logo img {
      height: 65px;
      filter: drop-shadow(0 2px 6px rgba(0, 0, 0, 0.1));
    }

    /* Navigation Links */
    .nav-links {
      display: flex;
      gap: 4px;
      align-items: center;
    }

    .nav-item {
      position: relative;
    }

    .nav-links a,
    .nav-item>span {
      text-decoration: none;
      color: #ffffff;
      font-family: 'Quicksand', sans-serif;
      font-weight: 600;
      font-size: 0.95rem;
      padding: 10px 20px;
      border-radius: 10px;
      transition: all 0.3s ease;
      position: relative;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 6px;
      text-shadow: 0 1px 4px rgba(0, 0, 0, 0.3);
    }

    .navbar.scrolled .nav-links a,
    .navbar.scrolled .nav-item>span {
      color: #374151;
      text-shadow: none;
    }

    .nav-links a:hover,
    .nav-item>span:hover {
      background: rgba(255, 255, 255, 0.25);
      backdrop-filter: blur(10px);
      transform: translateY(-2px);
    }

    .navbar.scrolled .nav-links a:hover,
    .navbar.scrolled .nav-item>span:hover {
      color: #2d7a3e;
      background: rgba(92, 184, 92, 0.15);
    }

    .nav-links a.active {
      color: #ffffff;
      background: rgba(45, 122, 62, 0.95);
      box-shadow: 0 4px 15px rgba(45, 122, 62, 0.4);
    }

    .navbar.scrolled .nav-links a.active {
      background: linear-gradient(135deg, #2d7a3e 0%, #5cb85c 100%);
      color: #ffffff;
      box-shadow: 0 4px 15px rgba(45, 122, 62, 0.3);
    }

    /* Dropdown Arrow */
    .dropdown-arrow {
      font-size: 0.65rem;
      transition: transform 0.3s ease;
      margin-left: 2px;
    }

    .nav-item:hover .dropdown-arrow {
      transform: rotate(180deg);
    }

    /* Dropdown Menu */
    .dropdown-menu {
      position: absolute;
      top: calc(100% + 10px);
      left: 0;
      background: rgba(255, 255, 255, 0.98);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border-radius: 14px;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
      border: 1px solid rgba(255, 255, 255, 0.3);
      min-width: 240px;
      opacity: 0;
      visibility: hidden;
      transform: translateY(-10px);
      transition: all 0.3s ease;
      overflow: hidden;
    }

    .nav-item:hover .dropdown-menu {
      opacity: 1;
      visibility: visible;
      transform: translateY(0);
    }

    .dropdown-menu a {
      display: block;
      padding: 14px 22px;
      color: #374151;
      text-shadow: none;
      border-radius: 0;
      transition: all 0.3s ease;
      font-weight: 600;
    }

    .dropdown-menu a:hover {
      background: #f0fdf4;
      color: #2d7a3e;
      padding-left: 28px;
    }

    .dropdown-menu a:not(:last-child) {
      border-bottom: 1px solid rgba(0, 0, 0, 0.06);
    }

    /* Mobile Menu Toggle */
    .menu-toggle {
      display: none;
      flex-direction: column;
      gap: 5px;
      cursor: pointer;
      padding: 8px;
      z-index: 1001;
    }

    .menu-toggle span {
      width: 30px;
      height: 3px;
      background: #ffffff;
      border-radius: 3px;
      transition: all 0.3s ease;
    }

    .navbar.scrolled .menu-toggle span {
      background: #2d7a3e;
    }

    .menu-toggle.active span:nth-child(1) {
      transform: rotate(45deg) translate(8px, 8px);
    }

    .menu-toggle.active span:nth-child(2) {
      opacity: 0;
    }

    .menu-toggle.active span:nth-child(3) {
      transform: rotate(-45deg) translate(7px, -7px);
    }

    /* ============================================
       📱 RESPONSIVE DESIGN
    ============================================ */
    @media (max-width: 968px) {
      .navbar .container {
        padding: 14px 24px;
      }

      .logo img {
        height: 65px;
      }

      .navbar.scrolled .logo img {
        height: 55px;
      }

      .nav-links {
        position: fixed;
        top: 0;
        right: -100%;
        width: 300px;
        height: 100vh;
        background: rgba(45, 122, 62, 0.98);
        backdrop-filter: blur(20px);
        flex-direction: column;
        padding: 90px 28px 28px;
        box-shadow: -4px 0 25px rgba(0, 0, 0, 0.2);
        transition: right 0.4s ease;
        align-items: stretch;
        gap: 6px;
        overflow-y: auto;
      }

      .nav-links.show {
        right: 0;
      }

      .nav-links a,
      .nav-item>span {
        padding: 15px 22px;
        border-radius: 12px;
        color: #ffffff !important;
        text-shadow: none;
        font-size: 1rem;
      }

      .nav-item {
        width: 100%;
      }

      .dropdown-menu {
        position: static;
        opacity: 1;
        visibility: visible;
        transform: none;
        background: rgba(0, 0, 0, 0.2);
        margin-top: 8px;
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
        border: none;
        box-shadow: none;
      }

      .nav-item.active .dropdown-menu {
        max-height: 600px;
      }

      .dropdown-menu a {
        color: rgba(255, 255, 255, 0.95) !important;
        padding: 12px 22px;
      }

      .dropdown-menu a:hover {
        background: rgba(255, 255, 255, 0.15);
        padding-left: 28px;
      }

      .menu-toggle {
        display: flex;
      }
    }

    @media (max-width: 640px) {
      .navbar .container {
        padding: 12px 20px;
      }

      .logo img {
        height: 55px;
      }

      .navbar.scrolled .logo img {
        height: 48px;
      }

      .nav-links {
        width: 280px;
        padding: 80px 24px 24px;
      }
    }
  </style>
</head>

<body>

  <?php
  $current_page = basename($_SERVER['PHP_SELF']);
  ?>

  <!-- ============================================
     HEADER SECTION
  ============================================ -->
  <header class="navbar" id="navbar">
    <div class="container">
      <a href="index.php" class="logo">
        <img src="assets/images/LEMBAH HIJAU.png" alt="Logo Lembah Hijau">
      </a>

      <nav class="nav-links" id="navLinks">
        <a href="index.php" class="<?= ($current_page == 'index.php') ? 'active' : '' ?>">Beranda</a>
        <a href="tentang.php" class="<?= ($current_page == 'tentang.php') ? 'active' : '' ?>">Profil</a>
        <a href="Destinasi.php" class="<?= ($current_page == 'tentang.php') ? 'active' : '' ?>">Wahana&Atraksi</a>
        <a href="taman-satwa.php" class="<?= ($current_page == 'taman-satwa.php') ? 'active' : '' ?>">Taman Satwa</a>

        <!-- Dropdown Fasilitas -->
        <div class="nav-item" id="fasilitasDropdown">
          <span>
            Fasilitas
            <span class="dropdown-arrow">▼</span>
          </span>
          <div class="dropdown-menu">
            <a href="meetingroom.php">Meeting Room</a>
            <a href="restaurant.php">Restaurant</a>
            <a href="cottage.php">Penginapan/Cottage</a>
          </div>
        </div>

        <a href="galeri.php" class="<?= ($current_page == 'galeri.php') ? 'active' : '' ?>">Galeri</a>

        <!-- Dropdown Informasi -->
        <div class="nav-item" id="informasiDropdown">
          <span>
            Informasi
            <span class="dropdown-arrow">▼</span>
          </span>
          <div class="dropdown-menu">
            <a href="hubungi.php">Kontak Kami</a>
            <a href="paket.php">Paket & Harga</a>
            <a href="news.php">Berita</a>
          </div>
        </div>
      </nav>

      <!-- Mobile Menu Toggle Button -->
      <div class="menu-toggle" id="menuToggle">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  </header>

  <script>
    // Toggle Mobile Menu
    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.getElementById('navLinks');

    menuToggle.addEventListener('click', function (event) {
      event.stopPropagation();
      navLinks.classList.toggle('show');
      menuToggle.classList.toggle('active');
    });

    // Close menu when clicking outside
    document.addEventListener('click', function (event) {
      const isClickInsideNav = navLinks.contains(event.target);
      const isClickOnToggle = menuToggle.contains(event.target);

      if (!isClickInsideNav && !isClickOnToggle && navLinks.classList.contains('show')) {
        navLinks.classList.remove('show');
        menuToggle.classList.remove('active');
      }
    });

    // Navbar scroll effect - TRANSPARAN & BLUR
    window.addEventListener('scroll', function () {
      const navbar = document.getElementById('navbar');
      if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });

    // Close mobile menu on link click
    document.querySelectorAll('.nav-links a').forEach(link => {
      link.addEventListener('click', function () {
        if (window.innerWidth <= 968) {
          navLinks.classList.remove('show');
          menuToggle.classList.remove('active');
        }
      });
    });

    // Mobile dropdown toggle
    if (window.innerWidth <= 968) {
      document.querySelectorAll('.nav-item > span').forEach(item => {
        item.addEventListener('click', function (e) {
          e.stopPropagation();
          const parent = this.parentElement;

          // Close other dropdowns
          document.querySelectorAll('.nav-item').forEach(navItem => {
            if (navItem !== parent) {
              navItem.classList.remove('active');
            }
          });

          // Toggle current dropdown
          parent.classList.toggle('active');
        });
      });
    }

    // Update mobile dropdown behavior on window resize
    window.addEventListener('resize', function () {
      if (window.innerWidth > 968) {
        document.querySelectorAll('.nav-item').forEach(item => {
          item.classList.remove('active');
        });
        navLinks.classList.remove('show');
        menuToggle.classList.remove('active');
      } else {
        // Re-attach mobile dropdown listeners
        document.querySelectorAll('.nav-item > span').forEach(item => {
          item.addEventListener('click', function (e) {
            e.stopPropagation();
            const parent = this.parentElement;
            document.querySelectorAll('.nav-item').forEach(navItem => {
              if (navItem !== parent) {
                navItem.classList.remove('active');
              }
            });
            parent.classList.toggle('active');
          });
        });
      }
    });
  </script>



</body>

</html>