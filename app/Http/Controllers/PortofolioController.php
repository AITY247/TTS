<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Portofolio;
use Illuminate\Support\Facades\Storage;

class PortofolioController extends Controller
{
    public function index()
    {
        $portofolio = Portofolio::first();
        return view('portofolio.index', compact('portofolio'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'email' => 'required|email',
            'phone_number' => 'required',
            'image' => 'nullable|image|max:2048',
            'background_images.*' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('profiles', 'public');
        }

        if ($request->hasFile('background_images')) {
            $bgPaths = [];
            foreach ($request->file('background_images') as $bgFile) {
                $bgPaths[] = $bgFile->store('profiles/backgrounds', 'public');
            }
            $validated['background_images'] = $bgPaths;
        }

        Portofolio::create($validated);
        return redirect()->route('portofolio.index')->with('success', 'Profil berhasil dibuat');
    }

    public function update(Request $request, Portofolio $portofolio)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'email' => 'required|email',
            'phone_number' => 'required',
            'image' => 'nullable|image|max:2048',
            'background_images.*' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('image')) {
            if ($portofolio->image) { Storage::disk('public')->delete($portofolio->image); }
            $validated['image'] = $request->file('image')->store('profiles', 'public');
        }

        if ($request->hasFile('background_images')) {
            if ($portofolio->background_images) {
                foreach ($portofolio->background_images as $oldBg) {
                    Storage::disk('public')->delete($oldBg);
                }
            }
            $bgPaths = [];
            foreach ($request->file('background_images') as $bgFile) {
                $bgPaths[] = $bgFile->store('profiles/backgrounds', 'public');
            }
            $validated['background_images'] = $bgPaths;
        }

        $portofolio->update($validated);
        // Pastikan nama route di bawah ini sesuai dengan di web.php
        return redirect()->route('portofolio.index')->with('success', 'Profil berhasil diperbarui');
    }
}