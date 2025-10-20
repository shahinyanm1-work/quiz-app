<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\ResponseController;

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

Route::get('/', [QuizController::class, 'index'])->name('home');

Route::get('/quizzes', [QuizController::class, 'index'])->name('quizzes.index');
Route::get('/quizzes/{quiz}', [QuizController::class, 'show'])->name('quizzes.show');

Route::get('/quizzes/{quiz}/responses', [ResponseController::class, 'index'])->name('responses.index');
Route::post('/quizzes/{quiz}/responses', [ResponseController::class, 'store'])->name('responses.store');
Route::get('/quizzes/{quiz}/responses/{response}', [ResponseController::class, 'show'])->name('responses.show');
