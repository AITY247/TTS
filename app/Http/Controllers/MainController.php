<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\Portofolio;
use App\Models\Project;
use App\Models\Skill;


class MainController extends Controller
{
    public function index()
    {
        // Mengambil data pertama untuk Portofolio dan About
        $portofolio = Portofolio::first();
        $about = About::first();
        
        // Mengambil semua data untuk Skill dan Project
        $skills = Skill::all();
        $projects = Project::all();

        return view('index', compact('portofolio', 'about', 'skills', 'projects'));
    }
}