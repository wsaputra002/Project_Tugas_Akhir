<?php include 'includes/header.php'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Taman Satwa - Lembah Hijau</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&family=Quicksand:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js"></script>
    <style>
        :root {
            --primary-green: #2d7a3e;
            --bright-green: #5cb85c;
            --lime: #9acd32;
            --sunshine: #ffd700;
            --coral: #ff6b6b;
            --cream: #fff8e1;
            --dark-green: #1a4d2e;
            --max-width: 1200px;
            --spacing-xs: 0.5rem;
            --spacing-sm: 1rem;
            --spacing-md: 1.5rem;
            --spacing-lg: 2rem;
            --spacing-xl: 3rem;
            --spacing-2xl: 4rem;
            --border-radius-sm: 12px;
            --border-radius-md: 20px;
            --border-radius-lg: 30px;
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.08);
            --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.12);
            --shadow-lg: 0 16px 48px rgba(0, 0, 0, 0.16);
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
            padding: 0 var(--spacing-lg);
        }

        model-viewer::part(default-progress-bar) {
            display: none;
        }

        /* ========== HERO SECTION ========== */
        .hero-section {
            position: relative;
            height: 70vh;
            min-height: 450px;
            max-height: 600px;
            display: flex;
            align-items: center;
            overflow: hidden;
            margin-top: 0;
        }

        .hero-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
        }

        .hero-background img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center center;
        }

        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, rgba(29, 77, 46, 0.92) 0%, rgba(45, 122, 62, 0.75) 45%, rgba(92, 184, 92, 0.35) 100%);
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            color: white;
            padding: var(--spacing-xl);
            padding-top: calc(var(--spacing-xl) + 60px);
            max-width: 750px;
            margin-left: 5%;
            animation: heroFadeIn 1s ease-out;
        }

        @keyframes heroFadeIn {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .hero-title {
            font-family: 'Fredoka', sans-serif;
            font-size: clamp(2.5rem, 6vw, 4.5rem);
            font-weight: 700;
            margin-bottom: var(--spacing-md);
            line-height: 1.15;
            text-shadow: 3px 3px 12px rgba(0, 0, 0, 0.5);
            text-align: left;
        }

        .hero-description {
            font-size: clamp(1rem, 2vw, 1.15rem);
            line-height: 1.8;
            opacity: 0.97;
            text-align: left;
            max-width: 650px;
            text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.3);
        }

        .hero-scroll {
            position: absolute;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 2;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {

            0%,
            100% {
                transform: translateX(-50%) translateY(0);
            }

            50% {
                transform: translateX(-50%) translateY(-10px);
            }
        }

        .hero-scroll-icon {
            width: 30px;
            height: 50px;
            border: 3px solid white;
            border-radius: 25px;
            position: relative;
            opacity: 0.85;
        }

        .hero-scroll-icon::before {
            content: '';
            position: absolute;
            top: 10px;
            left: 50%;
            transform: translateX(-50%);
            width: 6px;
            height: 6px;
            background: white;
            border-radius: 50%;
            animation: scrollDot 2s infinite;
        }

        @keyframes scrollDot {
            0% {
                top: 10px;
                opacity: 1;
            }

            100% {
                top: 30px;
                opacity: 0;
            }
        }

        /* ========== SECTION ========== */
        .section {
            padding: var(--spacing-2xl) 0;
            position: relative;
        }

        .section-bg-green {
            background: linear-gradient(180deg, #e8f5e9 0%, #c8e6c9 100%);
        }

        .section-bg-image {
            background-image: url('assets/images/satwa3.jpeg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            position: relative;
        }

        .section-bg-image::before {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(255, 255, 255, 0.92);
            z-index: 0;
        }

        .section-bg-image>* {
            position: relative;
            z-index: 1;
        }

        /* ========== SECTION HEADER ========== */
        .section-header {
            text-align: center;
            margin-bottom: var(--spacing-xl);
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }

        .section-title {
            font-family: 'Fredoka', sans-serif;
            font-size: clamp(1.8rem, 4vw, 2.5rem);
            color: var(--dark-green);
            font-weight: 700;
            margin-bottom: var(--spacing-sm);
            line-height: 1.2;
        }

        .section-subtitle {
            font-size: 1rem;
            color: #666;
            line-height: 1.6;
        }

        /* ========== SLIDER CONTAINER ========== */
        .slider-section {
            margin-top: var(--spacing-xl);
            position: relative;
        }

        .slider-wrapper {
            position: relative;
            overflow: hidden;
            background: white;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-lg);
            max-width: 1000px;
            margin: 0 auto;
        }

        .slider-container {
            display: flex;
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .slide {
            min-width: 100%;
            display: grid;
            grid-template-columns: 400px 1fr;
            min-height: 500px;
        }

        /* ========== LEFT SIDE - GALLERY ========== */
        .slide-gallery {
            background: #f8f9fa;
            display: flex;
            flex-direction: column;
            padding: var(--spacing-lg);
            gap: var(--spacing-md);
        }

        .gallery-main {
            flex: 1;
            border-radius: var(--border-radius-md);
            overflow: hidden;
            background: #e9ecef;
            position: relative;
            cursor: pointer;
            max-height: 320px;
        }

        .gallery-main img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .gallery-main:hover img {
            transform: scale(1.05);
        }

        .gallery-thumbnails {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: var(--spacing-sm);
        }

        .gallery-thumb {
            aspect-ratio: 1;
            border-radius: var(--border-radius-sm);
            overflow: hidden;
            cursor: pointer;
            border: 3px solid transparent;
            transition: all 0.3s ease;
            position: relative;
        }

        .gallery-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .gallery-thumb:hover {
            border-color: var(--bright-green);
        }

        .gallery-thumb.active {
            border-color: var(--bright-green);
            box-shadow: 0 0 0 2px var(--lime);
        }

        /* 3D Thumbnail */
        .gallery-thumb.thumb-3d {
            background: linear-gradient(135deg, var(--bright-green), var(--lime));
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 0.3rem;
            border: 3px solid var(--bright-green);
        }

        .gallery-thumb.thumb-3d:hover {
            background: linear-gradient(135deg, var(--lime), var(--sunshine));
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(92, 184, 92, 0.4);
        }

        .thumb-3d-icon {
            font-size: 1.5rem;
            animation: rotate3d 3s ease-in-out infinite;
        }

        @keyframes rotate3d {

            0%,
            100% {
                transform: rotateY(0deg);
            }

            50% {
                transform: rotateY(180deg);
            }
        }

        .thumb-3d-text {
            font-family: 'Fredoka', sans-serif;
            font-size: 0.65rem;
            font-weight: 700;
            color: white;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* ========== RIGHT SIDE - INFO ========== */
        .slide-info {
            padding: var(--spacing-lg) var(--spacing-xl);
            display: flex;
            flex-direction: column;
            gap: var(--spacing-md);
            overflow-y: auto;
            max-height: 500px;
        }

        .slide-header {
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: var(--spacing-md);
        }

        .slide-title {
            font-family: 'Fredoka', sans-serif;
            font-size: 1.8rem;
            color: var(--dark-green);
            font-weight: 700;
            margin-bottom: 0.3rem;
            line-height: 1.2;
        }

        .slide-latin {
            font-size: 0.9rem;
            color: #999;
            font-style: italic;
            margin-bottom: var(--spacing-sm);
        }

        .status-badge {
            display: inline-block;
            background: linear-gradient(135deg, var(--coral), #e74c3c);
            color: white;
            padding: 0.35rem 0.9rem;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .slide-content {
            color: #555;
            font-size: 0.9rem;
            line-height: 1.8;
            text-align: justify;
        }

        .slide-content p {
            margin-bottom: 1rem;
        }

        .slide-content p:last-child {
            margin-bottom: 0;
        }

        /* Read More Functionality */
        .slide-content.collapsed {
            max-height: 150px;
            overflow: hidden;
            position: relative;
        }

        .slide-content.collapsed::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 50px;
            background: linear-gradient(to bottom, transparent, white);
        }

        .read-more-btn {
            display: none;
            background: var(--bright-green);
            color: white;
            border: none;
            padding: 0.6rem 1.5rem;
            border-radius: 25px;
            font-family: 'Quicksand', sans-serif;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            margin-top: var(--spacing-sm);
            transition: all 0.3s ease;
        }

        .read-more-btn:hover {
            background: var(--dark-green);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(45, 122, 62, 0.3);
        }

        /* ========== SLIDER NAVIGATION ========== */
        .slider-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 100%;
            display: flex;
            justify-content: space-between;
            padding: 0 var(--spacing-md);
            pointer-events: none;
            z-index: 10;
        }

        .slider-arrow {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.95);
            border: 2px solid var(--bright-green);
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            color: var(--dark-green);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
            pointer-events: all;
            font-weight: bold;
        }

        .slider-arrow:hover {
            background: var(--bright-green);
            color: white;
            transform: scale(1.15);
            box-shadow: 0 6px 20px rgba(92, 184, 92, 0.4);
        }

        .slider-arrow:disabled {
            opacity: 0.4;
            cursor: not-allowed;
            border-color: #ccc;
        }

        .slider-arrow:disabled:hover {
            background: rgba(255, 255, 255, 0.95);
            color: var(--dark-green);
            transform: scale(1);
        }

        /* ========== SLIDER DOTS ========== */
        .slider-dots {
            display: flex;
            justify-content: center;
            gap: var(--spacing-sm);
            padding: var(--spacing-lg) 0;
        }

        .slider-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            border: 2px solid var(--bright-green);
            background: transparent;
            cursor: pointer;
            transition: all 0.3s ease;
            padding: 0;
        }

        .slider-dot.active {
            background: var(--bright-green);
            width: 32px;
            border-radius: 6px;
        }

        /* ========== 3D MODAL ========== */
        .modal-3d {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.95);
            z-index: 9999;
            align-items: center;
            justify-content: center;
        }

        .modal-3d.active {
            display: flex;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .modal-content-3d {
            width: 100%;
            height: 100%;
            position: relative;
            display: flex;
            flex-direction: column;
        }

        .modal-header-3d {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: var(--spacing-lg);
            background: linear-gradient(180deg, rgba(0, 0, 0, 0.8) 0%, transparent 100%);
            z-index: 10;
        }

        .modal-title-3d {
            font-family: 'Fredoka', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            margin: 0;
        }

        .modal-close-3d {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 1.8rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .modal-close-3d:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: rotate(90deg);
        }

        .model-viewer-fullscreen {
            width: 100%;
            height: 100%;
            background: #000;
        }

        model-viewer {
            width: 100%;
            height: 100%;
        }

        .modal-controls {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: var(--spacing-lg);
            background: linear-gradient(0deg, rgba(0, 0, 0, 0.8) 0%, transparent 100%);
            color: white;
            text-align: center;
            font-size: 0.9rem;
            z-index: 10;
        }

        /* ========== EXPLORE SECTION ========== */
        .explore-section {
            margin-top: var(--spacing-2xl);
        }

        .explore-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: var(--spacing-lg);
            margin-top: var(--spacing-xl);
        }

        .explore-card {
            position: relative;
            border-radius: var(--border-radius-md);
            overflow: hidden;
            height: 400px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-md);
        }

        .explore-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.7) 0%, transparent 70%);
            z-index: 1;
            transition: all 0.3s ease;
        }

        .explore-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
        }

        .explore-card:hover::before {
            background: linear-gradient(to top, rgba(45, 122, 62, 0.85) 0%, rgba(45, 122, 62, 0.3) 70%);
        }

        .explore-image {
            position: absolute;
            inset: 0;
        }

        .explore-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .explore-card:hover .explore-image img {
            transform: scale(1.08);
        }

        .explore-content {
            position: absolute;
            inset: 0;
            z-index: 2;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: var(--spacing-lg);
        }

        .explore-title {
            font-family: 'Fredoka', sans-serif;
            font-size: 1.4rem;
            color: white;
            font-weight: 700;
            margin-bottom: 0.5rem;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.3);
        }

        .explore-desc {
            color: rgba(255, 255, 255, 0.95);
            font-size: 0.9rem;
            line-height: 1.5;
        }

        /* ========== MAP SECTION ========== */
        .map-section {
            margin-top: var(--spacing-2xl);
        }

        .map-image-wrapper {
            margin-top: var(--spacing-lg);
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
            text-align: center;
        }

        .map-image {
            width: 100%;
            max-width: 100%;
            height: auto;
            border-radius: var(--border-radius-md);
            box-shadow: var(--shadow-md);
        }

        /* ========== WHATSAPP FAB ========== */
        .whatsapp-fab {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #25D366, #128C7E);
            color: white;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            box-shadow: 0 6px 20px rgba(37, 211, 102, 0.4);
            transition: all 0.3s ease;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .whatsapp-fab:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 24px rgba(37, 211, 102, 0.5);
        }

        .whatsapp-fab svg {
            width: 32px;
            height: 32px;
        }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 1024px) {
            .hero-content {
                margin-left: 3%;
            }

            .slide {
                grid-template-columns: 380px 1fr;
                min-height: 480px;
            }

            .slide-info {
                max-height: 480px;
            }

            .gallery-main {
                max-height: 280px;
            }
        }

        @media (max-width: 768px) {
            .site-wrapper {
                padding: 0 var(--spacing-md);
            }

            .section {
                padding: var(--spacing-xl) 0;
            }

            .hero-section {
                height: 60vh;
                min-height: 400px;
            }

            .hero-content {
                padding: var(--spacing-md);
                padding-top: calc(var(--spacing-md) + 40px);
                margin-left: 0;
                text-align: center;
            }

            .hero-title,
            .hero-description {
                text-align: center;
            }

            .hero-description {
                max-width: 100%;
                font-size: 0.95rem;
            }

            .section-header {
                padding-top: 0;
                margin-bottom: var(--spacing-lg);
            }

            .section-title {
                font-size: 1.6rem;
            }

            .section-subtitle {
                font-size: 0.9rem;
            }

            .slide {
                grid-template-columns: 1fr;
                min-height: auto;
            }

            .slide-gallery {
                min-height: 280px;
                padding: var(--spacing-md);
            }

            .gallery-main {
                max-height: 200px;
            }

            .gallery-thumbnails {
                gap: 0.4rem;
            }

            .slide-info {
                max-height: none;
                padding: var(--spacing-md);
            }

            .slide-title {
                font-size: 1.4rem;
            }

            .slide-latin {
                font-size: 0.8rem;
            }

            .slide-content {
                font-size: 0.85rem;
            }

            /* Show Read More Button on Mobile */
            .slide-content.collapsed {
                max-height: 120px;
            }

            .read-more-btn {
                display: inline-block;
            }

            .slider-arrow {
                width: 45px;
                height: 45px;
                font-size: 1.4rem;
                background: rgba(255, 255, 255, 0.98);
                border-width: 2px;
            }

            .slider-nav {
                padding: 0 0.5rem;
            }

            .slider-dots {
                padding: var(--spacing-md) 0;
            }

            .explore-grid {
                grid-template-columns: 1fr;
                gap: var(--spacing-md);
            }

            .explore-card {
                height: 320px;
            }

            .explore-content {
                padding: var(--spacing-md);
            }

            .explore-title {
                font-size: 1.2rem;
            }

            .explore-desc {
                font-size: 0.85rem;
            }

            .map-image-wrapper {
                padding: 0 var(--spacing-sm);
            }

            .section-bg-image {
                background-attachment: scroll;
            }
        }

        @media (max-width: 480px) {
            .hero-section {
                height: 55vh;
                min-height: 350px;
            }

            .hero-title {
                font-size: 2rem;
                margin-bottom: var(--spacing-sm);
            }

            .hero-description {
                font-size: 0.9rem;
            }

            .section-title {
                font-size: 1.4rem;
            }

            .slide-gallery {
                min-height: 250px;
            }

            .gallery-main {
                max-height: 180px;
            }

            .slide-title {
                font-size: 1.3rem;
            }

            .slide-content {
                font-size: 0.8rem;
            }

            .slide-content.collapsed {
                max-height: 100px;
            }

            .read-more-btn {
                padding: 0.5rem 1.2rem;
                font-size: 0.8rem;
            }

            .slider-arrow {
                width: 40px;
                height: 40px;
                font-size: 1.3rem;
            }

            .whatsapp-fab {
                width: 54px;
                height: 54px;
                bottom: 20px;
                right: 20px;
            }

            .whatsapp-fab svg {
                width: 28px;
                height: 28px;
            }

            .thumb-3d-icon {
                font-size: 1.2rem;
            }

            .thumb-3d-text {
                font-size: 0.55rem;
            }

            .explore-card {
                height: 280px;
            }

            .explore-title {
                font-size: 1.1rem;
            }

            .modal-title-3d {
                font-size: 1.2rem;
            }

            .modal-controls {
                font-size: 0.75rem;
                padding: var(--spacing-sm);
            }
        }

        /* ========== ANIMATIONS ========== */
        .fade-in-up {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease;
        }

        .fade-in-up.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>

