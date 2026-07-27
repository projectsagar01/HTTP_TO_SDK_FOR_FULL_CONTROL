<?php

use Illuminate\Support\Facades\Route;
use App\Ai\Agents\SalesCoach;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test', function () {
$response = (new SalesCoach)
    ->prompt('hello');

return (string) $response;

});