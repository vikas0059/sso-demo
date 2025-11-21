<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthenticationController;
use App\Http\Controllers\Api\VerificationController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Http;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });


    Route::post('register', [AuthenticationController::class, 'register']);
    Route::post('login', [AuthenticationController::class, 'login']);

    Route::middleware(['auth:api'])->group(function(){
        Route::post('logout', [AuthenticationController::class, 'destroy']);

        Route::post('/email/verification-notification', function (Request $request) {
            $user = $request->user('api');

            if($user->hasVerifiedEmail){
                return response()->json(['message' => 'Email already verified'], 200);
            }

            $user->sendEmailVerificationNotification();
    
            return response()->json(['message', 'Verification link sent successfully!'], 200);
        })->middleware(['auth', 'throttle:6,1'])->name('verification.send'); 

        Route::apiResource('products', ProductController::class);
    });

    Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])
         ->middleware(['auth:api', 'signed']) 
         ->name('verification.verify');

    Route::middleware('auth:api')->get('/user', function (Request $request) {
        return $request->user();
    });     

    Route::post('/refresh-token', [AuthenticationController::class, 'refreshToken']);

    Route::middleware('auth:api')->post('/revoke-token', function (Request $request) {
        $user = $request->user();
        $user->token()->revoke();

        return response()->json([
            'message' => 'Token revoked successfully.',
        ], 200);
    });

    Route::post('/check-auth', function (Request $request) {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json([
                'authenticated' => false,
                'user' => null,
            ], 401);
        }

        try {
            $response = Http::withToken($token)->get('http://localhost:8000/api/user');
            
            if ($response->successful()) {
                return response()->json([
                    'authenticated' => true,
                    'user' => $response->json(),
                ], 200);
            }
        } catch (\Exception $e) {
            // Token invalid or expired
        }

        return response()->json([
            'authenticated' => false,
            'user' => null,
        ], 401);
    });



    


