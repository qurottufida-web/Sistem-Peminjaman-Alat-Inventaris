<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    /**
     * Sengaja tidak ada method destroy() di controller ini — sesuai permintaan,
     * Admin tidak diberi tombol hapus akun (biar gak ada risiko kehapus akun yang
     * masih punya riwayat peminjaman/laporan terkait). Untuk menonaktifkan
     * seseorang cukup pakai toggle "Aktif/Nonaktif" lewat update().
     */
    public function index(Request $request): View
    {
        $pengguna = User::query()
            ->when($request->role, fn ($q) => $q->where('role', $request->role))
            ->when($request->q, fn ($q) => $q->where(function ($q2) use ($request) {
                $q2->where('name', 'like', "%{$request->q}%")
                    ->orWhere('email', 'like', "%{$request->q}%");
            }))
            ->orderBy('role')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('pengguna.index', compact('pengguna'));
    }

    public function create(): View
    {
        return view('pengguna.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'in:admin,petugas,peminjam'],
            'nis_nip' => ['nullable', 'string', 'max:50'],
            'no_hp' => ['nullable', 'string', 'max:20'],
        ]);

        User::create([
            ...$validated,
            'password' => Hash::make($validated['password']),
            'is_active' => true,
        ]);

        return redirect()->route('pengguna.index')->with('sukses', 'Akun baru berhasil dibuat.');
    }

    public function edit(User $pengguna): View
    {
        return view('pengguna.edit', compact('pengguna'));
    }

    public function update(Request $request, User $pengguna): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($pengguna->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', 'in:admin,petugas,peminjam'],
            'nis_nip' => ['nullable', 'string', 'max:50'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'is_active' => ['required', 'boolean'],
        ]);

        $pengguna->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'nis_nip' => $validated['nis_nip'] ?? null,
            'no_hp' => $validated['no_hp'] ?? null,
            'is_active' => $validated['is_active'],
        ]);

        if (! empty($validated['password'])) {
            $pengguna->password = Hash::make($validated['password']);
        }

        $pengguna->save();

        return redirect()->route('pengguna.index')->with('sukses', 'Data akun berhasil diperbarui.');
    }
}
