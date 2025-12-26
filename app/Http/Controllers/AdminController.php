<?php

namespace App\Http\Controllers;

use App\Models\Cours;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class AdminController extends Controller
{
    /**
     * Afficher le dashboard administrateur.
     */
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    /**
     * Afficher la liste des cours en attente d'approbation.
     */
    public function pendingCourses()
    {
        $pendingCourses = Cours::with(['user', 'categorie'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.courses.pending', compact('pendingCourses'));
    }

    /**
     * Approuver un cours.
     */
    public function approveCourse(Request $request, $id)
    {
        $user = Auth::user();

        $cours = Cours::findOrFail($id);
        $cours->update([
            'status' => 'approved',
            'is_published' => true,
            'reviewed_at' => now(),
            'reviewed_by' => $user->id,
            'rejection_reason' => null,
        ]);

        // Notifier le formateur
        if ($cours->user) {
            $cours->user->notify(new \App\Notifications\CourseSubmissionConfirmationNotification($cours, 'approved'));
        }

        return redirect()->back()->with('success', 'Cours approuvé avec succès.');
    }

    /**
     * Rejeter un cours.
     */
    public function rejectCourse(Request $request, $id)
    {
        $user = Auth::user();

        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $cours = Cours::findOrFail($id);
        $cours->update([
            'status' => 'rejected',
            'reviewed_at' => now(),
            'reviewed_by' => $user->id,
            'rejection_reason' => $request->rejection_reason,
        ]);

        // Notifier le formateur
        if ($cours->user) {
            $cours->user->notify(new \App\Notifications\CourseSubmissionConfirmationNotification($cours, 'rejected', $request->rejection_reason));
        }

        return redirect()->back()->with('success', 'Cours rejeté. Le formateur a été notifié.');
    }

    /**
     * Afficher les détails d'un cours.
     */
    public function showCourse($id)
    {
        $course = Cours::with(['user', 'categorie', 'module.lecons'])->findOrFail($id);

        return view('admin.courses.show', compact('course'));
    }

    /**
     * Afficher l'historique des validations.
     */
    public function courseHistory()
    {
        $courses = Cours::with(['user', 'categorie', 'reviewer'])
            ->whereIn('status', ['approved', 'rejected'])
            ->orderBy('reviewed_at', 'desc')
            ->get();

        return view('admin.courses.history', compact('courses'));
    }
}
