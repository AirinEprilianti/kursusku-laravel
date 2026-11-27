
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - KursusKu</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f6f3fc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
        }

        .login-container {
            width: 100%;
            max-width: 1050px;
            min-height: 620px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(76, 35, 140, .13);
        }

        /* BAGIAN KIRI */

        .login-left {
            background: linear-gradient(145deg, #6724c9, #923ff0);
            padding: 55px 45px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .login-left::before {
            content: "";
            position: absolute;
            width: 350px;
            height: 350px;
            background: rgba(255,255,255,.08);
            border-radius: 50%;
            top: -150px;
            right: -150px;
        }

        .login-left::after {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            background: rgba(255,255,255,.08);
            border-radius: 50%;
            bottom: -130px;
            left: -100px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 13px;
            position: relative;
            z-index: 1;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            background: rgba(255,255,255,.2);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
        }

        .brand h2 {
            font-size: 25px;
            font-weight: 800;
            color: white;
        }

        .left-content {
            position: relative;
            z-index: 1;
        }

        .left-content h1 {
            font-size: 35px;
            line-height: 1.4;
            font-weight: 700;
            margin-bottom: 18px;
            color: white;
        }

        .left-content p {
            font-size: 14px;
            line-height: 1.9;
            color: rgba(255,255,255,.85);
            max-width: 380px;
        }

        .education-illustration {
            text-align: center;
            padding: 35px 0;
            position: relative;
            z-index: 1;
        }

        .education-illustration i {
            font-size: 115px;
            color: white;
            filter: drop-shadow(0 12px 12px rgba(30,0,80,.2));
        }

        .left-footer {
            font-size: 12px;
            color: rgba(255,255,255,.75);
            position: relative;
            z-index: 1;
        }

        /* BAGIAN KANAN */

        .login-right {
            padding: 55px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-heading {
            margin-bottom: 32px;
        }

        .login-heading h1 {
            font-size: 30px;
            font-weight: 700;
            color: #29234f;
            margin-bottom: 10px;
        }

        .login-heading p {
            font-size: 14px;
            line-height: 1.8;
            color: #89829e;
        }

        /* PESAN BERHASIL LOGOUT */

        .success-message {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #eee7ff;
            color: #6425c9;
            border: 1px solid #cdb8ff;
            border-radius: 12px;
            padding: 14px 18px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 25px;
        }

        .success-message i {
            font-size: 17px;
            color: #7130d5;
        }

        /* FORM */

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #393151;
            margin-bottom: 9px;
        }

        .input-box {
            position: relative;
        }

        .input-box input {
            width: 100%;
            height: 53px;
            padding: 0 45px;
            border: 1px solid #e0d8ef;
            border-radius: 12px;
            outline: none;
            font-family: inherit;
            font-size: 13px;
            transition: .3s;
        }

        .input-box input:focus {
            border-color: #8139e6;
            box-shadow: 0 0 0 4px rgba(129,57,230,.09);
        }

        .input-box input::placeholder {
            color: #aaa2b9;
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #8b68bd;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #8b68bd;
            cursor: pointer;
            border: none;
            background: none;
            font-size: 15px;
        }

        /* OPTIONS */

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 5px 0 27px;
            font-size: 12px;
            gap: 10px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #6e6682;
        }

        .remember input {
            accent-color: #7833db;
        }

        .forgot {
            color: #7833db;
            text-decoration: none;
            font-weight: 600;
        }

        .forgot:hover {
            text-decoration: underline;
        }

        /* BUTTON */

        .login-button {
            width: 100%;
            height: 54px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(110deg, #702bd3, #a04df1);
            color: white;
            font-family: inherit;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: .3s;
            box-shadow: 0 7px 18px rgba(112,43,211,.2);
        }

        .login-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 23px rgba(112,43,211,.3);
        }

        .login-button i {
            margin-right: 9px;
        }

        .back-home {
            text-align: center;
            margin-top: 27px;
        }

        .back-home a {
            color: #7833db;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .back-home a:hover {
            text-decoration: underline;
        }

        /* PESAN ERROR */

        .error-message {
            background: #fff0f0;
            color: #c0392b;
            border-radius: 10px;
            padding: 12px;
            font-size: 12px;
            margin-bottom: 18px;
        }

        .error-message ul {
            padding-left: 20px;
        }

        /* RESPONSIVE */

        @media(max-width: 850px) {
            .login-container {
                grid-template-columns: 1fr;
                max-width: 520px;
            }

            .login-left {
                padding: 30px;
                min-height: 270px;
            }

            .left-content h1 {
                font-size: 25px;
            }

            .education-illustration {
                display: none;
            }

            .left-footer {
                margin-top: 25px;
            }

            .login-right {
                padding: 40px 30px;
            }
        }

        @media(max-width: 480px) {
            body {
                padding: 15px;
            }

            .login-right {
                padding: 30px 22px;
            }

            .login-heading h1 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <!-- BAGIAN KIRI -->

    <div class="login-left">

        <div class="brand">

            <div class="brand-icon">
                <i class="fas fa-graduation-cap"></i>
            </div>

            <h2>KursusKu</h2>

        </div>

        <div class="left-content">

            <h1>
                Mulai Perjalanan Belajarmu Bersama Kami!
            </h1>

            <p>
                Tingkatkan kemampuan, temukan pengetahuan baru,
                dan kembangkan masa depanmu bersama KursusKu.
            </p>

            <div class="education-illustration">
                <i class="fas fa-book-open"></i>
            </div>

        </div>

        <div class="left-footer">
            © {{ date('Y') }} KursusKu. Belajar dan berkembang bersama.
        </div>

    </div>


    <!-- BAGIAN KANAN -->

    <div class="login-right">

        <!-- NOTIFIKASI BERHASIL LOGOUT -->

        @if (session('status'))
            <div class="success-message">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('status') }}</span>
            </div>
        @endif


        <div class="login-heading">

            <h1>Selamat Datang 👋</h1>

            <p>
                Silakan masuk ke akun Anda untuk
                melanjutkan aktivitas di KursusKu.
            </p>

        </div>


        <!-- ERROR -->

        @if ($errors->any())
            <div class="error-message">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <!-- FORM LOGIN -->

        <form action="{{ route('login') }}" method="POST">

            @csrf

            <div class="form-group">

                <label for="login">Username / Email</label>

                <div class="input-box">

                    <i class="fas fa-user input-icon"></i>

                    <input
                        type="text"
                        name="login"
                        id="login"
                        placeholder="Masukkan username atau email"
                        value="{{ old('login') }}"
                        required
                        autofocus
                    >

                </div>

            </div>


            <div class="form-group">

                <label for="password">Password</label>

                <div class="input-box">

                    <i class="fas fa-lock input-icon"></i>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="Masukkan password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword()"
                        aria-label="Tampilkan password"
                    >
                        <i class="fas fa-eye-slash"></i>
                    </button>

                </div>

            </div>


            <div class="form-options">

                <label class="remember">

                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                    >

                    Ingat saya

                </label>

                <a href="{{ url('/forgot-password') }}" class="forgot">
                    Lupa password?
                </a>

            </div>


            <button type="submit" class="login-button">

                <i class="fas fa-sign-in-alt"></i>

                Masuk ke Akun

            </button>

        </form>


        <div class="back-home">

            <a href="{{ url('/') }}">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Beranda
            </a>

        </div>

    </div>

</div>


<script>
    function togglePassword() {

        const password = document.getElementById('password');
        const icon = document.querySelector('.toggle-password i');

        if (password.type === 'password') {

            password.type = 'text';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');

        } else {

            password.type = 'password';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');

        }
    }
</script>

</body>
</html>
