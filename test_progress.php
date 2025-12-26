<?php

require_once 'vendor/autoload.php';

use App\Models\Historique;

echo "Testing progress calculation\n";

try {
    $progress = Historique::calculateCourseProgress(1, 1);
    echo "Progress for user 1, course 1: " . $progress . "%\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
