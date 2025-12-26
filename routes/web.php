<?php

// Removed duplicate use statement
use Inertia\Inertia;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FormateurController;
use App\Http\Controllers\CoursController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\LeçonController;
use App\Http\Controllers\ApprenantController;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Role;
use App\Models\Categorie;
use App\Models\Cours;
use App\Models\Leçon;
use App\Models\Module;
use App\Models\Inscription;
use App\Http\Kernel;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return Inertia::render('HomePage');
});

Route::get('/dashboard', function () {
    return redirect('/dashboard-apprenant'); // default dashboard redirect
})->name('dashboard');

Route::get('/home', function () {
    return Inertia::render('HomePage', [
        'message' => 'Bienvenue sur Inertia.js avec Vue.js',
    ]);
});

Route::get('/signup', function () {
    return Inertia::render('SignUpPage');
});

Route::get('/login', function () {
    return Inertia::render('LoginPage');
})->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/formation', function () {
    return Inertia::render('FormationPage');
});

Route::get('/detailformation', function () {
    return Inertia::render('DetailFormation');
});

Route::get('/navbar', function () {
    return Inertia::render('NavBar');
});

Route::get('/formulaire', function () {
    return Inertia::render('Formulaire');
});

Route::get('/contactus', function () {
    return Inertia::render('ContactUs');
});

Route::get('/entreprise', function () {
    return Inertia::render('Entreprise');
});

Route::get('/choixprofile', function () {
    return Inertia::render('ChoixInscription');
});

// Profile routes required by tests
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', function () {
        return Inertia::render('Profile');
    })->name('profile.show');

    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');

    Route::delete('/profile', [\App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/pdfviewer', function () {
    return Inertia::render('PdfViewer');
});

Route::get('/etudiant', function () {
    return Inertia::render('Etudiant');
});

Route::get('/studentvideo', function () {
    return Inertia::render('StudentVideoPlayer');
});

Route::get('/trainervideo', function () {
    return Inertia::render('TrainerVideoPlayer');
});

Route::get('/videocontrols', function () {
    return Inertia::render('VideoControls');
});

Route::get('/historique', function () {
     return Inertia::render('UserHistory', [
        'user' => Auth::guard('apprenants')->user() ?: Auth::guard('web')->user()
    ]);
})->middleware('admin_or_apprenant');

Route::get('/certificate', function () {
    return Inertia::render('Certificate');
});

Route::get('/historique-etendu', function () {
    return Inertia::render('UserHistoryExtended');
})->middleware('admin_or_apprenant');

Route::get('/notifications', function () {
    return Inertia::render('Notifications');
})->middleware('auth:apprenants');

Route::get('/videopage', function () {
    return Inertia::render('VideoPage');
});

Route::get('/liveview', function () {
    return Inertia::render('LiveView');
});

Route::get('/nolive', function () {
    return Inertia::render('NoLive');
});

Route::get('/categoriecontainer', function () {
    return Inertia::render('CategorieContainer');
});

Route::get('/categoriecontainer/{id}', function ($id) {
    return Inertia::render('CategorieContainer', ['id' => $id]);
});

Route::get('/formationbycategorie', function () {
    return Inertia::render('FormationByCategorie');
});

Route::get('/trainerprofil', function () {
    return Inertia::render('TrainerProfil');
});

Route::get('/chapiterlessons', function () {
    return Inertia::render('ChapiterLessons');
});

Route::get('/visualiseurpdf', function () {
    return Inertia::render('VisualiseurPdf');
});

Route::get('/footer', function () {
    return Inertia::render('Footer');
});

Route::get('/demande-en-revision', function () {
    return Inertia::render('DemandeEnRevision');
});

