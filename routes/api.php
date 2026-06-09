<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\MembershipTypeController;
use App\Http\Controllers\Auth\AuthController;

Route::post('/login', [\App\Http\Controllers\Api\AuthController::class, 'login']);

Route::middleware('auth:sanctum')
    ->group(function () {

        Route::apiResource(
            'clients',
            ClientController::class
        );

        Route::apiResource(
            'membership-types',
            MembershipTypeController::class
        );

        Route::apiResource(
            'memberships',
            MembershipController::class
        );
});
