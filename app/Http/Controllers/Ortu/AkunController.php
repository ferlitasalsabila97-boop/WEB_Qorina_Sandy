<?php

namespace App\Http\Controllers\Ortu;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\Pengaturan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class AkunController extends Controller
{
    public function edit(Request $request): View
    {
        return view('ortu.akun', [
            'user' => $request->user(),
            'faq' => Faq::where('tampil', true)->orderBy('urutan')->limit(6)->get(),
            'jamLayanan' => Pengaturan::get('jam_layanan'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'nama' => ['required', 'string', 'min:3', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id_user, 'id_user')],
            'no_whatsapp' => ['required', 'string', 'regex:/^(\+?62|0)8[0-9]{7,13}$/'],
        ], [
            'nama.required' => 'Nama lengkap belum diisi.',
            'email.unique' => 'Email ini sudah dipakai akun lain.',
            'no_whatsapp.regex' => 'Nomor WhatsApp belum sesuai. Contoh: 081234567890.',
        ]);

        $user->update([
            'nama' => $data['nama'],
            'email' => $data['email'],
            'no_whatsapp' => $this->normalisasi($data['no_whatsapp']),
        ]);

        $user->orangTua?->update(['telp' => $user->no_whatsapp]);

        return redirect()->route('ortu.akun')->with('sukses', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'password_lama' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Rules\Password::min(8)],
        ], [
            'password_lama.required' => 'Kata sandi lama belum diisi.',
            'password_lama.current_password' => 'Kata sandi lama belum sesuai.',
            'password.confirmed' => 'Kata sandi baru dan ulangi kata sandi belum sama.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
        ]);

        $request->user()->update(['password' => Hash::make($data['password'])]);

        return redirect()->route('ortu.akun')->with('sukses', 'Kata sandi berhasil diubah.');
    }

    private function normalisasi(string $nomor): string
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
