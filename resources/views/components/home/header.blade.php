<header class="site-header">
    <div class="container nav">
        <a href="{{ url('/') }}" class="brand" aria-label="Beranda">
            <img class="brand-logo-img" src="{{ route('assets.logo.header') }}" alt="Logo" />
            <div class="brand-lines">
                <span class="brand-text">Arsenic Project</span>
                <span class="brand-subtext">Scalable Solutions, Sustainable Growth</span>
            </div>
        </a>
        <nav class="menu">
            {{-- <a href="{{ url('/blog') }}">Blog</a> --}}
            <div class="mega" aria-haspopup="true">
                <a href="{{ url('/#service-section') }}" class="mega-toggle">Solutions</a>
                <div class="mega-menu" role="menu">
                    <div class="mega-left">
                        <button class="mega-cat active" data-cat="operasional" type="button">
                            <div class="title">Operasional Bisnis</div>
                            <div class="desc">Integrasi proses inti dan otomasi</div>
                        </button>
                        <button class="mega-cat" data-cat="pendidikan" type="button">
                            <div class="title">Pendidikan</div>
                            <div class="desc">Kelola materi, kelas, dan akademik</div>
                        </button>
                        <button class="mega-cat" data-cat="pemerintahan" type="button">
                            <div class="title">Pemerintahan</div>
                            <div class="desc">Standarisasi tata kelola daerah</div>
                        </button>
                        <button class="mega-cat" data-cat="lainnya" type="button">
                            <div class="title">Lainnya</div>
                            <div class="desc">Modul pendukung operasional</div>
                        </button>
                    </div>
                    <div class="mega-right">
                        <div class="mega-items active" data-cat="operasional">
                            <a class="mega-item" href="{{ url('/?svc=erp#service-section') }}"><span
                                    class="mega-icon">🧩</span>
                                <div><strong>ERP</strong>
                                    <div class="muted">Platform integrasi proses bisnis</div>
                                </div>
                            </a>
                            <a class="mega-item" href="{{ url('/?svc=hris#service-section') }}"><span
                                    class="mega-icon">🧑‍💼</span>
                                <div><strong>HRIS</strong>
                                    <div class="muted">Data karyawan & payroll</div>
                                </div>
                            </a>
                            <a class="mega-item" href="{{ url('/?svc=wms#service-section') }}"><span
                                    class="mega-icon">🏬</span>
                                <div><strong>WMS</strong>
                                    <div class="muted">Operasi gudang efisien</div>
                                </div>
                            </a>
                            <a class="mega-item" href="{{ url('/?svc=procurement#service-section') }}"><span
                                    class="mega-icon">🛒</span>
                                <div><strong>Procurement</strong>
                                    <div class="muted">Pengadaan transparan</div>
                                </div>
                            </a>
                            <a class="mega-item" href="{{ url('/?svc=finance#service-section') }}"><span
                                    class="mega-icon">📈</span>
                                <div><strong>Finance</strong>
                                    <div class="muted">Anggaran & kontrol biaya</div>
                                </div>
                            </a>
                            <a class="mega-item" href="{{ url('/?svc=crm#service-section') }}"><span
                                    class="mega-icon">👥</span>
                                <div><strong>CRM</strong>
                                    <div class="muted">Relasi & retensi pelanggan</div>
                                </div>
                            </a>
                            <a class="mega-item" href="{{ url('/?svc=pos#service-section') }}"><span
                                    class="mega-icon">💳</span>
                                <div><strong>POS</strong>
                                    <div class="muted">Kasir cepat & laporan</div>
                                </div>
                            </a>
                            <a class="mega-item" href="{{ url('/?svc=inventory#service-section') }}"><span
                                    class="mega-icon">📦</span>
                                <div><strong>Inventory</strong>
                                    <div class="muted">Persediaan multi-gudang</div>
                                </div>
                            </a>
                            <a class="mega-item" href="{{ url('/?svc=pms#service-section') }}"><span
                                    class="mega-icon">🗂️</span>
                                <div><strong>Project Management</strong>
                                    <div class="muted">Perencanaan & eksekusi</div>
                                </div>
                            </a>
                            <a class="mega-item" href="{{ url('/?svc=ecommerce#service-section') }}"><span
                                    class="mega-icon">🛍️</span>
                                <div><strong>E-Commerce</strong>
                                    <div class="muted">Jual-beli terintegrasi</div>
                                </div>
                            </a>
                        </div>
                        <div class="mega-items" data-cat="pendidikan">
                            <a class="mega-item" href="{{ url('/?svc=lms#service-section') }}"><span
                                    class="mega-icon">🎓</span>
                                <div><strong>LMS</strong>
                                    <div class="muted">Materi & ujian online</div>
                                </div>
                            </a>
                            <a class="mega-item" href="{{ url('/?svc=sis#service-section') }}"><span
                                    class="mega-icon">🏫</span>
                                <div><strong>SIS</strong>
                                    <div class="muted">Data siswa & akademik</div>
                                </div>
                            </a>
                            <a class="mega-item" href="{{ url('/?svc=elearning#service-section') }}"><span
                                    class="mega-icon">💻</span>
                                <div><strong>E-Learning</strong>
                                    <div class="muted">Pembelajaran digital</div>
                                </div>
                            </a>
                        </div>
                        <div class="mega-items" data-cat="pemerintahan">
                            <a class="mega-item" href="{{ url('/?svc=simda#service-section') }}"><span
                                    class="mega-icon">🏛️</span>
                                <div><strong>SIMDA</strong>
                                    <div class="muted">Manajemen daerah</div>
                                </div>
                            </a>
                            <a class="mega-item" href="{{ url('/?svc=sipd#service-section') }}"><span
                                    class="mega-icon">🏢</span>
                                <div><strong>SIPD</strong>
                                    <div class="muted">Tata kelola pemerintah</div>
                                </div>
                            </a>
                        </div>
                        <div class="mega-items" data-cat="lainnya">
                            <a class="mega-item" href="{{ url('/?svc=fleet#service-section') }}"><span
                                    class="mega-icon">⚙️</span>
                                <div><strong>Fleet</strong>
                                    <div class="muted">Operasional kendaraan</div>
                                </div>
                            </a>
                            <a class="mega-item" href="{{ url('/?svc=booking#service-section') }}"><span
                                    class="mega-icon">📅</span>
                                <div><strong>Booking</strong>
                                    <div class="muted">Pemesanan & jadwal</div>
                                </div>
                            </a>
                            <a class="mega-item" href="{{ url('/?svc=membership#service-section') }}"><span
                                    class="mega-icon">🎟️</span>
                                <div><strong>Membership</strong>
                                    <div class="muted">Keanggotaan & benefit</div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <a href="{{ url('/tentang') }}">Our Portofolio</a>
            <a href="{{ url('/tentang') }}">Tentang Kami</a>
            {{-- <a href="{{ url('/#informasi') }}">Informasi Bisnis</a> --}}
        </nav>
        <div class="actions">
            <a class="btn btn-primary" href="https://wa.me/6285931415505" target="_blank"
                rel="noopener">Konsultasi</a>
            @php($onLogin = Request::is('login'))
            @php($onRegister = Request::is('register'))
            @if ($onLogin)
                <a class="btn btn-outline" href="{{ url('/register') }}">Register</a>
            @elseif ($onRegister)
                <a class="btn btn-outline" href="{{ url('/login') }}">Login</a>
            @else
                <a class="btn btn-outline" href="{{ url('/login') }}">Login & Register</a>
            @endif
        </div>
    </div>
