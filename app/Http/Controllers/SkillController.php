<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $skills = Skill::all();

        return view('skills.index', compact('skills'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('skills.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
        // 1. Validasi Input data agar wajib diisi
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        // 2. Simpan ke database menggunakan Mass Assignment (Fillable)
        \App\Models\Skill::create([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        // 3. Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('skills.index')->with('success', 'Skill baru berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $skill = \App\Models\Skill::findOrFail($id);

        return view('skills.form', compact('skill'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // 1. Validasi data inputan
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        // 2. Cari datanya dan update ke database
        $skill = \App\Models\Skill::findOrFail($id);
        $skill->update([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        // 3. Kembali ke index dengan pesan sukses
        return redirect()->route('skills.index')->with('success', 'Skill berhasil diperbarui!');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Cari data berdasarkan ID, lalu hapus
        $skill = \App\Models\Skill::findOrFail($id);
        $skill->delete();

        // Kembali ke index dengan pesan sukses
        return redirect()->route('skills.index')->with('success', 'Skill berhasil dihapus!');
    }
}
