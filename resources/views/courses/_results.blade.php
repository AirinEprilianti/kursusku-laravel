
<div id="course-results">

    <div class="kl-card">
        <div class="kl-scroll">
            <table class="kl-table">

                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Biaya</th>
                        <th>Kuota</th>
                        <th>Mulai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($courses as $course)
                        <tr>
                            <td>
                                <span class="kl-code">
                                    {{ $course->code }}
                                </span>
                            </td>

                            <td>{{ $course->name }}</td>

                            <td>
                                Rp {{ number_format($course->fee, 0, ',', '.') }}
                            </td>

                            <td>{{ $course->quota }}</td>

                            <td>
                                {{ $course->start_date->format('d/m/Y') }}
                            </td>

                            <td>
                                <span class="kl-badge kl-{{ $course->status }}">
                                    {{ ucfirst($course->status) }}
                                </span>
                            </td>

                            <td>
                                <div class="kl-actions">

                                    {{-- Tombol Detail --}}
                                    <a href="{{ route('courses.show', $course) }}"
                                       class="kl-action kl-detail">
                                        Detail
                                    </a>

                                    {{-- Tombol Edit --}}
                                    <a href="{{ route('courses.edit', $course) }}"
                                       class="kl-action kl-edit">
                                        Edit
                                    </a>

                                    {{-- Tombol Hapus Khusus Admin --}}
                                    @if(auth()->user()->role === 'admin')
                                        <form method="POST"
                                              action="{{ route('courses.destroy', $course) }}"
                                              onsubmit="return confirm('Hapus kursus ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="kl-action kl-delete">
                                                Hapus
                                            </button>

                                        </form>
                                    @endif

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="kl-empty">
                                Tidak ada kursus yang sesuai pencarian/filter.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="kl-pagination">
        {{ $courses->links() }}
    </div>

</div>
