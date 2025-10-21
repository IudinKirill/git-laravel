<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/', function () {
    return 'Hello World!';
});

Route::delete('posts/{id}', function () {
    return response()->json([
        'message' => 'Post deleted successfully'
    ]);
});
Route::fallback(function () {
    return response()->json([
        'error' => '404',
        'message' => 'Not Found'], 404);
});