<body>

    <!-- ========== HERO SECTION ========== -->
    <section class="hero-section">
        <div class="hero-background">
            <img src="assets/images/satwa3.jpeg" alt="Lembah Hijau Wildlife" loading="eager">
        </div>
        <div class="hero-overlay"></div>

        <div class="hero-content">
            <h1 class="hero-title">Jelajahi Satwa Endemik Sumatera</h1>
            <p class="hero-description">
                Temukan keindahan dan keunikan satwa langka endemik Sumatera melalui pengalaman interaktif dengan galeri
                foto, informasi lengkap, dan model 3D yang memukau
            </p>
        </div>

        <div class="hero-scroll">
            <div class="hero-scroll-icon"></div>
        </div>
    </section>

    <!-- ========== SATWA SECTION ========== -->
    <section class="section section-bg-green" id="satwa-section">
        <div class="site-wrapper">
            <div class="section-header fade-in-up">
                <h2 class="section-title">3 Satwa Endemik Sumatera</h2>
                <p class="section-subtitle">
                    Kenali satwa langka endemik Sumatera lebih dekat melalui galeri foto dan model 3D interaktif
                </p>
            </div>

            <!-- ========== SLIDER ========== -->
            <div class="slider-section fade-in-up">
                <div class="slider-wrapper">

                    <!-- Slider Container -->
                    <div class="slider-container" id="sliderContainer">

                        <!-- SLIDE 1: GAJAH SUMATERA -->
                        <div class="slide">
                            <!-- Left: Gallery -->
                            <div class="slide-gallery">
                                <div class="gallery-main" onclick="nextSlideImage(0)">
                                    <img src="assets/images/satwa3.jpeg" alt="Gajah Sumatera" id="slideImg0">
                                </div>
                                <div class="gallery-thumbnails" id="thumbs0"></div>
                            </div>

                            <!-- Right: Info -->
                            <div class="slide-info">
                                <div class="slide-header">
                                    <h2 class="slide-title">Gajah Sumatera</h2>
                                    <p class="slide-latin">Elephas maximus sumatranus</p>
                                    <span class="status-badge">Critically Endangered</span>
                                </div>

                                <div class="slide-content collapsed" id="content0">
                                    <p>Gajah Sumatera adalah subspesies gajah Asia terkecil yang hanya ditemukan di
                                        Pulau Sumatera dengan populasi sekitar 2,400-2,800 individu. Mereka memiliki
                                        peran vital dalam ekosistem hutan tropis sebagai arsitek hutan yang membantu
                                        penyebaran biji-bijian dan membuka jalur di hutan lebat.</p>

                                    <p>Gajah dewasa memiliki tinggi 2-3.2 meter dengan berat mencapai 2,000-4,000 kg.
                                        Sebagai herbivora, mereka mengonsumsi daun, rumput, dan buah-buahan dalam jumlah
                                        besar setiap harinya. Habitat alami mereka adalah hutan hujan tropis Sumatera,
                                        dimana mereka dapat hidup hingga 60-70 tahun di alam liar.</p>

                                    <p>Ancaman utama terhadap keberadaan mereka adalah deforestasi dan konflik dengan
                                        manusia akibat penyempitan habitat. Status konservasi mereka saat ini adalah
                                        Critically Endangered menurut IUCN, yang menunjukkan urgensi tinggi untuk
                                        perlindungan dan pelestarian spesies ini.</p>
                                </div>
                                <button class="read-more-btn" onclick="toggleReadMore(0)">Lihat Selengkapnya</button>
                            </div>
                        </div>

                        <!-- SLIDE 2: HARIMAU SUMATERA -->
                        <div class="slide">
                            <div class="slide-gallery">
                                <div class="gallery-main" onclick="next SlideImage(1)">
                                    <img src="assets/images/satwa.jpeg" alt="Harimau Sumatera" id="slideImg1">
                                </div>
                                <div class="gallery-thumbnails" id="thumbs1"></div>
                            </div>

                            <div class="slide-info">
                                <div class="slide-header">
                                    <h2 class="slide-title">Harimau Sumatera</h2>
                                    <p class="slide-latin">Panthera tigris sumatrae</p>
                                    <span class="status-badge">Critically Endangered</span>
                                </div>

                                <div class="slide-content collapsed" id="content1">
                                    <p>Harimau Sumatera adalah subspesies harimau terkecil yang masih hidup dan
                                        merupakan satu-satunya harimau yang tersisa di Indonesia dengan populasi sekitar
                                        400-500 individu. Sebagai predator puncak, mereka berperan krusial dalam menjaga
                                        keseimbangan ekosistem dengan mengontrol populasi herbivora di hutan hujan
                                        tropis Sumatera.</p>

                                    <p>Harimau jantan memiliki panjang tubuh 2.2-2.5 meter (termasuk ekor) dengan berat
                                        100-140 kg, sementara betina lebih kecil dengan berat 75-110 kg. Sebagai
                                        karnivora, mereka berburu rusa, babi hutan, dan mamalia menengah lainnya. Usia
                                        harapan hidup mereka di alam liar mencapai 15-20 tahun.</p>

                                    <p>Ciri khas harimau Sumatera adalah corak belang yang lebih rapat dan gelap
                                        dibanding subspesies lainnya, serta adanya selaput di antara jari-jari kaki yang
                                        membantu mereka berenang. Status Critically Endangered menjadikan upaya
                                        konservasi dan anti-perburuan liar sangat mendesak untuk kelangsungan spesies
                                        ini.</p>
                                </div>
                                <button class="read-more-btn" onclick="toggleReadMore(1)">Lihat Selengkapnya</button>
                            </div>
                        </div>

                        <!-- SLIDE 3: ORANGUTAN SUMATERA -->
                        <div class="slide">
                            <div class="slide-gallery">
                                <div class="gallery-main" onclick="nextSlideImage(2)">
                                    <img src="assets/images/satwa3.jpeg" alt="Orangutan Sumatera" id="slideImg2">
                                </div>
                                <div class="gallery-thumbnails" id="thumbs2"></div>
                            </div>

                            <div class="slide-info">
                                <div class="slide-header">
                                    <h2 class="slide-title">Orangutan Sumatera</h2>
                                    <p class="slide-latin">Pongo abelii</p>
                                    <span class="status-badge">Critically Endangered</span>
                                </div>

                                <div class="slide-content collapsed" id="content2">
                                    <p>Orangutan Sumatera adalah salah satu dari tiga spesies orangutan dan hanya
                                        ditemukan di hutan hujan Sumatera Utara dengan populasi sekitar 14,600 individu.
                                        Mereka adalah kera besar yang paling arboreal (hidup di pohon) dan memiliki
                                        kecerdasan luar biasa dalam menggunakan alat untuk mencari makanan dan membuat
                                        sarang tidur di pepohonan.</p>

                                    <p>Orangutan jantan dewasa memiliki berat 50-90 kg dengan tinggi 1.4-1.5 meter saat
                                        berdiri tegak, sementara betina berukuran lebih kecil dengan berat 30-50 kg.
                                        Sebagai omnivora, diet utama mereka adalah buah-buahan (terutama durian dan
                                        ara), daun muda, kulit kayu, dan kadang serangga. Mereka dapat hidup hingga
                                        30-40 tahun di habitat alaminya.</p>

                                    <p>Orangutan Sumatera memiliki wajah yang lebih lonjong dan bulu yang lebih panjang
                                        dibanding orangutan Kalimantan. Ancaman terbesar mereka adalah kehilangan
                                        habitat akibat konversi hutan untuk perkebunan dan pemukiman. Status Critically
                                        Endangered mengharuskan perlindungan ketat terhadap habitat mereka dan program
                                        rehabilitasi untuk individu yang diselamatkan dari perdagangan ilegal.</p>
                                </div>
                                <button class="read-more-btn" onclick="toggleReadMore(2)">Lihat Selengkapnya</button>
                            </div>
                        </div>

                    </div>

                    <!-- Navigation Arrows -->
                    <div class="slider-nav">
                        <button class="slider-arrow" id="prevBtn" onclick="changeSlide(-1)">‹</button>
                        <button class="slider-arrow" id="nextBtn" onclick="changeSlide(1)">›</button>
                    </div>

                </div>

                <!-- Dots Navigation -->
                <div class="slider-dots" id="sliderDots"></div>
            </div>

        </div>
    </section>

    <!-- ========== 3D MODAL ========== -->
    <div class="modal-3d" id="modal3D">
        <div class="modal-content-3d">
            <div class="modal-header-3d">
                <h3 class="modal-title-3d" id="modalTitle">Model 3D Interaktif</h3>
                <button class="modal-close-3d" onclick="close3DModal()">×</button>
            </div>

            <div class="model-viewer-fullscreen">
                <model-viewer id="modelViewer" camera-controls auto-rotate rotation-per-second="15deg"
                    shadow-intensity="1" exposure="1" environment-image="neutral" ar
                    ar-modes="webxr scene-viewer quick-look" alt="Model 3D Satwa">
                </model-viewer>
            </div>

            <div class="modal-controls">
                <p>Drag untuk memutar • Scroll untuk zoom • Pinch untuk mobile</p>
            </div>
        </div>
    </div>

    <!-- ========== EXPLORE SECTION ========== -->
    <section class="section section-bg-image explore-section">
        <div class="site-wrapper">
            <div class="section-header fade-in-up">
                <h2 class="section-title">Explore Atraksi Lainnya</h2>
                <p class="section-subtitle">
                    Jelajahi berbagai area menarik lainnya di Lembah Hijau
                </p>
            </div>

            <div class="explore-grid">
                <article class="explore-card fade-in-up">
                    <div class="explore-image">
                        <img src="assets/images/satwa.jpeg" alt="Taman Burung" loading="lazy">
                    </div>
                    <div class="explore-content">
                        <h3 class="explore-title">Taman Burung</h3>
                        <p class="explore-desc">Koleksi 50+ spesies burung eksotis dari Indonesia dan mancanegara</p>
                    </div>
                </article>

                <article class="explore-card fade-in-up">
                    <div class="explore-image">
                        <img src="assets/images/satwa3.jpeg" alt="Area Gajah" loading="lazy">
                    </div>
                    <div class="explore-content">
                        <h3 class="explore-title">Area Gajah</h3>
                        <p class="explore-desc">Berinteraksi langsung dengan gajah dalam habitat yang luas</p>
                    </div>
                </article>

                <article class="explore-card fade-in-up">
                    <div class="explore-image">
                        <img src="assets/images/bg1.jpg" alt="Flybird Show" loading="lazy">
                    </div>
                    <div class="explore-content">
                        <h3 class="explore-title">Flybird Show</h3>
                        <p class="explore-desc">Pertunjukan spektakuler burung dengan teknologi lampu LED</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- ========== MAP SECTION ========== -->
    <section class="section section-bg-green map-section">
        <div class="site-wrapper">
            <div class="section-header fade-in-up">
                <h2 class="section-title">Peta Denah Kawasan</h2>
                <p class="section-subtitle">
                    Lihat denah lengkap kawasan Lembah Hijau
                </p>
            </div>

            <div class="map-image-wrapper fade-in-up">
                <img src="assets/images/denah.png" alt="Peta Denah Lembah Hijau" class="map-image" loading="lazy"
                    onerror="this.src='https://via.placeholder.com/800x500/2d7a3e/ffffff?text=Peta+Denah+Lembah+Hijau'">
            </div>
        </div>
    </section>

    <!-- ========== WHATSAPP FAB ========== -->
    <a href="https://wa.me/6281234567890?text=Halo%20Lembah%20Hijau,%20saya%20ingin%20bertanya%20tentang%20Taman%20Satwa"
        class="whatsapp-fab" target="_blank" rel="noopener noreferrer" aria-label="Hubungi via WhatsApp">
        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16">
            <path
                d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z" />
        </svg>
    </a>

    <script>
        // ========== DATA ========== 
        const slideImages = [
            ['assets/images/satwa3.jpeg', 'assets/images/satwa3.jpeg', 'assets/images/satwa.jpeg'],
            ['assets/images/satwa.jpeg', 'assets/images/satwa.jpeg', 'assets/images/satwa3.jpeg'],
            ['assets/images/satwa3.jpeg', 'assets/images/satwa3.jpeg', 'assets/images/satwa.jpeg']
        ];

        const animalModels = [
            { name: 'Gajah Sumatera', model: 'assets/models/gajah.glb' },
            { name: 'Harimau Sumatera', model: 'assets/models/harimau.glb' },
            { name: 'Orangutan Sumatera', model: 'assets/models/orangutan.glb' }
        ];

        let currentSlide = 0;
        let currentImageIndex = [0, 0, 0];

        // ========== SMOOTH SCROLL ========== 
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

        // ========== READ MORE TOGGLE ========== 
        function toggleReadMore(slideIndex) {
            const content = document.getElementById(`content${slideIndex}`);
            const btn = event.target;

            if (content.classList.contains('collapsed')) {
                content.classList.remove('collapsed');
                btn.textContent = 'Sembunyikan';
            } else {
                content.classList.add('collapsed');
                btn.textContent = 'Lihat Selengkapnya';
            }
        }

        // ========== INITIALIZE ========== 
        function init() {
            initThumbnails();
            initDots();
            updateSlider();
            checkMobileReadMore();
        }

        // Check if mobile and apply read more
        function checkMobileReadMore() {
            if (window.innerWidth <= 768) {
                // Content already has 'collapsed' class in HTML
                // Buttons already visible via CSS
            } else {
                // Remove collapsed on desktop
                document.querySelectorAll('.slide-content').forEach(content => {
                    content.classList.remove('collapsed');
                });
            }
        }

        // Re-check on resize
        window.addEventListener('resize', checkMobileReadMore);

        // ========== THUMBNAILS ========== 
        function initThumbnails() {
            slideImages.forEach((images, slideIdx) => {
                const container = document.getElementById(`thumbs${slideIdx}`);

                // Add image thumbnails
                images.forEach((img, imgIdx) => {
                    const thumb = document.createElement('div');
                    thumb.className = `gallery-thumb ${imgIdx === 0 ? 'active' : ''}`;
                    thumb.innerHTML = `<img src="${img}" alt="Thumbnail ${imgIdx + 1}">`;
                    thumb.onclick = () => changeSlideImage(slideIdx, imgIdx);
                    container.appendChild(thumb);
                });

                // Add 3D thumbnail (4th thumbnail)
                const thumb3D = document.createElement('div');
                thumb3D.className = 'gallery-thumb thumb-3d';
                thumb3D.innerHTML = `
          <div class="thumb-3d-icon">🎯</div>
          <div class="thumb-3d-text">Model 3D</div>
        `;
                thumb3D.onclick = () => open3DModal(slideIdx);
                container.appendChild(thumb3D);
            });
        }

        // ========== DOTS ========== 
        function initDots() {
            const container = document.getElementById('sliderDots');
            for (let i = 0; i < 3; i++) {
                const dot = document.createElement('button');
                dot.className = `slider-dot ${i === 0 ? 'active' : ''}`;
                dot.onclick = () => goToSlide(i);
                dot.setAttribute('aria-label', `Go to slide ${i + 1}`);
                container.appendChild(dot);
            }
        }

        // ========== CHANGE SLIDE ========== 
        function changeSlide(direction) {
            currentSlide += direction;
            if (currentSlide < 0) currentSlide = 0;
            if (currentSlide > 2) currentSlide = 2;
            updateSlider();
        }

        function goToSlide(index) {
            currentSlide = index;
            updateSlider();
        }

        function updateSlider() {
            const container = document.getElementById('sliderContainer');
            const dots = document.querySelectorAll('.slider-dot');

            container.style.transform = `translateX(-${currentSlide * 100}%)`;

            dots.forEach((dot, i) => {
                dot.className = `slider-dot ${i === currentSlide ? 'active' : ''}`;
            });

            // Update arrow states
            document.getElementById('prevBtn').disabled = currentSlide === 0;
            document.getElementById('nextBtn').disabled = currentSlide === 2;
        }

        // ========== CHANGE IMAGE IN SLIDE ========== 
        function changeSlideImage(slideIdx, imgIdx) {
            const img = document.getElementById(`slideImg${slideIdx}`);
            const thumbs = document.querySelectorAll(`#thumbs${slideIdx} .gallery-thumb:not(.thumb-3d)`);

            img.src = slideImages[slideIdx][imgIdx];
            currentImageIndex[slideIdx] = imgIdx;

            thumbs.forEach((thumb, i) => {
                thumb.className = `gallery-thumb ${i === imgIdx ? 'active' : ''}`;
            });
        }

        function nextSlideImage(slideIdx) {
            const nextIdx = (currentImageIndex[slideIdx] + 1) % slideImages[slideIdx].length;
            changeSlideImage(slideIdx, nextIdx);
        }

        // ========== 3D MODAL ========== 
        function open3DModal(slideIdx) {
            const modal = document.getElementById('modal3D');
            const modalTitle = document.getElementById('modalTitle');
            const modelViewer = document.getElementById('modelViewer');
            const data = animalModels[slideIdx];

            modalTitle.textContent = `Model 3D - ${data.name}`;
            modelViewer.setAttribute('src', data.model);
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function close3DModal() {
            const modal = document.getElementById('modal3D');
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        // Close on ESC
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') close3DModal();
            if (e.key === 'ArrowLeft') changeSlide(-1);
            if (e.key === 'ArrowRight') changeSlide(1);
        });

        // Close on backdrop
        document.getElementById('modal3D').addEventListener('click', (e) => {
            if (e.target.id === 'modal3D') close3DModal();
        });

        // ========== SCROLL ANIMATIONS ========== 
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) entry.target.classList.add('visible');
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

        document.querySelectorAll('.fade-in-up').forEach(el => observer.observe(el));

        // ========== INIT ========== 
        init();
    </script>

</body>

</html>
<?php include 'includes/footer.php'; ?>