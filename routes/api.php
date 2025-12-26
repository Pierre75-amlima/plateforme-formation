<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\ApprenantController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProgressController;

// API Routes pour les quiz
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/quizzes/{quiz}/questions', [QuizController::class, 'getQuestions']);
    Route::post('/quiz/{quiz}/start', [QuizController::class, 'startQuiz']);
    Route::post('/quiz/{quiz}/submit', [QuizController::class, 'submitQuiz']);
    Route::get('/quizzes/{quiz}/results', [QuizController::class, 'getResults']);
});

// API Routes pour les apprenants
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user/progress', [ProgressController::class, 'getUserProgress']);
    Route::post('/user/progress/update', [ProgressController::class, 'updateProgress']);
});

// API Routes pour le profil apprenant (web routes)
Route::middleware('auth:apprenants')->group(function () {
    Route::get('/apprenant/profil', [ApprenantController::class, 'getProfil']);
});

// API Routes pour les notifications
Route::middleware('auth:apprenants')->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead']);
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead']);
    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy']);
});

// API Routes pour les cours (modules)
Route::get('/admin/cours/{cour}/modules', function ($courId) {
    $user = Auth::user();
    if (!$user || !$user->hasRole('Formateur')) {
        abort(403, 'Accès interdit');
    }

    $modules = \App\Models\Module::where('cour_id', $courId)
        ->whereHas('cour', function($query) use ($user) {
            $query->where('user_id', $user->id);
        })
        ->orderBy('ordre')
        ->get(['id', 'titre']);

    return response()->json($modules);
})->middleware('auth');

// API Routes pour les données générales (cours, catégories)
Route::get('/courses', function () {
    return \App\Models\Cours::where('is_published', true)->get(['id', 'titre']);
});

Route::get('/categories', function () {
    return \App\Models\Categorie::all(['id', 'nom']);
});

// API Routes pour l'administration des progressions
Route::middleware('auth:sanctum')->prefix('admin')->group(function () {
    Route::get('/progress/overview', [ProgressController::class, 'getAdminProgressOverview']);
    Route::get('/progress/user/{userId}', [ProgressController::class, 'getUserDetailedStats']);
});

// API Route for course enrollment (without CSRF protection)
Route::post('/inscrire-formation', [ApprenantController::class, 'inscrireFormation'])->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);

// API Routes for payment callbacks (from external providers, no auth required)
Route::post('/payment/callback/{provider}', [App\Http\Controllers\PaymentController::class, 'handleCallback'])->where('provider', 'moov|mtn|celtiis');

// API Routes for payment operations
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/payment/initiate', [App\Http\Controllers\PaymentController::class, 'initiatePayment']);
    Route::get('/payment/status/{inscriptionId}', [App\Http\Controllers\PaymentController::class, 'checkPaymentStatus']);
});
