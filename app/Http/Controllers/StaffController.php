<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    // Menampilkan daftar akun staff
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));

        $staffs = User::query()
            ->whereIn('role', ['admin', 'operator'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('username', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('staff.index', compact('staffs', 'search'));
    }

    // Form tambah akun
    public function create()
    {
        return view('staff.create');
    }

    // Simpan akun baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'operator'])],
            'phone' => ['nullable', 'string', 'max:20'],
            'position' => ['nullable', 'string', 'max:255'],
            'institution' => ['nullable', 'string', 'max:255'],
        ]);

        User::create($data);

        return redirect()->route('staff.index')
            ->with('success', 'Akun staff berhasil ditambahkan.');
    }

    // Form edit akun
    public function edit(User $staff)
    {
        abort_unless(
            in_array($staff->role, ['admin', 'operator'], true),
            404
        );

        return view('staff.edit', compact('staff'));
    }

    // Update akun
    public function update(Request $request, User $staff)
    {
        abort_unless(
            in_array($staff->role, ['admin', 'operator'], true),
            404
        );

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'required', 'string', 'max:255',
                Rule::unique('users', 'username')->ignore($staff->id)
            ],
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($staff->id)
            ],
            'role' => ['required', Rule::in(['admin', 'operator'])],
            'phone' => ['nullable', 'string', 'max:20'],
            'position' => ['nullable', 'string', 'max:255'],
            'institution' => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $staff->update($data);

        return redirect()->route('staff.index')
            ->with('success', 'Akun staff berhasil diperbarui.');
    }

    // Aktifkan atau nonaktifkan akun
    public function toggleStatus(User $staff)
    {
        abort_unless(
            in_array($staff->role, ['admin', 'operator'], true),
            404
        );

        if ($staff->id === auth()->id()) {
            return back()->withErrors([
                'staff' => 'Kamu tidak dapat menonaktifkan akun sendiri.'
            ]);
        }

        if ($staff->is_active && $staff->role === 'admin') {
            $activeAdmins = User::where('role', 'admin')
                ->where('is_active', true)
                ->count();

            if ($activeAdmins <= 1) {
                return back()->withErrors([
                    'staff' => 'Tidak dapat menonaktifkan Admin aktif terakhir.'
                ]);
            }
        }

        $staff->update([
            'is_active' => !$staff->is_active
        ]);

        return back()->with(
            'success',
            'Status akun berhasil diperbarui.'
        );
    }
}
