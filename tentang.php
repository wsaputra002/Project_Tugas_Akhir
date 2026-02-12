<?php include 'includes/header.php'; ?>

<style>
  /* === RESET & BASE === */
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(180deg, #f9fff9 0%, #e8f5e9 100%);
    color: #333;
    overflow-x: hidden;
  }

  /* === HERO SECTION === */
  .about-hero {
    position: relative;
    background: linear-gradient(rgba(20, 83, 45, 0.85), rgba(45, 106, 79, 0.85)),
      url('assets/images/banner-tentang.jpg') center/cover no-repeat fixed;
    color: #fff;
    text-align: center;
    padding: 150px 20px 110px;
    overflow: hidden;
  }

  .about-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.08)" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,112C672,96,768,96,864,112C960,128,1056,160,1152,160C1248,160,1344,128,1392,112L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
    background-size: cover;
    opacity: 0.3;
  }

  .about-hero-content {
    position: relative;
    z-index: 2;
    animation: fadeInDown 1s ease;
  }

  .about-hero h1 {
    font-size: 3.8rem;
    font-weight: 800;
    margin-bottom: 20px;
    text-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
    letter-spacing: -1px;
  }

  .about-hero p {
    font-size: 1.3rem;
    opacity: 0.95;
    max-width: 800px;
    margin: 0 auto 30px;
    line-height: 1.7;
    font-weight: 300;
  }

  .hero-badges {
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
    margin-top: 30px;
  }

  .hero-badge {
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(10px);
    padding: 12px 28px;
    border-radius: 50px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    font-weight: 600;
    font-size: 1rem;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: all 0.3s ease;
  }

  .hero-badge:hover {
    background: rgba(255, 255, 255, 0.25);
    transform: translateY(-3px);
  }

  /* === STATS BAR === */
  .stats-bar {
    max-width: 1200px;
    margin: -60px auto 80px;
    padding: 0 20px;
    position: relative;
    z-index: 10;
  }

  .stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 25px;
    background: white;
    padding: 40px 35px;
    border-radius: 24px;
    box-shadow: 0 15px 50px rgba(0, 0, 0, 0.15);
  }

  .stat-item {
    text-align: center;
    padding: 15px;
    border-radius: 16px;
    transition: all 0.3s ease;
  }

  .stat-item:hover {
    background: linear-gradient(135deg, #f0fdf4, #dcfce7);
    transform: translateY(-5px);
  }

  .stat-number {
    font-size: 2.8rem;
    font-weight: 800;
    color: #1f5d32;
    margin-bottom: 8px;
    display: block;
  }

  .stat-label {
    font-size: 1rem;
    color: #666;
    font-weight: 500;
  }

  .stat-icon {
    font-size: 2.5rem;
    margin-bottom: 10px;
    filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
  }

  /* === ABOUT SECTION === */
  .about-section {
    padding: 80px 20px;
    max-width: 1200px;
    margin: auto;
  }

  .about-content {
    display: grid;
    grid-template-columns: 1.2fr 1fr;
    gap: 60px;
    align-items: center;
    margin-bottom: 80px;
  }

  .about-content.reverse {
    grid-template-columns: 1fr 1.2fr;
  }

  .about-text h2 {
    font-size: 2.5rem;
    color: #1f5d32;
    margin-bottom: 20px;
    font-weight: 800;
    line-height: 1.2;
    position: relative;
    display: inline-block;
  }

  .about-text h2::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 0;
    width: 80px;
    height: 4px;
    background: linear-gradient(135deg, #1f5d32, #267f42);
    border-radius: 2px;
  }

  .about-text p {
    line-height: 1.9;
    color: #555;
    font-size: 1.05rem;
    margin-bottom: 20px;
    text-align: justify;
  }

  .about-text strong {
    color: #1f5d32;
    font-weight: 700;
  }

  .about-features {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-top: 30px;
  }

  .feature-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 15px;
    background: #f0fdf4;
    border-radius: 12px;
    border-left: 4px solid #1f5d32;
    transition: all 0.3s ease;
  }

  .feature-item:hover {
    background: #dcfce7;
    transform: translateX(5px);
  }

  .feature-icon {
    font-size: 1.8rem;
    flex-shrink: 0;
  }

  .feature-text {
    font-size: 0.95rem;
    color: #333;
    font-weight: 600;
  }

  .about-image {
    position: relative;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 15px 50px rgba(0, 0, 0, 0.15);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  }

  .about-image::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(31, 93, 50, 0.3), transparent);
    z-index: 1;
    opacity: 0;
    transition: opacity 0.4s ease;
  }

  .about-image:hover::before {
    opacity: 1;
  }

  .about-image:hover {
    transform: translateY(-10px);
    box-shadow: 0 25px 70px rgba(0, 0, 0, 0.2);
  }

  .about-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.4s ease;
  }

  .about-image:hover img {
    transform: scale(1.08);
  }

  .image-badge {
    position: absolute;
    bottom: 20px;
    right: 20px;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    padding: 15px 25px;
    border-radius: 50px;
    z-index: 2;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
  }

  .image-badge strong {
    color: #1f5d32;
    font-size: 1.1rem;
    font-weight: 800;
  }

  /* === STRUKTUR ORGANISASI (MODERN STYLE) === */
  .org-section {
    background: linear-gradient(135deg, #f0fdf4 0%, #ffffff 50%, #f0fdf4 100%);
    padding: 80px 20px;
    margin: 80px 0;
    position: relative;
    overflow: hidden;
  }

  .org-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image:
      radial-gradient(circle at 20% 30%, rgba(31, 93, 50, 0.05) 0%, transparent 40%),
      radial-gradient(circle at 80% 70%, rgba(38, 127, 66, 0.05) 0%, transparent 40%);
  }

  .org-header {
    text-align: center;
    margin-bottom: 60px;
    position: relative;
    z-index: 2;
  }

  .org-header h2 {
    font-size: 2.8rem;
    color: #1f5d32;
    font-weight: 800;
    margin-bottom: 15px;
    display: inline-block;
    position: relative;
  }

  .org-header h2::after {
    content: '';
    position: absolute;
    bottom: -15px;
    left: 50%;
    transform: translateX(-50%);
    width: 100px;
    height: 4px;
    background: linear-gradient(135deg, #1f5d32, #267f42);
    border-radius: 2px;
  }

  .org-header p {
    color: #666;
    font-size: 1.15rem;
    max-width: 600px;
    margin: 25px auto 0;
    line-height: 1.6;
  }

  .org-container {
    max-width: 1300px;
    margin: 0 auto;
    position: relative;
    z-index: 2;
  }

  /* Organizational Chart Styling */
  .org-chart {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0;
  }

  .org-level {
    display: flex;
    justify-content: center;
    align-items: flex-start;
    gap: 40px;
    position: relative;
    margin-bottom: 80px;
    width: 100%;
  }

  .org-level:last-child {
    margin-bottom: 0;
  }

  /* Card Container with Avatar */
  .org-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
    transition: all 0.4s ease;
    min-width: 180px;
  }

  .org-card:hover {
    transform: translateY(-8px);
  }

  /* Avatar Circle */
  .org-avatar {
    width: 85px;
    height: 85px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.2rem;
    font-weight: 800;
    margin-bottom: 20px;
    position: relative;
    z-index: 2;
    transition: all 0.4s ease;
    border: 4px solid white;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
  }

  .org-card.director .org-avatar {
    background: linear-gradient(135deg, #dc2626, #ef4444);
    color: white;
    width: 110px;
    height: 110px;
    font-size: 3.2rem;
    border-width: 5px;
    box-shadow: 0 10px 30px rgba(220, 38, 38, 0.4);
  }

  .org-card.manager .org-avatar {
    background: linear-gradient(135deg, #0891b2, #06b6d4);
    color: white;
    width: 95px;
    height: 95px;
    font-size: 2.6rem;
  }

  .org-card.staff .org-avatar {
    background: linear-gradient(135deg, #7c3aed, #a78bfa);
    color: white;
    width: 80px;
    height: 80px;
    font-size: 2rem;
  }

  .org-card:hover .org-avatar {
    transform: scale(1.08);
  }

  /* Info Box - Redesigned */
  .org-info {
    background: white;
    color: #1e293b;
    padding: 18px 24px;
    border-radius: 16px;
    text-align: center;
    min-width: 200px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    border: 2px solid #e2e8f0;
    position: relative;
    transition: all 0.3s ease;
  }

  .org-card.director .org-info {
    min-width: 240px;
    padding: 22px 28px;
    border-color: #fecaca;
    background: linear-gradient(to bottom, #ffffff, #fef2f2);
  }

  .org-card.manager .org-info {
    min-width: 220px;
    padding: 20px 26px;
    border-color: #bae6fd;
    background: linear-gradient(to bottom, #ffffff, #f0f9ff);
  }

  .org-card.staff .org-info {
    min-width: 200px;
    padding: 16px 22px;
    border-color: #ddd6fe;
    background: linear-gradient(to bottom, #ffffff, #faf5ff);
  }

  .org-card:hover .org-info {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
  }

  /* Role Label */
  .org-role {
    font-size: 0.7rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    margin-bottom: 10px;
    padding: 4px 12px;
    border-radius: 12px;
    display: inline-block;
  }

  .org-card.director .org-role {
    background: #fee2e2;
    color: #dc2626;
    font-size: 0.75rem;
  }

  .org-card.manager .org-role {
    background: #e0f2fe;
    color: #0891b2;
  }

  .org-card.staff .org-role {
    background: #ede9fe;
    color: #7c3aed;
    font-size: 0.65rem;
  }

  /* Name */
  .org-name {
    font-size: 1.05rem;
    font-weight: 700;
    margin-bottom: 6px;
    color: #0f172a;
    line-height: 1.3;
  }

  .org-card.director .org-name {
    font-size: 1.25rem;
    margin-bottom: 8px;
  }

  .org-card.manager .org-name {
    font-size: 1.1rem;
  }

  .org-card.staff .org-name {
    font-size: 0.95rem;
  }

  /* Description */
  .org-id {
    font-size: 0.85rem;
    color: #64748b;
    font-weight: 500;
    line-height: 1.4;
  }

  .org-card.director .org-id {
    font-size: 0.9rem;
  }

  .org-card.staff .org-id {
    font-size: 0.8rem;
  }

  /* Position Badge (unused in HTML but kept for consistency) */
  .position-badge {
    display: none;
  }

  /* Connection Lines - Clearer Structure */
  .org-level.director::after {
    content: '';
    position: absolute;
    bottom: -40px;
    left: 50%;
    transform: translateX(-50%);
    width: 3px;
    height: 40px;
    background: linear-gradient(to bottom, #94a3b8, #cbd5e1);
    border-radius: 2px;
  }

  .org-level.managers::before {
    content: '';
    position: absolute;
    top: -40px;
    left: 20%;
    width: 60%;
    height: 3px;
    background: linear-gradient(to right, #cbd5e1, #94a3b8, #cbd5e1);
    border-radius: 2px;
  }

  .org-level.managers .org-card::before {
    content: '';
    position: absolute;
    top: -40px;
    left: 50%;
    transform: translateX(-50%);
    width: 3px;
    height: 40px;
    background: linear-gradient(to bottom, #cbd5e1, #94a3b8);
    z-index: 1;
    border-radius: 2px;
  }

  .org-level.staff-level::before {
    content: '';
    position: absolute;
    top: -40px;
    left: 8%;
    width: 84%;
    height: 3px;
    background: linear-gradient(to right, #cbd5e1, #94a3b8, #cbd5e1);
    border-radius: 2px;
  }

  .org-level.staff-level .org-card::before {
    content: '';
    position: absolute;
    top: -40px;
    left: 50%;
    transform: translateX(-50%);
    width: 3px;
    height: 40px;
    background: linear-gradient(to bottom, #cbd5e1, #94a3b8);
    z-index: 1;
    border-radius: 2px;
  }

  /* === HIGHLIGHTS === */
  .highlights-section {
    padding: 80px 20px;
    max-width: 1200px;
    margin: auto;
  }

  .highlights-header {
    text-align: center;
    margin-bottom: 60px;
  }

  .highlights-header h2 {
    font-size: 2.5rem;
    color: #1f5d32;
    font-weight: 800;
    margin-bottom: 15px;
  }

  .highlights-header p {
    color: #666;
    font-size: 1.1rem;
    max-width: 700px;
    margin: 0 auto;
  }

  .highlights-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 35px;
  }

  .highlight-card {
    background: white;
    border-radius: 24px;
    padding: 40px 35px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    border: 2px solid transparent;
    text-align: center;
    position: relative;
    overflow: hidden;
  }

  .highlight-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 6px;
    background: linear-gradient(135deg, #1f5d32, #267f42);
    transform: scaleX(0);
    transition: transform 0.4s ease;
  }

  .highlight-card:hover::before {
    transform: scaleX(1);
  }

  .highlight-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
    border-color: #1f5d32;
  }

  .highlight-icon {
    font-size: 4rem;
    margin-bottom: 20px;
    display: inline-block;
    filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.1));
    transition: transform 0.3s ease;
  }

  .highlight-card:hover .highlight-icon {
    transform: scale(1.1) rotate(5deg);
  }

  .highlight-card h4 {
    color: #1f5d32;
    font-size: 1.4rem;
    margin-bottom: 15px;
    font-weight: 700;
  }

  .highlight-card p {
    color: #666;
    line-height: 1.7;
    font-size: 1rem;
  }

  /* === VALUES SECTION === */
  .values-section {
    background: linear-gradient(135deg, #1f5d32, #267f42);
    color: white;
    padding: 80px 20px;
    margin: 80px 0;
    position: relative;
    overflow: hidden;
  }

  .values-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.05)" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,112C672,96,768,96,864,112C960,128,1056,160,1152,160C1248,160,1344,128,1392,112L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat center;
    background-size: cover;
    opacity: 0.3;
  }

  .values-content {
    max-width: 1200px;
    margin: auto;
    position: relative;
    z-index: 2;
    text-align: center;
  }

  .values-content h2 {
    font-size: 2.5rem;
    font-weight: 800;
    margin-bottom: 20px;
  }

  .values-content>p {
    font-size: 1.1rem;
    max-width: 700px;
    margin: 0 auto 50px;
    opacity: 0.95;
    line-height: 1.7;
  }

  .values-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
  }

  .value-card {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    padding: 35px 30px;
    border-radius: 20px;
    border: 2px solid rgba(255, 255, 255, 0.2);
    transition: all 0.3s ease;
  }

  .value-card:hover {
    background: rgba(255, 255, 255, 0.15);
    transform: translateY(-8px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
  }

  .value-card h4 {
    font-size: 1.3rem;
    margin-bottom: 15px;
    font-weight: 700;
  }

  .value-card p {
    font-size: 1rem;
    line-height: 1.7;
    opacity: 0.95;
  }

  /* === CTA SECTION === */
  .cta-section {
    background: white;
    padding: 80px 20px;
    text-align: center;
  }

  .cta-content {
    max-width: 800px;
    margin: auto;
  }

  .cta-content h2 {
    font-size: 2.5rem;
    color: #1f5d32;
    font-weight: 800;
    margin-bottom: 20px;
  }

  .cta-content p {
    font-size: 1.1rem;
    color: #666;
    margin-bottom: 40px;
    line-height: 1.7;
  }

  .cta-buttons {
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
  }

  .btn-primary,
  .btn-secondary {
    padding: 16px 40px;
    border-radius: 50px;
    font-size: 1.1rem;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    display: inline-flex;
    align-items: center;
    gap: 10px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
  }

  .btn-primary {
    background: linear-gradient(135deg, #1f5d32, #267f42);
    color: white;
    border: 2px solid transparent;
  }

  .btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(31, 93, 50, 0.4);
  }

  .btn-secondary {
    background: white;
    color: #1f5d32;
    border: 2px solid #1f5d32;
  }

  .btn-secondary:hover {
    background: #1f5d32;
    color: white;
    transform: translateY(-3px);
  }

  /* === ANIMATIONS === */
  @keyframes fadeInDown {
    from {
      opacity: 0;
      transform: translateY(-40px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  @keyframes fadeInUp {
    from {
      opacity: 0;
      transform: translateY(40px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  @keyframes ripple {
    to {
      transform: scale(2);
      opacity: 0;
    }
  }

  /* === RESPONSIVE === */
  @media (max-width: 1024px) {

    .about-content,
    .about-content.reverse {
      grid-template-columns: 1fr;
    }

    .org-level {
      flex-wrap: wrap;
      gap: 30px;
    }

    .org-card {
      min-width: 160px;
    }

    .org-level.managers::before {
      width: 65%;
      left: 17.5%;
    }

    .org-level.staff-level::before {
      width: 85%;
      left: 7.5%;
    }
  }

  @media (max-width: 768px) {
    .about-hero {
      padding: 130px 20px 90px;
    }

    .about-hero h1 {
      font-size: 2.5rem;
    }

    .about-hero p {
      font-size: 1.05rem;
    }

    .stats-bar {
      margin: -50px auto 60px;
    }

    .stats-grid {
      grid-template-columns: repeat(2, 1fr);
      padding: 30px 25px;
      gap: 20px;
    }

    .stat-number {
      font-size: 2.2rem;
    }

    .about-section,
    .highlights-section,
    .values-section,
    .cta-section,
    .org-section {
      padding: 60px 15px;
    }

    .about-text h2,
    .org-header h2,
    .highlights-header h2,
    .values-content h2,
    .cta-content h2 {
      font-size: 2rem;
    }

    .about-features {
      grid-template-columns: 1fr;
    }

    .highlights-grid {
      grid-template-columns: 1fr;
      gap: 25px;
    }

    .values-grid {
      grid-template-columns: 1fr;
      gap: 20px;
    }

    .cta-buttons {
      flex-direction: column;
      align-items: stretch;
    }

    .btn-primary,
    .btn-secondary {
      justify-content: center;
      width: 100%;
    }

    /* Organizational Chart Mobile */
    .org-level {
      flex-direction: column;
      align-items: center;
      gap: 35px;
      margin-bottom: 45px;
    }

    .org-card {
      max-width: 100%;
      width: 100%;
      min-width: auto;
    }

    .org-card.director {
      max-width: 100%;
    }

    .org-level.director::after,
    .org-level.managers::before,
    .org-level.managers .org-card::before,
    .org-level.staff-level::before,
    .org-level.staff-level .org-card::before {
      display: none;
    }
  }

  @media (max-width: 480px) {
    .about-hero h1 {
      font-size: 2rem;
    }

    .hero-badges {
      flex-direction: column;
      align-items: center;
    }

    .stats-grid {
      grid-template-columns: 1fr;
    }

    .org-avatar {
      width: 70px;
      height: 70px;
      font-size: 1.8rem;
    }

    .org-card.director .org-avatar {
      width: 90px;
      height: 90px;
      font-size: 2.5rem;
    }

    .org-card.manager .org-avatar {
      width: 80px;
      height: 80px;
      font-size: 2.2rem;
    }

    .org-name {
      font-size: 0.95rem;
    }

    .org-card.director .org-name {
      font-size: 1.1rem;
    }

    .org-card.manager .org-name {
      font-size: 1rem;
    }
  }
</style>

<!-- === MAIN CONTAINER === -->
<div class="page-container">

  <!-- === HERO SECTION === -->
  <section class="about-hero">
    <div class="about-hero-content">
      <h1>🌿 Tentang Kami</h1>
      <p>Destinasi wisata alam terpadu yang menggabungkan rekreasi, edukasi, dan konservasi lingkungan di jantung Kota
        Bandar Lampung</p>
      <div class="hero-badges">
        <div class="hero-badge">
          <span>📅</span> Sejak 2007
        </div>
        <div class="hero-badge">
          <span>🌳</span> 30 Hektar
        </div>
        <div class="hero-badge">
          <span>⭐</span> Rating 4.8/5
        </div>
      </div>
    </div>
  </section>

  <!-- === STATS BAR === -->
  <section class="stats-bar">
    <div class="stats-grid">
      <div class="stat-item">
        <div class="stat-icon"></div>
        <span class="stat-number">17</span>
        <div class="stat-label">Tahun Beroperasi</div>
      </div>
      <div class="stat-item">
        <div class="stat-icon"></div>
        <span class="stat-number">30</span>
        <div class="stat-label">Hektar Lahan</div>
      </div>
      <div class="stat-item">
        <div class="stat-icon"></div>
        <span class="stat-number">15+</span>
        <div class="stat-label">Wahana Rekreasi</div>
      </div>
      <div class="stat-item">
        <div class="stat-icon"></div>
        <span class="stat-number">465+</span>
        <div class="stat-label">Koleksi Satwa</div>
      </div>
    </div>
  </section>

  <!-- === ABOUT CONTENT === -->
  <section class="about-section">
    <!-- Content 1 -->
    <div class="about-content">
      <div class="about-text">
        <h2>Sejarah & Konsep Wisata</h2>
        <p>
          Diresmikan pada <strong>14 April 2007</strong>, Taman Wisata <strong>Lembah Hijau</strong> merupakan taman
          wisata berorientasi lingkungan yang menggabungkan rekreasi bernuansa alam segar, konservasi hijau, dan edukasi
          pengetahuan.
        </p>
        <p>
          Terletak di jantung Kota Bandar Lampung, kawasan ini berdiri di atas lahan seluas <strong>30 hektar</strong>
          di Jalan Raden Imba Kusuma Ratu, Kelurahan Sukadanaham, Tanjung Karang Barat. Dengan panorama lembah dan udara
          sejuk, Lembah Hijau menjadi destinasi wisata favorit bagi keluarga, pelajar, dan wisatawan.
        </p>
        <div class="about-features">
          <div class="feature-item">
            <div class="feature-icon"></div>
            <div class="feature-text">Waterboom Modern</div>
          </div>
          <div class="feature-item">
            <div class="feature-icon"></div>
            <div class="feature-text">Taman Satwa Edukatif</div>
          </div>
          <div class="feature-item">
            <div class="feature-icon"></div>
            <div class="feature-text">Camping Ground</div>
          </div>
          <div class="feature-item">
            <div class="feature-icon"></div>
            <div class="feature-text">Outbound Training</div>
          </div>
        </div>
      </div>
      <div class="about-image">
        <img src="assets/images/hero.jpg" alt="Taman Wisata Lembah Hijau">
        <div class="image-badge">
          <strong>Sejak 2007</strong>
        </div>
      </div>
    </div>

    <!-- Content 2 -->
    <div class="about-content reverse">
      <div class="about-image">
        <img src="assets/images/Bg.jpg" alt="Pemandangan Lembah Hijau">
        <div class="image-badge">
          <strong>30 Hektar</strong>
        </div>
      </div>
      <div class="about-text">
        <h2>Visi & Misi Kami</h2>
        <p>
          <strong>Visi:</strong> Menjadi destinasi wisata alam terkemuka di Lampung yang memberikan pengalaman rekreasi
          berkualitas, edukatif, dan berkelanjutan untuk seluruh keluarga Indonesia.
        </p>
        <p>
          <strong>Misi:</strong> Menghadirkan wahana rekreasi yang aman, menyenangkan, dan edukatif; melestarikan
          keanekaragaman hayati melalui konservasi satwa; memberikan edukasi lingkungan kepada masyarakat; serta
          menciptakan ruang hijau yang nyaman di tengah perkotaan.
        </p>
        <p>
          Kami berkomitmen untuk terus berinovasi dalam menghadirkan pengalaman wisata yang tak terlupakan sambil
          menjaga kelestarian lingkungan dan memberikan kontribusi positif bagi masyarakat.
        </p>
      </div>
    </div>
  </section>

  <!-- === STRUKTUR ORGANISASI === -->
  <section class="org-section">
    <div class="org-header">
      <h2>Struktur Organisasi</h2>
      <p>Tim profesional yang mengelola dan mengembangkan Taman Wisata Lembah Hijau</p>
    </div>

    <div class="org-container">
      <div class="org-chart">

        <!-- Level 1: Direktur -->
        <div class="org-level director">
          <div class="org-card director">
            <div class="org-avatar">DU</div>
            <div class="org-info">
              <div class="org-role">Executive</div>
              <div class="org-name">Direktur Utama</div>
              <div class="org-id">Pimpinan Perusahaan</div>
            </div>
          </div>
        </div>

        <!-- Level 2: Manager -->
        <div class="org-level managers">
          <div class="org-card manager">
            <div class="org-avatar">MO</div>
            <div class="org-info">
              <div class="org-role">Management</div>
              <div class="org-name">Manager Operasional</div>
              <div class="org-id">Operasional & Layanan</div>
            </div>
          </div>
          <div class="org-card manager">
            <div class="org-avatar">MK</div>
            <div class="org-info">
              <div class="org-role">Management</div>
              <div class="org-name">Manager Keuangan</div>
              <div class="org-id">Keuangan & Akuntansi</div>
            </div>
          </div>
          <div class="org-card manager">
            <div class="org-avatar">MM</div>
            <div class="org-info">
              <div class="org-role">Management</div>
              <div class="org-name">Manager Marketing</div>
              <div class="org-id">Pemasaran & Digital</div>
            </div>
          </div>
        </div>

        <!-- Level 3: Supervisor & Staff -->
        <div class="org-level staff-level">
          <div class="org-card staff">
            <div class="org-avatar">SW</div>
            <div class="org-info">
              <div class="org-role">Supervisor</div>
              <div class="org-name">Supervisor Wahana</div>
              <div class="org-id">Pengelolaan Wahana</div>
            </div>
          </div>
          <div class="org-card staff">
            <div class="org-avatar">SS</div>
            <div class="org-info">
              <div class="org-role">Supervisor</div>
              <div class="org-name">Supervisor Satwa</div>
              <div class="org-id">Perawatan Satwa</div>
            </div>
          </div>
          <div class="org-card staff">
            <div class="org-avatar">ST</div>
            <div class="org-info">
              <div class="org-role">Supervisor</div>
              <div class="org-name">Supervisor Ticketing</div>
              <div class="org-id">Penjualan Tiket</div>
            </div>
          </div>
          <div class="org-card staff">
            <div class="org-avatar">SK</div>
            <div class="org-info">
              <div class="org-role">Supervisor</div>
              <div class="org-name">Supervisor Keamanan</div>
              <div class="org-id">Keamanan Area</div>
            </div>
          </div>
          <div class="org-card staff">
            <div class="org-avatar">SB</div>
            <div class="org-info">
              <div class="org-role">Supervisor</div>
              <div class="org-name">Supervisor Kebersihan</div>
              <div class="org-id">Kebersihan & Sanitasi</div>
            </div>
          </div>
          <div class="org-card staff">
            <div class="org-avatar">SM</div>
            <div class="org-info">
              <div class="org-role">Staff</div>
              <div class="org-name">Staff Media Sosial</div>
              <div class="org-id">Konten Digital</div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- === HIGHLIGHTS === -->
  <section class="highlights-section">
    <div class="highlights-header">
      <h2>✨ Kenapa Memilih Lembah Hijau?</h2>
      <p>Alasan mengapa Lembah Hijau menjadi destinasi wisata favorit keluarga di Lampung</p>
    </div>

    <div class="highlights-grid">
      <div class="highlight-card">
        <div class="highlight-icon">🌳</div>
        <h4>Wisata Alam Edukatif</h4>
        <p>Kombinasi sempurna antara taman satwa dan wahana rekreasi yang memberikan pengalaman belajar sambil bermain
          untuk seluruh keluarga.</p>
      </div>

      <div class="highlight-card">
        <div class="highlight-icon">💧</div>
        <h4>Wahana Lengkap</h4>
        <p>Menawarkan berbagai pilihan permainan air, outbound, camping ground, hingga fasilitas penginapan dan kuliner
          yang memadai.</p>
      </div>

      <div class="highlight-card">
        <div class="highlight-icon">👨‍👩‍👧‍👦</div>
        <h4>Ramah Keluarga</h4>
        <p>Didesain khusus untuk kenyamanan keluarga dengan area piknik, edukasi anak, playground, dan spot foto
          instagramable.</p>
      </div>

      <div class="highlight-card">
        <div class="highlight-icon">🌿</div>
        <h4>Konservasi Lingkungan</h4>
        <p>Berkomitmen menjaga kelestarian alam dengan program konservasi satwa dan edukasi lingkungan hidup.</p>
      </div>

      <div class="highlight-card">
        <div class="highlight-icon">🎯</div>
        <h4>Lokasi Strategis</h4>
        <p>Terletak di jantung kota Bandar Lampung dengan akses mudah dan pemandangan alam yang menawan.</p>
      </div>

      <div class="highlight-card">
        <div class="highlight-icon">💰</div>
        <h4>Harga Terjangkau</h4>
        <p>Menawarkan paket wisata dengan harga kompetitif dan berbagai diskon untuk rombongan atau grup sekolah.</p>
      </div>
    </div>
  </section>

  <!-- === VALUES === -->
  <section class="values-section">
    <div class="values-content">
      <h2>🎯 Nilai-Nilai Kami</h2>
      <p>Prinsip yang menjadi fondasi dalam setiap layanan dan operasional Lembah Hijau</p>

      <div class="values-grid">
        <div class="value-card">
          <h4>🌱 Sustainability</h4>
          <p>Menjalankan bisnis dengan prinsip berkelanjutan dan ramah lingkungan untuk generasi mendatang.</p>
        </div>

        <div class="value-card">
          <h4>🤝 Integrity</h4>
          <p>Berkomitmen memberikan pelayanan terbaik dengan integritas dan transparansi kepada pengunjung.</p>
        </div>

        <div class="value-card">
          <h4>🎓 Education</h4>
          <p>Menghadirkan nilai edukasi dalam setiap wahana untuk meningkatkan kesadaran lingkungan.</p>
        </div>

        <div class="value-card">
          <h4>❤️ Care</h4>
          <p>Peduli terhadap kesejahteraan satwa, kenyamanan pengunjung, dan kelestarian alam sekitar.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- === CTA === -->
  <section class="cta-section">
    <div class="cta-content">
      <h2>🎉 Siap Berpetualang?</h2>
      <p>Kunjungi Lembah Hijau dan ciptakan momen tak terlupakan bersama keluarga. Dapatkan pengalaman wisata alam yang
        edukatif, menyenangkan, dan berkesan!</p>

      <div class="cta-buttons">
        <a href="galeri.php" class="btn-primary">
          <span>📸</span>
          Lihat Galeri
        </a>
        <a href="hubungi.php" class="btn-secondary">
          <span>📞</span>
          Hubungi Kami
        </a>
      </div>
    </div>
  </section>

</div>

<?php include 'includes/footer.php'; ?>

<script>
  // === COUNTER ANIMATION ===
  function animateCounter(element, target, duration = 2000) {
    let start = 0;
    const increment = target / (duration / 16);

    const timer = setInterval(() => {
      start += increment;
      if (start >= target) {
        element.textContent = target + (element.textContent.includes('+') ? '+' : '');
        clearInterval(timer);
      } else {
        element.textContent = Math.floor(start);
      }
    }, 16);
  }

  // === INTERSECTION OBSERVER FOR ANIMATIONS ===
  const observerOptions = {
    threshold: 0.2,
    rootMargin: '0px 0px -50px 0px'
  };

  const fadeInObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.animation = 'fadeInUp 0.8s ease forwards';

        // Animate counters when stats section is visible
        if (entry.target.classList.contains('stat-item')) {
          const numberElement = entry.target.querySelector('.stat-number');
          const targetValue = parseInt(numberElement.textContent);
          animateCounter(numberElement, targetValue, 2000);
        }

        fadeInObserver.unobserve(entry.target);
      }
    });
  }, observerOptions);

  // Observe elements for fade-in animation
  document.querySelectorAll('.stat-item, .about-content, .org-card, .highlight-card, .value-card').forEach(el => {
    el.style.opacity = '0';
    fadeInObserver.observe(el);
  });

  // === PARALLAX EFFECT FOR HERO ===
  window.addEventListener('scroll', () => {
    const scrolled = window.pageYOffset;
    const hero = document.querySelector('.about-hero');

    if (hero && scrolled < hero.offsetHeight) {
      hero.style.backgroundPositionY = scrolled * 0.5 + 'px';
    }
  });

  // === SMOOTH SCROLL FOR INTERNAL LINKS ===
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      const href = this.getAttribute('href');
      if (href !== '#' && href.length > 1) {
        e.preventDefault();
        const target = document.querySelector(href);
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      }
    });
  });

  // === ORG CHART STAGGER ANIMATION ===
  const orgObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const cards = entry.target.querySelectorAll('.org-card');
        cards.forEach((card, index) => {
          setTimeout(() => {
            card.style.opacity = '1';
            card.style.animation = 'fadeInUp 0.7s ease forwards';
          }, index * 150);
        });
        orgObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.2 });

  document.querySelectorAll('.org-level').forEach(level => {
    level.querySelectorAll('.org-card').forEach(card => {
      card.style.opacity = '0';
    });
    orgObserver.observe(level);
  });

  // === LAZY LOAD IMAGES ===
  if ('IntersectionObserver' in window) {
    const imageObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const img = entry.target;
          img.style.opacity = '0';
          img.style.transition = 'opacity 0.6s ease';
          img.offsetHeight;
          img.style.opacity = '1';
          imageObserver.unobserve(img);
        }
      });
    });

    document.querySelectorAll('.about-image img').forEach(img => {
      imageObserver.observe(img);
    });
  }

  // === HOVER EFFECT FOR CARDS ===
  document.querySelectorAll('.highlight-card, .value-card, .org-card').forEach(card => {
    card.addEventListener('mouseenter', function () {
      if (!this.classList.contains('org-card')) {
        this.style.transform = 'translateY(-10px)';
      }
    });

    card.addEventListener('mouseleave', function () {
      if (!this.classList.contains('org-card')) {
        this.style.transform = 'translateY(0)';
      }
    });
  });

  // === STATS COUNTER WITH SCROLL TRIGGER ===
  let statsAnimated = false;
  const statsObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting && !statsAnimated) {
        statsAnimated = true;

        document.querySelectorAll('.stat-number').forEach((element, index) => {
          setTimeout(() => {
            const text = element.textContent.trim();
            const hasPlus = text.includes('+');
            const targetValue = parseInt(text.replace('+', ''));

            let start = 0;
            const duration = 2000;
            const increment = targetValue / (duration / 16);

            const timer = setInterval(() => {
              start += increment;
              if (start >= targetValue) {
                element.textContent = targetValue + (hasPlus ? '+' : '');
                clearInterval(timer);
              } else {
                element.textContent = Math.floor(start) + (hasPlus ? '+' : '');
              }
            }, 16);
          }, index * 100);
        });
      }
    });
  }, { threshold: 0.5 });

  const statsSection = document.querySelector('.stats-bar');
  if (statsSection) {
    statsObserver.observe(statsSection);
  }

  // === FEATURE ITEMS STAGGER ANIMATION ===
  const featureObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const features = entry.target.querySelectorAll('.feature-item');
        features.forEach((feature, index) => {
          setTimeout(() => {
            feature.style.animation = 'fadeInUp 0.5s ease forwards';
          }, index * 100);
        });
        featureObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.3 });

  document.querySelectorAll('.about-features').forEach(container => {
    container.querySelectorAll('.feature-item').forEach(item => {
      item.style.opacity = '0';
    });
    featureObserver.observe(container);
  });

  // === BUTTON RIPPLE EFFECT ===
  document.querySelectorAll('.btn-primary, .btn-secondary').forEach(button => {
    button.addEventListener('click', function (e) {
      const ripple = document.createElement('span');
      const rect = this.getBoundingClientRect();
      const size = Math.max(rect.width, rect.height);
      const x = e.clientX - rect.left - size / 2;
      const y = e.clientY - rect.top - size / 2;

      ripple.style.cssText = `
      position: absolute;
      width: ${size}px;
      height: ${size}px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.5);
      left: ${x}px;
      top: ${y}px;
      transform: scale(0);
      animation: ripple 0.6s ease-out;
      pointer-events: none;
    `;

      this.style.position = 'relative';
      this.style.overflow = 'hidden';
      this.appendChild(ripple);

      setTimeout(() => ripple.remove(), 600);
    });
  });

  // === PAGE LOAD ANIMATION ===
  window.addEventListener('load', () => {
    document.querySelector('.about-hero-content').style.animation = 'fadeInDown 1s ease';

    const badges = document.querySelectorAll('.hero-badge');
    badges.forEach((badge, index) => {
      badge.style.animation = `fadeInUp 0.6s ease ${0.3 + index * 0.1}s both`;
    });
  });

  // === ACCESSIBILITY: KEYBOARD NAVIGATION ===
  document.querySelectorAll('.highlight-card, .value-card, .org-card').forEach(card => {
    card.setAttribute('tabindex', '0');

    card.addEventListener('keypress', function (e) {
      if (e.key === 'Enter') {
        this.click();
      }
    });
  });
</script>