Route::get('/saisir-code', function () {
    return Inertia::render('SaisirCode');
});
Route::get('/hero', function () {
    return Inertia::render('Hero');
});
Route::get('/heroformation', function () {
    return Inertia::render('HeroFormation');
});
Route::get('/course', function () {
    return Inertia::render('Courses');
});
Route::get('/allcourse', function () {
    return Inertia::render('AllCourses');
});
Route::get('/catégories', function () {
    return Inertia::render('Categories');
});
Route::get('/whyus', function () {
    return Inertia::render('WhyUs');
});
Route::get('/stats', function () {
    return Inertia::render('Stats');
});
Route::get('/CTA', function () {
    return Inertia::render('CTA');
});
Route::get('/testimonial', function () {
    return Inertia::render('Testimonial');
});



Route::get('/dashboard-admin', function () {
    return view('admin.dashboard');
})->middleware(['auth', \App\Http\Middleware\CheckAdminRole::class])->name('setAdmin.dashboard');

// Alias route to avoid missing route errors from older views/code
Route::get('/admin/dashboard', function () {
    return redirect()->route('setAdmin.dashboard');
})->middleware(['auth', \App\Http\Middleware\CheckAdminRole::class])->name('admin.dashboard');

Route::get('/admin/progress', function () {
    return view('admin.progress');
})->middleware(['auth', \App\Http\Middleware\CheckAdminRole::class])->name('admin.progress');

// Routes pour la gestion des cours par les administrateurs
Route::middleware(['auth', \App\Http\Middleware\CheckAdminRole::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/courses/pending', [App\Http\Controllers\AdminController::class, 'pendingCourses'])->name('courses.pending');
    Route::get('/courses/{id}', [App\Http\Controllers\AdminController::class, 'showCourse'])->name('courses.show');
    Route::post('/courses/{id}/approve', [App\Http\Controllers\AdminController::class, 'approveCourse'])->name('courses.approve');
    Route::post('/courses/{id}/reject', [App\Http\Controllers\AdminController::class, 'rejectCourse'])->name('courses.reject');
    Route::get('/courses/history', [App\Http\Controllers\AdminController::class, 'courseHistory'])->name('courses.history');
});

// Routes pour la gestion des quiz par les formateurs et administrateurs
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('quizzes', App\Http\Controllers\QuizAdminController::class)->names([
        'index' => 'quizzes.index',
        'create' => 'quizzes.create',
        'store' => 'quizzes.store',
        'show' => 'quizzes.show',
        'edit' => 'quizzes.edit',
        'update' => 'quizzes.update',
        'destroy' => 'quizzes.destroy',
    ]);
    Route::patch('/quizzes/{id}/toggle', [App\Http\Controllers\QuizAdminController::class, 'toggleActive'])->name('quizzes.toggle');
});

Route::get('/dashboard-trainer', [App\Http\Controllers\TrainerController::class, 'dashboard'])->middleware('auth')->name('setTrainer.dashboard');

// Routes pour CategorieController
Route::controller(CategorieController::class)->group(function () {
    Route::get('admin/categories/index', 'index')->name('categories.index');
    Route::get('/admin/categories/create', 'create')->name('categories.create');
    Route::post('/admin/categories/store', 'store')->name('categories.store');
    Route::get('/admin/categories/{categorie}', 'show')->name('categories.show');
    Route::get('/admin/edit/{id}', 'edit')->name('categories.edit');
    Route::put('/admin/categories/update/{categorie}', 'update')->name('categories.update');
    Route::delete('/admin/categories/delete/{categorie}', 'destroy')->name('categories.destroy');
});

// Routes pour le CRUD des cours
Route::resource('cours', CoursController::class);
Route::patch('cours/{id}/publish', [CoursController::class, 'publish'])->name('cours.publish');

Route::resource('modules', ModuleController::class);

