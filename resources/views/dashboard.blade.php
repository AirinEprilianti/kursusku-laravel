
@extends('layouts.app')

@section('title', 'Dashboard - KursusKu')

@section('content')

<style>
/* =========================
   DASHBOARD KURSUSKU
========================= */

.dashboard-page {
    min-height: 100vh;
    background: #f8f7ff;
    padding: 35px;
    font-family: 'Poppins', sans-serif;
    color: #29264f;
}

.dashboard-container {
    max-width: 1200px;
    margin: auto;
}

/* HERO */

.dashboard-hero {
    background: linear-gradient(120deg, #6825c9, #913df0);
    padding: 40px;
    border-radius: 24px;
    color: white;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(105, 39, 195, .2);
}

.dashboard-hero::before {
    content: "";
    position: absolute;
    width: 280px;
    height: 280px;
    border-radius: 50%;
    background: rgba(255,255,255,.09);
    right: -60px;
    top: -130px;
}

.dashboard-hero::after {
    content: "";
    position: absolute;
    width: 180px;
    height: 180px;
    border-radius: 50%;
    background: rgba(255,255,255,.08);
    right: 180px;
    bottom: -130px;
}

.hero-content {
    position: relative;
    z-index: 1;
}

.hero-label {
    display: inline-block;
    background: rgba(255,255,255,.18);
    padding: 7px 15px;
    border-radius: 30px;
    font-size: 13px;
    margin-bottom: 18px;
}

.dashboard-hero h1 {
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 12px;
    color: white;
}

.dashboard-hero p {
    font-size: 15px;
    color: rgba(255,255,255,.9);
    margin-bottom: 23px;
}

.hero-buttons {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.hero-btn {
    display: inline-block;
    text-decoration: none;
    padding: 12px 22px;
    border-radius: 11px;
    font-weight: 600;
    font-size: 14px;
    transition: .3s;
}

.hero-btn-primary {
    background: white;
    color: #702bd0;
}

.hero-btn-secondary {
    border: 1px solid rgba(255,255,255,.7);
    color: white;
}

.hero-btn:hover {
    transform: translateY(-3px);
    opacity: .9;
}

/* SECTION TITLE */

.dashboard-title {
    margin: 35px 0 20px;
}

.dashboard-title h2 {
    font-size: 22px;
    font-weight: 700;
    color: #29264f;
    margin-bottom: 5px;
}

.dashboard-title p {
    color: #817a9b;
    font-size: 14px;
}

/* STATISTICS */

.dashboard-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.stat-card {
    background: white;
    padding: 24px;
    border-radius: 18px;
    display: flex;
    align-items: center;
    gap: 18px;
    box-shadow: 0 5px 18px rgba(91,42,170,.08);
    transition: .3s;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(91,42,170,.13);
}

.stat-icon {
    width: 55px;
    height: 55px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 23px;
    flex-shrink: 0;
}

.icon-purple {
    background: #eee3ff;
    color: #792de0;
}

.icon-blue {
    background: #e4efff;
    color: #3976d8;
}

.icon-pink {
    background: #ffe6f2;
    color: #d64b91;
}

.stat-card h3 {
    font-size: 23px;
    font-weight: 700;
    margin: 0;
}

.stat-card p {
    font-size: 13px;
    color: #817a9b;
    margin: 3px 0 0;
}

/* QUICK MENU */

.quick-menu {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.quick-card {
    background: white;
    padding: 25px;
    border-radius: 18px;
    text-decoration: none;
    color: #29264f;
    box-shadow: 0 5px 18px rgba(91,42,170,.08);
    transition: .3s;
}

.quick-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(91,42,170,.13);
    color: #702bd0;
}

.quick-icon {
    width: 48px;
    height: 48px;
    border-radius: 13px;
    background: #eee3ff;
    color: #792de0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 21px;
    margin-bottom: 16px;
}

.quick-card h3 {
    font-size: 17px;
    font-weight: 700;
    margin-bottom: 8px;
}

.quick-card p {
    font-size: 13px;
    color: #817a9b;
    margin-bottom: 15px;
}

.quick-link {
    color: #792de0;
    font-size: 13px;
    font-weight: 600;
}

/* FOOTER */

.dashboard-footer {
    text-align: center;
    color: #9992ad;
    font-size: 12px;
    margin-top: 40px;
}

/* RESPONSIVE */

@media(max-width: 850px) {
    .dashboard-stats,
    .quick-menu {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 600px) {
    .dashboard-page {
        padding: 20px 15px;
    }

    .dashboard-hero {
        padding: 27px 22px;
    }

    .dashboard-hero h1 {
        font-size: 25px;
    }

    .dashboard-stats,
    .quick-menu {
        grid-template-columns: 1fr;
    }
}
</style>


<div class="dashboard-page">
<div class="dashboard-container">

    <!-- HERO DASHBOARD -->

    
<section class="dashboard-hero">

    <div class="hero-content">

        <span class="hero-label">
            <i class="fas fa-graduation-cap"></i>
            Dashboard KursusKu
        </span>

        <h1>
            Halo, {{ auth()->user()->name ?? 'Administrator KursusKu' }} 👋
        </h1>

        <p>
            Anda berhasil login sebagai
            <strong>Admin</strong>.
        </p>

        <p class="login-time">
            <i class="fas fa-clock"></i>
            Login terakhir:
            {{ session('last_login')
                ? \Carbon\Carbon::parse(session('last_login'))->format('d/m/Y H:i')
                : now()->format('d/m/Y H:i') }}
        </p>

        <div class="hero-buttons">

            <a href="{{ url('/profil') }}"
               class="hero-btn hero-btn-primary">

                <i class="fas fa-user"></i>
                Profil Saya

            </a>

            <a href="{{ url('/') }}"
               class="hero-btn hero-btn-secondary">

                <i class="fas fa-home"></i>
                Kembali ke Beranda

            </a>

        </div>

    </div>

</section>



    <!-- RINGKASAN DASHBOARD -->

    <div class="dashboard-title">

        <h2>Ringkasan Dashboard</h2>

        <p>Informasi singkat aktivitas KursusKu.</p>

    </div>


    <section class="dashboard-stats">

        <div class="stat-card">

            <div class="stat-icon icon-purple">
                <i class="fas fa-book-open"></i>
            </div>

            <div>
                <h3>Courses</h3>
                <p>Kelola daftar kursus</p>
            </div>

        </div>


        <div class="stat-card">

            <div class="stat-icon icon-blue">
                <i class="fas fa-user-plus"></i>
            </div>

            <div>
                <h3>Pendaftaran</h3>
                <p>Kelola pendaftaran kursus</p>
            </div>

        </div>


        <div class="stat-card">

            <div class="stat-icon icon-pink">
                <i class="fas fa-user-shield"></i>
            </div>

            <div>
                <h3>Administrator</h3>
                <p>Pengelola KursusKu</p>
            </div>

        </div>

    </section>


    <!-- MENU AKSES CEPAT -->

    <div class="dashboard-title">

        <h2>Akses Cepat</h2>

        <p>Pilih menu untuk melanjutkan aktivitas Anda.</p>

    </div>


    <section class="quick-menu">

        <a href="{{ url('/') }}" class="quick-card">

            <div class="quick-icon">
                <i class="fas fa-home"></i>
            </div>

            <h3>Beranda</h3>

            <p>Kembali ke halaman utama KursusKu.</p>

            <span class="quick-link">
                Buka Beranda <i class="fas fa-arrow-right"></i>
            </span>

        </a>


        <a href="{{ url('/courses') }}" class="quick-card">

            <div class="quick-icon">
                <i class="fas fa-book"></i>
            </div>

            <h3>Courses</h3>

            <p>Lihat dan kelola informasi kursus.</p>

            <span class="quick-link">
                Lihat Courses <i class="fas fa-arrow-right"></i>
            </span>

        </a>


        <a href="{{ url('/pendaftaran') }}" class="quick-card">

            <div class="quick-icon">
                <i class="fas fa-clipboard-list"></i>
            </div>

            <h3>Pendaftaran</h3>

            <p>Akses halaman pendaftaran kursus.</p>

            <span class="quick-link">
                Buka Pendaftaran <i class="fas fa-arrow-right"></i>
            </span>

        </a>

    </section>


    <!-- FOOTER -->

    <div class="dashboard-footer">

        <p>
            © {{ date('Y') }} KursusKu.
            Belajar dan berkembang bersama.
        </p>

    </div>

</div>
</div>

@endsection