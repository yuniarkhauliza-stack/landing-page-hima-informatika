<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $full_name ?> — <?= $tagline ?></title>
    <meta name="description" content="<?= $full_name ?> — <?= $tagline ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
    /* ============================
       CSS VARIABLES & RESET
    ============================ */
    :root {
        --navy:        #0A0F2C;
        --navy-mid:    #0D1540;
        --navy-light:  #111D55;
        --yellow:      #F5C518;
        --yellow-glow: rgba(245, 197, 24, 0.25);
        --white:       #FFFFFF;
        --gray-100:    #F8F9FF;
        --gray-200:    #E8EAF6;
        --gray-500:    #8892B0;
        --gray-700:    #4A5568;
        --font-head:   'Syne', sans-serif;
        --font-body:   'DM Sans', sans-serif;
        --radius:      14px;
        --radius-lg:   24px;
        --shadow:      0 8px 40px rgba(10, 15, 44, 0.12);
        --shadow-card: 0 4px 32px rgba(10, 15, 44, 0.08);
        --transition:  0.35s cubic-bezier(0.4, 0, 0.2, 1);
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    html { scroll-behavior: smooth; }

    body {
        font-family: var(--font-body);
        background-color: var(--white);
        color: var(--gray-700);
        overflow-x: hidden;
        line-height: 1.7;
    }

    img { display: block; max-width: 100%; }
    a { text-decoration: none; color: inherit; }

    /* ============================
       UTILITY
    ============================ */
    .container {
        max-width: 1120px;
        margin: 0 auto;
        padding: 0 2rem;
    }

    .section {
        padding: 110px 0;
    }

    .section-tag {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-family: var(--font-head);
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: var(--yellow);
        background: rgba(245, 197, 24, 0.12);
        border: 1px solid rgba(245, 197, 24, 0.3);
        border-radius: 50px;
        padding: 6px 16px;
        margin-bottom: 1.2rem;
    }

    .section-title {
        font-family: var(--font-head);
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 800;
        color: var(--navy);
        line-height: 1.18;
        letter-spacing: -0.02em;
    }

    .section-title .accent {
        color: var(--yellow);
        position: relative;
    }

    .section-subtitle {
        font-size: 1.05rem;
        color: var(--gray-500);
        max-width: 560px;
        margin-top: 1rem;
        line-height: 1.8;
    }

    .highlight {
        color: var(--yellow);
        font-weight: 700;
    }

    /* ============================
       NAVBAR
    ============================ */
    .navbar {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1000;
        padding: 1.5rem 0;
        transition: all 0.4s ease;
    }

    .navbar.scrolled {
        background: rgba(10, 15, 44, 0.97);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        padding: 1rem 0;
        box-shadow: 0 4px 40px rgba(0,0,0,0.3);
    }

    .navbar .container {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .navbar-brand {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .navbar-title {
        font-family: var(--font-head);
        font-weight: 700;
        font-size: 1.05rem;
        color: var(--white);
        line-height: 1.2;
    }

    .navbar-title small {
        display: block;
        font-size: 0.65rem;
        font-weight: 400;
        color: rgba(255,255,255,0.55);
        letter-spacing: 0.05em;
    }

    .nav-links {
        display: flex;
        align-items: center;
        gap: 2.2rem;
        list-style: none;
    }

    .nav-links a {
        color: rgba(255,255,255,0.75);
        font-size: 0.875rem;
        font-weight: 500;
        letter-spacing: 0.03em;
        transition: color var(--transition);
        position: relative;
    }

    .nav-links a::after {
        content: '';
        position: absolute;
        bottom: -4px;
        left: 0;
        width: 0;
        height: 2px;
        background: var(--yellow);
        border-radius: 2px;
        transition: width var(--transition);
    }

    .nav-links a:hover { color: var(--white); }
    .nav-links a:hover::after { width: 100%; }

    .nav-cta {
        background: var(--yellow);
        color: var(--navy) !important;
        font-weight: 700 !important;
        padding: 10px 22px;
        border-radius: 50px;
        transition: transform var(--transition), box-shadow var(--transition) !important;
    }

    .nav-cta:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px var(--yellow-glow) !important;
    }

    .nav-cta::after { display: none !important; }

    /* Mobile Hamburger */
    .hamburger {
        display: none;
        flex-direction: column;
        gap: 5px;
        cursor: pointer;
        padding: 4px;
    }
    .hamburger span {
        width: 26px;
        height: 2px;
        background: var(--white);
        border-radius: 2px;
        transition: all 0.3s ease;
    }

    /* ============================
       HERO SECTION
    ============================ */
    .hero {
        min-height: 100vh;
        background-color: var(--navy);
        background-image:
            radial-gradient(ellipse 80% 60% at 50% -20%, rgba(21, 35, 100, 0.9) 0%, transparent 70%),
            radial-gradient(ellipse 40% 40% at 80% 80%, rgba(245, 197, 24, 0.06) 0%, transparent 60%);
        display: flex;
        align-items: center;
        padding: 120px 0 80px;
        position: relative;
        overflow: hidden;
    }

    .hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image: linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                          linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
        background-size: 60px 60px;
        mask-image: radial-gradient(ellipse 70% 70% at 50% 50%, black 30%, transparent 100%);
    }

    .hero::after {
        content: '';
        position: absolute;
        width: 500px;
        height: 500px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(245,197,24,0.12) 0%, transparent 70%);
        top: -100px;
        right: -100px;
        pointer-events: none;
    }

    .hero .container {
        position: relative;
        z-index: 2;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 5rem;
        align-items: center;
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(245, 197, 24, 0.12);
        border: 1px solid rgba(245, 197, 24, 0.35);
        color: var(--yellow);
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        padding: 7px 18px;
        border-radius: 50px;
        margin-bottom: 1.8rem;
        animation: fadeInUp 0.7s ease both;
    }

    .hero-badge i { font-size: 0.65rem; }

    .hero-title {
        font-family: var(--font-head);
        font-size: clamp(2.4rem, 5vw, 4rem);
        font-weight: 800;
        color: var(--white);
        line-height: 1.1;
        letter-spacing: -0.03em;
        margin-bottom: 1.4rem;
        animation: fadeInUp 0.7s 0.1s ease both;
    }

    .hero-title .y { color: var(--yellow); }

    .hero-tagline {
        display: inline-block;
        font-family: var(--font-head);
        font-size: 0.8rem;
        font-weight: 600;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        color: rgba(255,255,255,0.45);
        border-left: 3px solid var(--yellow);
        padding-left: 12px;
        margin-bottom: 1.5rem;
        animation: fadeInUp 0.7s 0.15s ease both;
    }

    .hero-desc {
        font-size: 1.05rem;
        color: rgba(255,255,255,0.65);
        line-height: 1.85;
        max-width: 480px;
        margin-bottom: 2.5rem;
        animation: fadeInUp 0.7s 0.2s ease both;
    }

    .hero-desc .hl { color: var(--yellow); font-weight: 500; }

    .hero-buttons {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        animation: fadeInUp 0.7s 0.3s ease both;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 14px 30px;
        border-radius: 50px;
        font-family: var(--font-head);
        font-weight: 700;
        font-size: 0.88rem;
        letter-spacing: 0.03em;
        cursor: pointer;
        border: none;
        transition: transform var(--transition), box-shadow var(--transition), background var(--transition);
    }

    .btn-primary {
        background: var(--yellow);
        color: var(--navy);
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 32px rgba(245, 197, 24, 0.4);
    }

    .btn-outline {
        background: transparent;
        color: var(--white);
        border: 1.5px solid rgba(255,255,255,0.3);
    }

    .btn-outline:hover {
        background: rgba(255,255,255,0.08);
        border-color: rgba(255,255,255,0.6);
        transform: translateY(-3px);
    }

    .hero-visual {
        animation: fadeInRight 0.9s 0.2s ease both;
    }

    .hero-card {
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: var(--radius-lg);
        padding: 2.5rem;
        backdrop-filter: blur(10px);
        position: relative;
    }

    .hero-card::before {
        content: '';
        position: absolute;
        inset: -1px;
        border-radius: var(--radius-lg);
        background: linear-gradient(135deg, rgba(245,197,24,0.2), transparent 50%, rgba(245,197,24,0.05));
        z-index: -1;
    }

    .hero-stat-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.2rem;
    }

    .hero-stat {
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.07);
        border-radius: var(--radius);
        padding: 1.4rem 1.2rem;
        text-align: center;
        transition: transform var(--transition), background var(--transition);
    }

    .hero-stat:hover {
        transform: translateY(-4px);
        background: rgba(245, 197, 24, 0.08);
        border-color: rgba(245, 197, 24, 0.2);
    }

    .hero-stat .num {
        font-family: var(--font-head);
        font-size: 2.2rem;
        font-weight: 800;
        color: var(--yellow);
        line-height: 1;
        display: block;
    }

    .hero-stat .lbl {
        font-size: 0.78rem;
        color: rgba(255,255,255,0.55);
        margin-top: 0.4rem;
        display: block;
    }

    .hero-logo-center {
        text-align: center;
        margin-bottom: 2rem;
    }

    /* ============================
       VISI MISI SECTION
    ============================ */
    .visi-misi {
        background: var(--gray-100);
        position: relative;
        overflow: hidden;
    }

    .visi-misi::before {
        content: '';
        position: absolute;
        width: 400px;
        height: 400px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(245,197,24,0.07) 0%, transparent 70%);
        top: -100px;
        left: -100px;
        pointer-events: none;
    }

    .vm-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 3rem;
        margin-top: 4rem;
    }

    .vm-card {
        background: var(--white);
        border-radius: var(--radius-lg);
        padding: 2.5rem;
        box-shadow: var(--shadow-card);
        border: 1px solid var(--gray-200);
        transition: transform var(--transition), box-shadow var(--transition);
    }

    .vm-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 60px rgba(10, 15, 44, 0.12);
    }

    .vm-icon {
        width: 54px;
        height: 54px;
        background: linear-gradient(135deg, var(--navy), var(--navy-light));
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.5rem;
    }

    .vm-icon i { font-size: 1.3rem; color: var(--yellow); }

    .vm-card h3 {
        font-family: var(--font-head);
        font-size: 1.3rem;
        font-weight: 800;
        color: var(--navy);
        margin-bottom: 1rem;
    }

    .vm-card p {
        font-size: 0.95rem;
        line-height: 1.85;
        color: var(--gray-500);
    }

    .misi-list {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 0.9rem;
    }

    .misi-list li {
        display: flex;
        gap: 12px;
        align-items: flex-start;
        font-size: 0.95rem;
        line-height: 1.7;
        color: var(--gray-700);
    }

    .misi-list li::before {
        content: '';
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: var(--yellow);
        flex-shrink: 0;
        margin-top: 3px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%230A0F2C'%3E%3Cpath d='M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z'/%3E%3C/svg%3E");
        background-size: 14px;
        background-repeat: no-repeat;
        background-position: center;
    }

    /* ============================
       PROGRAM KERJA (ZIGZAG)
    ============================ */
    .proker {
        background: var(--white);
    }

    .proker-header {
        text-align: center;
        margin-bottom: 5rem;
    }

    .proker-header .section-subtitle {
        margin: 1rem auto 0;
        text-align: center;
    }

    .proker-list {
        display: flex;
        flex-direction: column;
        gap: 0;
    }

    .proker-item {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 5rem;
        align-items: center;
        padding: 5rem 0;
        border-bottom: 1px solid var(--gray-200);
        position: relative;
    }

    .proker-item:last-child { border-bottom: none; }

    .proker-item.reverse .proker-visual { order: 2; }
    .proker-item.reverse .proker-content { order: 1; }

    .proker-visual {
        position: relative;
    }

    .proker-visual-box {
        border-radius: var(--radius-lg);
        aspect-ratio: 4/3;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 1rem;
        position: relative;
        overflow: hidden;
        transition: transform var(--transition);
    }

    .proker-visual-box:hover { transform: scale(1.02); }

    .proker-visual-box::before {
        content: '';
        position: absolute;
        inset: 0;
        background: var(--navy);
        opacity: 0.97;
    }

    .proker-visual-box::after {
        content: '';
        position: absolute;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: var(--accent, var(--yellow));
        opacity: 0.15;
        top: -40px;
        right: -40px;
    }

    .proker-visual-icon {
        position: relative;
        z-index: 2;
        width: 90px;
        height: 90px;
        border-radius: 50%;
        background: rgba(255,255,255,0.06);
        border: 2px solid rgba(255,255,255,0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all var(--transition);
    }

    .proker-visual-box:hover .proker-visual-icon {
        background: var(--accent, var(--yellow));
        border-color: var(--accent, var(--yellow));
    }

    .proker-visual-icon i {
        font-size: 2rem;
        color: var(--accent, var(--yellow));
        transition: color var(--transition);
    }

    .proker-visual-box:hover .proker-visual-icon i {
        color: var(--navy);
    }

    .proker-visual-label {
        position: relative;
        z-index: 2;
        font-family: var(--font-head);
        font-size: 1.2rem;
        font-weight: 800;
        color: var(--white);
        text-align: center;
        padding: 0 2rem;
    }

    .proker-number {
        position: absolute;
        top: 1.5rem;
        left: 1.5rem;
        font-family: var(--font-head);
        font-size: 4rem;
        font-weight: 800;
        color: rgba(255,255,255,0.06);
        line-height: 1;
        z-index: 1;
    }

    .proker-tag {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: var(--yellow);
        background: rgba(245, 197, 24, 0.1);
        border: 1px solid rgba(245, 197, 24, 0.25);
        padding: 5px 14px;
        border-radius: 50px;
        margin-bottom: 1rem;
    }

    .proker-title {
        font-family: var(--font-head);
        font-size: clamp(1.5rem, 3vw, 2rem);
        font-weight: 800;
        color: var(--navy);
        line-height: 1.2;
        letter-spacing: -0.02em;
        margin-bottom: 0.5rem;
    }

    .proker-subtitle {
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--gray-500);
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-bottom: 1.2rem;
    }

    .proker-desc {
        font-size: 0.97rem;
        color: var(--gray-500);
        line-height: 1.85;
        margin-bottom: 1.8rem;
    }

    .proker-proker-badge {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: var(--navy);
        color: var(--white);
        font-size: 0.82rem;
        font-weight: 600;
        padding: 10px 20px;
        border-radius: 50px;
        transition: all var(--transition);
    }

    .proker-proker-badge i { color: var(--yellow); }

    .proker-proker-badge:hover {
        background: var(--yellow);
        color: var(--navy);
        transform: translateY(-2px);
        box-shadow: 0 8px 24px var(--yellow-glow);
    }

    .proker-proker-badge:hover i { color: var(--navy); }

    /* ============================
       STRUKTUR ORGANISASI
    ============================ */
    .struktur {
        background: var(--navy);
        position: relative;
        overflow: hidden;
    }

    .struktur::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image: linear-gradient(rgba(255,255,255,0.02) 1px, transparent 1px),
                          linear-gradient(90deg, rgba(255,255,255,0.02) 1px, transparent 1px);
        background-size: 50px 50px;
    }

    .struktur .container { position: relative; z-index: 2; }

    .struktur .section-title { color: var(--white); }
    .struktur .section-subtitle { color: rgba(255,255,255,0.5); }

    .struktur-header { margin-bottom: 4rem; }

    .strukturcard-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.5rem;
        margin-bottom: 3rem;
    }

    .struktur-card {
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: var(--radius-lg);
        padding: 2rem 1.5rem;
        text-align: center;
        transition: all var(--transition);
        position: relative;
        overflow: hidden;
    }

    .struktur-card::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: var(--yellow);
        transform: scaleX(0);
        transition: transform var(--transition);
    }

    .struktur-card:hover {
        background: rgba(245, 197, 24, 0.06);
        border-color: rgba(245, 197, 24, 0.2);
        transform: translateY(-6px);
    }

    .struktur-card:hover::after { transform: scaleX(1); }

    .struktur-card .s-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: rgba(245, 197, 24, 0.1);
        border: 1.5px solid rgba(245, 197, 24, 0.25);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.2rem;
        transition: all var(--transition);
    }

    .struktur-card:hover .s-icon {
        background: var(--yellow);
        border-color: var(--yellow);
    }

    .struktur-card .s-icon i {
        font-size: 1.2rem;
        color: var(--yellow);
        transition: color var(--transition);
    }

    .struktur-card:hover .s-icon i { color: var(--navy); }

    .struktur-card h4 {
        font-family: var(--font-head);
        font-size: 0.95rem;
        font-weight: 800;
        color: var(--white);
        margin-bottom: 0.7rem;
        line-height: 1.3;
    }

    .struktur-card p {
        font-size: 0.8rem;
        color: rgba(255,255,255,0.45);
        line-height: 1.7;
    }

    /* Departemen grid */
    .dept-title {
        font-family: var(--font-head);
        font-size: 1rem;
        font-weight: 700;
        color: rgba(255,255,255,0.4);
        letter-spacing: 0.12em;
        text-transform: uppercase;
        text-align: center;
        margin-bottom: 1.5rem;
    }

    .dept-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.2rem;
    }

    .dept-card {
        background: rgba(255,255,255,0.03);
        border: 1px solid rgba(255,255,255,0.07);
        border-radius: var(--radius);
        padding: 1.5rem 1.2rem;
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        transition: all var(--transition);
    }

    .dept-card:hover {
        background: rgba(255,255,255,0.06);
        border-color: rgba(245,197,24,0.15);
        transform: translateY(-3px);
    }

    .dept-card-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background: rgba(245,197,24,0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .dept-card-icon i { font-size: 1rem; color: var(--yellow); }

    .dept-card-info h5 {
        font-family: var(--font-head);
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--white);
        margin-bottom: 0.25rem;
    }

    .dept-card-info span {
        font-size: 0.72rem;
        color: rgba(255,255,255,0.4);
        display: block;
    }

    /* ============================
       CTA SECTION
    ============================ */
    .cta-section {
        background: var(--gray-100);
        text-align: center;
    }

    .cta-box {
        background: var(--navy);
        border-radius: var(--radius-lg);
        padding: 5rem 3rem;
        position: relative;
        overflow: hidden;
    }

    .cta-box::before {
        content: '';
        position: absolute;
        width: 400px;
        height: 400px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(245,197,24,0.18) 0%, transparent 70%);
        top: -100px;
        right: -100px;
    }

    .cta-box::after {
        content: '';
        position: absolute;
        width: 300px;
        height: 300px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(21,35,100,0.6) 0%, transparent 70%);
        bottom: -80px;
        left: -80px;
    }

    .cta-box .container { position: relative; z-index: 2; }

    .cta-box .section-tag { background: rgba(245,197,24,0.1); }

    .cta-box h2 {
        font-family: var(--font-head);
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 800;
        color: var(--white);
        letter-spacing: -0.02em;
        margin-bottom: 1.2rem;
    }

    .cta-box h2 span { color: var(--yellow); }

    .cta-box p {
        color: rgba(255,255,255,0.55);
        font-size: 1.05rem;
        max-width: 500px;
        margin: 0 auto 2.5rem;
        line-height: 1.8;
    }

    .cta-buttons {
        display: flex;
        justify-content: center;
        gap: 1rem;
        flex-wrap: wrap;
    }

    /* ============================
       FOOTER
    ============================ */
    .footer {
        background: var(--navy);
        border-top: 1px solid rgba(255,255,255,0.07);
        padding: 4rem 0 2rem;
    }

    .footer-grid {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr;
        gap: 4rem;
        margin-bottom: 3rem;
    }

    .footer-brand .navbar-title {
        font-size: 1.2rem;
        margin-top: 0.7rem;
    }

    .footer-desc {
        font-size: 0.87rem;
        color: rgba(255,255,255,0.4);
        line-height: 1.85;
        margin-top: 1rem;
        max-width: 300px;
    }

    .footer-tagline {
        display: inline-block;
        margin-top: 1.2rem;
        font-family: var(--font-head);
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.1em;
        color: var(--yellow);
        border-left: 2px solid var(--yellow);
        padding-left: 10px;
    }

    .footer-col h5 {
        font-family: var(--font-head);
        font-size: 0.8rem;
        font-weight: 700;
        color: rgba(255,255,255,0.5);
        letter-spacing: 0.12em;
        text-transform: uppercase;
        margin-bottom: 1.2rem;
    }

    .footer-links {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 0.7rem;
    }

    .footer-links a {
        font-size: 0.87rem;
        color: rgba(255,255,255,0.5);
        transition: color var(--transition);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .footer-links a:hover { color: var(--yellow); }
    .footer-links a i { font-size: 0.7rem; color: var(--yellow); }

    .footer-bottom {
        border-top: 1px solid rgba(255,255,255,0.07);
        padding-top: 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .footer-bottom p {
        font-size: 0.8rem;
        color: rgba(255,255,255,0.3);
    }

    .footer-bottom span { color: var(--yellow); }

    .social-links {
        display: flex;
        gap: 0.7rem;
    }

    .social-link {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        color: rgba(255,255,255,0.5);
        font-size: 0.85rem;
        transition: all var(--transition);
    }

    .social-link:hover {
        background: var(--yellow);
        border-color: var(--yellow);
        color: var(--navy);
        transform: translateY(-2px);
    }

    /* ============================
       SCROLL TO TOP
    ============================ */
    .scroll-top {
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        width: 48px;
        height: 48px;
        background: var(--yellow);
        color: var(--navy);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        cursor: pointer;
        box-shadow: 0 8px 24px var(--yellow-glow);
        opacity: 0;
        transform: translateY(20px);
        transition: all var(--transition);
        z-index: 999;
        border: none;
    }

    .scroll-top.visible {
        opacity: 1;
        transform: translateY(0);
    }

    .scroll-top:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 32px rgba(245,197,24,0.5);
    }

    /* ============================
       ANIMATIONS
    ============================ */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeInRight {
        from { opacity: 0; transform: translateX(40px); }
        to   { opacity: 1; transform: translateX(0); }
    }

    .reveal {
        opacity: 0;
        transform: translateY(32px);
        transition: opacity 0.7s ease, transform 0.7s ease;
    }

    .reveal.visible {
        opacity: 1;
        transform: translateY(0);
    }

    /* ============================
       RESPONSIVE
    ============================ */
    @media (max-width: 1024px) {
        .strukturcard-grid { grid-template-columns: repeat(2, 1fr); }
        .dept-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 768px) {
        .section { padding: 70px 0; }

        .navbar .nav-links, .nav-cta { display: none; }
        .hamburger { display: flex; }

        .hero .container {
            grid-template-columns: 1fr;
            text-align: center;
        }

        .hero-tagline { margin-left: auto; margin-right: auto; }
        .hero-desc { margin-left: auto; margin-right: auto; }
        .hero-buttons { justify-content: center; }
        .hero-visual { order: -1; max-width: 440px; margin: 0 auto; }

        .vm-grid { grid-template-columns: 1fr; }

        .proker-item {
            grid-template-columns: 1fr;
            gap: 2rem;
            padding: 3rem 0;
        }

        .proker-item.reverse .proker-visual { order: 0; }
        .proker-item.reverse .proker-content { order: 0; }

        .strukturcard-grid { grid-template-columns: 1fr 1fr; }
        .dept-grid { grid-template-columns: 1fr; }

        .footer-grid { grid-template-columns: 1fr; gap: 2rem; }

        .cta-box { padding: 3.5rem 1.5rem; }
    }

    @media (max-width: 480px) {
        .container { padding: 0 1.2rem; }
        .strukturcard-grid { grid-template-columns: 1fr; }
        .hero-stat-grid { grid-template-columns: 1fr 1fr; }
    }
    </style>
</head>
<body>

<nav class="navbar" id="navbar">
    <div class="container">
        <div class="navbar-brand">
            <img src="logo-removebg-preview.png" alt="Logo HMIT" style="width: 42px; height: auto;">
            <div class="navbar-title">
                <?= $site_name ?>
                <small><?= $full_name ?></small>
            </div>
        </div>

        <ul class="nav-links">
            <li><a href="#tentang">Tentang</a></li>
            <li><a href="#visi-misi">Visi Misi</a></li>
            <li><a href="#program-kerja">Program Kerja</a></li>
            <li><a href="#struktur">Struktur</a></li>
            <li><a href="#gabung" class="nav-cta">Bergabung</a></li>
        </ul>

        <div class="hamburger" onclick="toggleMenu()">
            <span></span><span></span><span></span>
        </div>
    </div>
</nav>