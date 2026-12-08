<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Member;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Menampilkan halaman registrasi.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Memproses registrasi pengguna dan anggota perpustakaan.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:users,email',
                'unique:members,email',
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'password' => ['required', 'confirmed', 'min:8'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $user = DB::transaction(function () use ($data) {

            // Membuat akun pengguna.
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'user',
            ]);

            // Membuat kode anggota otomatis.
            do {
                $memberCode = 'AGT-' . now()->format('Ymd')
                    . '-' . Str::upper(Str::random(5));
            } while (
                Member::where('member_code', $memberCode)->exists()
            );

            // Menyimpan data anggota perpustakaan.
            Member::create([
                'user_id' => $user->id,
                'member_code' => $memberCode,
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'joined_at' => now(),
                'status' => 'active',
            ]);

            return $user;
        });

        // Menjalankan event registrasi.
        event(new Registered($user));

        // Login otomatis.
        Auth::login($user);

        return redirect()->route('dashboard')
            ->with(
                'success',
                'Registrasi berhasil. Selamat datang di perpustakaan!'
            );
    }
}
