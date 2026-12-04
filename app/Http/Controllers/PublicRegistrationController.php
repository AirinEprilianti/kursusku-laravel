<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PublicRegistrationController extends Controller
{
    // Menampilkan halaman pendaftaran publik
    public function create()
    {
        $courses = Course::where('status', 'open')
            ->orderBy('name')
            ->get();

        return view('public-registration.create', compact('courses'));
    }

    // Memproses pendaftaran Visitor
    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => [
                'required',
                Rule::exists('courses', 'id')
                    ->where('status', 'open'),
            ],

            'name' => [
                'required',
                'string',
                'min:3',
                'max:100',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:20',
            ],

            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'course_id.required' => 'Silakan pilih kursus.',
            'course_id.exists' => 'Kursus tidak tersedia atau sudah ditutup.',
            'name.required' => 'Nama wajib diisi.',
            'name.min' => 'Nama minimal 3 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        // Periksa apakah Participant sudah pernah
        // mendaftar Course yang sama
        $participant = Participant::where(
            'email',
            $validated['email']
        )->first();

        if ($participant) {
            $alreadyRegistered = Enrollment::where(
                'participant_id',
                $participant->id
            )->where(
                'course_id',
                $validated['course_id']
            )->exists();

            if ($alreadyRegistered) {
                return back()
                    ->withErrors([
                        'email' => 'Email ini sudah terdaftar pada kursus tersebut.',
                    ])
                    ->withInput();
            }
        }

        $photoPath = null;

        try {
            DB::transaction(function () use (
                $validated,
                $request,
                &$photoPath
            ) {
                // Cari Participant berdasarkan email.
                // Jika belum ada, buat Participant baru.
                $participant = Participant::firstOrCreate(
                    ['email' => $validated['email']],
                    [
                        'name' => $validated['name'],
                        'phone' => $validated['phone'] ?? null,
                    ]
                );

                // Perbarui data Participant lama
                $participant->name = $validated['name'];
                $participant->phone = $validated['phone'] ?? $participant->phone;

                // Simpan foto jika Visitor mengunggah foto baru
                if ($request->hasFile('photo')) {
                    $photoPath = $request->file('photo')
                        ->store('participants', 'public');

                    $participant->photo = $photoPath;
                }

                $participant->save();

                // Simpan Enrollment
                Enrollment::create([
                    'participant_id' => $participant->id,
                    'course_id' => $validated['course_id'],
                    'status' => 'pending',
                ]);
            });

        } catch (\Throwable $e) {

            // Hapus foto jika transaksi gagal
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }

            throw $e;
        }

        return redirect()
            ->route('public-registration.create')
            ->with('success', 'Pendaftaran berhasil! Data Anda telah tersimpan.');
    }
}
