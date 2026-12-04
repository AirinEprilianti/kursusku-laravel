@extends('layouts.app')

@section('title', 'Akun Staff - KursusKu')

@section('content')

<style>
    .staff-page {
        width: 100%;
        color: #30234b;
    }

    .staff-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .staff-title h1 {
        font-size: 28px;
        font-weight: 800;
        color: #30204f;
        margin-bottom: 5px;
    }

    .staff-title p {
        color: #827795;
        font-size: 14px;
    }

    .btn-add {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, #6d28d9, #9333ea);
        color: white !important;
        padding: 12px 20px;
        border-radius: 11px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 700;
        box-shadow: 0 5px 14px rgba(109, 40, 217, .2);
        transition: .2s;
    }

    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(109, 40, 217, .3);
    }

    .staff-info {
        background: linear-gradient(135deg, #f0eaff, #faf7ff);
        border: 1px solid #e5d8ff;
        border-radius: 13px;
        padding: 17px 20px;
        margin-bottom: 22px;
        color: #60419a;
        font-size: 13px;
        line-height: 1.7;
    }

    .staff-info strong {
        color: #5422a0;
    }

    .staff-search {
        background: white;
        border: 1px solid #eee8f7;
        border-radius: 14px;
        padding: 17px;
        margin-bottom: 22px;
        box-shadow: 0 5px 20px rgba(70, 40, 110, .04);
    }

    .search-form {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .search-input {
        flex: 1;
        min-width: 220px;
        border: 1px solid #e4dced;
        border-radius: 10px;
        padding: 12px 15px;
        outline: none;
        font-size: 14px;
        color: #382b4e;
    }

    .search-input:focus {
        border-color: #8b5cf6;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, .12);
    }

    .btn-search {
        border: none;
        border-radius: 10px;
        padding: 11px 22px;
        color: white;
        background: #7135d5;
        font-weight: 700;
        cursor: pointer;
    }

    .btn-reset {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 11px 18px;
        background: #f1edfa;
        color: #6842a1;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 700;
        font-size: 14px;
    }

    .staff-table-card {
        background: white;
        border: 1px solid #eee8f7;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(70, 40, 110, .06);
    }

    .table-heading {
        padding: 19px 22px;
        border-bottom: 1px solid #f0ebf7;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .table-heading h2 {
        font-size: 17px;
        font-weight: 800;
        color: #392654;
    }

    .table-heading span {
        font-size: 12px;
        color: #8a7d9d;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .staff-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 760px;
    }

    .staff-table thead {
        background: #f4efff;
    }

    .staff-table th {
        padding: 15px 17px;
        color: #6840a6;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .5px;
        text-align: left;
        white-space: nowrap;
    }

    .staff-table td {
        padding: 17px;
        border-bottom: 1px solid #f0edf4;
        font-size: 13px;
        vertical-align: middle;
    }

    .staff-table tbody tr {
        transition: .2s;
    }

    .staff-table tbody tr:hover {
        background: #fbf9ff;
    }

    .staff-table tbody tr:last-child td {
        border-bottom: none;
    }

    .staff-name {
        font-weight: 800;
        color: #38254f;
        font-size: 14px;
        margin-bottom: 3px;
    }

    .staff-sub {
        color: #9589a4;
        font-size: 12px;
    }

    .staff-email {
        color: #655778;
        overflow-wrap: anywhere;
    }

    .role-badge,
    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 6px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .role-admin {
        background: #f0e5ff;
        color: #7936c9;
    }

    .role-operator {
        background: #e4efff;
        color: #2864bd;
    }

    .status-active {
        background: #dcfce9;
        color: #187747;
    }

    .status-inactive {
        background: #fee8e8;
        color: #c03939;
    }

    .last-login {
        color: #756987;
        font-size: 12px;
        white-space: nowrap;
    }

    .action-group {
        display: flex;
        align-items: center;
        gap: 7px;
        flex-wrap: wrap;
    }

    .btn-edit {
        display: inline-block;
        background: #fff2cc;
        color: #986000 !important;
        padding: 8px 13px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 800;
    }

    .btn-toggle {
        border: none;
        background: #f0eaff;
        color: #7041bd;
        padding: 8px 11px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
    }

    .empty-state {
        text-align: center;
        padding: 45px 20px !important;
        color: #9589a4;
    }

    .empty-icon {
        font-size: 35px;
        margin-bottom: 10px;
    }

    .staff-pagination {
        padding: 18px 22px;
        border-top: 1px solid #f0edf4;
    }

    .staff-pagination nav {
        display: flex;
        justify-content: center;
    }

    @media (max-width: 600px) {
        .staff-title h1 {
            font-size: 23px;
        }

        .btn-add {
            width: 100%;
            justify-content: center;
        }

        .staff-search {
            padding: 13px;
        }

        .search-form {
            flex-direction: column;
        }

        .search-input,
        .btn-search,
        .btn-reset {
            width: 100%;
        }

        .table-heading {
            padding: 15px;
        }
    }
</style>

<div class="staff-page">

    <!-- HEADER -->
    <div class="staff-header">
        <div class="staff-title">
            <h1>Akun Admin & Operator</h1>
            <p>Kelola akun pengguna staff KursusKu dengan mudah.</p>
        </div>

        <a href="{{ route('staff.create') }}" class="btn-add">
            + Tambah Akun Staff
        </a>
    </div>

    <!-- INFORMASI -->
    <div class="staff-info">
        <strong>Prinsip Akses:</strong>
        Operator dapat mengelola data operasional, sedangkan
        pengelolaan akun staff hanya tersedia untuk Admin.
        Akun yang sedang digunakan tidak dapat dinonaktifkan sendiri.
    </div>

    <!-- PESAN SUKSES -->
    @if(session('success'))
        <div class="staff-info">
            {{ session('success') }}
        </div>
    @endif

    <!-- PESAN ERROR -->
    @if($errors->any())
        <div class="staff-info">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <!-- PENCARIAN -->
    <div class="staff-search">
        <form action="{{ route('staff.index') }}"
              method="GET"
              class="search-form">

            <input
                type="text"
                name="q"
                class="search-input"
                placeholder="Cari nama, username, atau email..."
                value="{{ request('q') }}"
            >

            <button type="submit" class="btn-search">
                Cari Staff
            </button>

            <a href="{{ route('staff.index') }}" class="btn-reset">
                Reset
            </a>

        </form>
    </div>

    <!-- TABEL STAFF -->
    <div class="staff-table-card">

        <div class="table-heading">
            <h2>Daftar Pengguna Staff</h2>
            <span>Total: {{ $staffs->total() }} akun</span>
        </div>

        <div class="table-responsive">
            <table class="staff-table">

                <thead>
                    <tr>
                        <th>Staff</th>
                        <th>Kontak</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Login Terakhir</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($staffs as $staff)

                        <tr>

                            <!-- NAMA STAFF -->
                            <td>
                                <div class="staff-name">
                                    {{ $staff->name }}
                                </div>

                                <div class="staff-sub">
                                    {{ $staff->position ?: '@' . $staff->username }}
                                </div>
                            </td>

                            <!-- KONTAK -->
                            <td>
                                <div class="staff-email">
                                    {{ $staff->email }}
                                </div>

                                <div class="staff-sub">
                                    {{ $staff->phone ?: '-' }}
                                </div>
                            </td>

                            <!-- ROLE -->
                            <td>
                                <span class="role-badge role-{{ $staff->role }}">
                                    {{ ucfirst($staff->role) }}
                                </span>
                            </td>

                            <!-- STATUS -->
                            <td>
                                @if($staff->is_active)
                                    <span class="status-badge status-active">
                                        Aktif
                                    </span>
                                @else
                                    <span class="status-badge status-inactive">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <!-- LOGIN TERAKHIR -->
                            <td class="last-login">
                                {{ $staff->last_login_at
                                    ? $staff->last_login_at->format('d/m/Y H:i')
                                    : 'Belum pernah login' }}
                            </td>

                            <!-- AKSI -->
                            <td>
                                <div class="action-group">

                                    <a href="{{ route('staff.edit', $staff) }}"
                                       class="btn-edit">
                                        Edit Akun
                                    </a>

                                    @if(auth()->id() !== $staff->id)

                                        <form
                                            action="{{ route('staff.toggle-status', $staff) }}"
                                            method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin mengubah status akun ini?')">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="btn-toggle">
                                                {{ $staff->is_active
                                                    ? 'Nonaktifkan'
                                                    : 'Aktifkan' }}
                                            </button>

                                        </form>

                                    @endif

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty-state">
                                <div class="empty-icon">👥</div>
                                <strong>Belum ada akun staff ditemukan.</strong>
                                <div>Coba gunakan kata kunci pencarian lain.</div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        <!-- PAGINATION -->
        @if($staffs->hasPages())
            <div class="staff-pagination">
                {{ $staffs->withQueryString()->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
