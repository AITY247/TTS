<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil data profil pertama
        $profile = Profile::first();
        return view('profiles.index', compact('profile'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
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
        //foto ptofil
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('profiles', 'public');
        }
        //foto background
        if ($request->hasFile('background_images')) {
            $bgPaths = [];
            foreach ($request->file('background_images') as $bgFile) {
                $bgPaths[] = $bgFile->store('profiles/backgrounds', 'public');
            }
            $validated['background_images'] = $bgPaths;
        }
        Profile::create($validated);
        return redirect()->route('profiles.index')->with('success', 'Profil berhasil dibuat');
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Profile $profile)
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
        //foto profil
        if ($request->hasFile('image')) {
            if ($profile->image) { 
                Storage::disk('public')->delete($profile->image); 
            }
            $validated['image'] = $request->file('image')->store('profiles', 'public');
        }

        //foto background
        if ($request->hasFile('background_images')) {
            if ($profile->background_images) { 
                foreach ($profile->background_images as $bgImage) {
                    Storage::disk('public')->delete($bgImage);
                }
            }
            $bgPaths = [];
            foreach ($request->file('background_images') as $bgFile) {
                $bgPaths[] = $bgFile->store('profiles/backgrounds', 'public');
            }
            $validated['background_images'] = $bgPaths;
        }
        $profile->update($validated);
        return redirect()->route('profiles.index')->with('success', 'Profil berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
