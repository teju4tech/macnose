<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/about', function () {
    return view('about.index',["name" => "Techpal"]);
});

Route::get('teas', function(){
    $teas = [
        ["name" => "Meggi", "price" => 10, "id" => 1],
        ["name" => "Ksturi chai", "price" => 30, "id" => 2],
        ["name" => "patanjali biskit", "price" => 10, "id" => 3],
        
    ];
    return view('teas.index', ['teas' => $teas]);
});

Route::get('/teas/{id}', function($id){
    $teas = [
        ["name" => "Meggi", "price" => 10, "id" => 1],
        ["name" => "Ksturi chai", "price" => 30, "id" => 2],
        ["name" => "patanjali biskit", "price" => 10, "id" => 3],
        
    ];
    return view('teas.teadetail', ['tea' => $teas[$id -1]]);
});