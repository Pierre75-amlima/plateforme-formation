<?php

require_once 'vendor/autoload.php';

use Illuminate\Http\Request;
use App\Http\Controllers\ProgressController;

// Simulate a request to test the API
$controller = new ProgressController();
$request = new Request();

try {
    // Test the getAdminProgressOverview method
    $response = $controller->getAdminProgressOverview($request);

    echo "API Response:\n";
    echo $response->getContent() . "\n";

    $data = json_decode($response->getContent(), true);
    if ($data && isset($data['success']) && $data['success']) {
        echo "\n✅ API is working correctly!\n";
        echo "Total students: " . ($data['stats']['total_students'] ?? 0) . "\n";
        echo "Total courses: " . ($data['stats']['total_courses'] ?? 0) . "\n";
        echo "Average progress: " . ($data['stats']['avg_progress'] ?? 0) . "%\n";
        echo "Completed courses: " . ($data['stats']['completed_courses'] ?? 0) . "\n";
    } else {
        echo "\n❌ API returned error or unexpected format\n";
    }
} catch (Exception $e) {
    echo "Error testing API: " . $e->getMessage() . "\n";
}