// Routes pour le CRUD des leçons
Route::get('lecons/documents', [LeçonController::class, 'index'])->name('leçons.documents.index');
Route::get('lecons/documents/create', [LeçonController::class, 'create'])->name('leçons.documents.create');
Route::post('lecons/documents', [LeçonController::class, 'store'])->name('leçons.documents.store');
Route::get('lecons/documents/{id}/edit', [LeçonController::class, 'edit'])->name('leçons.documents.edit');
Route::put('lecons/documents/{id}', [LeçonController::class, 'update'])->name('leçons.documents.update');
Route::delete('lecons/documents/{id}', [LeçonController::class, 'destroy'])->name('leçons.documents.destroy');
Route::patch('lecons/documents/{id}/publish', [LeçonController::class, 'publishDocument'])->name('leçons.documents.publish');

// Leçons vidéos
Route::prefix('lecons/videos')->name('leçons.videos.')->group(function () {
    Route::get('/', [LeçonController::class, 'indexVideos'])->name('index');
    Route::get('/create', [LeçonController::class, 'createVideos'])->name('create');
    Route::post('/', [LeçonController::class, 'storeVideos'])->name('store');
    Route::get('/{id}/edit', [LeçonController::class, 'editVideo'])->name('edit');
    Route::put('/{id}', [LeçonController::class, 'updateVideo'])->name('update');
    Route::delete('/{id}', [LeçonController::class, 'destroyVideo'])->name('destroy');
    Route::patch('/{id}/publish', [LeçonController::class, 'publishVideo'])->name('publish');
});

// Leçons lives
Route::prefix('lecons/lives')->name('leçons.lives.')->group(function () {
    Route::get('/', [LeçonController::class, 'indexLives'])->name('index');
    Route::get('/create', [LeçonController::class, 'createLive'])->name('create');
    Route::post('/', [LeçonController::class, 'storeLive'])->name('store');
    Route::delete('/{id}', [LeçonController::class, 'destroyLive'])->name('destroy');
    Route::patch('/{id}/publish', [LeçonController::class, 'publishLive'])->name('publish');
});
Route::get('/live', [LeçonController::class, 'frontLives'])->name('live');

Route::post('/register-apprenant', [ApprenantController::class, 'register'])->name('apprenant.register');

// Routes pour le dashboard apprenant
Route::middleware('auth:apprenants')->group(function () {
    Route::get('/api/apprenant/inscriptions', [ApprenantController::class, 'getInscriptions']);
    Route::put('/api/apprenant/profil', [ApprenantController::class, 'updateProfil']);
});

// Route pour la connexion (web form, exempt CSRF)
Route::post('/login', [AuthController::class, 'login'])->name('login.post')->withoutMiddleware(['csrf']);
Route::post('/verify-code', [AuthController::class, 'verifyCode']);

// Route pour la déconnexion
Route::post('/api/logout', [AuthController::class, 'logout'])->name('api.logout');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// Routes pour le FormateurController
Route::post('/api/formateurs/register', [FormateurController::class, 'register'])->name('formateurs.register');
Route::post('/api/formateurs/{id}/upload-files', [FormateurController::class, 'uploadFiles'])->name('formateurs.upload-files');
Route::get('/api/formateurs/{id}/files/{type}', [FormateurController::class, 'showFile'])->name('formateurs.show-file');
Route::get('/admin/formateurs', [FormateurController::class, 'index'])->name('formateurs.index');
Route::post('/admin/formateurs/{id}/accepter', [FormateurController::class, 'accepterDemande'])->name('formateurs.accepter');
Route::post('/admin/formateurs/{id}/refuser', [FormateurController::class, 'refuserDemande'])->name('formateurs.refuser');
// Route pour télécharger le CV d'un formateur (réservé aux administrateurs)
Route::get('/admin/formateurs/{id}/download-cv', [FormateurController::class, 'downloadCV'])
    ->name('formateurs.download')
    ->middleware(['auth', 'role:Administrateur']);
Route::delete('/formateurs/{id}', [FormateurController::class, 'destroy'])->name('formateurs.destroy');
Route::get('/admin/apprenants', [ApprenantController::class, 'index'])->name('apprenants.index');


