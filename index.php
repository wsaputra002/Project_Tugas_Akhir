<?php include 'includes/header.php'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Lembah Hijau - Taman Wisata Keluarga</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&family=Quicksand:wght@400;500;600;700&display=swap"
    rel="stylesheet">
  <style>
    :root {
      --primary-green: #2d7a3e;
      --bright-green: #5cb85c;
      --lime: #9acd32;
      --sunshine: #ffd700;
      --sky-blue: #4fc3f7;
      --coral: #ff6b6b;
      --orange: #ff9800;
      --purple: #ab47bc;
      --cream: #fff8e1;
      --max-width: 1400px;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Quicksand', sans-serif;
      color: #333;
      background: var(--cream);
      line-height: 1.6;
      overflow-x: hidden;
    }

    .site-wrapper {
      max-width: var(--max-width);
      margin: 0 auto;
      padding: 0 20px;
    }

    /* ========== HERO SECTION ========== */
    .hero-section {
      position: relative;
      min-height: 100vh;
      display: flex;
      align-items: center;
      overflow: hidden;
    }

    .hero-slideshow {
      position: absolute;
      inset: 0;
      z-index: 0;
    }

    .hero-slide {
      position: absolute;
      inset: 0;
      opacity: 0;
      transition: opacity 1.5s ease-in-out;
    }

    .hero-slide.active {
      opacity: 1;
    }

    .hero-slide img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    /* Mobile responsive background */
    @media (max-width: 768px) {
      .hero-slide img {
        object-fit: cover;
        object-position: center center;
      }
    }

    .hero-overlay {
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.4);
      z-index: 1;
    }

    .hero-content {
      position: relative;
      z-index: 10;
      color: white;
      max-width: 1200px;
      padding: 2rem;
      margin-left: 5%;
      margin-top: 120px;
      animation: slideInLeft 1s ease-out;
    }

    @keyframes slideInLeft {
      from {
        opacity: 0;
        transform: translateX(-100px);
      }

      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    .hero-badge {
      display: inline-block;
      background: rgba(255, 255, 255, 0.2);
      backdrop-filter: blur(10px);
      padding: 0.8rem 2rem;
      border-radius: 50px;
      font-size: 1rem;
      font-weight: 600;
      margin-bottom: 2rem;
      border: 2px solid rgba(255, 255, 255, 0.3);
      animation: pulse 2s ease-in-out infinite;
    }

    @keyframes pulse {

      0%,
      100% {
        transform: scale(1);
      }

      50% {
        transform: scale(1.05);
      }
    }

    .hero-title {
      font-family: 'Fredoka', sans-serif;
      font-size: clamp(3rem, 7vw, 5.5rem);
      font-weight: 700;
      margin-bottom: 1.5rem;
      text-shadow: 4px 4px 8px rgba(0, 0, 0, 0.3);
      line-height: 1.1;
      letter-spacing: -2px;
      text-align: left;
    }

    .hero-title .highlight {
      color: var(--sunshine);
      position: relative;
      display: inline-block;
    }

    .hero-subtitle {
      font-size: clamp(1.1rem, 2.5vw, 1.6rem);
      margin-bottom: 3rem;
      opacity: 0.95;
      font-weight: 500;
      max-width: 700px;
      text-align: left;
      line-height: 1.8;
    }

    .hero-buttons {
      display: flex;
      gap: 1.5rem;
      flex-wrap: wrap;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      gap: 0.8rem;
      padding: 1.2rem 2.5rem;
      border-radius: 60px;
      font-family: 'Fredoka', sans-serif;
      font-weight: 600;
      font-size: 1.1rem;
      text-decoration: none;
      transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
      border: none;
      cursor: pointer;
      position: relative;
      overflow: hidden;
    }

    .btn::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.3);
      transform: translate(-50%, -50%);
      transition: width 0.6s, height 0.6s;
    }

    .btn:hover::before {
      width: 300px;
      height: 300px;
    }

    .btn span {
      position: relative;
      z-index: 1;
    }

    .btn-primary {
      background: linear-gradient(135deg, var(--sunshine) 0%, var(--orange) 100%);
      color: #333;
      box-shadow: 0 8px 30px rgba(255, 152, 0, 0.4);
    }

    .btn-primary:hover {
      transform: translateY(-5px) scale(1.05);
      box-shadow: 0 15px 40px rgba(255, 152, 0, 0.6);
    }

    .btn-secondary {
      background: rgba(255, 255, 255, 0.25);
      color: white;
      border: 3px solid white;
      backdrop-filter: blur(10px);
    }

    .btn-secondary:hover {
      background: white;
      color: var(--primary-green);
      transform: translateY(-5px);
    }

    /* ========== QUICK INFO CARDS ========== */
    .quick-info-section {
      margin-top: -80px;
      position: relative;
      z-index: 20;
      padding-bottom: 4rem;
    }

    .info-cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 2rem;
    }

    .info-card {
      background: white;
      border-radius: 25px;
      padding: 2rem;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
      display: flex;
      align-items: center;
      gap: 1.5rem;
      transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
      position: relative;
      overflow: hidden;
    }

    .info-card::before {
      content: '';
      position: absolute;
      top: -50%;
      right: -50%;
      width: 200%;
      height: 200%;
      background: linear-gradient(45deg, transparent, rgba(255, 215, 0, 0.1), transparent);
      transform: rotate(45deg);
      transition: all 0.6s;
    }

    .info-card:hover {
      transform: translateY(-10px) rotate(2deg);
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
    }

    .info-card:hover::before {
      top: -150%;
      right: -150%;
    }

    .info-icon {
      width: 80px;
      height: 80px;
      border-radius: 20px;
      display: grid;
      place-items: center;
      font-size: 2.5rem;
      flex-shrink: 0;
      position: relative;
      animation: bounce 2s ease-in-out infinite;
    }

    @keyframes bounce {

      0%,
      100% {
        transform: translateY(0);
      }

      50% {
        transform: translateY(-10px);
      }
    }

    .info-icon.green {
      background: linear-gradient(135deg, var(--lime), var(--bright-green));
      box-shadow: 0 8px 20px rgba(92, 184, 92, 0.3);
    }

    .info-icon.blue {
      background: linear-gradient(135deg, var(--sky-blue), #2196f3);
      box-shadow: 0 8px 20px rgba(79, 195, 247, 0.3);
    }

    .info-icon.orange {
      background: linear-gradient(135deg, var(--sunshine), var(--orange));
      box-shadow: 0 8px 20px rgba(255, 152, 0, 0.3);
    }

    .info-text h4 {
      font-family: 'Fredoka', sans-serif;
      font-size: 0.9rem;
      text-transform: uppercase;
      color: #999;
      font-weight: 600;
      margin-bottom: 0.3rem;
      letter-spacing: 1px;
    }

    .info-text p {
      font-size: 1.3rem;
      font-weight: 700;
      color: #333;
    }

    .info-text a {
      color: var(--primary-green);
      text-decoration: none;
      transition: color 0.3s;
    }

    .info-text a:hover {
      color: var(--bright-green);
    }

    /* ========== PROMO SLIDER (INSTAGRAM STYLE CARDS) ========== */
    .promo-section {
      padding: 5rem 0;
      /* Background bisa diganti dengan gambar */
      background: linear-gradient(180deg, var(--cream) 0%, #68a21c 100%);
      /* Uncomment baris di bawah untuk menggunakan gambar background */
      /* background-image: url('assets/images/Bg.jpg.jpg');
      */
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      position: relative;
      overflow: hidden;
    }

    /* Overlay untuk promo section jika menggunakan background image */
    .promo-section::before {
      content: '';
      position: absolute;
      inset: 0;
      /* Uncomment baris di bawah jika menggunakan background image untuk overlay gelap */
      /*background: rgba(255, 255, 255, 0.9);
      */ z-index: 0;
    }

    .promo-section>.site-wrapper {
      position: relative;
      z-index: 1;
    }

    .section-header {
      text-align: center;
      margin-bottom: 4rem;
    }

    .section-badge {
      display: inline-block;
      background: linear-gradient(135deg, var(--coral), var(--orange));
      color: white;
      padding: 0.6rem 1.5rem;
      border-radius: 30px;
      font-size: 0.9rem;
      font-weight: 600;
      margin-bottom: 1rem;
      box-shadow: 0 5px 15px rgba(255, 107, 107, 0.3);
    }

    .section-title {
      font-family: 'Fredoka', sans-serif;
      font-size: clamp(2.5rem, 5vw, 3.5rem);
      color: #333;
      font-weight: 700;
      margin-bottom: 1rem;
      line-height: 1.2;
    }

    .section-subtitle {
      font-size: 1.2rem;
      color: #666;
      max-width: 600px;
      margin: 0 auto;
    }

    .promo-slider-container {
      position: relative;
      padding: 0 60px;
      margin: 0 auto;
      max-width: 100%;
    }

    .promo-slider-wrapper {
      overflow: hidden;
      position: relative;
      width: 100%;
    }

    .promo-slider {
      display: flex;
      gap: 2rem;
      transition: transform 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
      width: fit-content;
    }

    .promo-card {
      width: 280px;
      flex-shrink: 0;
      position: relative;
      aspect-ratio: 3 / 4;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
      transition: all 0.4s ease;
      cursor: pointer;
    }

    .promo-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 25px 60px rgba(0, 0, 0, 0.25);
    }

    .promo-card img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.6s ease;
    }

    .promo-card:hover img {
      transform: scale(1.1);
    }

    .promo-overlay {
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      background: linear-gradient(to top, rgba(0, 0, 0, 0.8) 0%, transparent 100%);
      padding: 2rem 1.5rem 1.5rem;
      transform: translateY(0);
      transition: all 0.4s ease;
    }

    .promo-card:hover .promo-overlay {
      background: linear-gradient(to top, rgba(0, 0, 0, 0.9) 0%, rgba(0, 0, 0, 0.3) 100%);
    }

    .promo-badge {
      display: inline-block;
      background: linear-gradient(135deg, var(--coral), var(--orange));
      color: white;
      padding: 0.4rem 1rem;
      border-radius: 20px;
      font-size: 0.75rem;
      font-weight: 700;
      margin-bottom: 0.8rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .promo-title {
      font-family: 'Fredoka', sans-serif;
      color: white;
      font-size: 1.3rem;
      font-weight: 700;
      margin-bottom: 0.5rem;
      line-height: 1.3;
    }

    .promo-desc {
      color: rgba(255, 255, 255, 0.9);
      font-size: 0.9rem;
      line-height: 1.5;
    }

    .slider-arrow {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      width: 50px;
      height: 50px;
      border-radius: 50%;
      background: white;
      border: 2px solid rgba(0, 0, 0, 0.1);
      display: grid;
      place-items: center;
      cursor: pointer;
      transition: all 0.3s ease;
      z-index: 10;
      font-size: 1.5rem;
      color: #333;
      font-weight: bold;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
    }

    .slider-arrow:hover {
      background: var(--primary-green);
      color: white;
      transform: translateY(-50%) scale(1.1);
      box-shadow: 0 8px 25px rgba(45, 122, 62, 0.4);
    }

    .slider-arrow.disabled {
      opacity: 0.3;
      cursor: not-allowed;
      pointer-events: none;
    }

    .slider-arrow.prev {
      left: 0;
    }

    .slider-arrow.next {
      right: 0;
    }

    .slider-dots {
      display: flex;
      justify-content: center;
      gap: 0.8rem;
      margin-top: 2.5rem;
    }

    .slider-dot {
      width: 12px;
      height: 12px;
      border-radius: 50%;
      background: rgba(0, 0, 0, 0.2);
      border: 2px solid rgba(0, 0, 0, 0.3);
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .slider-dot.active {
      background: var(--primary-green);
      border-color: var(--primary-green);
      transform: scale(1.3);
    }

    /* ========== ZIGZAG ATTRACTIONS ========== */
    .attraction-section {
      padding: 5rem 0;
      /* Background bisa diganti dengan gambar */
      background: linear-gradient(180deg, var(--cream) 0%, #fca884 50%, var(--cream) 100%);
      /* Uncomment baris di bawah untuk menggunakan gambar background */
      background-image: url('assets/images/11.jpeg');
      */ */ background-size: cover;
      background-position: center;
      background-attachment: fixed;
      position: relative;
    }

    /* Overlay untuk attraction section jika menggunakan background image */
    .attraction-section::before {
      content: '';
      position: absolute;
      inset: 0;
      /* Uncomment baris di bawah jika menggunakan background image untuk overlay gelap */
      background: rgba(255, 255, 255, 0.90);
      */ z-index: 0;
    }

    .attraction-section>.site-wrapper {
      position: relative;
      z-index: 1;
    }

    .zigzag-item {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 4rem;
      align-items: center;
      margin: 4rem 0;
      padding: 3rem 0;
    }

    .zigzag-item.reverse {
      direction: rtl;
    }

    .zigzag-item.reverse>* {
      direction: ltr;
    }

    .zigzag-image {
      position: relative;
      border-radius: 30px;
      overflow: hidden;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
      height: 500px;
      transition: all 0.5s ease;
    }

    .zigzag-image:hover {
      transform: scale(1.05);
      box-shadow: 0 30px 80px rgba(0, 0, 0, 0.25);
    }

    .zigzag-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.6s ease;
    }

    .zigzag-image:hover img {
      transform: scale(1.1);
    }

    .zigzag-badge {
      position: absolute;
      top: 2rem;
      left: 2rem;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      color: #333;
      padding: 0.8rem 1.8rem;
      border-radius: 30px;
      font-family: 'Fredoka', sans-serif;
      font-weight: 700;
      font-size: 1rem;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
      z-index: 5;
    }

    .zigzag-content {
      padding: 2rem;
    }

    .zigzag-title {
      font-family: 'Fredoka', sans-serif;
      font-size: clamp(2rem, 4vw, 3rem);
      color: #333;
      font-weight: 700;
      margin-bottom: 1.5rem;
      line-height: 1.2;
    }

    .zigzag-description {
      font-size: 1.15rem;
      color: #555;
      line-height: 1.8;
      margin-bottom: 2rem;
    }

    .zigzag-features {
      display: grid;
      gap: 1rem;
      margin-bottom: 2.5rem;
    }

    .zigzag-feature-item {
      display: flex;
      align-items: center;
      gap: 1rem;
      font-size: 1.1rem;
      font-weight: 600;
      color: #333;
    }

    .feature-check {
      width: 32px;
      height: 32px;
      background: linear-gradient(135deg, var(--bright-green), var(--lime));
      color: white;
      border-radius: 50%;
      display: grid;
      place-items: center;
      font-size: 1rem;
      flex-shrink: 0;
    }

    .zigzag-btn {
      display: inline-flex;
      align-items: center;
      gap: 0.8rem;
      padding: 1.2rem 2.5rem;
      background: linear-gradient(135deg, var(--primary-green), var(--bright-green));
      color: white;
      border-radius: 50px;
      font-family: 'Fredoka', sans-serif;
      font-weight: 600;
      font-size: 1.1rem;
      text-decoration: none;
      transition: all 0.3s ease;
      box-shadow: 0 8px 25px rgba(45, 122, 62, 0.3);
    }

    .zigzag-btn:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 35px rgba(45, 122, 62, 0.5);
      gap: 1.2rem;
    }

    /* ========== FACILITIES ========== */
    .facilities-section {
      padding: 5rem 0;
      /* Background bisa diganti dengan gambar */
      background: linear-gradient(180deg, #68a21c  0%, var(--cream) 100%);
      /* Uncomment baris di bawah untuk menggunakan gambar background */
      /* background-image: url('assets/images/Bg.jpg');
      */
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      position: relative;
    }

    /* Overlay untuk facilities section jika menggunakan background image */
    .facilities-section::before {
      content: '';
      position: absolute;
      inset: 0;
      /* Uncomment baris di bawah jika menggunakan background image untuk overlay gelap */
      /*background: rgba(255, 255, 255, 0.9);
      */
      z-index: 0;
    }

    .facilities-section>.site-wrapper {
      position: relative;
      z-index: 1;
    }

    .facilities-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 3rem;
      margin-top: 3rem;
    }

    .facility-item {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      transition: transform 0.4s ease;
      cursor: pointer;
    }

    .facility-item:hover {
      transform: translateY(-20px);
    }

    .facility-circle {
      width: 200px;
      height: 200px;
      border-radius: 50%;
      overflow: hidden;
      margin-bottom: 1.5rem;
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
      transition: all 0.4s ease;
      border: 6px solid white;
      position: relative;
    }

    .facility-item:hover .facility-circle {
      box-shadow: 0 25px 60px rgba(0, 0, 0, 0.25);
      transform: scale(1.1) rotate(5deg);
      border-color: var(--sunshine);
    }

    .facility-circle img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.6s ease;
    }

    .facility-item:hover .facility-circle img {
      transform: scale(1.2) rotate(-5deg);
    }

    .facility-circle::after {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(135deg, rgba(45, 122, 62, 0.4), rgba(92, 184, 92, 0.3));
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    .facility-item:hover .facility-circle::after {
      opacity: 1;
    }

    .facility-name {
      font-family: 'Fredoka', sans-serif;
      font-size: 1.5rem;
      color: #333;
      font-weight: 700;
      margin-bottom: 0.8rem;
    }

    .facility-desc {
      color: #666;
      line-height: 1.6;
      margin-bottom: 1rem;
      max-width: 240px;
    }

    .facility-cta-wrapper {
      text-align: center;
      margin-top: 4rem;
    }

    .facility-cta-btn {
      display: inline-flex;
      align-items: center;
      gap: 0.8rem;
      padding: 1.2rem 3rem;
      background: linear-gradient(135deg, var(--primary-green), var(--bright-green));
      color: white;
      border-radius: 50px;
      font-family: 'Fredoka', sans-serif;
      font-weight: 600;
      font-size: 1.1rem;
      text-decoration: none;
      transition: all 0.3s ease;
      box-shadow: 0 8px 25px rgba(45, 122, 62, 0.3);
    }

    .facility-cta-btn:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 35px rgba(45, 122, 62, 0.5);
      gap: 1.2rem;
    }

    /* ========== WHATSAPP CTA ========== */
    .whatsapp-cta {
      position: fixed;
      bottom: 30px;
      right: 30px;
      width: 60px;
      height: 60px;
      background: linear-gradient(135deg, #25D366, #128C7E);
      color: white;
      border: none;
      border-radius: 50%;
      font-size: 2rem;
      cursor: pointer;
      box-shadow: 0 8px 25px rgba(37, 211, 102, 0.4);
      transition: all 0.3s ease;
      z-index: 1000;
      display: flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      animation: pulse-whatsapp 2s ease-in-out infinite;
    }

    @keyframes pulse-whatsapp {

      0%,
      100% {
        transform: scale(1);
        box-shadow: 0 8px 25px rgba(37, 211, 102, 0.4);
      }

      50% {
        transform: scale(1.1);
        box-shadow: 0 12px 35px rgba(37, 211, 102, 0.6);
      }
    }

    .whatsapp-cta:hover {
      transform: scale(1.15);
      box-shadow: 0 12px 35px rgba(37, 211, 102, 0.6);
    }

    /* ========== RESPONSIVE ========== */
    @media (max-width: 968px) {
      .hero-content {
        margin-top: 100px;
      }

      .zigzag-item {
        grid-template-columns: 1fr;
        gap: 2rem;
      }

      .zigzag-item.reverse {
        direction: ltr;
      }

      .zigzag-image {
        height: 400px;
      }

      .facilities-grid {
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 2rem;
      }

      .facility-circle {
        width: 160px;
        height: 160px;
      }

      .hero-content {
        margin-left: 0;
      }

      .promo-card {
        width: 240px;
      }

      .promo-slider-container {
        padding: 0 50px;
      }
    }

    @media (max-width: 640px) {
      .hero-section {
        min-height: 85vh;
      }

      .hero-content {
        margin-top: 80px;
      }

      .quick-info-section {
        margin-top: -40px;
      }

      .info-cards {
        grid-template-columns: 1fr;
        gap: 1.5rem;
      }

      .hero-title {
        font-size: 2.5rem;
      }

      .hero-buttons {
        flex-direction: column;
        gap: 1rem;
      }

      .btn {
        width: 100%;
        justify-content: center;
      }

      .facilities-grid {
        grid-template-columns: 1fr;
        gap: 2.5rem;
      }

      .facility-circle {
        width: 180px;
        height: 180px;
      }

      .zigzag-item {
        padding: 1.5rem 0;
        margin: 2rem 0;
      }

      .zigzag-content {
        padding: 1rem;
      }

      .zigzag-image {
        height: 350px;
      }

      .zigzag-title {
        font-size: 1.8rem;
      }

      .promo-card {
        width: 220px;
      }

      .promo-slider-container {
        padding: 0 40px;
      }

      .slider-arrow {
        width: 40px;
        height: 40px;
        font-size: 1.2rem;
      }

      .whatsapp-cta {
        width: 55px;
        height: 55px;
        font-size: 1.6rem;
        bottom: 20px;
        right: 20px;
      }
    }
  </style>
</head>

<body>

  <!-- ========== HERO SECTION ========== -->
  <section class="hero-section">
    <!-- Hero Slideshow Background -->
    <div class="hero-slideshow">
      <div class="hero-slide active">
        <img src="assets/images/1.jpg" alt="Lembah Hijau 1">
      </div>
      <div class="hero-slide">
        <img src="assets/images/2.png" alt="Lembah Hijau 2">
      </div>
      <div class="hero-slide">
        <img src="assets/images/5.jpg" alt="Lembah Hijau 3">
      </div>

      <div class="hero-slide">
        <img src="assets/images/8.jpg" alt="Lembah Hijau 3">
      </div>
      <div class="hero-slide">
        <img src="assets/images/9.jpg" alt="Lembah Hijau 3">
      </div>
    </div>

    <!-- Overlay -->
    <div class="hero-overlay"></div>

    <!-- Content -->
    <div class="hero-content">


      <h1 class="hero-title">
        Selamat <br>
        Datang di<br>
        <span class="highlight">Lembah Hijau</span>
      </h1>

      <p class="hero-subtitle">
        Petualangan seru menanti! Taman wisata keluarga terlengkap dengan satwa eksotis,
        waterboom spektakuler, dan fasilitas premium untuk liburan yang tak terlupakan
      </p>

      <div class="hero-buttons">

        <a href="#promo-section" class="btn btn-secondary" id="jelajahiBtn">
          <span> Jelajahi </span>
        </a>
      </div>
    </div>
  </section>



  <!-- ========== PROMO SLIDER ========== -->
  <section class="promo-section" id="promo-section">
    <div class="site-wrapper">
      <div class="section-header">

        <h2 class="section-title">Promo & Event Terbaru</h2>
        <p class="section-subtitle">Jangan lewatkan penawaran spesial dan event seru di Lembah Hijau!</p>
      </div>

      <div class="promo-slider-container">
        <div class="promo-slider-wrapper">
          <div class="promo-slider" id="promoSlider">
            <!-- Card 1 - Lembah Hijau Fest -->
            <div class="promo-card">
              <img src="assets/images/banner (1).jpg" alt="Lembah Hijau Fest 2026">

            </div>

            <!-- Card 2 - Promo Waterboom -->
            <div class="promo-card">
              <img src="assets/images/banner (2).jpg" alt="Promo Waterboom Ber-5">

            </div>

            <!-- Card 3 - Festival Imlek -->
            <div class="promo-card">
              <img src="assets/images/banner (3).jpg" alt="Festival Imlek">

            </div>

            <!-- Card 4 - Zumba Lembah Hijau Fest -->
            <div class="promo-card">
              <img src="assets/images/banner (4).jpg" alt="Zumba Fest">

            </div>

            <!-- Card 5 - Promo Desemberia -->
            <div class="promo-card">
              <img src="assets/images/banner (5).jpg" alt="Promo Desemberia">

            </div>

            <!-- Card 6 - Esports Championship -->
            <div class="promo-card">
              <img src="assets/images/banner (6).jpg" alt="Esports Championship">

            </div>
          </div>
        </div>

        <!-- Slider Navigation -->
        <div class="slider-arrow prev" onclick="slidePromo(-1)" id="prevArrow">‹</div>
        <div class="slider-arrow next" onclick="slidePromo(1)" id="nextArrow">›</div>
      </div>

      <!-- Slider Dots -->
      <div class="slider-dots" id="sliderDots"></div>
    </div>
  </section>

  <!-- ========== ZIGZAG ATTRACTIONS ========== -->
  <section class="attraction-section">
    <div class="site-wrapper">
      <div class="section-header">

        <h2 class="section-title">Jelajahi Keseruan Tanpa Batas</h2>
        <p class="section-subtitle">Dua destinasi utama yang wajib Anda kunjungi</p>
      </div>

      <!-- Taman Satwa - Gambar Kiri, Konten Kanan -->
      <div class="zigzag-item">
        <div class="zigzag-image">
          <img src="assets/images/satwa3.jpeg" alt="Taman Satwa">

        </div>
        <div class="zigzag-content">
          <h3 class="zigzag-title">Taman Satwa Edukatif</h3>
          <p class="zigzag-description">
            Bertemu langsung dengan lebih dari 100 spesies satwa dari seluruh dunia dalam
            habitat yang menyerupai alam aslinya. Pengalaman edukatif yang menyenangkan
            untuk seluruh keluarga dengan kesempatan feeding time dan berfoto bersama satwa!
          </p>

          <a href="taman-satwa.php" class="zigzag-btn">
            <span>Kunjungi Taman Satwa</span>
            <span>→</span>
          </a>
        </div>
      </div>

      <!-- Waterboom - Gambar Kanan, Konten Kiri -->
      <div class="zigzag-item reverse">
        <div class="zigzag-image">
          <img src="assets/images/waterboom.jpg" alt="Waterboom">

        </div>
        <div class="zigzag-content">
          <h3 class="zigzag-title">Waterboom Spektakuler</h3>
          <p class="zigzag-description">
            Rasakan sensasi bermain air yang mendebarkan dengan berbagai wahana waterboom
            paling seru se-Lampung! Dari kolam ombak yang menantang hingga seluncuran
            raksasa setinggi 15 meter dengan teknologi terkini dan standar keamanan internasional.
          </p>

          <a href="waterboom.php" class="zigzag-btn">
            <span>Lihat Wahana</span>
            <span>→</span>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- ========== FACILITIES ========== -->
  <section class="facilities-section">
    <div class="site-wrapper">
      <div class="section-header">

        <h2 class="section-title">Kenyamanan Anda Prioritas Kami</h2>
        <p class="section-subtitle">Lengkap dengan berbagai fasilitas pendukung</p>
      </div>

      <div class="facilities-grid">
        <div class="facility-item">
          <div class="facility-circle">
            <img src="assets/images/resto.jpg" alt="Restaurant">
          </div>
          <h3 class="facility-name">Restaurant</h3>
          <p class="facility-desc">Menu nusantara dan internasional dengan view menakjubkan</p>
        </div>

        <div class="facility-item">
          <div class="facility-circle">
            <img src="assets/images/villaa.png" alt="Penginapan">
          </div>
          <h3 class="facility-name">Penginapan</h3>
          <p class="facility-desc">Cottage dan villa nyaman untuk staycation keluarga</p>
        </div>

        <div class="facility-item">
          <div class="facility-circle">
            <img src="assets/images/meeting.jpg" alt="Meeting Room">
          </div>
          <h3 class="facility-name">Meeting Room</h3>
          <p class="facility-desc">Ruang meeting yg nyaman dan tenang untuk rapat</p>
        </div>

        <div class="facility-item">
          <div class="facility-circle">
            <img src="assets/images/meeting.jpg" alt="Meeting Room">
          </div>
          <h3 class="facility-name">Playground</h3>
          <p class="facility-desc">Area bermain anak dengan permainan edukatif</p>
        </div>
      </div>

      <div class="facility-cta-wrapper">
        <a href="fasilitas.php" class="facility-cta-btn">
          <span>Lihat Semua Fasilitas</span>
          <span>→</span>
        </a>
      </div>
    </div>
  </section>

  <!-- ========== WHATSAPP CTA ========== -->
  <a href="https://wa.me/6281234567890?text=Halo%20Lembah%20Hijau,%20saya%20ingin%20bertanya%20tentang..."
    class="whatsapp-cta" target="_blank" rel="noopener noreferrer" title="Hubungi kami via WhatsApp">
    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" viewBox="0 0 16 16">
      <path
        d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z" />
    </svg>
  </a>

  <script>
    // ========== HERO SLIDESHOW ==========
    let currentHeroSlide = 0;
    const heroSlides = document.querySelectorAll('.hero-slide');
    const totalHeroSlides = heroSlides.length;

    function changeHeroSlide() {
      heroSlides[currentHeroSlide].classList.remove('active');
      currentHeroSlide = (currentHeroSlide + 1) % totalHeroSlides;
      heroSlides[currentHeroSlide].classList.add('active');
    }

    // Auto change hero slide every 5 seconds
    setInterval(changeHeroSlide, 5000);

    // ========== SMOOTH SCROLL FOR JELAJAHI BUTTON ==========
    document.getElementById('jelajahiBtn').addEventListener('click', function (e) {
      e.preventDefault();
      const promoSection = document.getElementById('promo-section');
      promoSection.scrollIntoView({
        behavior: 'smooth',
        block: 'start'
      });
    });

    // ========== PROMO SLIDER - FIXED VERSION ==========
    let currentPromoSlide = 0;
    const promoSlider = document.getElementById('promoSlider');
    const promoCards = document.querySelectorAll('.promo-card');
    const totalPromoCards = promoCards.length;
    const prevArrow = document.getElementById('prevArrow');
    const nextArrow = document.getElementById('nextArrow');

    // Get card width dynamically
    function getCardWidth() {
      if (promoCards.length > 0) {
        const cardStyle = window.getComputedStyle(promoCards[0]);
        const cardWidth = parseFloat(cardStyle.width);
        const gap = 32; // 2rem = 32px
        return cardWidth + gap;
      }
      return 312; // fallback: 280px + 32px gap
    }

    // Calculate how many cards visible at once
    function getVisibleCards() {
      const wrapperWidth = document.querySelector('.promo-slider-wrapper').offsetWidth;
      const cardTotalWidth = getCardWidth();
      return Math.floor(wrapperWidth / cardTotalWidth);
    }

    // Create dots
    function createDots() {
      const dotsContainer = document.getElementById('sliderDots');
      dotsContainer.innerHTML = '';
      const visibleCards = getVisibleCards();
      const totalDots = Math.max(1, totalPromoCards - visibleCards + 1);

      for (let i = 0; i < totalDots; i++) {
        const dot = document.createElement('div');
        dot.className = 'slider-dot';
        if (i === 0) dot.classList.add('active');
        dot.onclick = () => goToPromoSlide(i);
        dotsContainer.appendChild(dot);
      }
    }

    function updatePromoSlider() {
      const slideWidth = getCardWidth();
      promoSlider.style.transform = `translateX(-${currentPromoSlide * slideWidth}px)`;

      // Update dots
      const dots = document.querySelectorAll('.slider-dot');
      dots.forEach((dot, index) => {
        dot.classList.toggle('active', index === currentPromoSlide);
      });

      // Update arrows
      const visibleCards = getVisibleCards();
      const maxSlide = Math.max(0, totalPromoCards - visibleCards);

      prevArrow.classList.toggle('disabled', currentPromoSlide === 0);
      nextArrow.classList.toggle('disabled', currentPromoSlide >= maxSlide);
    }

    function slidePromo(direction) {
      const visibleCards = getVisibleCards();
      const maxSlide = Math.max(0, totalPromoCards - visibleCards);

      currentPromoSlide += direction;
      currentPromoSlide = Math.max(0, Math.min(currentPromoSlide, maxSlide));

      updatePromoSlider();
    }

    function goToPromoSlide(index) {
      currentPromoSlide = index;
      updatePromoSlider();
    }

    // Auto slide promo
    let autoSlideInterval = setInterval(() => {
      const visibleCards = getVisibleCards();
      const maxSlide = Math.max(0, totalPromoCards - visibleCards);

      if (currentPromoSlide >= maxSlide) {
        currentPromoSlide = 0;
      } else {
        currentPromoSlide++;
      }
      updatePromoSlider();
    }, 4000);

    // Pause auto slide on hover
    const promoSection = document.querySelector('.promo-slider-container');
    promoSection.addEventListener('mouseenter', () => {
      clearInterval(autoSlideInterval);
    });

    promoSection.addEventListener('mouseleave', () => {
      autoSlideInterval = setInterval(() => {
        const visibleCards = getVisibleCards();
        const maxSlide = Math.max(0, totalPromoCards - visibleCards);

        if (currentPromoSlide >= maxSlide) {
          currentPromoSlide = 0;
        } else {
          currentPromoSlide++;
        }
        updatePromoSlider();
      }, 4000);
    });

    // Initialize on load
    window.addEventListener('load', () => {
      createDots();
      updatePromoSlider();
    });

    // Update on resize
    let resizeTimer;
    window.addEventListener('resize', () => {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(() => {
        createDots();
        currentPromoSlide = 0;
        updatePromoSlider();
      }, 250);
    });

    // ========== SCROLL ANIMATIONS ==========
    const observerOptions = {
      threshold: 0.1,
      rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.style.opacity = '1';
          entry.target.style.transform = 'translateY(0)';
        }
      });
    }, observerOptions);

    // Animate elements on scroll
    document.querySelectorAll('.info-card, .facility-item, .zigzag-item').forEach(el => {
      el.style.opacity = '0';
      el.style.transform = 'translateY(50px)';
      el.style.transition = 'all 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55)';
      observer.observe(el);
    });

    // ========== SMOOTH SCROLL FOR LINKS ==========
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      });
    });
  </script>
</body>

</html>
<?php include 'includes/footer.php'; ?>