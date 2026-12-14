<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengguna::query();

        if ($request->filled('cari')) {
            $query->where('nama', 'like', '%' . $request->cari . '%')
                ->orWhere('username', 'like', '%' . $request->cari . '%');
        }

        $pengguna = $query->latest()->paginate(10);

        return view('pengguna', compact('pengguna'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:pengguna,username',
            'password' => 'required|string|min:6',
            'status' => 'required|in:Aktif,Nonaktif',
            'role' => 'required|in:admin,super_admin',
        ]);

        $validated['password'] = bcrypt($validated['password']);

        Pengguna::create($validated);

        return back()->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function update(Request $request, Pengguna $pengguna)
    {
        $isUpdatingPassword = $request->filled('password');
        $actor = Auth::user();
        $isSelf = $actor && (int) $actor->id === (int) $pengguna->id;
        $isSuperAdminOther = $actor && $actor->role === 'super_admin' && !$isSelf;

        $rules = [
            'nama' => 'required|string|max:100',
            'username' => [
                'required',
                'string',
                'max:50',
                Rule::unique('pengguna', 'username')->ignore($pengguna->id),
            ],
            'password' => 'nullable|string|min:6',
            'password_lama' => [
                'nullable',
                'string',
                Rule::requiredIf($isUpdatingPassword && !$isSuperAdminOther),
            ],
            'status' => 'required|in:Aktif,Nonaktif',
            'role' => 'required|in:admin,super_admin',
        ];

        $messages = [
            'password_lama.required' => 'Password lama wajib diisi untuk mengganti password.',
        ];

        $validated = $request->validate($rules, $messages);

        if ($isUpdatingPassword) {
            // Cek password lama jika diisi, atau wajib saat bukan super_admin yang mengedit user lain
            if ($request->filled('password_lama')) {
                if (!Hash::check($request->password_lama, $pengguna->password)) {
                    return back()
                        ->withErrors(['password_lama' => 'Password lama tidak sesuai.'])
                        ->withInput();
                }
            } elseif (!$isSuperAdminOther) {
                return back()
                    ->withErrors(['password_lama' => 'Password lama wajib diisi untuk mengganti password.'])
                    ->withInput();
            }

            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']); // kosong = tidak diubah
        }

        unset($validated['password_lama']);

        $pengguna->update($validated);

        return back()->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(Pengguna $pengguna)
    {
        $pengguna->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }
}