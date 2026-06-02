<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    // Menampilkan halaman edit profil
   public function riwayat()
{
    // Gunakan paginate(angka) bukan get()
    // Angka 6 berarti akan muncul 6 card per halaman
    $reports = auth()->user()->reports()->latest()->paginate(6);

    return view('riwayat_laporan', compact('reports'));
}
    public function edit()
    {
        return view('edit_profile'); // Pastikan nama file blade Anda adalah edit_profile.blade.php
    }

    // Memproses update data profil
    public function update(Request $request)
    {
        $user = auth()->user();

    // Validasi data yang masuk
    $request->validate([
        'name' => 'required|string|max:255',
        'bio'  => 'nullable|string|max:1000', // Validasi bio
    ]);

    // Simpan ke database
    $user->update([
        'name' => $request->name,
        'bio'  => $request->bio, // <--- MENYAMBUNGKAN KE DATABASE
    ]);

    return redirect()->route('profile')->with('success', 'Profil diperbarui!');
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'bio' => 'nullable|string|max:500',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'bio' => $request->bio,
        ]);

        if ($request->filled('password')) {
            $user->update([
                'password' => bcrypt($request->password),
            ]);
        }

        return redirect()->route('profile')->with('success', 'Profil berhasil diperbarui!');
    }
}