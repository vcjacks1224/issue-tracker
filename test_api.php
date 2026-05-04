<?php

use App\Http\Controllers\Api\IssueController;
use App\Models\Issue;

require 'bootstrap/app.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);

// Test health endpoint
echo "Testing Health Check...\n";
$controller = new IssueController(new \App\Services\IssueService());
$response = $controller->health();
echo $response->getContent() . "\n\n";

// Test getting issues
echo "Testing Get Issues...\n";
$issues = Issue::all();
echo "Total issues: " . count($issues) . "\n";
echo json_encode($issues->first(), JSON_PRETTY_PRINT) . "\n\n";

// Test stats
echo "Testing Stats...\n";
$stats = $controller->stats();
echo $stats->getContent() . "\n";