Route::get('/api/categories', function () {
    return \App\Models\Categorie::withCount(['cours as cours_count' => function ($query) {
        $query->where('is_published', true);
    }])->get();
});

Route::get('/api/categories/{id}', function ($id) {
    return Categorie::findOrFail($id);
});

Route::get('/api/categories/{id}/cours', function ($id) {
    return Cours::with('user')
        ->where('categorie_id', $id)
        ->where('is_published', true)
        ->get();
});

Route::get('/cour/{id}', function ($id) {
    $cour = Cours::with(['user', 'module.lecons'])->findOrFail($id);

    // Vérifier si le cours est publié
    if (!$cour->is_published) {
        abort(404, 'Formation non trouvée');
    }

    $user = Auth::guard('apprenants')->user();
    $isInscrit = false;
    $inscription = null;
    $modules = [];
    $quizzes = [];

    if ($user) {
        // Vérifier si l'utilisateur est inscrit à cette formation
        $inscription = Inscription::where('cour_id', $id)
            ->where('user_id', $user->id)
            ->where('payment_status', 'completed')
            ->first();

        $isInscrit = $inscription !== null;

        // Si inscrit, récupérer les modules avec leurs leçons et les quiz
        if ($isInscrit) {
            $modules = $cour->module->map(function ($module) {
                return [
                    'id' => $module->id,
                    'titre' => $module->titre,
                    'ordre' => $module->ordre,
                    'lecons_count' => $module->lecons->count(),
                    'lecons' => $module->lecons->map(function ($lecon) {
                        return [
                            'id' => $lecon->id,
                            'titre' => $lecon->titre,
                            'contenu' => $lecon->contenu,
                            'duree' => $lecon->duree,
                        ];
                    })
                ];
            })->sortBy('ordre')->values();

            // Récupérer les quiz associés au cours
            $quizzes = \App\Models\Quiz::where('cour_id', $id)
                ->where('is_active', true)
                ->get()
                ->map(function ($quiz) use ($user) {
                    $userResults = $quiz->getUserResults($user->id);
                    $lastAttempt = $userResults->first();
                    $attemptCount = $userResults->count();

                    return [
                        'id' => $quiz->id,
                        'question' => $quiz->question,
                        'time_limit' => $quiz->time_limit ?? 30,
                        'passing_score' => $quiz->passing_score ?? 70,
                        'max_attempts' => $quiz->max_attempts ?? 3,
                        'can_take' => $quiz->canUserTakeQuiz($user->id),
                        'last_score' => $lastAttempt ? $lastAttempt->score : null,
                        'user_attempts' => $attemptCount,
                    ];
                });
        }
    }

    return Inertia::render('DetailFormation', [
        'cour' => $cour,
        'isInscrit' => $isInscrit,
        'inscription' => $inscription,
        'modules' => $modules,
        'quizzes' => $quizzes,
        'user' => $user
    ]);
});

Route::get('/inscription/{cour_id}', function ($cour_id) {
    $cour = Cours::with('user')->findOrFail($cour_id);
    return Inertia::render('InscriptionFormation', [
        'cour' => $cour
    ]);
});

Route::get('/dashboard-apprenant', function () {
    return Inertia::render('DashboardApprenant', [
        'user' => Auth::guard('apprenants')->user()
    ]);
})->middleware('auth:apprenants')->name('dashboard-apprenant');

Route::get('/categoriecontainer/{id}', function ($id) {
    // Optionnel : tu peux charger la catégorie ici si besoin
    return Inertia::render('CategorieContainer', [
        'id' => $id
    ]);
});

