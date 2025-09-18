<?php
use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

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


Route::controller(EmployeeController::class)->group(function(){
    Route::get('/', 'showEmployee');
    Route::post('addemployee','addEmployee')->name('addEmployee');
    Route::post('delete','DeleteEmployee')->name('deleteEmp');
    Route::post('update','updateEmployee')->name('employee.update');
    Route::post('search','search_employee')->name('search');

});
