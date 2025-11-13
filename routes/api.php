<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AttendentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentsController;
use Faker\Guesser\Name;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
Route::controller(AuthController::class)->group(function(){
    Route::get('/user','index');
    Route::post('/register','register');
    Route::post('/login','login');
});

Route::middleware('auth:sanctum')->group(function () {
    //all route admin
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/search', [AdminController::class, 'searchall'])->name('search.searchall');
        Route::get('/class', [StudentsController::class,'getclass'])->name('class.getclass');
        // Route::get('/search', [AdminController::class, 'searchclasses'])->name('search.searchclasses');
});

    Route::prefix('user')->name('user.')->group(function () {
        //all route User 
        Route::get('/class', [StudentsController::class,'getclass'])->name('class.getclass'); 
        Route::post('/class',[StudentsController::class,'insert'])->name('class.insert');
        Route::put('/class/{id}',[StudentsController::class,'update'])->name('class.update');
        Route::get('/class/{id}',[StudentsController::class,'show'])->name('class.show');// input id teacher
        Route::delete('/class/{id}',[StudentsController::class,'destroy'])->name('class.destory');
        //Route student
        Route::get('/students',[StudentsController::class,'getstu'])->name('students.getstu');
        Route::post('/students',[StudentsController::class,'insertstu'])->name('students.insertstu');
        Route::get('/students/{id}',[StudentsController::class,'showstu'])->name('students.showstu'); // input id class
        Route::put('/students/{id}',[StudentsController::class,'updatestu'])->name('students.updatestu');
        Route::delete('/students/{id}',[StudentsController::class,'destroystu'])->name('students.delete');
        //Route Attendents
        Route::get('/attendances',[AttendentController::class,'index'])->name('attendances.index');
        Route::post('/attendances',[AttendentController::class,'store'])->name('attendances.index');
        Route::get('/attendances/{stuid}',[AttendentController::class,'show'])->name('attendances.show');
        Route::put('/attendances/{attenid}',[AttendentController::class,'update'])->name('attendances.update');
        Route::delete('/attendances/{attenid}',[AttendentController::class,'destroy'])->name('attendances.destroy');   
    }); 

});

