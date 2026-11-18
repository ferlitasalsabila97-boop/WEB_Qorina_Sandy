<?php

namespace App\Http\Controllers\Auth;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\OrangTua;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => is_string($request->email) ? strtolower(trim($request->email)) : $request->email,
        ]);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'min:3', 'max:255'],
            'no_whatsapp' => ['required', 'string', 'regex:/^(\+?62|0)8[0-9]{7,13}$/'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::min(8)],
        ], [
            'nama.required' => 'Nama lengkap belum diisi.',
            'no_whatsapp.required' => 'Nomor WhatsApp belum diisi.',
            'no_whatsapp.regex' => 'Nomor WhatsApp belum sesuai. Contoh: 081234567890.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan masuk.',
            'password.confirmed' => 'Kata sandi dan ulangi kata sandi belum sama.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'no_whatsapp' => $this->normalisasiWhatsapp($validated['no_whatsapp']),
                'password' => $validated['password'],
                'role' => Role::Ortu,
                'is_active' => true,
            ]);

            OrangTua::create([
                'id_user' => $user->id_user,
                'nama_ibu' => $user->nama,
                'telp' => $user->no_whatsapp,
            ]);

            return $user;
        });

        event(new Registered($user));

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('ortu.beranda')
            ->with('sukses', 'Akun berhasil dibuat. Selamat datang, Bapak/Ibu '.$user->sapaan().'.');
    }

    private function normalisasiWhatsapp(string $nomor): string
    {
        $digit = preg_replace('/\D/', '', $nomor);

        if (str_starts_with($digit, '0')) {
            return '62'.substr($digit, 1);
        }

        if (str_starts_with($digit, '8')) {
            return '62'.$digit;
        }

        return $digit;
    }
}
