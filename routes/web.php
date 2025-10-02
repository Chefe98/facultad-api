<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UniversityController;

Route::get('/institutions', [UniversityController::class, 'institutions']);
Route::get('/careers', [UniversityController::class, 'careers']);
Route::get('/career/{id}/institutions', [UniversityController::class, 'institutionsByCareer']);
Route::get('/institution/{id}/careers', [UniversityController::class, 'institutionWithCareers']);

/*

Todas las instituciones
http://127.0.0.1:8000/institutions

Una institución con sus carreras
http://127.0.0.1:8000/institution/1/careers

Instituciones que dictan una carrera
http://127.0.0.1:8000/career/1/institutions

Todas las carreras
http://127.0.0.1:8000/careers

*/