Route::get('/course/{courseId}/module/{moduleId}/lessons', function ($courseId, $moduleId) {
    $course = \App\Models\Cours::findOrFail($courseId);
    $module = \App\Models\Module::with('lecons')->findOrFail($moduleId);
    $category = $course->categorie;

    // Vérifier si le cours est publié
    if (!$course->is_published) {
        abort(404, 'Formation non trouvée');
    }

    // Vérifier si l'utilisateur est connecté et inscrit à cette formation
    $user = Auth::guard('apprenants')->user();
    if (!$user) {
        return redirect('/login')->with('error', 'Vous devez être connecté pour accéder aux leçons.');
    }

    $inscription = Inscription::where('cour_id', $courseId)
        ->where('user_id', $user->id)
        ->where('payment_status', 'completed')
        ->first();

    if (!$inscription) {
        return redirect("/cour/{$courseId}")->with('error', 'Vous devez être inscrit à cette formation pour accéder aux leçons.');
    }

    return Inertia::render('ChapiterLessons', [
        'cour' => $course,
        'module' => $module,
        'categorie' => $category,
    ]);
})->middleware('auth:apprenants');

Route::get('/lecon/document/{id}', function ($id) {
    $lecon = Leçon::with('module.cour')->findOrFail($id);

    // Vérifier si la leçon est publiée
    if (!$lecon->is_published) {
        abort(404, 'Leçon non trouvée');
    }

    // Vérifier si le module existe
    if (!$lecon->module) {
        abort(404, 'Module non trouvé');
    }

    // Vérifier si le cours associé existe
    if (!$lecon->module->cour) {
        abort(404, 'Formation non trouvée');
    }

    // Vérifier si le cours associé est publié
    if (!$lecon->module->cour->is_published) {
        abort(404, 'Formation non trouvée');
    }

    // Vérifier si l'utilisateur est connecté et inscrit à cette formation
    $user = Auth::guard('apprenants')->user();
    if (!$user) {
        return redirect('/login')->with('error', 'Vous devez être connecté pour accéder aux leçons.');
    }

    $inscription = Inscription::where('cour_id', $lecon->module->cour->id)
        ->where('user_id', $user->id)
        ->where('payment_status', 'completed')
        ->first();

    if (!$inscription) {
        return redirect("/cour/{$lecon->module->cour->id}")->with('error', 'Vous devez être inscrit à cette formation pour accéder aux leçons.');
    }

    return Inertia::render('LessonDocumentView', [
        'lecon' => $lecon
    ]);
})->name('lecon.document.view')->middleware('auth:apprenants');

Route::get('/lecon/video/{id}', function ($id) {
    $lecon = Leçon::with('module.cour')->findOrFail($id);
    $module = $lecon->module()->with('lecons')->first();

    // Vérifier si la leçon est publiée
    if (!$lecon->is_published) {
        abort(404, 'Leçon non trouvée');
    }

    // Vérifier si le module existe
    if (!$module) {
        abort(404, 'Module non trouvé');
    }

    $cour = $module->cour;

    // Vérifier si le cours associé existe
    if (!$cour) {
        abort(404, 'Formation non trouvée');
    }

    // Vérifier si le cours associé est publié
    if (!$cour->is_published) {
        abort(404, 'Formation non trouvée');
    }

    // Vérifier si l'utilisateur est connecté et inscrit à cette formation
    $user = Auth::guard('apprenants')->user();
    if (!$user) {
        return redirect('/login')->with('error', 'Vous devez être connecté pour accéder aux leçons.');
    }

    $inscription = Inscription::where('cour_id', $cour->id)
        ->where('user_id', $user->id)
        ->where('payment_status', 'completed')
        ->first();

    if (!$inscription) {
        return redirect("/cour/{$cour->id}")->with('error', 'Vous devez être inscrit à cette formation pour accéder aux leçons.');
    }

    // Filtrer les vidéos du module
    $videos = $module->lecons->where('contenu', 'video')->values();
    // Durée totale des vidéos du module
    $totalDuration = $videos->reduce(function ($carry, $video) {
        // Suppose que $video->duree est au format "01h12min00s"
        if (preg_match('/(\d{2})h(\d{2})min(\d{2})s/', $video->duree, $m)) {
            $carry += ($m[1] * 60) + $m[2] + ($m[3] > 0 ? 1 : 0);
        }
        return $carry;
    }, 0);
    // Progression simulée (à remplacer par la vraie logique)
    $videos = $videos->map(function ($v) {
        $v->progress = rand(0, 100);
        return $v;
    });
    return Inertia::render('VideoPage', [
        'lecon' => $lecon,
        'module' => $module,
        'cour' => $cour,
        'videos' => $videos,
        'totalDuration' => $totalDuration,
    ]);
})->name('lecon.video.view')->middleware('auth:apprenants');

