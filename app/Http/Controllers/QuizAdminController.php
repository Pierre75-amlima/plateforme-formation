<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Cours;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class QuizAdminController extends Controller
{
    /**
     * Afficher la liste des quiz du formateur.
     */
    public function index()
    {
        $user = Auth::user();
        if (!$user || (!$user->hasRole('Formateur') && !$user->hasRole('Administrateur'))) {
            abort(403, 'Accès interdit');
        }

        if ($user->hasRole('Administrateur')) {
            $quizzes = Quiz::with(['cour', 'module'])
                ->whereHas('cour')
                ->orderBy('created_at', 'desc')
                ->get();
        } else {
            $quizzes = Quiz::with(['cour', 'module'])
                ->whereHas('cour', function($query) use ($user) {
                    $query->where('user_id', $user->id);
                })
                ->orderBy('created_at', 'desc')
                ->get();
        }

        $layout = $user->hasRole('Administrateur') ? 'layout_admin.layout' : 'layout_trainer.layout';

        if ($layout === 'layout_trainer.layout') {
            // Variables nécessaires pour le layout trainer
            $status = $user->formateur_status ?? 'pending'; // Défaut à 'pending' si null
            $statusLabel = match($status) {
                'pending' => 'En attente d\'approbation',
                'approved' => 'Approuvé',
                'rejected' => 'Rejeté',
                default => 'Inconnu'
            };

            // Statistiques pour le dashboard formateur
            $coursesCount = Cours::where('user_id', $user->id)->count();
            $publishedCoursesCount = Cours::where('user_id', $user->id)->where('is_published', true)->count();
            $pendingCoursesCount = Cours::where('user_id', $user->id)->where('is_published', false)->count();
            $modulesCount = \App\Models\Module::whereHas('cour', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })->count();
            $lessonsCount = \App\Models\Leçon::whereHas('module.cour', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })->count();
            $totalEnrollments = \App\Models\Inscription::whereHas('cour', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })->count();
            $quizzesCount = Quiz::whereHas('cour', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })->count();
            $recentCourses = Cours::where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            return view('admin.quizzes.index', compact(
                'quizzes', 'layout', 'status', 'statusLabel',
                'coursesCount', 'publishedCoursesCount', 'pendingCoursesCount',
                'modulesCount', 'lessonsCount', 'totalEnrollments', 'quizzesCount', 'recentCourses'
            ));
        }

        return view('admin.quizzes.index', compact('quizzes', 'layout'));
    }

    /**
     * Afficher le formulaire de création d'un quiz.
     */
    public function create()
    {
        $user = Auth::user();
        if (!$user || !$user->hasRole('Formateur')) {
            abort(403, 'Accès interdit');
        }

        $cours = Cours::where('user_id', $user->id)
            ->where('is_published', true)
            ->with('module')
            ->get();

        return view('admin.quizzes.create', compact('cours'));
    }

    /**
     * Enregistrer un nouveau quiz.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->hasRole('Formateur')) {
            abort(403, 'Accès interdit');
        }

        $request->validate([
            'question' => 'required|string|max:1000',
            'options' => 'required|array|min:2',
            'correct_answers' => 'required|array|min:1',
            'cour_id' => 'required|exists:cours,id',
            'module_id' => 'nullable|exists:modules,id',
            'time_limit' => 'nullable|integer|min:1|max:300',
            'passing_score' => 'nullable|integer|min:0|max:100',
            'max_attempts' => 'nullable|integer|min:1|max:10',
            'is_active' => 'boolean'
        ]);

        // Vérifier que le cours appartient au formateur
        $cours = Cours::findOrFail($request->cour_id);
        if ($cours->user_id !== $user->id) {
            abort(403, 'Vous n\'avez pas accès à ce cours.');
        }

        // Si module_id est fourni, vérifier qu'il appartient au cours
        if ($request->module_id) {
            $module = Module::where('id', $request->module_id)
                ->where('cour_id', $request->cour_id)
                ->firstOrFail();
        }

        Quiz::create([
            'question' => $request->question,
            'options' => json_encode($request->options),
            'correct_answers' => json_encode($request->correct_answers),
            'cour_id' => $request->cour_id,
            'module_id' => $request->module_id,
            'time_limit' => $request->time_limit ?? 30,
            'passing_score' => $request->passing_score ?? 70,
            'max_attempts' => $request->max_attempts ?? 3,
            'is_active' => $request->boolean('is_active'),
        ]);

        Alert::success('Succès', 'Quiz créé avec succès.');
        return redirect()->route('admin.quizzes.index');
    }

    /**
     * Afficher les détails d'un quiz.
     */
    public function show($id)
    {
        $user = Auth::user();
        if (!$user || (!$user->hasRole('Formateur') && !$user->hasRole('Administrateur'))) {
            abort(403, 'Accès interdit');
        }

        if ($user->hasRole('Administrateur')) {
            $quiz = Quiz::with(['cour', 'module'])
                ->whereHas('cour')
                ->findOrFail($id);
        } else {
            $quiz = Quiz::with(['cour', 'module'])
                ->whereHas('cour', function($query) use ($user) {
                    $query->where('user_id', $user->id);
                })
                ->findOrFail($id);
        }

        $layout = $user->hasRole('Administrateur') ? 'layout_admin.layout' : 'layout_trainer.layout';

        if ($layout === 'layout_trainer.layout') {
            // Variables nécessaires pour le layout trainer
            $status = $user->formateur_status ?? 'approved';
            $statusLabel = match($status) {
                'pending' => 'En attente d\'approbation',
                'approved' => 'Approuvé',
                'rejected' => 'Rejeté',
                default => 'Inconnu'
            };

            // Statistiques pour le dashboard formateur
            $coursesCount = Cours::where('user_id', $user->id)->count();
            $publishedCoursesCount = Cours::where('user_id', $user->id)->where('is_published', true)->count();
            $pendingCoursesCount = Cours::where('user_id', $user->id)->where('is_published', false)->count();
            $modulesCount = \App\Models\Module::whereHas('cour', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })->count();
            $lessonsCount = \App\Models\Leçon::whereHas('module.cour', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })->count();
            $totalEnrollments = \App\Models\Inscription::whereHas('cour', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })->count();
            $quizzesCount = Quiz::whereHas('cour', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })->count();
            $recentCourses = Cours::where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            return view('admin.quizzes.show', compact(
                'quiz', 'layout', 'status', 'statusLabel',
                'coursesCount', 'publishedCoursesCount', 'pendingCoursesCount',
                'modulesCount', 'lessonsCount', 'totalEnrollments', 'quizzesCount', 'recentCourses'
            ));
        }

        return view('admin.quizzes.show', compact('quiz', 'layout'));
    }

    /**
     * Afficher le formulaire d'édition d'un quiz.
     */
    public function edit($id)
    {
        $user = Auth::user();
        if (!$user || !$user->hasRole('Formateur')) {
            abort(403, 'Accès interdit');
        }

        $quiz = Quiz::whereHas('cour', function($query) use ($user) {
            $query->where('user_id', $user->id);
        })->findOrFail($id);

        $cours = Cours::where('user_id', $user->id)
            ->where('is_published', true)
            ->with('module')
            ->get();

        return view('admin.quizzes.edit', compact('quiz', 'cours'));
    }

    /**
     * Mettre à jour un quiz.
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user || !$user->hasRole('Formateur')) {
            abort(403, 'Accès interdit');
        }

        $quiz = Quiz::findOrFail($id);

        // Vérifier que le cours appartient au formateur
        if ($quiz->cour->user_id !== $user->id) {
            abort(403, 'Vous n\'avez pas accès à ce quiz.');
        }

        $request->validate([
            'question' => 'required|string|max:1000',
            'options' => 'required|array|min:2',
            'correct_answers' => 'required|array|min:1',
            'cour_id' => 'required|exists:cours,id',
            'module_id' => 'nullable|exists:modules,id',
            'time_limit' => 'nullable|integer|min:1|max:300',
            'passing_score' => 'nullable|integer|min:0|max:100',
            'max_attempts' => 'nullable|integer|min:1|max:10',
            'is_active' => 'boolean'
        ]);

        // Vérifier que le cours appartient au formateur
        $cours = Cours::findOrFail($request->cour_id);
        if ($cours->user_id !== $user->id) {
            abort(403, 'Vous n\'avez pas accès à ce cours.');
        }

        // Si module_id est fourni, vérifier qu'il appartient au cours
        if ($request->module_id) {
            $module = Module::where('id', $request->module_id)
                ->where('cour_id', $request->cour_id)
                ->firstOrFail();
        }

        $quiz->update([
            'question' => $request->question,
            'options' => json_encode($request->options),
            'correct_answers' => json_encode($request->correct_answers),
            'cour_id' => $request->cour_id,
            'module_id' => $request->module_id,
            'time_limit' => $request->time_limit ?? 30,
            'passing_score' => $request->passing_score ?? 70,
            'max_attempts' => $request->max_attempts ?? 3,
            'is_active' => $request->boolean('is_active'),
        ]);

        Alert::success('Succès', 'Quiz mis à jour avec succès.');
        return redirect()->route('admin.quizzes.index');
    }

    /**
     * Supprimer un quiz.
     */
    public function destroy($id)
    {
        $user = Auth::user();
        if (!$user || !$user->hasRole('Formateur')) {
            abort(403, 'Accès interdit');
        }

        $quiz = Quiz::whereHas('cour', function($query) use ($user) {
            $query->where('user_id', $user->id);
        })->findOrFail($id);

        $quiz->delete();

        Alert::success('Succès', 'Quiz supprimé avec succès.');
        return redirect()->route('admin.quizzes.index');
    }

    /**
     * Activer/Désactiver un quiz.
     */
    public function toggleActive($id)
    {
        $user = Auth::user();
        if (!$user || (!$user->hasRole('Formateur') && !$user->hasRole('Administrateur'))) {
            abort(403, 'Accès interdit');
        }

        if ($user->hasRole('Administrateur')) {
            $quiz = Quiz::whereHas('cour')->findOrFail($id);
        } else {
            $quiz = Quiz::whereHas('cour', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })->findOrFail($id);
        }

        $quiz->update(['is_active' => !$quiz->is_active]);

        $message = $quiz->is_active ? 'Quiz activé avec succès.' : 'Quiz désactivé avec succès.';
        Alert::success('Succès', $message);

        return redirect()->back();
    }
}
