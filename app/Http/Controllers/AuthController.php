<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    /**
     * Redirect user berdasarkan role.
     */
    private function redirectByRole(User $user)
    {
        switch ($user->role) {
            case 'admin':
                return redirect()->route('dashboard');

            case 'user':
            default:
                return redirect()->route('beranda');
        }
    }

    /* =========================
     * LOGIN
     * ========================= */

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return $this->redirectByRole(Auth::user());
        }

        return back()
            ->withErrors(['email' => 'Email atau password salah'])
            ->withInput($request->only('email'));
    }

    /* =========================
     * REGISTER
     * ========================= */

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'nama'       => ['required', 'string', 'max:100'],
            'email'      => ['required', 'email', 'unique:users,email'],
            'no_telepon' => ['required', 'string', 'max:20'],
            'password'   => ['required', 'string', 'min:6'],
        ]);

        DB::transaction(function () use ($data, &$user) {
            $user = User::create([
                'user_id'  => Str::upper(Str::random(10)),
                'nama'     => $data['nama'],
                'email'    => $data['email'],
                'password' => Hash::make($data['password']),
                'role'     => 'user',
            ]);

            Pelanggan::create([
                'pelanggan_id' => Str::upper(Str::random(10)),
                'user_id'      => $user->user_id,
                'email'        => $data['email'],
                'no_telepon'   => $data['no_telepon'],
            ]);
        });

        Auth::login($user);

        return $this->redirectByRole($user);
    }

    /* =========================
     * LOGOUT
     * ========================= */

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    /* =========================
     * PROFILE (KHUSUS PELANGGAN)
     * ========================= */

    /**
     * Halaman profil (hanya untuk pelanggan / role user).
     */
    public function showProfile()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Hanya pelanggan yang boleh
        if (! $user || $user->role !== 'user') {
            abort(403, 'Hanya pelanggan yang dapat mengelola profil.');
        }

        // Pakai relasi yang sudah kamu definisikan di model User
        $pelanggan = $user->pelanggan;

        if (! $pelanggan) {
            // Jika user tidak punya record pelanggan, bisa diarahkan atau dibuatkan.
            // Untuk sekarang kita abort saja biar kelihatan jelas.
            abort(404, 'Data pelanggan tidak ditemukan.');
        }

        return view('profile.edit', [
            'user'      => $user,
            'pelanggan' => $pelanggan,
        ]);
    }

    /**
     * Update data profil (nama, email, no_telepon) - hanya pelanggan.
     */
    public function updateProfile(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (! $user || $user->role !== 'user') {
            abort(403, 'Hanya pelanggan yang dapat mengelola profil.');
        }

        $pelanggan = $user->pelanggan;

        if (! $pelanggan) {
            abort(404, 'Data pelanggan tidak ditemukan.');
        }

        $validated = $request->validate([
            'nama'       => ['required', 'string', 'max:100'],
            'email'      => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->user_id, 'user_id'),
            ],
            'no_telepon' => ['required', 'string', 'max:20'],
        ]);

        DB::transaction(function () use ($user, $pelanggan, $validated) {
            // Update tabel users
            $user->nama  = $validated['nama'];
            $user->email = $validated['email'];
            $user->save();

            // Update tabel pelanggan
            $pelanggan->email      = $validated['email'];
            $pelanggan->no_telepon = $validated['no_telepon'];
            $pelanggan->save();
        });

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Update password (hanya pelanggan).
     */
    public function updatePassword(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (! $user || $user->role !== 'user') {
            abort(403, 'Hanya pelanggan yang dapat mengelola password ini.');
        }

        $validated = $request->validate([
            'current_password' => ['required'],
            'password'         => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        // Cek password lama
        if (! Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors([
                'current_password' => 'Password lama tidak sesuai.',
            ]);
        }

        // Update password
        $user->password = Hash::make($validated['password']);
        $user->save();

        return back()->with('success', 'Password berhasil diperbarui.');
    }
}
