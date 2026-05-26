<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Tampilkan form edit profil
     */
    public function edit()
    {
        return view('customer.profile.edit', [
            'user' => Auth::user()
        ]);
    }

    /**
     * Update informasi profil
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        $user->update($validated);

        return back()->with('success', '✅ Profil berhasil diperbarui!');
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|string',
            'new_password' => ['required', 'string', 'min:8', 'confirmed', Password::defaults()],
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.']);
        }

        $user->update(['password' => Hash::make($validated['new_password'])]);

        return back()->with('success', '🔐 Password berhasil diubah!');
    }

    /**
     * ⭐ HAPUS AKUN - Langsung hapus & logout ⭐
     */
    public function destroy(Request $request)
    {
        $user = Auth::user();
        $userName = $user->name;

        // Hapus semua pesanan user terlebih dahulu
        $user->orders()->delete();

        // Hapus user
        $user->delete();

        // Logout otomatis
        Auth::logout();

        // Invalidate session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect ke home
        return redirect()->route('home')->with('success', '👋 Akun "'.$userName.'" telah dihapus permanen. Terima kasih!');
    }
}