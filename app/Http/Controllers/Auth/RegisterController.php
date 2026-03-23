<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegister()
{
    $gurus = Guru::whereNull('user_id')->get(); // ambil guru yang belum punya akun

    return view('auth.register', compact('gurus'));
}

    public function register(Request $request)
    {
        $request->validate([
            'nis' => 'nullable|exists:siswa,nis|unique:users,nis',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'role' => 'required',
            'guru_id' => 'nullable|exists:guru,id'
        ]);

        $user = User::create([
            'nis' => $request->role == 'siswa' ? $request->nis : null,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role
        ]);

        // Jika role guru, hubungkan ke data guru yang sudah ada
        if($request->role == 'guru') {
            $guru = Guru::find($request->guru_id ?? null); // misal dari select list guru
            if($guru) {
                $guru->user_id = $user->id_user;
                $guru->save();
            }
        }

        return redirect('/pilihan')->with('success', 'Register berhasil!');
    }
}