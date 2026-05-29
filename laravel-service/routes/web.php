<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'service' => 'laravel-service',
        'message' => 'Laravel service is running'
    ]);
});

Route::get('/health', function () {
    return response()->json([
        'service' => 'laravel-service',
        'language' => 'PHP',
        'framework' => 'Laravel',
        'database' => 'MySQL',
        'status' => 'OK'
    ]);
});

Route::get('/report', function () {
    return response()->json([
        'data' => [
            'total_report' => 10,
            'report_type' => 'summary',
            'generated_by' => 'laravel-service'
        ]
    ]);
});