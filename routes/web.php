<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/about',function(){
    return view('about');
});

Route::get('/project',function(){
    return view('project');
});
Route::get('/page',function(){
    return view('page1');
});
Route::get('/job', function () {

    $data = [
        'jobs' => [
            ['id' => 1, 'position' => 'Manager',    'salary' => 700],
            ['id' => 2, 'position' => 'Accountant', 'salary' => 500],
            ['id' => 3, 'position' => 'Designer',   'salary' => 400],
            ['id' => 4, 'position' => 'Developer',  'salary' => 550],
        ]
    ];

    return view('jobs', $data);
});
Route::get('/jobDetails/{id}', function ($id) {
    $jobs = [
        ['id' => 1, 'position' => 'Manager',    'salary' => 700],
        ['id' => 2, 'position' => 'Accountant', 'salary' => 500],
        ['id' => 3, 'position' => 'Designer',   'salary' => 400],
        ['id' => 4, 'position' => 'Developer',  'salary' => 550],
    ];

    $job = collect($jobs)->firstWhere('id', $id);

    return view('jobDetail', ['job' => $job]);
})->name('jobDetails');

