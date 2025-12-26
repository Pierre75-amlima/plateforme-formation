<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cours;
use App\Models\Module;
use App\Models\Leçon;
use App\Models\Quiz;
use App\Models\Inscription;
use Illuminate\Support\Facades\Auth;

class TrainerController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        // Statistiques pour le formateur
        $coursesCount = Cours::where('user_id', $user->id)->count();
        $publishedCoursesCount = Cours::where('user_id', $user->id)->where('is_published', true)->count();
        $pendingCoursesCount = Cours::where('user_id', $user->id)->where('is_published', false)->count();

        $modulesCount = Module::whereHas('cour', function($query) use ($user) {
            $query->where('user_id', $user->id);
        })->count();

        $lessonsCount = Leçon::whereHas('module.cour', function($query) use ($user) {
            $query->where('user_id', $user->id);
        })->count();

        $quizzesCount = Quiz::whereHas('cour', function($query) use ($user) {
            $query->where('user_id', $user->id);
        })->count();

        $totalEnrollments = Inscription::whereHas('cour', function($query) use ($user) {
            $query->where('user_id', $user->id);
        })->where('payment_status', 'completed')->count();

        // Statut du formateur
        $status = $user->formateur_status ?? 'pending'; // Défaut à 'pending' si null
        $statusLabel = match($status) {
            'pending' => 'En attente d\'approbation',
            'approved' => 'Approuvé',
            'rejected' => 'Rejeté',
            default => 'Inconnu'
        };

        // Cours récents
        $recentCourses = Cours::where('user_id', $user->id)->latest()->take(5)->get();

        return view('trainer.dashboard', compact(
            'coursesCount',
            'publishedCoursesCount',
            'pendingCoursesCount',
            'modulesCount',
            'lessonsCount',
            'quizzesCount',
            'totalEnrollments',
            'status',
            'statusLabel',
            'recentCourses'
        ));
    }
}
