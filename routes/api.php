
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FundRequestController;
use App\Http\Controllers\OrganizationTabungController;
use App\Http\Controllers\ProofController;
use App\Http\Controllers\API\OrganizationProfileController;
use App\Http\Controllers\API\OrganizationApplicationController;

// Public organisation authentication and registration.
Route::post('/login', [AuthController::class, 'login']);

Route::post(
    '/organization/applications',
    [OrganizationApplicationController::class, 'store']
);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    // Organisation Tabung Management
    Route::get(
        '/organization/tabungs',
        [OrganizationTabungController::class, 'index']
    );

    Route::post(
        '/organization/tabungs',
        [OrganizationTabungController::class, 'store']
    );

    Route::put(
        '/organization/tabungs/{tabungId}',
        [OrganizationTabungController::class, 'update']
    );

    Route::patch(
        '/organization/tabungs/{tabungId}/close',
        [OrganizationTabungController::class, 'close']
    );

    // Fund Requests
    Route::post(
        '/fund-requests',
        [FundRequestController::class, 'store']
    );

    Route::get(
        '/fund-requests',
        [FundRequestController::class, 'index']
    );

    Route::post(
        '/fund-requests/{fundRequestId}/additional-documents',
        [FundRequestController::class, 'uploadAdditionalDocuments']
    );

    // Proof Management
    Route::get(
        '/approved-requests',
        [ProofController::class, 'approvedRequests']
    );

    Route::post(
        '/proofs',
        [ProofController::class, 'store']
    );

    // Organisation Profile
    Route::get(
        '/organization/profile',
        [OrganizationProfileController::class, 'show']
    );

    Route::post(
        '/organization/profile',
        [OrganizationProfileController::class, 'update']
    );
});
