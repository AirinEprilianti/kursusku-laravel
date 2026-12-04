@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Data Participant</h2>
            <p class="text-muted mb-0">Kelola data peserta KursusKu</p>
        </div>

        <a href="{{ route('participants.create') }}" class="btn btn-primary">
            + Tambah Participant
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('participants.index') }}" method="GET" class="mb-4">
                <div class="input-group">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari nama, email, atau nomor telepon..."
                        value="{{ request('search') }}"
                    >
                    <button class="btn btn-primary" type="submit">Cari</button>
                    <a href="{{ route('participants.index') }}" class="btn btn-secondary">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($participants as $participant)
                            <tr>
                                <td>{{ $participants->firstItem() + $loop->index }}</td>

                                <td>
                                    @if($participant->photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($participant->photo))
                                        <img
                                            src="{{ asset('storage/' . $participant->photo) }}"
                                            alt="Foto {{ $participant->name }}"
                                            width="55"
                                            height="55"
                                            style="object-fit: cover; border-radius: 50%;"
                                        >
                                    @else
                                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold"
                                             style="width:55px;height:55px;">
                                            {{ strtoupper(substr($participant->name, 0, 1)) }}
                                        </div>
                                    @endif
                                </td>

                                <td>{{ $participant->name }}</td>
                                <td>{{ $participant->email }}</td>
                                <td>{{ $participant->phone ?? '-' }}</td>

                                <td>
                                    <a href="{{ route('participants.edit', $participant->id) }}"
                                       class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    @if(auth()->user()->role === 'admin')
                                        <form action="{{ route('participants.destroy', $participant->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus Participant ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada data Participant.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $participants->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
