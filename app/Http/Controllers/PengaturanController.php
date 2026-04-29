<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class PengaturanController extends Controller
{
    public function index()
    {
        return view('pengaturan.index');
    }

    public function profil()
    {
        $user = Auth::user();
        return view('pengaturan.profil', compact('user'));
    }

    public function updateProfil(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        ]);

        $user->update($validated);

        return redirect()->route('pengaturan.profil')
                         ->with('success', 'Profil berhasil diperbarui!');
    }

    public function password()
    {
        return view('pengaturan.password');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        // Cek password lama
        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama tidak cocok']);
        }

        // Update password baru
        $user->password = Hash::make($validated['new_password']);
        $user->save();

        return redirect()->route('pengaturan.password')
                         ->with('success', 'Password berhasil diperbarui!');
    }

    public function preferensi()
    {
        $user = Auth::user();
        return view('pengaturan.preferensi', compact('user'));
    }

    public function updatePreferensi(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'theme' => 'required|in:light,dark,system',
        ]);

        // Simpan ke database (misal ada kolom 'theme') atau session
        $user->theme = $request->theme ?? 'light';
        $user->save();

        return redirect()->route('pengaturan.preferensi')
                         ->with('success', 'Preferensi tampilan berhasil diperbarui!');
    }

    public function bantuan()
    {
        return view('pengaturan.bantuan');
    }
}