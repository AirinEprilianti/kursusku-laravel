@extends('layouts.app')

@section('title', 'Profil Saya - KursusKu')

@section('content')

<!-- FONT DAN ICON -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


<style>

/* =========================
   DASAR HALAMAN
========================= */

.profile-page {
    background: #f8f7ff;
    min-height: 100vh;
    padding: 35px 30px;
    color: #29264f;
    font-family: 'Poppins', sans-serif;
}

.profile-page * {
    box-sizing: border-box;
}


/* =========================
   JUDUL HALAMAN
========================= */

.profile-heading {
    margin-bottom: 25px;
}

.profile-heading h1 {
    font-size: 35px;
    font-weight: 700;
    margin-bottom: 5px;
    color: #25234d;
}

.profile-heading p {
    color: #77718f;
    font-size: 16px;
}


/* =========================
   LAYOUT UTAMA
========================= */

.profile-layout {
    display: grid;
    grid-template-columns: 370px 1fr;
    gap: 25px;
    align-items: start;
}


/* =========================
   KARTU PROFIL
========================= */

.profile-card {
    background: white;
    border-radius: 25px;
    overflow: hidden;
    text-align: center;
    box-shadow: 0 5px 20px rgba(91,42,170,.12);
}

.profile-cover {
    height: 155px;
    background: linear-gradient(135deg, #b78aff, #7133df);
    border-radius: 0 0 50% 15%;
}

.profile-avatar {
    width: 150px;
    height: 150px;
    margin: -85px auto 15px;
    border-radius: 50%;
    background: #eee5ff;
    border: 7px solid white;
    position: relative;
    overflow: visible;
}

.profile-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 50%;
    display: block;
}

.profile-camera {
    position: absolute;
    bottom: 0;
    right: -5px;
    background: #6729d2;
    color: white;
    width: 43px;
    height: 43px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    border: 3px solid white;
    z-index: 2;
}

.profile-card h2 {
    font-size: 21px;
    font-weight: 700;
    margin-bottom: 10px;
}

.profile-role {
    display: inline-block;
    background: #eee4ff;
    color: #6729d2;
    padding: 8px 20px;
    border-radius: 25px;
    font-weight: 600;
    margin-bottom: 20px;
}

.profile-details {
    margin: 0 28px;
    padding: 20px 5px 30px;
    border-top: 1px solid #e5def2;
    text-align: left;
}

.profile-details p {
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 18px;
    font-size: 15px;
}

.profile-details i {
    color: #625a9b;
    width: 22px;
}


/* =========================
   BAGIAN KANAN
========================= */

