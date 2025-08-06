<?php

use Illuminate\Support\Facades\Route;
use App\Models\Project;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
  return view('welcome');
  
});
Route::get('/home', function () {
    $projects = Project::get();
    return view('home', ['projects' => $projects]);
});
Route::get('/secnd', function () {
    $projects = Project::get();
    return view('secnd', ['projects' => $projects]);
});
Route::group(['prefix' => 'admin'], function () {
    Voyager::routes();
});
