<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\GubunController;

Route::get('/', function () {
    return view('main');
});

Route::get('member',[MemberController::class,'index']);
Route::resource('member',MemberController::class);
Route::resource('gubun',GubunController::class);
