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
<<<<<<< HEAD

=======
>>>>>>> branch-sementara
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
<<<<<<< HEAD
{
        // 1. Validasi Input data agar wajib diisi
        $request->validate([
=======
    {
        $validated = $request->validate([
>>>>>>> branch-sementara
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

<<<<<<< HEAD
        // 2. Simpan ke database menggunakan Mass Assignment (Fillable)
        \App\Models\Skill::create([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        // 3. Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('skills.index')->with('success', 'Skill baru berhasil ditambahkan!');
=======
        Skill::create($validated);

        return redirect()->route('skills.index')->with('success', 'Skill berhasil ditambahkan.');
>>>>>>> branch-sementara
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
<<<<<<< HEAD
    public function edit(string $id)
    {
        $skill = \App\Models\Skill::findOrFail($id);

=======
    public function edit(Skill $skill)
    {
>>>>>>> branch-sementara
        return view('skills.form', compact('skill'));
    }

    /**
     * Update the specified resource in storage.
     */
<<<<<<< HEAD
    public function update(Request $request, string $id)
    {
        // 1. Validasi data inputan
        $request->validate([
=======
    public function update(Request $request, Skill $skill)
    {
        $validated = $request->validate([
>>>>>>> branch-sementara
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

<<<<<<< HEAD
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
=======
        // Langsung update
        $skill->update($validated);

        return redirect()->route('skills.index')->with('success', 'Skill berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Skill $skill)
    {
        // Langsung hapus
        $skill->delete();

        return redirect()->route('skills.index')->with('success', 'Skill berhasil dihapus.');
>>>>>>> branch-sementara
    }
}
