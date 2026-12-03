
@extends('layouts.app')

@section('title', 'Dashboard SIPEKA')
@section('page-title', 'Dashboard SIPEKA')

@section('content')

<style>
    .public-dashboard {
        font-family: 'DM Sans', sans-serif;
        color: #302c45;
    }

    .public-dashboard * {
        box-sizing: border-box;
    }

    .welcome-card {
        background: linear-gradient(120deg, #6352b8, #8978d9);
        border-radius: 22px;
        padding: 32px;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 25px;
        position: relative;
        overflow: hidden;
        margin-bottom: 25px;
    }

    .welcome-card h2 {
        font-size: 27px;
        font-weight: 800;
        margin: 0 0 12px;
        color: white;
    }

    .welcome-card p {
        margin: 0;
        line-height: 1.7;
        color: #eeeaff;
        max-width: 550px;
    }

    .welcome-icon {
        width: 100px;
        height: 100px;
        background: rgba(255,255,255,.15);
        border-radius: 25px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        flex-shrink: 0;
    }

    .section-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 28px 0 17px;
    }

    .section-heading h3 {
        margin: 0;
        font-size: 19px;
        font-weight: 800;
        color: #302c45;
    }

    .section-heading p {
        margin: 5px 0 0;
        font-size: 13px;
        color: #88849a;
    }

    .public-stat-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
    }

    .public-stat {
        background: white;
        border: 1px solid #eeebf7;
        border-radius: 18px;
        padding: 22px;
        box-shadow: 0 5px 18px rgba(50,40,90,.035);
    }

    .stat-icon {
        width: 45px;
        height: 45px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
        margin-bottom: 15px;
    }

    .stat-purple { background: #eee9ff; }
    .stat-blue { background: #e4f1ff; }
    .stat-green { background: #e1f8ed; }
    .stat-orange { background: #fff0df; }

    .public-stat h4 {
        margin: 0;
        font-size: 25px;
        font-weight: 800;
        color: #302c45;
    }

    .public-stat span {
        display: block;
        font-size: 12px;
        color: #88849a;
        margin-top: 7px;
    }

    .public-feature-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
    }

    .public-feature {
        background: white;
        border: 1px solid #eeebf7;
        border-radius: 18px;
        padding: 23px;
        cursor: pointer;
        transition: .2s;
        text-align: left;
        width: 100%;
    }

    .public-feature:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(70,55,130,.09);
        border-color: #c8baff;
    }

    .feature-icon {
        width: 50px;
        height: 50px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
        background: #eee9ff;
        margin-bottom: 16px;
    }

    .public-feature h4 {
        font-size: 15px;
        font-weight: 800;
        margin: 0 0 9px;
        color: #302c45;
    }

    .public-feature p {
        font-size: 12px;
        line-height: 1.7;
        margin: 0;
        color: #88849a;
    }

    .feature-arrow {
        display: block;
        text-align: right;
        color: #7866c9;
        margin-top: 15px;
        font-size: 18px;
    }

    .public-info-card {
        margin-top: 25px;
        background: white;
        border: 1px solid #eeebf7;
        border-radius: 20px;
        padding: 25px;
    }

    .public-info-card h3 {
        margin: 0 0 12px;
        font-size: 18px;
        font-weight: 800;
    }

    .public-info-card p {
        margin: 0;
        font-size: 13px;
        color: #88849a;
        line-height: 1.8;
    }

    .public-info-items {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
        margin-top: 20px;
    }

    .public-info-item {
        padding: 15px;
        background: #f8f6ff;
        border-radius: 14px;
        font-size: 13px;
        font-weight: 700;
    }

    .public-info-item span {
        display: block;
        font-size: 11px;
        color: #88849a;
        margin-top: 7px;
        font-weight: 400;
    }

    /* POPUP LOGIN */
    .sipeka-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(30,25,50,.55);
        backdrop-filter: blur(5px);
        z-index: 99999;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .sipeka-modal-overlay.active {
        display: flex;
    }

    .sipeka-modal {
        background: white;
        width: 100%;
        max-width: 420px;
        border-radius: 24px;
        padding: 32px;
        text-align: center;
        box-shadow: 0 20px 70px rgba(0,0,0,.2);
        animation: modalAppear .25s ease;
    }

    @keyframes modalAppear {
        from {
            opacity: 0;
            transform: translateY(15px) scale(.97);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .modal-icon {
        width: 75px;
        height: 75px;
        background: #eee9ff;
        border-radius: 22px;
        margin: 0 auto 20px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 35px;
    }

    .sipeka-modal h3 {
        font-size: 22px;
        font-weight: 800;
        margin: 0 0 12px;
        color: #302c45;
    }

    .sipeka-modal p {
        font-size: 13px;
        color: #88849a;
        line-height: 1.8;
        margin-bottom: 25px;
    }

    .modal-buttons {
        display: flex;
        flex-direction: column;
        gap: 11px;
    }

    .modal-btn {
        display: block;
        text-decoration: none;
        border: none;
        border-radius: 12px;
        padding: 14px;
        font-weight: 800;
        font-size: 14px;
        cursor: pointer;
        transition: .2s;
    }

    .modal-login {
        color: white;
        background: #6d5ac7;
    }

    .modal-login:hover {
        background: #5946b0;
        color: white;
    }

    .modal-register {
        color: #6d5ac7;
        background: #eee9ff;
    }

    .modal-register:hover {
        background: #e1d9ff;
        color: #5946b0;
    }

    .modal-close {
        color: #77738a;
        background: #f4f2f8;
    }

    @media(max-width: 900px) {
        .public-stat-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .public-feature-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 600px) {
        .welcome-card {
            padding: 24px;
        }

        .welcome-card h2 {
            font-size: 22px;
        }

        .welcome-icon {
            display: none;
        }

        .public-stat-grid,
        .public-feature-grid,
        .public-info-items {
            grid-template-columns: 1fr;
        }

        .public-stat {
            padding: 18px;
        }

        .sipeka-modal {
            padding: 25px;
        }
    }
</style>

<div class="public-dashboard">

    {{-- WELCOME --}}
    <div class="welcome-card">
        <div>
            <h2>Selamat Datang di SIPEKA! 👋</h2>

            <p>
                Sistem Informasi Pengelolaan Sampah.
                Pantau pengelolaan sampah, proses pengangkutan,
                dan berbagai kegiatan pengelolaan lingkungan
                melalui satu sistem terpadu.
            </p>
        </div>

        <div class="welcome-icon">♻️</div>
    </div>

    {{-- STATISTIK --}}
    <div class="section-heading">
        <div>
            <h3>Ringkasan SIPEKA</h3>
            <p>Informasi umum pengelolaan sampah</p>
        </div>
    </div>

    <div class="public-stat-grid">

        <div class="public-stat">
            <div class="stat-icon stat-purple">♻️</div>
            <h4>SIPEKA</h4>
            <span>Sistem Pengelolaan Sampah</span>
        </div>

        <div class="public-stat">
            <div class="stat-icon stat-blue">📋</div>
            <h4>Terintegrasi</h4>
            <span>Pencatatan data sampah</span>
        </div>

        <div class="public-stat">
            <div class="stat-icon stat-green">🚛</div>
            <h4>Terpantau</h4>
            <span>Proses pengangkutan</span>
        </div>

        <div class="public-stat">
            <div class="stat-icon stat-orange">🌱</div>
            <h4>Berkelanjutan</h4>
            <span>Pengelolaan lingkungan</span>
        </div>

    </div>

    {{-- FITUR --}}
    <div class="section-heading">
        <div>
            <h3>Jelajahi Fitur SIPEKA</h3>
            <p>Pilih fitur yang ingin kamu akses</p>
        </div>
    </div>

    <div class="public-feature-grid">

        <button type="button" class="public-feature guest-feature">
            <div class="feature-icon">📊</div>
            <h4>Data Sampah</h4>
            <p>Pencatatan, pemantauan, dan pengelolaan data sampah.</p>
            <span class="feature-arrow">→</span>
        </button>

        <button type="button" class="public-feature guest-feature">
            <div class="feature-icon">🚛</div>
            <h4>Pengangkutan</h4>
            <p>Informasi proses dan jadwal pengangkutan sampah.</p>
            <span class="feature-arrow">→</span>
        </button>

        <button type="button" class="public-feature guest-feature">
            <div class="feature-icon">🗂️</div>
            <h4>Pemilahan Sampah</h4>
            <p>Pengelolaan sampah berdasarkan kategori dan jenisnya.</p>
            <span class="feature-arrow">→</span>
        </button>

        <button type="button" class="public-feature guest-feature">
            <div class="feature-icon">🌱</div>
            <h4>Daur Ulang</h4>
            <p>Pengelolaan dan pemanfaatan sampah menjadi produk baru.</p>
            <span class="feature-arrow">→</span>
        </button>

        <button type="button" class="public-feature guest-feature">
            <div class="feature-icon">📈</div>
            <h4>Laporan</h4>
            <p>Rekapitulasi dan laporan pengelolaan sampah.</p>
            <span class="feature-arrow">→</span>
        </button>

        <button type="button" class="public-feature guest-feature">
            <div class="feature-icon">👥</div>
            <h4>Manajemen Petugas</h4>
            <p>Informasi pengelolaan dan administrasi petugas.</p>
            <span class="feature-arrow">→</span>
        </button>

    </div>

    {{-- INFORMASI --}}
    <div class="public-info-card">
        <h3>Pengelolaan Sampah Lebih Terarah ♻️</h3>

        <p>
            SIPEKA membantu mendukung proses pengelolaan sampah melalui
            pencatatan data, pemantauan kegiatan, pengangkutan, serta
            penyusunan laporan secara terstruktur.
        </p>

        <div class="public-info-items">
            <div class="public-info-item">
                📋 Pencatatan Terstruktur
                <span>Data lebih mudah dikelola</span>
            </div>

            <div class="public-info-item">
                🚛 Pemantauan Kegiatan
                <span>Proses lebih terorganisir</span>
            </div>

            <div class="public-info-item">
                📈 Informasi Terintegrasi
                <span>Mendukung evaluasi pengelolaan</span>
            </div>
        </div>
    </div>

</div>

{{-- MODAL LOGIN / DAFTAR --}}
<div class="sipeka-modal-overlay" id="sipekaGuestModal">

    <div class="sipeka-modal">

        <div class="modal-icon">🔐</div>

        <h3>Akses Fitur SIPEKA</h3>

        <p>
            Untuk mengakses fitur ini, silakan login terlebih dahulu
            atau daftar akun baru jika kamu belum memiliki akun.
        </p>

        <div class="modal-buttons">

            <a href="{{ route('login') }}" class="modal-btn modal-login">
                Login Sekarang
            </a>

            <a href="{{ route('register') }}" class="modal-btn modal-register">
                Daftar Akun
            </a>

            <button type="button" class="modal-btn modal-close" id="closeSipekaModal">
                Nanti Saja
            </button>

        </div>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const modal = document.getElementById('sipekaGuestModal');
        const closeButton = document.getElementById('closeSipekaModal');

        // Klik kartu fitur
        document.querySelectorAll('.guest-feature').forEach(function (feature) {
            feature.addEventListener('click', function () {
                modal.classList.add('active');
            });
        });

        // Tutup popup
        closeButton.addEventListener('click', function () {
            modal.classList.remove('active');
        });

        // Klik area luar popup
        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                modal.classList.remove('active');
            }
        });

        // ESC untuk menutup popup
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                modal.classList.remove('active');
            }
        });

        // Intercept link fitur navbar saat pengunjung belum login
        document.addEventListener('click', function (event) {

            const link = event.target.closest('a');

            if (!link) return;

            const href = link.getAttribute('href');

            if (!href) return;

            // Jangan intercept login, daftar, logout, atau halaman utama
            if (
                href.includes('/login') ||
                href.includes('/register') ||
                href.includes('/logout') ||
                href === '/' ||
                href === '#'
            ) {
                return;
            }

            // Link navbar fitur internal yang memerlukan login
            const protectedPrefixes = [
                '/admin',
                '/petugas',
                '/data-sampah',
                '/pengangkutan',
                '/pemilahan',
                '/daur-ulang',
                '/laporan',
                '/manajemen-petugas'
            ];

            const isProtectedFeature = protectedPrefixes.some(function (prefix) {
                return href.startsWith(prefix);
            });

            if (isProtectedFeature) {
                event.preventDefault();
                modal.classList.add('active');
            }

        });

    });
</script>

@endsection
