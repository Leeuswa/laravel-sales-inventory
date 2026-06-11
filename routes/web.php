<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\GubunController;

use App\Http\Controllers\ProductController;

use App\Http\Controllers\JangbuiController;
use App\Http\Controllers\JangbuoController;
use App\Http\Controllers\FindproductController;
use App\Http\Controllers\GiganController;
use App\Http\Controllers\BestController;
use App\Http\Controllers\CrosstabController;
use App\Http\Controllers\ChartController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PictureController;
use App\Http\Controllers\AjaxController;
use App\Http\Controllers\TestController;

Route::get('/', function () {
    return view('main');
});

Route::get('member',[MemberController::class,'index']);
Route::resource('member',MemberController::class);
Route::resource('gubun',GubunController::class);

Route::get('product/jaego',[ProductController::class,'jaego']);
Route::resource('product',ProductController::class);

Route::resource('jangbui',jangbuiController::class);
Route::resource('jangbuo',jangbuoController::class);
Route::resource('findproduct',FindproductController::class);

Route::get('gigan/excel',[GiganController::class,'excel']);
Route::resource('gigan',GiganController::class);

Route::resource('best',BestController::class);
Route::resource('crosstab',CrosstabController::class);
Route::resource('chart',ChartController::class);
Route::post('login/check',[LoginController::class,'check']);
Route::get('login/logout',[LoginController::class,'logout']);

Route::resource('picture',PictureController::class);
Route::resource('ajax',AjaxController::class);
Route::resource('test',TestController::class);

