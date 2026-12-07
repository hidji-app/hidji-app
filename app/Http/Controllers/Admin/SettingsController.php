<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(): View
    {
        $users = User::query()
            ->orderByRaw("CASE role WHEN 'admin' THEN 1 WHEN 'staf' THEN 2 ELSE 3 END")
            ->orderBy('name')
            ->get();

        $pengaturan = Pengaturan::current()->load('updatedBy');

        return view('admin.pengaturan', compact('users', 'pengaturan'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kapasitas_slot' => ['required', 'integer', 'min:1', 'max:100'],
            'durasi_slot' => ['required', 'integer', 'min:5', 'max:120'],
            'batas_bayar_menit' => ['required', 'integer', 'min:5', 'max:120'],
            'jam_buka' => ['required', 'date_format:H:i'],
            'jam_tutup' => ['required', 'date_format:H:i', 'after:jam_buka'],
        ], [
            'jam_tutup.after' => 'Jam tutup harus lebih besar dari jam buka.',
        ]);

        $pengaturan = Pengaturan::current();
        $pengaturan->update([
            ...$data,
            'updated_by' => Auth::id(),
        ]);

        return redirect()->route('admin.pengaturan')->with('success', 'Pengaturan sistem berhasil diperbarui.');
    }

    public function toggleUser(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', "Status akun {$user->name} berhasil diperbarui.");
    }

    public function createAccount(): View
    {
        return view('admin.akun-create');
    }

    public function storeAccount(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:staf,admin'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.unique' => 'Email sudah digunakan.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        User::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.pengaturan')->with('success', 'Akun operasional baru berhasil ditambahkan.');
    }
}
