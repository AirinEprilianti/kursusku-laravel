@extends('layouts.app')

@section('title', 'Daftar Kursus')

@section('content')

<style>
    .kl-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.25rem;
    }

    .kl-head h1 {
        font-size: 1.75rem;
        font-weight: 800;
        margin: 0 0 .25rem;
    }

    .kl-head p {
        color: #6b6280;
        margin: 0;
    }

    .kl-btn {
        display: inline-block;
        padding: .7rem 1.4rem;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        color: #fff;
        background: linear-gradient(120deg, #7c3aed, #8b5cf6);
        box-shadow: 0 6px 16px rgba(124, 58, 237, .3);
        border: none;
        cursor: pointer;
    }

    .kl-btn:hover {
        background: #5b21b6;
        color: #fff;
    }

    /* Form pencarian */
    .kl-search {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 20px;
        align-items: center;
    }

    .kl-search input,
    .kl-search select {
        padding: 12px 15px;
        border: 1px solid #ddd6fe;
        border-radius: 10px;
        background: #fff;
        color: #312e45;
        outline: none;
        font-size: .95rem;
    }

    .kl-search input {
        flex: 2;
        min-width: 200px;
    }

    .kl-search select {
        flex: 1;
        min-width: 150px;
    }

    .kl-search input:focus,
    .kl-search select:focus {
        border-color: #8b5cf6;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, .12);
    }

    .kl-reset {
        display: inline-block;
        padding: .7rem 1.2rem;
        border-radius: 10px;
        background: #ede9fe;
        color: #5b21b6;
        text-decoration: none;
        font-weight: 600;
    }

    .kl-reset:hover {
        background: #ddd6fe;
        color: #4c1d95;
    }

    .kl-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(91, 33, 182, .08);
        overflow: hidden;
    }

    .kl-scroll {
        overflow-x: auto;
    }

    .kl-table {
        width: 100%;
        border-collapse: collapse;
    }

    .kl-table th {
        text-align: left;
        padding: .9rem 1.1rem;
        background: var(--primary-light);
        color: var(--primary-dark);
        font-size: .82rem;
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .kl-table td {
        padding: .9rem 1.1rem;
        border-top: 1px solid var(--border);
    }

    .kl-table tbody tr:hover {
        background: #faf8ff;
    }

    .kl-code {
        display: inline-block;
        padding: .2rem .6rem;
        border-radius: 8px;
        background: var(--primary-light);
        color: var(--primary-dark);
        font-weight: 700;
        font-size: .85rem;
    }

    .kl-badge {
        display: inline-block;
        padding: .2rem .7rem;
        border-radius: 999px;
        font-size: .8rem;
        font-weight: 600;
    }

    .kl-open {
        background: #dcfce7;
        color: #166534;
    }

    .kl-draft {
        background: #fef3c7;
        color: #92400e;
    }

    .kl-closed {
        background: #fee2e2;
        color: #991b1b;
    }

    .kl-empty {
        text-align: center;
        padding: 2.5rem 1rem !important;
        color: #8a82a0;
    }

    /* Tombol aksi */
    .kl-actions {
        display: flex;
        align-items: center;
        gap: .5rem;
        flex-wrap: wrap;
    }

    .kl-action {
        display: inline-block;
        padding: .45rem .8rem;
        border-radius: 8px;
        font-size: .85rem;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .kl-detail {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .kl-edit {
        background: #fef3c7;
        color: #92400e;
    }

    .kl-delete {
        background: #fee2e2;
        color: #991b1b;
    }

    .alert-success {
        background: #ede9fe !important;
        color: #5b21b6 !important;
        border: 1px solid #c4b5fd !important;
        border-radius: 12px;
        padding: 16px 20px;
        font-weight: 600;
    }

    /* Pagination */
    .kl-pagination {
        padding: 18px;
    }
    .kl-pagination nav > div:first-child { display: none; }
.kl-pagination nav > div:last-child { display: flex; flex-direction: column; gap: 10px; }
.kl-pagination p { color: #6b6280; font-size: .9rem; margin: 0; }
.kl-pagination span.relative.z-0 { display: inline-flex; gap: 6px; }
.kl-pagination a,
.kl-pagination span[aria-current] > span,
.kl-pagination span[aria-disabled] > span {
    display: inline-block;
    padding: .5rem .9rem;
    border: 1px solid #ddd6fe;
    border-radius: 8px;
    background: #fff;
    color: #5b21b6;
    text-decoration: none;
    font-weight: 600;
}
.kl-pagination a:hover { background: #ede9fe; }
.kl-pagination span[aria-current] > span { background: #7c3aed; color: #fff; border-color: #7c3aed; }
.kl-pagination span[aria-disabled] > span { color: #a8a0bf; background: #faf8ff; }

.kl-code { white-space: nowrap; }
.kl-table th,
.kl-table td { white-space: nowrap; }

@media (max-width: 576px) {
    .kl-table th,
    .kl-table td { padding: .7rem .75rem; font-size: .85rem; }
}
</style>

<div>

    {{-- Header --}}
    <div class="kl-head">
        <div>
            <h1>Daftar Kursus</h1>
            <p>Data diambil dari MySQL melalui Eloquent.</p>
        </div>

        <a href="{{ route('courses.create') }}" class="kl-btn">
            + Tambah Kursus
        </a>
    </div>

    {{-- Form Pencarian dan Filter Status --}}
    <form method="GET"
          action="{{ route('courses.index') }}"
          class="kl-search">

        {{-- Input Live Search --}}
        <input type="search"
               id="live-search"
               name="q"
               value="{{ $search ?? request('q') }}"
               placeholder="Cari kode atau nama kursus...">

        {{-- Filter Status --}}
        <select name="status" id="status-filter">

            <option value="">Semua Status</option>

            <option value="open"
                @selected(($status ?? request('status')) === 'open')>
                Open
            </option>

            <option value="closed"
                @selected(($status ?? request('status')) === 'closed')>
                Closed
            </option>

            <option value="draft"
                @selected(($status ?? request('status')) === 'draft')>
                Draft
            </option>

        </select>

        <button type="submit" class="kl-btn">
            Cari
        </button>

        <a href="{{ route('courses.index') }}" class="kl-reset">
            Reset
        </a>

    </form>

    {{-- Memanggil Tabel Course dan Pagination --}}
    @include('courses._results')

</div>


@push('scripts')
<script>
document.addEventListener('click', function (event) {

    const link = event.target.closest(
        '#course-results .kl-pagination a'
    );

    if (!link) return;

    event.preventDefault();

    const url = new URL(link.href);
    url.searchParams.set('partial', '1');

    fetch(url.toString(), {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Gagal memuat data kursus');
        }

        return response.text();
    })
    .then(html => {
        const container = document.querySelector('#course-results');

        if (!container) {
            throw new Error('Elemen course-results tidak ditemukan');
        }

        container.outerHTML = html;

        const newUrl = new URL(link.href);
        newUrl.searchParams.delete('partial');

        history.pushState({}, '', newUrl.toString());
    })
    .catch(error => {
        console.error(error);

        // Jika Ajax gagal, buka halaman secara normal
        window.location.href = link.href;
    });

});
</script>
@endpush

@endsection