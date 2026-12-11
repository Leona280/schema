<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RiwayatPerubahan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GuruController extends Controller
{
    public function index()
    {
        return view('admin.guru.index', [
            'daftar' => User::withCount('jadwal')->orderBy('peran')->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.guru.form', ['akun' => new User(['peran' => 'guru'])]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $akun = User::create($data);

        RiwayatPerubahan::catat('Akun', 'Menambah', "Menambah akun {$akun->peran}: {$akun->name}.");

        return redirect()->route('admin.guru.index')->with('sukses', 'Akun ditambahkan.');
    }

    public function edit(User $guru)
    {
        return view('admin.guru.form', ['akun' => $guru]);
    }

    public function update(Request $request, User $guru)
    {
        $data = $this->validasi($request, $guru->id);

        // Admin tidak bisa menurunkan perannya sendiri, agar tidak terkunci dari panel.
        if ($guru->id === auth()->id()) {
            $data['peran'] = $guru->peran;
        }
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $guru->update($data);

        RiwayatPerubahan::catat('Akun', 'Mengubah', "Mengubah akun {$guru->peran}: {$guru->name}.");

        return redirect()->route('admin.guru.index')->with('sukses', 'Perubahan akun disimpan.');
    }

    public function destroy(User $guru)
    {
        if ($guru->id === auth()->id()) {
            return back()->withErrors(['hapus' => 'Anda tidak bisa menghapus akun yang sedang dipakai masuk.']);
        }

        $nama = $guru->name;
        $guru->delete(); // jadwal milik guru ini tetap ada, kolom gurunya menjadi kosong

        RiwayatPerubahan::catat('Akun', 'Menghapus', "Menghapus akun: $nama.");

        return redirect()->route('admin.guru.index')->with('sukses', 'Akun dihapus.');
    }

    private function validasi(Request $request, ?int $kecuali = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('users', 'name')->ignore($kecuali)],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($kecuali)],
            'peran' => ['required', Rule::in(['guru', 'admin'])],
            'password' => $kecuali ? ['nullable', 'string', 'min:8'] : ['required', 'string', 'min:8'],
        ], [
            'name.required' => 'Tulis nama lengkap.',
            'name.unique' => 'Nama itu sudah dipakai akun lain. Tambahkan gelar atau inisial agar berbeda.',
            'email.required' => 'Tulis email.',
            'email.unique' => 'Email itu sudah dipakai akun lain.',
            'password.required' => 'Buat kata sandi untuk akun ini.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);
    }
}