// Route pour les quiz
Route::get('/quiz/{id}', function ($id) {
    $quiz = \App\Models\Quiz::findOrFail($id);

    // Vérifier si l'utilisateur est connecté et inscrit au cours
    $user = Auth::guard('apprenants')->user();
    if (!$user) {
        return redirect('/login')->with('error', 'Vous devez être connecté pour accéder aux quiz.');
    }

    $inscription = Inscription::where('cour_id', $quiz->cour_id)
        ->where('user_id', $user->id)
        ->where('payment_status', 'completed')
        ->first();

    if (!$inscription) {
        return redirect("/cour/{$quiz->cour_id}")->with('error', 'Vous devez être inscrit à cette formation pour accéder aux quiz.');
    }

    // Vérifier si l'utilisateur peut faire ce quiz
    if (!$quiz->canUserTakeQuiz($user->id)) {
        return redirect("/cour/{$quiz->cour_id}")->with('error', 'Vous avez atteint le nombre maximum de tentatives pour ce quiz.');
    }

    return Inertia::render('QuizPage', [
        'quiz' => $quiz,
        'cour' => $quiz->cour,
        'user' => $user
    ]);
})->middleware('auth:apprenants');

// Route pour les résultats de quiz
Route::get('/quiz/{id}/result', function ($id) {
    $quiz = \App\Models\Quiz::findOrFail($id);

    // Vérifier si l'utilisateur est connecté et inscrit au cours
    $user = Auth::guard('apprenants')->user();
    if (!$user) {
        return redirect('/login')->with('error', 'Vous devez être connecté pour accéder aux résultats.');
    }

    $inscription = Inscription::where('cour_id', $quiz->cour_id)
        ->where('user_id', $user->id)
        ->where('payment_status', 'completed')
        ->first();

    if (!$inscription) {
        return redirect("/cour/{$quiz->cour_id}")->with('error', 'Vous devez être inscrit à cette formation pour accéder aux résultats.');
    }

    return Inertia::render('QuizResultPage', [
        'quiz' => $quiz,
        'cour' => $quiz->cour,
        'user' => $user
    ]);
})->middleware('auth:apprenants');

// Routes pour l'historique des apprenants
Route::middleware('admin_or_apprenant')->prefix('api')->name('api.')->group(function () {
    Route::get('/historiques', [App\Http\Controllers\HistoriqueController::class, 'index'])->name('historique.index');
    Route::post('/historiques', [App\Http\Controllers\HistoriqueController::class, 'store'])->name('historique.store');
    Route::post('/historiques/{courId}/toggle-bookmark', [App\Http\Controllers\HistoriqueController::class, 'toggleBookmark'])->name('historique.toggle-bookmark');
    Route::delete('/historiques/{id}', [App\Http\Controllers\HistoriqueController::class, 'destroy'])->name('historique.destroy');
    Route::get('/historiques/stats', [App\Http\Controllers\HistoriqueController::class, 'stats'])->name('historique.stats');
});

// Route pour les administrateurs pour voir l'historique d'un apprenant
Route::middleware(['auth', \App\Http\Middleware\CheckAdminRole::class])->prefix('api/admin')->name('api.admin.')->group(function () {
    Route::get('/historique/user/{userId}', [App\Http\Controllers\HistoriqueController::class, 'adminShowUserHistory'])->name('historique.user');
});
