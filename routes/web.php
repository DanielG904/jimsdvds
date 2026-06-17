<?php

use App\Models\Dvd;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $dvds = Dvd::with('languages')->get();
    return view('welcome', ["dvds" => $dvds]);
});

Route::get('dvds/create', function() {
    return view('dvds.create');
});

Route::post('/dvds', function(Request $request) {
    $request->validate([
        'title' => ['required'],
        'release_year' => ['required','integer'],
        'languages' => ['required','array'],
        'languages.*' => ['required','string']
    ]);


    $dvd = Dvd::create([
        'title' => $request->title,
        'release_year' => $request->release_year,
    ]);


    $languages = [];
    foreach ($request->languages as $language) {
        //push to languages array
        $languages[] = [
            'name' => $language
        ];
    }
    $dvd->languages()->createMany($languages);

    return redirect('/')->with('success', 'DVD created successfully');
});