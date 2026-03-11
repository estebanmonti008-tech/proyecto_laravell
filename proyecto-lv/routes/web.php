<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get ('/consultar',function(){
    $user = new App\Models\user();
    return dd($user->all());
    

});

Route::get('/insertar',function(){
$user = new App\Models\User();
$user-> email ='email@email.com';
$user-> name ='ejemploo';
$user-> password ='password';
$user-> save();
return dd($user);
});
