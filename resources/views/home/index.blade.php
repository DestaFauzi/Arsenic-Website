<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Arsenic Project — Home</title>

    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <link rel="icon" href="{{ route('assets.logo.header') }}" type="image/png" />

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        :root {
            --green: #19d48a;
            --dark: #1e1e1e;
            --muted: #6b7280;
            --radius: 12px;
            --shadow: 0 1px 2px rgba(17, 24, 39, 0.06), 0 6px 16px rgba(17, 24, 39, 0.06);
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            font-family: "Instrument Sans", ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, "Helvetica Neue", Arial, "Noto Sans", "Apple Color Emoji", "Segoe UI Emoji";
            color: #111827;
            background: #fff;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header */
        .site-header {
            position: sticky;
            top: 0;
            background: #fff;
            z-index: 40;
            border-bottom: 1px solid #f2f2f2;
        }

        .nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-lines {
            display: flex;
            flex-direction: column;
            line-height: 1.05;
        }

        .brand-text {
            font-weight: 600;
        }

        .brand-subtext {
            font-size: 10px;
            color: #6b7280;
            margin-top: 2px;
            letter-spacing: -0.01em;
        }

        .brand-logo {
            display: inline-flex;
            width: 22px;
            height: 22px;
            align-items: center;
            justify-content: center;
            background: var(--green);
            color: #fff;
            border-radius: 4px;
            font-size: 14px;
        }

        .brand-logo-img {
            height: 28px;
            width: auto;
            display: inline-block;
        }

        .menu {
            display: flex;
            gap: 22px;
        }

        .menu a {
            color: #4b5563;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.15s ease;
            position: relative;
        }

        .menu a:hover {
            color: #111827;
        }

        /* Dropdown Solusi */
        .dropdown {
            position: relative;
        }

        .dropdown-toggle::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -6px;
            width: 0;
            height: 2px;
            background: var(--green);
            transition: width 0.15s ease;
        }

        .dropdown:hover .dropdown-toggle::after {
            width: 100%;
        }

        .dropdown-menu {
            position: absolute;
            top: calc(100% + 12px);
            left: 0;
            width: 560px;
            display: none;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            padding: 16px;
            background: #fff;
            border: 1px solid #eef2f7;
            border-radius: 12px;
            box-shadow: var(--shadow);
            z-index: 50;
        }

        .dropdown:hover .dropdown-menu {
            display: grid;
        }

        .dropdown-group .group-title {
            font-weight: 600;
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 6px;
        }

        .dropdown-menu a {
            color: #374151;
            font-size: 14px;
            padding: 6px 8px;
            border-radius: 8px;
            transition: background 0.15s ease, color 0.15s ease;
            display: inline-block;
        }

        .dropdown-menu a:hover {
            background: #f3f4f6;
            color: #111827;
        }
        }

        .actions {
            /* tombol di kanan header */
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 16px;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            transition: filter 0.15s ease, background 0.15s ease, color 0.15s ease;
        }

        .btn-outline {
            border: 1px solid var(--green);
            color: var(--green);
        }

        .btn-outline:hover {
            background: var(--green);
            color: #fff;
        }

        /* Hero (Head) */
        .hero {
            position: relative;
            overflow: hidden;
        }

        .hero-banner {
            display: none;
        }

        .hero-inner {
            position: relative;
            height: 460px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            /* clip image & overlay */
            border-bottom-left-radius: 20px;
            border-bottom-right-radius: 20px;
            box-shadow: 0 20px 40px rgba(25, 212, 138, 0.18);
            /* soft green shadow */
        }

        .hero-image {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.85) saturate(1.02);
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(0, 0, 0, 0.28), rgba(0, 0, 0, 0.45));
        }

        .hero-content {
            position: relative;
            text-align: center;
            color: #fff;
            max-width: 800px;
            padding: 0 20px;
        }

        .hero-title {
            font-size: 34px;
            line-height: 1.25;
            font-weight: 700;
            letter-spacing: -0.02em;
            margin-bottom: 12px;
        }

        .hero-desc {
            font-size: 14px;
            color: #e5e7eb;
        }

        .hero-cta {
            margin-top: 24px;
            /* mengikuti posisi pada desain */
        }

        .btn-primary {
            background: var(--green);
            color: #fff;
            border: 1px solid var(--green);
        }

        .btn-primary:hover {
            filter: brightness(0.96);
        }

        .hero .btn-primary {
            background: #fff;
            color: var(--green);
            border: 1px solid var(--green);
            border-radius: 999px;
            /* bentuk pill */
            box-shadow: 0 8px 18px rgba(25, 212, 138, 0.25);
        }

        .hero .btn-primary:hover {
            background: #f3f4f6;
            box-shadow: 0 12px 24px rgba(25, 212, 138, 0.28);
            transform: translateY(-1px);
        }

        /* Service Section */
        .section {
            padding: 56px 0;
        }

        .section-title {
            text-align: center;
            font-weight: 700;
            font-size: 28px;
            letter-spacing: -0.02em;
            margin-bottom: 16px;
            position: relative;
        }

        .section-title::after {
            content: "";
            display: block;
            width: 48px;
            height: 3px;
            background: var(--green);
            border-radius: 3px;
            margin: 12px auto 0;
        }

        .services {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 18px;
        }

        /* Baris Services yang bisa di-scroll horizontal */
        .services-scroll {
            display: grid;
            grid-auto-flow: column;
            grid-auto-columns: minmax(220px, 1fr);
            gap: 16px;
            overflow-x: auto;
            padding-bottom: 8px;
            scroll-snap-type: x mandatory;
            -webkit-overflow-scrolling: touch;
            -ms-overflow-style: none;
            /* IE/Edge */
            scrollbar-width: none;
            /* Firefox */
            cursor: grab;
            user-select: none;
        }

        /* Hide scrollbar (WebKit) */
        .services-scroll::-webkit-scrollbar {
            display: none;
        }

        .services-scroll.dragging {
            cursor: grabbing;
        }

        .services-wrap {
            position: relative;
        }

        .scroll-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 36px;
            height: 36px;
            border-radius: 999px;
            border: 1px solid #e5e7eb;
            background: #fff;
            box-shadow: 0 8px 20px rgba(17, 24, 39, 0.08);
            color: #111827;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 2;
        }

        .scroll-btn.left {
            left: 6px;
        }

        .scroll-btn.right {
            right: 6px;
        }

        .scroll-btn:hover {
            filter: brightness(0.97);
        }

        .scroll-btn:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        .service-card {
            text-align: center;
            padding: 18px;
            border-radius: var(--radius);
            background: #fff;
            box-shadow: var(--shadow);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
            cursor: pointer;
            scroll-snap-align: center;
        }

        .service-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(17, 24, 39, 0.10);
        }

        .service-card.active {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(25, 212, 138, 0.20);
            border: 1px solid rgba(25, 212, 138, 0.35);
        }

        .service-icon {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(25, 212, 138, 0.12);
            color: #10b981;
            margin-bottom: 8px;
            font-size: 20px;
        }

        .service-title {
            font-weight: 600;
            font-size: 15px;
            letter-spacing: -0.005em;
        }

        /* Service Comment */
        .comment {
            background: #f8fafc;
            border: 1px solid #edf2f7;
            border-radius: var(--radius);
            padding: 24px;
            box-shadow: var(--shadow);
        }

        .comment p {
            color: #374151;
        }

        /* Alur Kerja */
        .steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 18px;
        }

        .step {
            position: relative;
            border: 1px solid #eef2f7;
            border-radius: 16px;
            padding: 16px;
            text-align: left;
            background: #fff;
            box-shadow: 0 12px 26px rgba(17,24,39,0.10);
            overflow: hidden;
            /* bentuk elegan: potongan kecil di sudut kiri bawah */
            clip-path: polygon(0 0, 100% 0, 100% 100%, 18px 100%, 0 calc(100% - 18px));
        }
        .step::after {
            content: "";
            position: absolute;
            bottom: -20px; right: -20px;
            width: 120px; height: 120px;
            background: radial-gradient(40px 40px at 80px 80px, rgba(25,212,138,0.14), rgba(25,212,138,0) 60%);
            pointer-events: none;
        }

        .step>div:first-child {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: var(--green);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .step h5 {
            margin: 8px 0 4px;
            font-size: 15px;
            letter-spacing: -0.005em;
        }

        .muted {
            color: var(--muted);
            font-size: 13px;
        }

        /* Blog */
        .blog-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 18px;
        }

        .blog-item {
            border: 1px solid #eef2f7;
            border-radius: var(--radius);
            padding: 16px;
            background: #fff;
            box-shadow: var(--shadow);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .blog-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(17, 24, 39, 0.10);
        }

        /* Hubungi Kami */
        .cta {
            position: relative;
            background: #fff;
            border: 1px solid #eef2f7;
            border-radius: 16px;
            padding: 36px;
            color: #111827;
            text-align: center;
            box-shadow: var(--shadow);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
            overflow: hidden;
        }

        .cta::before {
            /* aksen hijau sedikit lebih kuat */
            content: "";
            position: absolute;
            inset: 0;
            pointer-events: none;
            border-radius: inherit;
            background: linear-gradient(135deg, rgba(25, 212, 138, 0.24), rgba(25, 212, 138, 0.12));
        }

        .cta:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 30px rgba(17, 24, 39, 0.12);
        }

        .cta p {
            color: #4b5563;
        }

        .cta .btn-primary {
            /* tombol putih-hijau dengan hover */
            background: #fff;
            color: var(--green);
            border: 1px solid var(--green);
            box-shadow: var(--shadow);
        }

        .cta .btn-primary:hover {
            background: var(--green);
            color: #fff;
            box-shadow: 0 12px 24px rgba(25, 212, 138, 0.18);
            transform: translateY(-1px);
        }

        /* Solusi (penjelasan tiap layanan) */
        .solution-pane {
            background: #fff;
            border-radius: 16px;
            box-shadow: var(--shadow);
            padding: 24px;
        }

        .solution-title {
            font-size: 18px;
            font-weight: 700;
            letter-spacing: -0.01em;
            margin: 0 0 6px;
        }

        .solution-desc {
            color: #374151;
            margin: 0 0 12px;
        }

        .solution-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 10px 16px;
        }

        .solution-list li {
            position: relative;
            padding-left: 22px;
            color: #374151;
        }

        .solution-list li::before {
            content: "✓";
            position: absolute;
            left: 0;
            top: 0;
            color: var(--green);
            font-weight: 700;
        }

        .solution-cta {
            margin-top: 16px;
        }

        /* Footer */
        .site-footer {
            background: var(--green);
            color: #fff;
            margin-top: 40px;
        }

        .footer-top {
            height: 50px;
        }

        .footer-content {
            display: flex;
            gap: 40px;
            justify-content: space-between;
            padding: 26px 0;
        }

        .footer-brand .brand-text {
            color: #fff;
        }

        .footer-logo {
            height: 64px;
            width: auto;
        }

        .footer-brand .brand-logo-img {
            height: 64px;
            width: auto;
        }

        @media (max-width: 640px) {

            .footer-logo,
            .footer-brand .brand-logo-img {
                height: 44px;
            }
        }

        .socials {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .socials a {
            display: inline-flex;
            width: 28px;
            height: 28px;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            background: #12b97a;
            color: #fff;
            text-decoration: none;
            font-size: 12px;
            box-shadow: var(--shadow);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .socials a:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(17, 24, 39, 0.12);
        }

        .social-icon {
            width: 16px;
            height: 16px;
        }

        .footer-contact h4 {
            margin: 0 0 10px;
        }

        .footer-contact ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-contact li {
            margin-bottom: 8px;
            display: flex;
            align-items: center;
        }

        .contact-ico {
            display: inline-flex;
            width: 24px;
            height: 24px;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            background: rgba(255, 255, 255, 0.22);
            margin-right: 10px;
            color: #fff;
        }

        .contact-icon {
            width: 14px;
            height: 14px;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.25);
            padding: 14px 0;
            text-align: center;
        }

        /* Why (Mengapa Harus Arsenic Project) */
        .why-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }

        .why-card {
            position: relative;
            background: #fff;
            border: 1px solid #eef2f7;
            border-radius: 16px;
            padding: 18px;
            box-shadow: 0 14px 30px rgba(17, 24, 39, 0.10);
            overflow: hidden;
            /* bentuk unik: sudut kanan atas terpotong halus */
            clip-path: polygon(0 0, calc(100% - 18px) 0, 100% 18px, 100% 100%, 0 100%);
        }
        .why-card::before {
            content: "";
            position: absolute;
            top: -28px; left: -28px;
            width: 140px; height: 140px;
            border-radius: 50%;
            background: radial-gradient(56px 56px at 56px 56px, rgba(25,212,138,0.18), rgba(25,212,138,0) 60%);
            pointer-events: none;
        }

        .why-icon {
            display: inline-flex;
            width: 44px;
            height: 44px;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: rgba(25, 212, 138, 0.14);
            color: var(--green);
        }

        .why-title {
            font-weight: 600;
            margin-top: 12px;
        }

        .why-text {
            font-size: 13px;
            color: #6b7280;
            margin-top: 6px;
        }

        @media (max-width: 1024px) {
            .why-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 640px) {
            .why-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .hero-inner {
                height: 420px;
            }
        }

        @media (max-width: 768px) {
            .nav {
                height: 60px;
            }

            .hero-inner {
                height: 380px;
            }

            .section-title {
                font-size: 24px;
            }

            .services {
                gap: 16px;
            }

            .steps {
                gap: 16px;
            }
        }

        @media (max-width: 480px) {
            .hero-inner {
                height: 340px;
            }

            .hero-title {
                font-size: 26px;
            }

            .hero-desc {
                font-size: 13px;
            }
        }
    </style>
