<?php

use App\Models\Experience;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\Skill;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('portfolio', [
        'siteSettings' => SiteSetting::current(),
        'experiences' => Experience::query()->orderByDesc('start_date')->get(),
        'skillsByCategory' => Skill::query()
            ->orderBy('category')
            ->orderBy('name')
            ->get()
            ->groupBy('category'),
        'projects' => Project::query()->orderBy('sort_order')->orderBy('title')->get(),
    ]);
})->name('portfolio');
