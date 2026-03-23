<?php

namespace App\Http\Controllers;
use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index(Request $request)
    {   
        $limit = $request->limit ?? 5;

        $users = User::when($request->search, function ($query) use ($request) {
                $query->where('username', 'like', '%' . $request->search . '%')
                      ->orWhere('email', 'like', '%' . $request->search . '%')
                      ->orWhere('role', 'like', '%' . $request->search . '%');
                    
            })
            ->orderBy('id_user', 'asc')
            ->paginate($limit)
            ->onEachSide(1)
            ->withQueryString();
            $gurus = Guru::whereNull('user_id')->get(); // hanya guru yang belum punya akun


        return view('users.index', compact('users', 'gurus'));
    }

public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'username' => 'required|string|max:255|unique:users,username',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6|confirmed',
        'role' => 'required|in:admin,guru,siswa',
        'nis' => 'required_if:role,siswa|exists:siswa,nis|unique:users,nis',
        'guru_id' => 'required_if:role,guru|exists:guru,id',
        'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ]);
    }

    $fotoPath = null;
    if ($request->hasFile('foto')) {
        $fotoPath = $request->file('foto')->store('users', 'public');
    }

    $user = User::create([
        'nis' => $request->role == 'siswa' ? $request->nis : null,
        'username' => $request->username,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => $request->role,
        'foto' => $fotoPath,
    ]);

    // Jika user guru, update user_id di tabel guru
    if ($request->role == 'guru' && $request->guru_id) {
        $guru = Guru::find($request->guru_id);
        if ($guru) {
            $guru->user_id = $user->id_user; // pastikan kolom id_user sesuai dengan primary key User
            $guru->save();
        }
    }

    return response()->json([
        'status' => true,
        'message' => 'User berhasil ditambahkan'
    ]);
}

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'username' => 'required',
            'email' => 'required|email|unique:users,email,' . $id . ',id_user',
            'role' => 'required|in:admin,guru,siswa',
            'nis' => 'required_if:role,siswa|exists:siswa,nis|unique:users,nis,' . $id . ',id_user',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'password' => 'nullable|min:6|confirmed',
            
        ]);

        if ($request->hasFile('foto')) {

            // hapus foto lama jika ada
            if ($user->foto && Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }

            $user->foto = $request->file('foto')->store('users', 'public');
        }

            $user->username = $request->username;
            $user->email = $request->email;
            $user->role = $request->role;
            $user->nis = $request->role == 'siswa' ? $request->nis : null;

        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('users.index')
            ->with('success', 'User berhasil diupdate');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // hapus foto jika ada
        if ($user->foto && Storage::disk('public')->exists($user->foto)) {
            Storage::disk('public')->delete($user->foto);
        }

        $user->delete();

        return back()->with('success', 'User berhasil dihapus');
    }
}