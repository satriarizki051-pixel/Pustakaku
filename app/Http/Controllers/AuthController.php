<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login terpadu (Siswa & Petugas)
     */
    public function showLogin(Request $request)
    {
        // Jika sudah login petugas, lempar ke dashboard petugas
        if (Auth::check() && in_array(Auth::user()->role, ['petugas', 'admin'])) {
            return redirect()->route('petugas.dashboard');
        }

        // Jika sudah login siswa, lempar ke dashboard siswa
        if ($request->session()->has('siswa_id')) {
            return redirect()->route('siswa.dashboard');
        }

        return view('auth.login');
    }

    /**
     * Proses login terpadu 1 gerbang (deteksi otomatis Email Petugas atau NIS Siswa)
     */
    public function login(Request $request)
    {
        $request->validate([
            'identifier' => 'required|string',
            'pin' => 'required|string',
        ], [
            'identifier.required' => 'Email atau NIS wajib diisi.',
            'pin.required' => 'Kode PIN wajib diisi.',
        ]);

        $identifier = trim($request->identifier);

        // 1. Cek sebagai Petugas/Admin jika input berupa email atau cocok di tabel users
        $user = User::where('email', $identifier)->first();
        if ($user && (Hash::check($request->pin, $user->pin) || $request->pin === $user->pin)) {
            Auth::login($user);
            session([
                'user_role' => $user->role,
                'user_name' => $user->name,
            ]);

            return redirect()->route('petugas.dashboard')
                ->with('success', 'Selamat datang kembali, '.$user->name.'!');
        }

        // 2. Jika bukan petugas, cek sebagai Siswa berdasarkan NIS
        $siswa = Siswa::with('kelas')->where('nis', $identifier)->first();
        if ($siswa && (Hash::check($request->pin, $siswa->pin) || $request->pin === $siswa->pin)) {
            if ($siswa->status !== 'Aktif') {
                return back()
                    ->withInput($request->only('identifier'))
                    ->with('error', 'Akun siswa Anda berstatus tidak aktif. Silakan hubungi petugas perpustakaan.');
            }

            session([
                'siswa_id' => $siswa->id,
                'siswa_nis' => $siswa->nis,
                'siswa_nama' => $siswa->nama_siswa,
                'siswa_kelas' => $siswa->kelas ? $siswa->kelas->nama_kelas : '-',
                'is_siswa' => true,
            ]);

            return redirect()->route('siswa.dashboard')
                ->with('success', 'Selamat datang di Perpustakaan Digital SMP, '.$siswa->nama_siswa.'!');
        }

        return back()
            ->withInput($request->only('identifier'))
            ->with('error', 'Email/NIS atau PIN salah! Silakan periksa kembali.');
    }

    /**
     * Proses logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        // Hapus sesi lama dan ganti token CSRF agar sesi sebelum logout tidak bisa dipakai kembali.
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar.');
    }
}
