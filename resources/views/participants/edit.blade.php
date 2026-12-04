@extends('layouts.app')

@section('content')

<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold">Edit Participant</h2>
        <p class="text-muted">Perbarui informasi peserta KursusKu</p>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            {{-- Pesan Error --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Terjadi kesalahan!</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form Edit --}}
            <form action="{{ route('participants.update', $participant->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                {{-- Foto Saat Ini --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Foto Participant Saat Ini</label>

                    <div class="mt-2">
                        @if($participant->photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($participant->photo))
                            <img
                                src="{{ asset('storage/' . $participant->photo) }}"
                                alt="Foto Participant"
                                width="110"
                                height="110"
                                style="object-fit: cover; border-radius: 50%;"
                            >
                        @else
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold"
                                 style="width:110px;height:110px;font-size:40px;">
                                {{ strtoupper(substr($participant->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Nama --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name', $participant->name) }}"
                        maxlength="100"
                        required
                    >
                </div>

                {{-- Email --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email', $participant->email) }}"
                        maxlength="120"
                        required
                    >
                </div>

                {{-- Telepon --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nomor Telepon</label>
                    <input
                        type="text"
                        name="phone"
                        class="form-control"
                        value="{{ old('phone', $participant->phone) }}"
                        maxlength="20"
                    >
                </div>

                {{-- Ganti Foto --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Ganti Foto Participant</label>

                    <input
                        type="file"
                        name="photo"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti foto.
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </small>
                </div>

                {{-- Tombol --}}
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('participants.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
