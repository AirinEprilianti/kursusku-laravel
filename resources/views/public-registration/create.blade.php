<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Kursus - KursusKu</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f8f7fc;
            color: #2e2147;
            padding: 35px 15px;
        }

        .container {
            max-width: 750px;
            margin: auto;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #7c3aed;
            font-size: 30px;
            margin-bottom: 8px;
        }

        .header p {
            color: #746b85;
            font-size: 14px;
        }

        .form-card {
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 8px 30px rgba(70, 40, 110, .08);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 8px;
        }

        input, select {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #ddd5eb;
            border-radius: 9px;
            font-family: inherit;
            font-size: 14px;
            outline: none;
        }

        input:focus, select:focus {
            border-color: #7c3aed;
        }

        .btn {
            width: 100%;
            padding: 14px;
            background: #7c3aed;
            color: white;
            border: none;
            border-radius: 9px;
            font-family: inherit;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
        }

        .btn:hover {
            background: #5b21b6;
        }

        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 5px;
        }

        .alert {
            padding: 13px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error-alert {
            background: #fee2e2;
            color: #991b1b;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #7c3aed;
            text-decoration: none;
            font-size: 13px;
        }

        @media(max-width: 600px) {
            .form-card {
                padding: 22px;
            }

            .header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Pendaftaran KursusKu</h1>
        <p>Silakan isi formulir untuk mengikuti kursus pilihan Anda.</p>
    </div>

    <div class="form-card">

        @if(session('success'))
            <div class="alert success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert error-alert">
                Terdapat kesalahan pada formulir. Silakan periksa kembali.
            </div>
        @endif

        <form action="{{ route('public-registration.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="form-group">
                <label>Pilih Course *</label>

                <select name="course_id" required>
                    <option value="">-- Pilih Course --</option>

                    @foreach($courses as $course)
                        <option value="{{ $course->id }}"
                            {{ old('course_id') == $course->id ? 'selected' : '' }}>
                            {{ $course->name }}
                        </option>
                    @endforeach
                </select>

                @error('course_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Nama Lengkap *</label>

                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="Masukkan nama lengkap"
                       required>

                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Email *</label>

                <input type="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="contoh@email.com"
                       required>

                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Nomor HP</label>

                <input type="text"
                       name="phone"
                       value="{{ old('phone') }}"
                       placeholder="Masukkan nomor HP">

                @error('phone')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Foto Participant</label>

                <input type="file"
                       name="photo"
                       accept=".jpg,.jpeg,.png,.webp">

                <small style="color:#746b85;font-size:11px;">
                    Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                </small>

                @error('photo')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn">
                Daftar Sekarang
            </button>

        </form>

        <a href="{{ route('home') }}" class="back">
            ← Kembali ke Beranda
        </a>

    </div>
</div>

</body>
</html>
