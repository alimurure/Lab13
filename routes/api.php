<?php

use App\Http\Controllers\Api\AlbumApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

/**
 * RUTA PÚBLICA: Generar Token de Acceso (Sanctum)
 * POST /api/token
 */
Route::post('/token', function (Request $request) {
    $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json(['message' => 'Credenciales inválidas'], 401);
    }

    // Crea el token usando la relación que activamos en el modelo User
    $token = $user->createToken('api-token')->plainTextToken;

    return response()->json(['token' => $token]);
});

/**
 * RUTAS PROTEGIDAS: Solo accesibles con el Token Bearer en las cabeceras
 * Grupo protegido por el middleware de Sanctum
 */
Route::middleware('auth:sanctum')->group(function () {
    
    // Mapea automáticamente index, store, show y destroy para la API
    Route::apiResource('albums', AlbumApiController::class)->only([
        'index', 'store', 'show', 'destroy'
    ]);

    // 🌟 NUEVA RUTA: Comprobar el estado de la API (Ping-Pong)
    Route::get('/ping', function () {
        return response()->json([
            'status' => 'ok',
            'message' => 'pong'
        ]);
    });
    
});