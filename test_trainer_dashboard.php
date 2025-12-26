<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\Cours;
use App\Models\Module;
use App\Models\Leçon;
use App\Models\Inscription;

echo "Testing Trainer Dashboard Data\n";
echo "==============================\n\n";

$user = User::where('formateur_status', 'approved')->first();

if ($user) {
    echo "Found approved trainer: " . $user->name . "\n";
    echo "Email: " . $user->email . "\n";
    echo "Status: " . $user->formateur_status . "\n\n";

    $courses = Cours::where('user_id', $user->id)->count();
    echo "Total Courses: " . $courses . "\n";

    $published = Cours::where('user_id', $user->id)->where('is_published', true)->count();
    echo "Published Courses: " . $published . "\n";

    $pending = Cours::where('user_id', $user->id)->where('is_published', false)->count();
    echo "Pending Courses: " . $pending . "\n";

    $modules = Module::whereHas('cour', function($q) use ($user) {
        $q->where('user_id', $user->id);
    })->count();
    echo "Modules: " . $modules . "\n";

    $lessons = Leçon::whereHas('module.cour', function($q) use ($user) {
        $q->where('user_id', $user->id);
    })->count();
    echo "Lessons: " . $lessons . "\n";

    $enrollments = Inscription::whereHas('cour', function($q) use ($user) {
        $q->where('user_id', $user->id);
    })->where('payment_status', 'completed')->count();
    echo "Enrollments: " . $enrollments . "\n";

    $quizzes = \App\Models\Quiz::whereHas('cour', function($q) use ($user) {
        $q->where('user_id', $user->id);
    })->count();
    echo "Quizzes: " . $quizzes . "\n\n";

    echo "Recent Courses:\n";
    $recentCourses = Cours::where('user_id', $user->id)->latest()->take(5)->get();
    foreach ($recentCourses as $course) {
        echo "- " . $course->titre . " (" . ($course->is_published ? 'Published' : 'Draft') . ")\n";
    }

} else {
    echo "No approved trainer found in database.\n";
    echo "Checking for any users with formateur_status...\n";

    $allTrainers = User::whereNotNull('formateur_status')->get();
    if ($allTrainers->count() > 0) {
        echo "Found " . $allTrainers->count() . " users with formateur_status:\n";
        foreach ($allTrainers as $trainer) {
            echo "- " . $trainer->name . " (" . $trainer->formateur_status . ")\n";
        }
    } else {
        echo "No users with formateur_status found.\n";
    }
}

echo "\nTest completed.\n";