</head>

<body>
    @include('components.home.header')

    <main>
        <!-- Head / Hero -->
        <section class="hero" id="head">
            <div class="hero-banner"></div>
            <div class="container hero-inner">
                <img class="hero-image" src="{{ route('home.image') }}" alt="Laptop" />
                <div class="hero-overlay"></div>
                <div class="hero-content">
                    <h1 class="hero-title">Empower Your Business with Scalable Solutions</h1>
                    <p class="hero-desc">Bangun fondasi digital yang tumbuh bersama Arsenic Projects untuk efisiensi,
                        produktivitas, dan pertumbuhan berkelanjutan.</p>
                    <div class="hero-cta">
                        <a href="https://wa.me/6285931415505" class="btn btn-primary" target="_blank"
                            rel="noopener">Konsultasi</a>
                    </div>
                </div>
            </div>
        </section>
        <!-- Tentang Kami (ringkas di Home) -->
        <section class="section" id="tentang">
            <div class="container">
                <div class="comment" style="background:#fff;border-color:#eef2f7;">
                    <h2 class="section-title" style="margin-bottom:12px;">Tentang Kami</h2>
                    <p class="muted">Arsenic Project berfokus pada solusi digital terukur untuk membantu bisnis
                        bertransformasi secara efisien dan berkelanjutan. Kami menggabungkan praktik terbaik
                        engineering dengan insight bisnis untuk menghadirkan produk modular yang mudah diintegrasikan.
                    </p>
                </div>
            </div>
        </section>

        <!-- Service Section -->
        <section class="section" id="service-section">
            <h2 class="section-title">Services</h2>
            <div class="container services-wrap">
                <button class="scroll-btn left" aria-label="Scroll left">‹</button>
                <div class="services-scroll" id="servicesScroll">
                    <div class="service-card" data-key="pos">
                        <div class="service-icon">💳</div>
                        <div class="service-title">Point of Sale</div>
                    </div>
                    <div class="service-card" data-key="inventory">
                        <div class="service-icon">📦</div>
                        <div class="service-title">Inventory Management System</div>
                    </div>
                    <div class="service-card" data-key="crm">
                        <div class="service-icon">👥</div>
                        <div class="service-title">Customer Relationship Management</div>
                    </div>
                    <div class="service-card" data-key="finance">
                        <div class="service-icon">📈</div>
                        <div class="service-title">Finance Budgeting Management System</div>
                    </div>
                    <div class="service-card" data-key="fleet">
                        <div class="service-icon">⚙️</div>
                        <div class="service-title">Fleet Management System</div>
                    </div>
                    <div class="service-card" data-key="erp">
                        <div class="service-icon">🧩</div>
                        <div class="service-title">Enterprise Resource Planning (ERP)</div>
                    </div>
                    <div class="service-card" data-key="hris">
                        <div class="service-icon">🧑‍💼</div>
                        <div class="service-title">Human Resource Information System</div>
                    </div>
                    <div class="service-card" data-key="wms">
                        <div class="service-icon">🏬</div>
                        <div class="service-title">Warehouse Management System</div>
                    </div>
                    <div class="service-card" data-key="procurement">
                        <div class="service-icon">🛒</div>
                        <div class="service-title">Procurement System</div>
                    </div>
                    <div class="service-card" data-key="lms">
                        <div class="service-icon">🎓</div>
                        <div class="service-title">Learning Management System</div>
                    </div>
                    <div class="service-card" data-key="sis">
                        <div class="service-icon">🏫</div>
                        <div class="service-title">Student Information System</div>
                    </div>
                    <div class="service-card" data-key="elearning">
                        <div class="service-icon">💻</div>
                        <div class="service-title">E-Learning Platform</div>
                    </div>
                    <div class="service-card" data-key="ecommerce">
                        <div class="service-icon">🛍️</div>
                        <div class="service-title">Sistem E-Commerce & Retail</div>
                    </div>
                    <div class="service-card" data-key="pms">
                        <div class="service-icon">🗂️</div>
                        <div class="service-title">Project Management System</div>
                    </div>
                    <div class="service-card" data-key="simda">
                        <div class="service-icon">🏛️</div>
                        <div class="service-title">Sistem Informasi Manajemen Daerah</div>
                    </div>
                    <div class="service-card" data-key="sipd">
                        <div class="service-icon">🏢</div>
                        <div class="service-title">Sistem Informasi Pemerintahan Daerah</div>
                    </div>
                    <div class="service-card" data-key="booking">
                        <div class="service-icon">📅</div>
                        <div class="service-title">Booking System</div>
                    </div>
                    <div class="service-card" data-key="membership">
                        <div class="service-icon">🎟️</div>
                        <div class="service-title">Membership System</div>
                    </div>
                </div>
                <button class="scroll-btn right" aria-label="Scroll right">›</button>
            </div>
            <div class="container" style="margin-top: 18px;">
                <div class="solution-pane">
                    <h3 class="solution-title">Enterprise Resource Planning (ERP)</h3>
                    <p class="solution-desc">Platform terintegrasi untuk menyatukan proses inti bisnis.</p>
                    <ul class="solution-list">
                        <li>Integrasi modul keuangan, persediaan, penjualan, SDM</li>
                        <li>Single source of truth & otomatisasi proses</li>
                        <li>Workflow approval & audit trail</li>
                        <li>Dashboard eksekutif & KPI lintas departemen</li>
                    </ul>
                    <div class="solution-cta">
                        <a class="btn btn-primary" href="https://wa.me/6285931415505" target="_blank"
                            rel="noopener">Konsultasi</a>
                    </div>
                </div>
            </div>
        </section>

        {{-- <!-- Service Coment -->
        <section class="section" id="service-coment">
            <div class="container comment">
                <p>Solusi kami dirancang modular sehingga mudah beradaptasi dengan kebutuhan bisnis Anda, dari UMKM
                    hingga enterprise.</p>
            </div>
        </section> --}}



        <!-- Alur Kerja -->
        <section class="section" id="alur-kerja">
            <h2 class="section-title">Alur Kerja</h2>
            <div class="container steps">
                <div class="step">
                    <div>1</div>
                    <h5>Analisis</h5>
                    <div class="muted">Pemetaan kebutuhan</div>
                </div>
                <div class="step">
                    <div>2</div>
                    <h5>Desain</h5>
                    <div class="muted">Solusi terukur</div>
                </div>
                <div class="step">
                    <div>3</div>
                    <h5>Implementasi</h5>
                    <div class="muted">Eksekusi cepat</div>
                </div>
                <div class="step">
                    <div>4</div>
                    <h5>Optimasi</h5>
                    <div class="muted">Monitoring & scale</div>
                </div>
            </div>
        </section>

        <!-- Mengapa Harus Arsenic Project -->
        <section class="section" id="mengapa">
            <h2 class="section-title">Mengapa harus Arsenic Project?</h2>
            <div class="container why-grid">
                <div class="why-card">
                    <div class="why-icon">⚙️</div>
                    <div class="why-title">Scalable Infrastructure</div>
                    <p class="why-text">Arsitektur modular yang tumbuh seiring bisnis Anda tanpa migrasi yang
                        menyulitkan, cukup tambah kapabilitas saat dibutuhkan.</p>
                </div>
                <div class="why-card">
                    <div class="why-icon">👥</div>
                    <div class="why-title">Unlimited User</div>
                    <p class="why-text">Model lisensi fleksibel untuk tim lintas departemen. Akses tanpa batas, tetap
                        efisien dari tim kecil hingga enterprise.</p>
                </div>
                <div class="why-card">
                    <div class="why-icon">🛡️</div>
                    <div class="why-title">Secure & Protected</div>
                    <p class="why-text">Keamanan berlapis dengan kontrol peran, audit trail, dan enkripsi yang menjaga
                        data penting tetap aman.</p>
                </div>
                <div class="why-card">
                    <div class="why-icon">☁️</div>
                    <div class="why-title">Cloud Deployment</div>
                    <p class="why-text">Siap cloud maupun on‑premise. Implementasi cepat dengan biaya terukur dan
                        dukungan skalabilitas jangka panjang.</p>
                </div>
            </div>
        </section>

        <!-- Blog -->
        <section class="section" id="blog">
            <h2 class="section-title">Blog</h2>
            @php
                $categories = ($blogSettings && is_array($blogSettings->categories)) ? $blogSettings->categories : [];
                $trending = ($blogSettings && is_array($blogSettings->trending)) ? $blogSettings->trending : [];
                $authors = ($blogSettings && is_array($blogSettings->authors)) ? $blogSettings->authors : [];
            @endphp

            <div class="container" style="margin-bottom:12px;">
                @if(count($categories))
                    <div class="chip-group" aria-label="Kategori Blog">
                        @foreach($categories as $cat)
                            <span class="chip">{{ $cat }}</span>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="container blog-list">
                @forelse($trending as $title)
                    <div class="blog-item"><strong>{{ $title }}</strong>
                        <p class="muted">Trending</p>
                    </div>
                @empty
                    <div class="blog-item"><strong>Belum ada konten</strong>
                        <p class="muted">Isi Top Trend di pengaturan internal.</p>
                    </div>
                @endforelse
            </div>

            @if(count($authors))
            <div class="container" style="margin-top:12px;">
                <div class="chip-group" aria-label="Penulis Blog">
                    @foreach($authors as $au)
                        <span class="chip muted">{{ $au }}</span>
                    @endforeach
                </div>
            </div>
            @endif

            <style>
            .blog-list { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; }
            .blog-item { background:#fff; border:1px solid #e5e7eb; border-radius: 12px; padding: 14px; box-shadow: var(--shadow); }
            .chip-group { display:flex; gap:10px; flex-wrap:wrap; }
            .chip { display:inline-block; padding:6px 10px; border:1px solid #e5e7eb; border-radius:999px; background:#fff; }
            </style>
        </section>

        <!-- Hubungi Kami -->
        <section class="section" id="hubungi">
            <div class="container cta">
                <h2>Hubungi Kami</h2>
                <p>Kami siap membantu merancang solusi yang tepat untuk bisnis Anda.</p>
                <a class="btn btn-primary" href="https://wa.me/6285931415505" target="_blank"
                    rel="noopener">Konsultasi
                    Sekarang</a>
            </div>
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const details = {
                pos: {
                    title: 'Point of Sale (POS)',
                    desc: 'Sistem kasir cepat untuk operasional retail & F&B.',
                    features: [
                        'Penjualan cepat dengan barcode/shortcut',
                        'Stok realtime, notifikasi low-stock',
                        'Struk cetak & e-receipt',
                        'Laporan harian/mingguan, multi-cabang'
                    ]
                },
                inventory: {
                    title: 'Inventory Management System',
                    desc: 'Pelacakan persediaan multi-gudang yang akurat dan efisien.',
                    features: [
                        'SKU, lokasi gudang, dan stock opname',
                        'Batch/expiry dan kontrol kualitas',
                        'Reorder point otomatis',
                        'Integrasi POS dan e-commerce'
                    ]
                },
                crm: {
                    title: 'Customer Relationship Management',
                    desc: 'Kelola interaksi pelanggan untuk meningkatkan retensi dan penjualan.',
                    features: [
                        'Segmentasi pelanggan & profil 360°',
                        'Riwayat interaksi, ticketing, follow-up',
                        'Kampanye & notifikasi terjadwal',
                        'Analitik loyalitas & retensi'
                    ]
                },
                finance: {
                    title: 'Finance Budgeting Management System',
                    desc: 'Perencanaan anggaran dan kontrol biaya yang terukur.',
                    features: [
                        'Anggaran per departemen/proyek',
                        'Pencatatan pemasukan & pengeluaran',
                        'Forecast arus kas',
                        'Laporan keuangan ringkas'
                    ]
                },
                fleet: {
                    title: 'Fleet Management System',
                    desc: 'Pengelolaan armada kendaraan yang aman dan efisien.',
                    features: [
                        'Data kendaraan & jadwal servis',
                        'Pelacakan rute & biaya operasional',
                        'Manajemen pengemudi & perizinan',
                        'Analitik pemakaian & optimasi'
                    ]
                },
                erp: {
                    title: 'Enterprise Resource Planning (ERP)',
                    desc: 'Platform terintegrasi untuk menyatukan proses inti bisnis.',
                    features: [
                        'Integrasi modul keuangan, persediaan, penjualan, SDM',
                        'Single source of truth & otomatisasi proses',
                        'Workflow approval & audit trail',
                        'Dashboard eksekutif & KPI lintas departemen'
                    ]
                },
                hris: {
                    title: 'Human Resource Information System',
                    desc: 'Kelola data karyawan, kehadiran, payroll, dan penilaian.',
                    features: [
                        'Absensi & shift, cuti & lembur',
                        'Payroll & BPJS, slip gaji digital',
                        'Penilaian kinerja & kompetensi',
                        'Self-service karyawan & notifikasi'
                    ]
                },
                wms: {
                    title: 'Warehouse Management System',
                    desc: 'Operasi gudang yang efisien dan akurat.',
                    features: [
                        'Putaway, picking, packing',
                        'Batch/lot & expiry',
                        'Inventaris multi-lokasi',
                        'Integrasi barcode/QR'
                    ]
                },
                procurement: {
                    title: 'Procurement System',
                    desc: 'Pengadaan barang/jasa transparan dan terkontrol.',
                    features: [
                        'RFQ, PO, vendor management',
                        'Approval berjenjang & kontrak',
                        'Monitoring pengiriman & invoice',
                        'Integrasi keuangan & persediaan'
                    ]
                },
                lms: {
                    title: 'Learning Management System',
                    desc: 'Kelola materi, kelas, ujian, dan sertifikasi.',
                    features: [
                        'Kelas online & penjadwalan',
                        'Materi multimedia & forum',
                        'Ujian & penilaian otomatis',
                        'Sertifikat & pelaporan'
                    ]
                },
                sis: {
                    title: 'Student Information System',
                    desc: 'Administrasi data siswa, akademik, dan keuangan.',
                    features: [
                        'Data siswa & orang tua',
                        'Nilai, rapor, & absensi',
                        'Tagihan & pembayaran',
                        'Integrasi LMS/E-learning'
                    ]
                },
                elearning: {
                    title: 'E-Learning Platform',
                    desc: 'Platform pembelajaran digital mandiri interaktif.',
                    features: [
                        'Konten interaktif & kuis',
                        'Progress tracking & gamification',
                        'Diskusi & kolaborasi',
                        'Akses multi-device'
                    ]
                },
                ecommerce: {
                    title: 'Sistem E-Commerce & Retail',
                    desc: 'Jual-beli online terintegrasi dengan operasional toko.',
                    features: [
                        'Katalog & keranjang, pembayaran online',
                        'Manajemen pesanan & pengiriman',
                        'Promosi, voucher, & loyalti',
                        'Integrasi POS & persediaan'
                    ]
                },
                pms: {
                    title: 'Project Management System (PMS)',
                    desc: 'Perencanaan, eksekusi, dan monitoring proyek end-to-end.',
                    features: [
                        'Task & timeline, Gantt/Kanban',
                        'Resource & anggaran proyek',
                        'Risiko & issue tracking',
                        'Laporan progres & kolaborasi tim'
                    ]
                },
                simda: {
                    title: 'Sistem Informasi Manajemen Daerah',
                    desc: 'Pengelolaan data dan layanan di tingkat daerah.',
                    features: [
                        'Administrasi & perizinan daerah',
                        'Pelaporan & transparansi',
                        'Integrasi OPD & layanan publik',
                        'Analitik kebijakan'
                    ]
                },
                sipd: {
                    title: 'Sistem Informasi Pemerintahan Daerah',
                    desc: 'Mendukung tata kelola pemerintahan daerah terstandar.',
                    features: [
                        'Perencanaan & penganggaran',
                        'Dokumentasi & arsip kebijakan',
                        'Monitoring program & kegiatan',
                        'Pelaporan kinerja'
                    ]
                },
                booking: {
                    title: 'Booking System',
                    desc: 'Pemesanan layanan/jadwal dengan notifikasi otomatis.',
                    features: [
                        'Slot waktu & kapasitas',
                        'Pembayaran & invoice',
                        'Notifikasi & reminder',
                        'Integrasi kalender'
                    ]
                },
                membership: {
                    title: 'Membership System',
                    desc: 'Pengelolaan anggota, level, dan benefit keanggotaan.',
                    features: [
                        'Registrasi & verifikasi',
                        'Level/benefit & poin reward',
                        'Pembayaran & langganan',
                        'Portal anggota & laporan'
                    ]
                }
            };

            const pane = document.querySelector('.solution-pane');
            const titleEl = pane.querySelector('.solution-title');
            const descEl = pane.querySelector('.solution-desc');
            const listEl = pane.querySelector('.solution-list');

            function render(key) {
                const data = details[key];
                if (!data) return;
                titleEl.textContent = data.title;
                descEl.textContent = data.desc || '';
                listEl.innerHTML = '';
                data.features.forEach(f => {
                    const li = document.createElement('li');
                    li.textContent = f;
                    listEl.appendChild(li);
                });
            }

            const cards = document.querySelectorAll('.services-scroll .service-card');
            const container = document.querySelector('.services-scroll');

            function activateService(key, options = {}) {
                const updateUrl = options.updateUrl !== undefined ? options.updateUrl : true;
                const target = document.querySelector(`.services-scroll .service-card[data-key="${key}"]`);
                if (!target) return;
                cards.forEach(c => c.classList.remove('active'));
                target.classList.add('active');
                render(key);
                if (container) {
                    container.scrollLeft = target.offsetLeft - (container.clientWidth - target.clientWidth) / 2;
                }
                if (updateUrl) {
                    const url = new URL(window.location.href);
                    url.searchParams.set('svc', key);
                    history.replaceState(null, '',
                        `${url.pathname}?${url.searchParams.toString()}#service-section`);
                }
            }

            cards.forEach(card => {
                card.addEventListener('click', () => {
                    activateService(card.dataset.key, {
                        updateUrl: true
                    });
                });
            });

            const params = new URLSearchParams(window.location.search);
            const initialKey = params.get('svc') || 'erp';
            // Jangan ubah URL saat pertama kali render, agar tetap di root ("/") bila tanpa query.
            activateService(initialKey, {
                updateUrl: false
            });

            // Navigasi panah kiri/kanan
            const leftBtn = document.querySelector('.scroll-btn.left');
            const rightBtn = document.querySelector('.scroll-btn.right');
            const step = Math.max((container ? container.clientWidth : 0) * 0.8, 300);

            function updateArrowState() {
                if (!container || !leftBtn || !rightBtn) return;
                const maxScroll = container.scrollWidth - container.clientWidth;
                leftBtn.disabled = container.scrollLeft <= 2;
                rightBtn.disabled = container.scrollLeft >= (maxScroll - 2);
            }

            if (leftBtn && rightBtn && container) {
                leftBtn.addEventListener('click', () => {
                    container.scrollBy({
                        left: -step,
                        behavior: 'smooth'
                    });
                });
                rightBtn.addEventListener('click', () => {
                    container.scrollBy({
                        left: step,
                        behavior: 'smooth'
                    });
                });
                container.addEventListener('scroll', updateArrowState);
            }

            // Drag scrolling dengan cursor
            if (container) {
                let isDown = false;
                let startX = 0;
                let startScrollLeft = 0;

                container.addEventListener('mousedown', (e) => {
                    isDown = true;
                    container.classList.add('dragging');
                    startX = e.pageX;
                    startScrollLeft = container.scrollLeft;
                });

                window.addEventListener('mouseup', () => {
                    if (!isDown) return;
                    isDown = false;
                    container.classList.remove('dragging');
                });

                container.addEventListener('mouseleave', () => {
                    if (!isDown) return;
                    isDown = false;
                    container.classList.remove('dragging');
                });

                container.addEventListener('mousemove', (e) => {
                    if (!isDown) return;
                    const dx = e.pageX - startX;
                    container.scrollLeft = startScrollLeft - dx;
                });
            }

            // Set awal state tombol setelah posisi ERP dipusatkan
            updateArrowState();
        });
    </script>

    @include('components.home.footer')
</body>

</html>
