<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Models\About;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Contact;

Route::get('/', function () {
    return view('welcome', [
        'user' => User::first(), // ⬅️ penting untuk foto & nama
        'about' => About::first(),
        'skills' => Skill::all(),
        'experiences' => Experience::latest()->get(),
        'projects' => Project::latest()->get(),
        'contacts' => Contact::where('is_public', true)->get(),
    ]);
});