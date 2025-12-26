<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizResult;
use App\Models\Certificat;
use App\Models\Cours;
use App\Models\Module;
use App\Models\Historique;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class QuizController extends Controller
{
    /**
     * Afficher les quiz disponibles pour un cours
     */
    public function index(Request $request, $courId)
    {
        $user = Auth::user();

        // Vérifier si l'utilisateur est inscrit au cours
        $inscription = \App\Models\Inscription::where('user_id', $user->id)
            ->where('cour_id', $courId)
            ->first();

        if (!$inscription) {
            return response()->json(['error' => 'Vous n\'êtes pas inscrit à ce cours'], 403);
        }

        // Récupérer les quiz du cours (par module ou directement)
        $quizzes = Quiz::with(['module', 'cour'])
            ->where('cour_id', $courId)
            ->where('is_active', true)
            ->get()
            ->map(function ($quiz) use ($user) {
                $userResults = $quiz->getUserResults($user->id);
                $canTake = $quiz->canUserTakeQuiz($user->id);

                return [
                    'id' => $quiz->id,
                    'question' => $quiz->question,
                    'options' => $quiz->options,
                    'module' => $quiz->module ? [
                        'id' => $quiz->module->id,
                        'titre' => $quiz->module->titre,
                    ] : null,
                    'time_limit' => $quiz->time_limit,
                    'passing_score' => $quiz->passing_score,
                    'max_attempts' => $quiz->max_attempts,
                    'user_attempts' => $userResults->count(),
                    'can_take' => $canTake,
                    'last_result' => $userResults->first(),
                ];
            });

        return response()->json([
            'quizzes' => $quizzes,
            'cour' => Cours::find($courId),
        ]);
    }

    /**
     * Afficher un quiz spécifique (pour les routes web Inertia)
     */
    public function show(Request $request, $quizId)
    {
        $user = Auth::user();
        $quiz = Quiz::findOrFail($quizId);

        // Vérifier si l'utilisateur est inscrit au cours
        $inscription = \App\Models\Inscription::where('user_id', $user->id)
            ->where('cour_id', $quiz->cour_id)
            ->first();

        if (!$inscription) {
            return redirect('/formation')->with('error', 'Vous n\'êtes pas inscrit à ce cours');
        }

        // Vérifier si le cours est publié
        if (!$quiz->cour->is_published) {
            return redirect('/formation')->with('error', 'Formation non trouvée');
        }

        // Vérifier si l'utilisateur peut faire ce quiz
        if (!$quiz->canUserTakeQuiz($user->id)) {
            return redirect("/cour/{$quiz->cour_id}")->with('error', 'Vous avez atteint le nombre maximum de tentatives');
        }

        $userResults = $quiz->getUserResults($user->id);

        return Inertia::render('QuizPage', [
            'quiz' => $quiz,
            'cour' => $quiz->cour,
            'user' => $user,
            'attemptCount' => $userResults->count(),
            'lastResult' => $userResults->first(),
        ]);
    }

    /**
     * Démarrer un quiz
     */
    public function startQuiz(Request $request, $quizId)
    {
        $user = Auth::user();
        $quiz = Quiz::findOrFail($quizId);

        // Vérifier les permissions
        if (!$quiz->canUserTakeQuiz($user->id)) {
            return response()->json(['error' => 'Vous avez atteint le nombre maximum de tentatives'], 403);
        }

        // Créer une entrée d'historique pour le début du quiz
        Historique::create([
            'user_id' => $user->id,
            'cour_id' => $quiz->cour_id,
            'action' => 'quiz_started',
            'detail' => 'Quiz démarré: ' . $quiz->question,
            'activity_type' => 'quiz',
            'content_id' => $quiz->id,
            'content_type' => 'quiz',
        ]);

        return response()->json([
            'quiz' => $quiz,
            'start_time' => now(),
        ]);
    }

    /**
     * Soumettre les réponses du quiz
     */
    public function submitQuiz(Request $request, $quizId)
    {
        $validator = Validator::make($request->all(), [
            'answers' => 'required|array',
            'time_taken' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = Auth::user();
        $quiz = Quiz::findOrFail($quizId);

        // Calculer le score
        $answers = $request->answers;
        $correctAnswers = 0;
        $totalQuestions = 1; // Pour un quiz individuel

        // Vérifier les réponses (pour les choix multiples)
        $correctAnswersArray = json_decode($quiz->correct_answers, true);
        if (is_array($correctAnswersArray)) {
            $correctCount = count(array_intersect($answers, $correctAnswersArray));
            $correctAnswers = $correctCount;
        } else {
            $correctAnswers = ($answers[0] ?? null) === $quiz->correct_answers ? 1 : 0;
        }

        $score = ($correctAnswers / $totalQuestions) * 100;
        $passed = $score >= $quiz->passing_score;

        // Sauvegarder le résultat
        $result = QuizResult::create([
            'user_id' => $user->id,
            'quiz_id' => $quiz->id,
            'cour_id' => $quiz->cour_id,
            'module_id' => $quiz->module_id,
            'answers' => $answers,
            'score' => $score,
            'total_questions' => $totalQuestions,
            'correct_answers' => $correctAnswers,
            'passed' => $passed,
            'time_taken' => $request->time_taken,
        ]);

        // Créer une entrée d'historique
        Historique::create([
            'user_id' => $user->id,
            'cour_id' => $quiz->cour_id,
            'action' => 'quiz_completed',
            'detail' => 'Quiz terminé avec score: ' . round($score, 1) . '%',
            'activity_type' => 'quiz',
            'content_id' => $quiz->id,
            'content_type' => 'quiz',
            'score' => $score,
            'is_completed' => true,
            'progress_percentage' => 100,
            'completed_at' => now(),
        ]);

        // Envoyer notification des résultats du quiz
        $user->notify(new \App\Notifications\QuizResultNotification($result, $quiz->cour));

        $response = [
            'result' => $result,
            'passed' => $passed,
            'certificate_earned' => false,
        ];

        // Générer un certificat si réussi
        if ($passed) {
            $certificate = $this->generateCertificate($user, $quiz->cour, $score);
            if ($certificate) {
                $response['certificate_earned'] = true;
                $response['certificate'] = $certificate;

                // Entrée d'historique pour le certificat
                Historique::create([
                    'user_id' => $user->id,
                    'cour_id' => $quiz->cour_id,
                    'action' => 'certificate_obtained',
                    'detail' => 'Certificat obtenu pour le cours: ' . $quiz->cour->titre,
                    'activity_type' => 'certificate',
                    'content_id' => $certificate->id,
                    'content_type' => 'certificate',
                ]);
            }
        }

        return response()->json($response);
    }

    /**
     * Obtenir les résultats d'un utilisateur pour un cours
     */
    public function getUserResults(Request $request, $courId)
    {
        $user = Auth::user();

        $results = QuizResult::with(['cour', 'module'])
            ->where('user_id', $user->id)
            ->where('cour_id', $courId)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json(['results' => $results]);
    }

    /**
     * Générer un certificat
     */
    private function generateCertificate($user, $cour, $score)
    {
        try {
            // Vérifier si un certificat existe déjà
            $existingCert = Certificat::where('user_id', $user->id)
                ->where('cour_id', $cour->id)
                ->first();

            if ($existingCert) {
                return $existingCert;
            }

            // Calculer la durée de formation
            $inscription = \App\Models\Inscription::where('user_id', $user->id)
                ->where('cour_id', $cour->id)
                ->first();

            $dureeFormation = $inscription ? $cour->duree : 0;

            $certificate = Certificat::create([
                'date_emission' => now(),
                'titre' => 'Certificat de Réussite - ' . $cour->titre,
                'contenu' => $this->generateCertificateContent($user, $cour, $score),
                'user_id' => $user->id,
                'cour_id' => $cour->id,
                'duree_formation' => $dureeFormation,
                'score_obtenu' => $score,
                'nom_apprenant' => $user->nom . ' ' . $user->prenom,
                'certificate_number' => Certificat::generateCertificateNumber(),
                'sent_by_email' => false,
            ]);

            // Générer le PDF
            $pdfPath = $this->generateCertificatePDF($certificate);
            $certificate->update(['download_url' => $pdfPath]);

            // Envoyer par email
            $this->sendCertificateByEmail($certificate);

            return $certificate;

        } catch (\Exception $e) {
            Log::error('Erreur lors de la génération du certificat: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Générer le contenu du certificat
     */
    private function generateCertificateContent($user, $cour, $score)
    {
        return "Ce certificat atteste que " . $user->nom . " " . $user->prenom .
               " a successfully complété le cours '" . $cour->titre .
               "' avec un score de " . round($score, 1) . "%.";
    }

    /**
     * Générer le PDF du certificat
     */
    private function generateCertificatePDF($certificate)
    {
        $data = [
            'certificat' => $certificate,
            'user' => $certificate->user,
            'cour' => $certificate->cour,
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('certificates.template', $data);

        $filename = $certificate->certificate_number . '.pdf';
        $path = 'certificates/' . $filename;

        \Illuminate\Support\Facades\Storage::disk('public')->put($path, $pdf->output());

        return '/' . $path;
    }

    /**
     * Envoyer le certificat par email
     */
    private function sendCertificateByEmail($certificate)
    {
        try {
            \Illuminate\Support\Facades\Mail::to($certificate->user->email)->send(new \App\Mail\CertificateMail($certificate));
            $certificate->update(['sent_by_email' => true]);
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'envoi du certificat par email: ' . $e->getMessage());
        }
    }
}
