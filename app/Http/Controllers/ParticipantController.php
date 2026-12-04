<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ParticipantController extends Controller
{
    public function index(Request $request)
    {
        $participants = Participant::query()
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('participants.index', compact('participants'));
    }

    public function create()
    {
        return view('participants.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:120|unique:participants,email',
            'phone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')
                ->store('participants', 'public');
        }

        Participant::create($data);

        return redirect()->route('participants.index')
            ->with('success', 'Participant berhasil ditambahkan.');
    }

    public function edit(Participant $participant)
    {
        return view('participants.edit', compact('participant'));
    }

    public function update(Request $request, Participant $participant)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => [
                'required',
                'email',
                'max:120',
                Rule::unique('participants', 'email')
                    ->ignore($participant->id),
            ],
            'phone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            if ($participant->photo) {
                Storage::disk('public')->delete($participant->photo);
            }

            $data['photo'] = $request->file('photo')
                ->store('participants', 'public');
        }

        $participant->update($data);

        return redirect()->route('participants.index')
            ->with('success', 'Data Participant berhasil diperbarui.');
    }

    public function destroy(Participant $participant)
    {
        if ($participant->photo) {
            Storage::disk('public')->delete($participant->photo);
        }

        $participant->delete();

        return redirect()->route('participants.index')
            ->with('success', 'Participant berhasil dihapus.');
    }
}
