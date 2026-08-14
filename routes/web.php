<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of the routes that are handled
| by your application. Just tell Laravel the URIs it should respond
| to using a Closure or controller method. Build something great!
|
*/

use Illuminate\Support\Facades\Auth;

// Route::middleware(['ipcheck'])->group(function () {
// Route::group(['middleware' => 'ipcheck'], function (){
    Route::get('/', ['uses' => 'LoginController@index', 'as' => 'login']);
    Route::post('/validateuser', ['uses' => 'LoginController@loginmembers', 'as' => 'checkmembers']);
    Route::get('/home', ['uses' => 'GachaController@index', 'as' => 'homepage']);
    // Route::post('/gacha', ['uses' => 'GachaController@spin', 'as' => 'spin']);
    Route::post('/spin', ['uses' => 'GachaController@spin', 'as' => 'spin']);
    //Route::post('/spin', 'GachaController@spin');
    Route::get('/showprizes', ['uses' => 'GachaController@showprizes', 'as' => 'showprizes']);
    
    Route::get('/logout', ['uses' => 'GachaController@logout', 'as' => 'logout']);
    Route::get('/history', ['uses' => 'GachaController@transaction_history', 'as' => 'history']);
    
    //Route::get('/test', ['uses' => 'GachaController@test', 'as' => 'test']);
    
    Route::get('/export/{uid}', 'GachaController@downloadExcel');
// });
