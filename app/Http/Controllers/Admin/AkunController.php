<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AkunController extends Controller
{
    public function index(): View
    {
        $akun = User::where('role', Role::Admin)
            ->orderByDesc('is_active')
            ->orderBy('nama')
            ->get();

        return view('admin.akun.index', compact('akun'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:100', 'unique:users,email'],
            'jabatan_label' => ['nullable', 'string', 'max:60'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ], [
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = User::create([
            'nama' => $data['nama'],
            'email' => $data['email'],
            'role' => Role::Admin,
            'jabatan_label' => $data['jabatan_label'] ?? 'Staf',
            'password' => Hash::make($data['password']),
            'is_active' => true,
        ]);

        AuditLog::catat('tambah_akun_admin', $user, 'Menambahkan akun admin baru.');

        return redirect()->route('admin.akun')
            ->with('sukses', 'Akun admin '.$user->nama.' berhasil ditambahkan.');
    }

    public function toggle(User $user): RedirectResponse
    {
        abort_unless($user->role === Role::Admin, 404);

        if ($user->is(request()->user())) {
            return back()->with('galat', 'Anda tidak dapat menonaktifkan akun sendiri.');
        }

        $user->update(['is_active' => ! $user->is_active]);

        AuditLog::catat('ubah_status_akun_admin', $user, 'Status akun diubah menjadi '.($user->is_active ? 'aktif' : 'nonaktif'));

        return back()->with('sukses', 'Status akun '.$user->nama.' diperbarui.');
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->role === Role::Admin, 404);

        $data = $request->validate([
            'password' => ['required', 'confirmed', Password::defaults()],
        ], [
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user->update(['password' => Hash::make($data['password'])]);

        AuditLog::catat('reset_kata_sandi_admin', $user, 'Kata sandi akun admin diatur ulang.');

        return back()->with('sukses', 'Kata sandi akun '.$user->nama.' berhasil diatur ulang.');
    }
}
