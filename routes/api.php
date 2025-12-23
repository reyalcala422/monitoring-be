<?php

use App\Http\Controllers\Auth\AuthController;

use App\Http\Controllers\Patient\PatientsController;
use App\Http\Controllers\Summary\ReportController;
use App\Http\Controllers\Summary\UserSummary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use SebastianBergmann\CodeCoverage\Report\Xml\Report;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/patient', [PatientsController::class, 'store']);
    Route::get('/patients', [PatientsController::class, 'index']);
    Route::get('/all-patients', [PatientsController::class, 'allPatients']);
    Route::put('/patient/{id}', [PatientsController::class, 'update']);//not working
    Route::put('/patient-update/{id}', [PatientsController::class, 'adminUpdate']);//working
    Route::delete('/patient/{id}', [PatientsController::class, 'destroy']);//not working
    Route::delete('/patient-delete/{id}', [PatientsController::class, 'adminDestroy']);//working

    // report
    Route::get('/report/patients',[ReportController::class, 'patientReports']); 

    // view patient status
    Route::get('/patients/bill', [PatientsController::class, 'patientBillStatus']);
    Route::get('patient/discharge', [PatientsController::class, 'patientDischargeStatus']);

});