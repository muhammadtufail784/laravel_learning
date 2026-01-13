<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;


Route::get('/', function () {
    return view('welcome');
});


Route::get('/home',function(){
    return view('home');
});

Route::post('/register' , [UserController::class , 'register']);

// Route::post('/register' , function(){
//     return "Regisration Successful";        
// });


