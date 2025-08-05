<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function index()
    {
        $data = Guru::latest()->paginate(10);
        return view('index', compact('data')); // tanpa 'guru.'
    }

    public function create()
    {
        return view('create'); // tanpa 'guru.'
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'   => 'required|string|max:255',
            'nip'    => 'required|unique:guru,nip|max:50',
            'mapel'  => 'required|string|max:100',
            'alamat' => 'required|string',
        ]);

        Guru::create($validated);
        return redirect()->route('guru.index')->with('success', 'Data guru berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $guru = Guru::findOrFail($id);
        return view('edit', compact('guru')); // tanpa 'guru.'
    }

    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);

        $validated = $request->validate([
            'nama'   => 'required|string|max:255',
            'nip'    => 'required|string|max:50|unique:guru,nip,' . $guru->id,
            'mapel'  => 'required|string|max:100',
            'alamat' => 'required|string',
        ]);

        $guru->update($validated);
        return redirect()->route('guru.index')->with('success', 'Data guru berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $guru = Guru::findOrFail($id);
        $guru->delete();
        return redirect()->route('guru.index')->with('success', 'Data guru berhasil dihapus!');
    }
} 
