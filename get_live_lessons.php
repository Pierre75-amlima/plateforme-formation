<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$lecons = App\Models\Leçon::where('contenu', 'live')->where('is_publie', true)->get();
echo 'Live lessons in DB: ' . $lecons->count() . PHP_EOL;
foreach($lecons as $l) {
    echo 'ID: ' . $l->id . ' - Title: ' . $l->titre . ' - Start: ' . $l->start_time . ' - End: ' . $l->end_time . ' - Link: ' . $l->live_link . PHP_EOL;
}
