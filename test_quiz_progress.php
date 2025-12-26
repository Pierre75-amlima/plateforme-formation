<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Quiz;
use App\Models\Historique;

echo "Testing quiz progress tracking\n";

try {
    // Get first quiz
    $quiz = Quiz::first();
    if (!$quiz) {
        echo "No quiz found in database\n";
        exit;
    }

    echo "Found quiz ID: {$quiz->id}, Course ID: {$quiz->cour_id}\n";

    // Check if there are any quiz_completed historiques
    $quizHistoriques = Historique::where('action', 'quiz_completed')->get();
    echo "Total quiz_completed historiques: " . $quizHistoriques->count() . "\n";

    // Check progress calculation
    $progress = Historique::calculateCourseProgress(1, $quiz->cour_id);
    echo "Progress for user 1, course {$quiz->cour_id}: {$progress}%\n";

    // Check if quiz historiques have is_completed set
    $quizHistoriquesWithCompleted = Historique::where('action', 'quiz_completed')
        ->where('is_completed', true)
        ->get();
    echo "Quiz historiques with is_completed=true: " . $quizHistoriquesWithCompleted->count() . "\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
