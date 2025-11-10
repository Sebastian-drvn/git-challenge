<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request) {
    return response()->json([
        'message' => 'API is working'
    ]);
});

Route::get('/get-ride', function (Request $request) {
    return response()->json([
        'ride_id' => uniqid(),
        'status' => 'available',
        'message' => 'Ride information retrieved successfully'
    ]);
});

