<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$quizzes = App\Models\Quiz::all();
echo 'Quizzes in DB: ' . $quizzes->count() . PHP_EOL;
foreach($quizzes as $q) {
    echo 'ID: ' . $q->id . ' - Question: ' . $q->question . ' - Cour ID: ' . $q->cour_id . PHP_EOL;
    echo 'Options: ' . $q->options . PHP_EOL;
    echo 'Correct Answers: ' . $q->correct_answers . PHP_EOL;
    echo '---' . PHP_EOL;
}
