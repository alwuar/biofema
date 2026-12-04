<?php

namespace App\Http\Controllers;

use App\Support\AboutPage;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function show(): View
    {
        return view('store.about', [
            'stats' => AboutPage::items('about_stats'),
            'values' => AboutPage::items('about_values'),
            'milestones' => AboutPage::items('about_milestones'),
        ]);
    }
}