.profile-right {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.profile-form-card {
    background: white;
    padding: 25px 28px;
    border-radius: 25px;
    box-shadow: 0 5px 18px rgba(91,42,170,.12);
}


/* =========================
   JUDUL FORM
========================= */

.profile-section-title {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
}

.profile-section-icon {
    width: 50px;
    height: 50px;
    flex-shrink: 0;
    border-radius: 50%;
    background: linear-gradient(135deg, #a66aff, #6424d4);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 21px;
}

.profile-section-title h2 {
    font-size: 21px;
    font-weight: 700;
    white-space: nowrap;
    margin: 0;
}

.profile-section-line {
    height: 2px;
    background: #b38aff;
    flex: 1;
}


/* =========================
   FORM INFORMASI PROFIL
========================= */

.profile-field {
    margin-bottom: 15px;
}

.profile-field label {
    display: block;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 7px;
}

.profile-field label i {
    margin-right: 8px;
    color: #625a9b;
}

.profile-field input {
    width: 100%;
    height: 45px;
    border: 1px solid #d8d4eb;
    border-radius: 11px;
    padding: 0 15px;
    outline: none;
    font-family: inherit;
    font-size: 14px;
    color: #363052;
}

.profile-field input:focus,
.password-field input:focus {
    border-color: #8138e8;
    box-shadow: 0 0 0 3px rgba(129,56,232,.1);
}


/* =========================
   TOMBOL
========================= */

.profile-btn {
    border: none;
    background: linear-gradient(135deg, #873df0, #5c20d0);
    color: white;
    padding: 14px 25px;
    border-radius: 13px;
    font-size: 14px;
    font-family: inherit;
    font-weight: 600;
    cursor: pointer;
    transition: .3s;
}

.profile-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(100,35,200,.3);
}


/* =========================
   FORM PASSWORD
========================= */

.password-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
}

.password-field {
    position: relative;
}

.password-field label {
    display: block;
    margin-bottom: 8px;
    font-size: 13px;
    font-weight: 600;
}

.password-field label i {
    color: #625a9b;
    margin-right: 5px;
}

.password-field input {
    width: 100%;
    height: 43px;
    padding: 0 35px 0 12px;
    border: 1px solid #d8d4eb;
    border-radius: 10px;
    outline: none;
    font-family: inherit;
    font-size: 13px;
}

.password-eye {
    position: absolute;
    right: 12px;
    top: 42px;
    color: #77718f;
    cursor: pointer;
}

.password-button {
    margin-top: 15px;
}


/* =========================
   RESPONSIVE
========================= */

@media(max-width: 1100px) {

    .profile-layout {
        grid-template-columns: 1fr;
    }

    .profile-card {
        max-width: 500px;
        width: 100%;
        margin: auto;
    }

}

@media(max-width: 768px) {

    .profile-page {
        padding: 25px 15px;
    }

    .password-grid {
        grid-template-columns: 1fr;
    }

    .profile-heading h1 {
        font-size: 27px;
    }

    .profile-form-card {
        padding: 20px 15px;
    }

    .profile-section-title h2 {
        font-size: 17px;
    }

}

</style>


<!-- =========================
     ISI HALAMAN PROFIL
========================= -->

<div class="profile-page">

    <!-- JUDUL -->
    <div class="profile-heading">

        <h1>Profil Saya</h1>

        <p>Kelola informasi profil Anda dengan mudah</p>

    </div>


    <div class="profile-layout">


        <!-- =========================
             KARTU PROFIL KIRI
        ========================== -->

        <div class="profile-card">

            <div class="profile-cover"></div>

            <!-- FOTO ADMINISTRATOR -->
            <div class="profile-avatar">

                <img
                    src="{{ asset('images/avatar-admin.png') }}"
                >

                <div class="profile-camera">
                    <i class="fas fa-camera"></i>
                </div>

            </div>


            <h2>
                {{ auth()->user()->name ?? 'Administrator KursusKu' }}
            </h2>


            <div class="profile-role">

                <i class="fas fa-shield-alt"></i>

                Administrator

            </div>


            <div class="profile-details">

                <p>
                    <i class="fas fa-user"></i>

                    {{ auth()->user()->username ?? 'admin' }}
                </p>

                <p>
                    <i class="fas fa-envelope"></i>

                    {{ auth()->user()->email ?? 'admin@kursusku.test' }}
                </p>

            </div>

        </div>



        <!-- =========================
             BAGIAN KANAN
        ========================== -->

        <div class="profile-right">


            <!-- INFORMASI PROFIL -->

            <div class="profile-form-card">

                <div class="profile-section-title">

                    <div class="profile-section-icon">
                        <i class="fas fa-user"></i>
                    </div>

                    <h2>Informasi Profil</h2>

                    <div class="profile-section-line"></div>

                </div>


                <form action="{{ url('/profil') }}" method="POST">

                    @csrf
                    @method('PUT')


                    <div class="profile-field">

                        <label>
                            <i class="fas fa-user"></i>
                            Nama
                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name', auth()->user()->name ?? 'Administrator KursusKu') }}"
                        >

                    </div>


                    <div class="profile-field">

                        <label>
                            <i class="fas fa-user"></i>
                            Username
                        </label>

                        <input
                            type="text"
                            name="username"
                            value="{{ old('username', auth()->user()->username ?? 'admin') }}"
                        >

                    </div>


                    <div class="profile-field">

                        <label>
                            <i class="fas fa-envelope"></i>
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            value="{{ old('email', auth()->user()->email ?? 'admin@kursusku.test') }}"
                        >

                    </div>


                    <button type="submit" class="profile-btn">

                        <i class="fas fa-save"></i>

                        Simpan Perubahan

                    </button>

                </form>

            </div>



            <!-- =========================
                 GANTI PASSWORD
            ========================== -->

            <div class="profile-form-card">

                <div class="profile-section-title">

                    <div class="profile-section-icon">
                        <i class="fas fa-lock"></i>
                    </div>

                    <h2>Ganti Password</h2>

                    <div class="profile-section-line"></div>

                </div>


                <form action="{{ url('/profil/password') }}" method="POST">

                    @csrf


                    <div class="password-grid">


                        <!-- PASSWORD SAAT INI -->

                        <div class="password-field">

                            <label>
                                <i class="fas fa-lock"></i>
                                Password Saat Ini
                            </label>

                            <input
                                type="password"
                                name="current_password"
                                id="current_password"
                                placeholder="Masukkan password saat ini"
                            >

                            <i
                                class="fas fa-eye-slash password-eye"
                                onclick="togglePassword('current_password', this)">
                            </i>

                        </div>



                        <!-- PASSWORD BARU -->

                        <div class="password-field">

                            <label>
                                <i class="fas fa-lock"></i>
                                Password Baru
                            </label>

                            <input
                                type="password"
                                name="password"
                                id="password"
                                placeholder="Masukkan password baru"
                            >

                            <i
                                class="fas fa-eye-slash password-eye"
                                onclick="togglePassword('password', this)">
                            </i>

                        </div>



                        <!-- ULANGI PASSWORD -->

                        <div class="password-field">

                            <label>
                                <i class="fas fa-lock"></i>
                                Ulangi Password Baru
                            </label>

                            <input
                                type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                placeholder="Ulangi password baru"
                            >

                            <i
                                class="fas fa-eye-slash password-eye"
                                onclick="togglePassword('password_confirmation', this)">
                            </i>

                        </div>


                    </div>


                    <div class="password-button">

                        <button type="submit" class="profile-btn">

                            <i class="fas fa-sync-alt"></i>

                            Ganti Password

                        </button>

                    </div>

                </form>

            </div>


        </div>

    </div>

</div>



<!-- =========================
     JAVASCRIPT PASSWORD
========================== -->

<script>

function togglePassword(id, icon) {

    const input = document.getElementById(id);

    if (input.type === "password") {

        input.type = "text";

        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");

    } else {

        input.type = "password";

        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");

    }

}

</script>

@endsection