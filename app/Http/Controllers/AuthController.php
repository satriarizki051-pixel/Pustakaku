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

        $activeRole = $request->query('role', 'petugas');
        if (!in_array($activeRole, ['petugas', 'siswa'])) {
            $activeRole = 'petugas';
        }

        return view('auth.login', compact('activeRole'));
    }

    /**
     * Proses login petugas menggunakan Email & PIN
     */
    public function loginPetugas(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'pin' => 'required|string',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'pin.required' => 'PIN Petugas wajib diisi.',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && (Hash::check($request->pin, $user->pin) || $request->pin === $user->pin)) {
            Auth::login($user);
            session([
                'user_role' => $user->role,
                'user_name' => $user->name,
            ]);

            return redirect()->route('petugas.dashboard')
                ->with('success', 'Selamat datang kembali, ' . $user->name . '!');
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Email atau PIN Petugas salah! Silakan periksa kembali.')
            ->with('role', 'petugas');
    }

    /**
     * Proses login siswa menggunakan NIS & PIN
     */
    public function loginSiswa(Request $request)
    {
        $request->validate([
            'nis' => 'required|string',
            'pin' => 'required|string',
        ], [
            'nis.required' => 'Nomor Induk Siswa (NIS) wajib diisi.',
            'pin.required' => 'PIN Siswa wajib diisi.',
        ]);

        $siswa = Siswa::with('kelas')->where('nis', $request->nis)->first();

        if ($siswa && (Hash::check($request->pin, $siswa->pin) || $request->pin === $siswa->pin)) {
            if ($siswa->status !== 'Aktif') {
                return back()
                    ->withInput($request->only('nis'))
                    ->with('error', 'Akun siswa Anda berstatus tidak aktif. Silakan hubungi petugas perpustakaan.')
                    ->with('role', 'siswa');
            }

            session([
                'siswa_id' => $siswa->id,
                'siswa_nis' => $siswa->nis,
                'siswa_nama' => $siswa->nama_siswa,
                'siswa_kelas' => $siswa->kelas ? $siswa->kelas->nama_kelas : '-',
                'is_siswa' => true,
            ]);

            return redirect()->route('siswa.dashboard')
                ->with('success', 'Selamat datang di Perpustakaan Digital SMP, ' . $siswa->nama_siswa . '!');
        }

        return back()
            ->withInput($request->only('nis'))
            ->with('error', 'NIS atau PIN Siswa salah! Silakan periksa kembali.')
            ->with('role', 'siswa');
    }

    /**
     * Proses logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar.');
    }
}
