<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guru;
use App\Models\User;

class GuruController extends Controller
{
    // =========================
    // LIST DATA
    // =========================
    public function index(Request $request)
    {
 
        $limit = $request->get('limit', 5);
    $search = $request->input('search');

        $guru = Guru::when($search, function ($q) use ($search) {
            $q->where('nama', 'like', "%$search%")
              ->orWhere('nip', 'like', "%$search%");
        })
            ->orderBy('id', 'asc')
            ->paginate($limit)
            ->onEachSide(1)
            ->withQueryString();

        return view('guru.index', compact('guru'));
    }

    // =========================
    // FORM TAMBAH
    // =========================
    public function create()
    {
        $users = User::where('role','guru')->get(); // opsional
        return view('guru.create', compact('users'));
    }

    // =========================
    // SIMPAN DATA
    // =========================
    public function store(Request $request)
{
    $request->validate([
        'nama' => 'required',
        'nip' => 'nullable|unique:guru,nip',
        'roles' => 'required|array'
    ]);

    Guru::create([
        'nama' => $request->nama,
        'nip' => $request->nip,
        'roles' => $request->roles ?? [], // 🔥 aman
        'user_id' => $request->user_id
    ]);

    return redirect()->route('guru.index')
        ->with('success','Data guru berhasil ditambahkan');
}
    // =========================
    // FORM EDIT
    // =========================
    public function edit($id)
    {
        $guru = Guru::findOrFail($id);
        $users = User::where('role','guru')->get();

        return view('guru.edit', compact('guru','users'));
    }

    // =========================
    // UPDATE
    // =========================
    public function update(Request $request, $id)
{
    $guru = Guru::findOrFail($id);

    $request->validate([
        'nama' => 'required',
        'nip' => 'nullable|unique:guru,nip,'.$id,
        'roles' => 'required|array'
    ]);

    $guru->update([
        'nama' => $request->nama,
        'nip' => $request->nip,
        'roles' => $request->roles ?? [], // 🔥 aman
        'user_id' => $request->user_id
    ]);

    return redirect()->route('guru.index')
        ->with('success','Data guru berhasil diupdate');
}

    // =========================
    // DELETE
    // =========================
    public function destroy($id)
    {
        Guru::findOrFail($id)->delete();

        return back()->with('success','Data guru berhasil dihapus');
    }
}