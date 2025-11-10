<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request) {
    return response()->json([
        'message' => 'API is working'
    ]);
});

Route::get('/health', function (Request $request) {
    return response()->json([
        'status' => 'healthy',
        'timestamp' => now()->toIso8601String(),
        'uptime' => 'operational'
    ]);
});

