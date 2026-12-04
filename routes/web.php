<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about', [
        'studentName' => 'John Michael M. Caila',
        'section' => 'BSCS (WEB 2)',
        'projectName' => 'caila-web2',
        'activityTitle' => 'Lesson 1.5: Explore Your First App',
        'courseLabel' => 'WEB 2 | Prelim Period | Topic 5',
        'routes' => [
            [
                'method' => 'GET|HEAD',
                'uri' => '/',
                'name' => '—',
                'handler' => 'Closure -> view(\'welcome\')',
                'purpose' => 'Default Laravel welcome landing page',
            ],
            [
                'method' => 'GET|HEAD',
                'uri' => '/about',
                'name' => 'about',
                'handler' => 'Closure -> view(\'about\')',
                'purpose' => 'Student profile, runtime info, and route overview',
            ],
            [
                'method' => 'GET|HEAD',
                'uri' => '/up',
                'name' => '—',
                'handler' => 'Laravel Health Check',
                'purpose' => 'Built-in framework uptime verification endpoint',
            ],
        ],
    ]);
})->name('about');
