<?php

namespace App\Http\Controllers;

use App\Models\JobOpening;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $jobs = JobOpening::open()->latest()->take(6)->get();

        return view('home', [
            'jobs' => $jobs,
            'site' => config('blackgold'),
        ]);
    }
}