</header>

<style>
    /* Layout dasar header (scoped) */
    .site-header {
        position: sticky;
        top: 0;
        background: #fff;
        z-index: 40;
        border-bottom: 1px solid #f2f2f2;
    }

    .site-header .nav {
        display: flex;
        align-items: center;
        justify-content: space-between;
        height: 64px;
    }

    .site-header .brand {
        display: flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        color: inherit;
    }

    .site-header .brand-lines {
        display: flex;
        flex-direction: column;
        line-height: 1.05;
    }

    .site-header .brand-text {
        font-weight: 600;
    }

    .site-header .brand-subtext {
        font-size: 10px;
        color: #6b7280;
        margin-top: 2px;
        letter-spacing: -0.01em;
    }

    .site-header .brand-logo-img {
        height: 28px;
        width: auto;
        display: inline-block;
    }

    .site-header .menu {
        display: flex;
        gap: 22px;
    }

    .site-header .menu a {
        color: #4b5563;
        text-decoration: none;
        font-weight: 500;
        transition: color .15s ease;
        position: relative;
    }

    .site-header .menu a:hover {
        color: #111827;
    }

    .site-header .actions {
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .site-header .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 16px;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        transition: filter .15s ease, background .15s ease, color .15s ease;
    }

    .site-header .btn-primary {
        background: var(--green);
        color: #fff;
        border: 1px solid var(--green);
    }

    .site-header .btn-outline {
        border: 1px solid var(--green);
        color: var(--green);
    }

    .site-header .btn-outline:hover {
        background: var(--green);
        color: #fff;
    }

    /* Mega dropdown styles (scoped to header) */
    .site-header .mega {
        position: relative;
    }

    .site-header .brand {
        text-decoration: none;
        color: inherit;
    }

    .site-header .mega-toggle {
        position: relative;
    }

    .site-header .mega-toggle::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: -6px;
        width: 0;
        height: 2px;
        background: var(--green);
        transition: width .15s ease;
    }

    .site-header .mega:hover .mega-toggle::after {
        width: 100%;
    }

    .site-header .mega-menu {
        position: absolute;
        top: calc(100% + 12px);
        left: 50%;
        transform: translateX(-50%);
        width: min(980px, calc(100vw - 40px));
        display: none;
        grid-template-columns: 280px 1fr;
        gap: 16px;
        padding: 16px;
        background: #fff;
        border: 1px solid #eef2f7;
        border-radius: 12px;
        box-shadow: var(--shadow);
        z-index: 60;
    }

    .site-header .mega:hover .mega-menu {
        display: grid;
    }

    .site-header .mega-menu::before {
        content: "";
        position: absolute;
        top: -10px;
        left: 50%;
        width: 18px;
        height: 18px;
        background: #fff;
        border-left: 1px solid #eef2f7;
        border-top: 1px solid #eef2f7;
        transform: translateX(-50%) rotate(45deg);
        box-shadow: var(--shadow);
    }

    .site-header .mega-left {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .site-header .mega-cat {
        text-align: left;
        padding: 10px 12px;
        border-radius: 10px;
        border: 1px solid transparent;
        background: #fff;
        color: #111827;
        cursor: pointer;
    }

    .site-header .mega-cat .title {
        font-weight: 600;
        font-size: 14px;
    }

    .site-header .mega-cat .desc {
        font-size: 12px;
        color: #6b7280;
        margin-top: 4px;
    }

    .site-header .mega-cat:hover {
        background: #f3f4f6;
    }

    .site-header .mega-cat.active {
        background: rgba(25, 212, 138, .08);
        border-color: rgba(25, 212, 138, .24);
    }

    .site-header .mega-right {
        min-height: 220px;
    }

    .site-header .mega-items {
        display: none;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px 16px;
    }

    .site-header .mega-items.active {
        display: grid;
    }

    .site-header .mega-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 8px;
        border-radius: 10px;
        text-decoration: none;
        color: #111827;
    }

    .site-header .mega-item:hover {
        background: #f3f4f6;
    }

    .site-header .mega-icon {
        display: inline-flex;
        width: 26px;
        height: 26px;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        background: rgba(25, 212, 138, .12);
        color: #10b981;
        font-size: 14px;
    }
</style>

<script>
    // Interaksi kategori ke daftar item
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.querySelector('.site-header .mega');
        if (!container) return;
        const cats = container.querySelectorAll('.mega-cat');
        const lists = container.querySelectorAll('.mega-items');
        cats.forEach(btn => {
            btn.addEventListener('mouseenter', () => {
                cats.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                const id = btn.dataset.cat;
                lists.forEach(l => {
                    if (l.getAttribute('data-cat') === id) l.classList.add('active');
                    else l.classList.remove('active');
                });
            });
        });
    });
</script>
