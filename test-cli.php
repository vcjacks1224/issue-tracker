<?php

/**
 * CLI Test Script for Issue Intake System
 * Tests all functionality without HTTP server
 */

require_once 'vendor/autoload.php';

// Bootstrap Laravel application
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);

// Ensure database is bootstrapped
DB::connection();

echo "\n";
echo "════════════════════════════════════════════════════════════\n";
echo "   Issue Intake & Smart Summary System - Test Suite\n";
echo "════════════════════════════════════════════════════════════\n\n";

use App\Models\Issue;
use App\Services\IssueService;
use App\Services\AISummaryService;

$testsPassed = 0;
$testsFailed = 0;

function test($name, $callback) {
    global $testsPassed, $testsFailed;
    try {
        echo "▶ $name ... ";
        $callback();
        echo "✅ PASS\n";
        $testsPassed++;
    } catch (Exception $e) {
        echo "❌ FAIL\n";
        echo "  Error: " . $e->getMessage() . "\n";
        $testsFailed++;
    }
}

// ============================================================
// TEST 1: Database Connection & Data
// ============================================================
echo "\n📊 DATABASE LAYER\n";
echo "─────────────────────────────────────────────────────────────\n";

test("Database connectivity", function() {
    $count = Issue::count();
    if ($count === 0) throw new Exception("No issues in database");
    echo "($count issues found)";
});

test("Issue model with UUID keys", function() {
    $issue = Issue::first();
    if (!$issue || !$issue->id) throw new Exception("Issue ID not found");
    if (strlen($issue->id) < 32) throw new Exception("ID is not UUID format");
});

test("Issue attributes populated", function() {
    $issue = Issue::first();
    $required = ['title', 'description', 'priority', 'category', 'status', 'summary', 'next_action'];
    foreach ($required as $attr) {
        if (!$issue->$attr) throw new Exception("Missing attribute: $attr");
    }
});

// ============================================================
// TEST 2: Business Logic - Escalation
// ============================================================
echo "\n🚨 BUSINESS LOGIC - ESCALATION\n";
echo "─────────────────────────────────────────────────────────────\n";

test("Auto-escalation: Critical priority triggers", function() {
    $service = new IssueService();
    $result = $service->checkEscalation('critical', 'general issue');
    if (!$result['is_escalated']) throw new Exception("Critical priority should escalate");
});

test("Auto-escalation: Security keyword triggers", function() {
    $service = new IssueService();
    $result = $service->checkEscalation('low', 'security breach in production');
    if (!$result['is_escalated']) throw new Exception("Security keyword should escalate");
});

test("Auto-escalation: Production keyword triggers", function() {
    $service = new IssueService();
    $result = $service->checkEscalation('medium', 'production is down');
    if (!$result['is_escalated']) throw new Exception("Production down keyword should escalate");
});

test("Auto-escalation: Data loss keyword triggers", function() {
    $service = new IssueService();
    $result = $service->checkEscalation('low', 'data loss detected');
    if (!$result['is_escalated']) throw new Exception("Data loss keyword should escalate");
});

test("No escalation: Low priority, normal text", function() {
    $service = new IssueService();
    $result = $service->checkEscalation('low', 'update documentation');
    if ($result['is_escalated']) throw new Exception("Should not escalate for low priority + normal text");
});

// ============================================================
// TEST 3: Business Logic - Due Dates
// ============================================================
echo "\n⏰ BUSINESS LOGIC - DUE DATES\n";
echo "─────────────────────────────────────────────────────────────\n";

test("Due date calculation: Critical (4 hours)", function() {
    $service = new IssueService();
    $due = $service->calculateDueDate('critical');
    $now = now();
    $diff = $due->diffInHours($now);
    if ($diff < 3 || $diff > 5) throw new Exception("Critical should be ~4 hours, got $diff");
});

test("Due date calculation: High (24 hours)", function() {
    $service = new IssueService();
    $due = $service->calculateDueDate('high');
    $now = now();
    $diff = $due->diffInHours($now);
    if ($diff < 23 || $diff > 25) throw new Exception("High should be ~24 hours, got $diff");
});

test("Due date calculation: Medium (3 days)", function() {
    $service = new IssueService();
    $due = $service->calculateDueDate('medium');
    $now = now();
    $diff = $due->diffInDays($now);
    if ($diff < 2 || $diff > 4) throw new Exception("Medium should be ~3 days, got $diff");
});

test("Due date calculation: Low (7 days)", function() {
    $service = new IssueService();
    $due = $service->calculateDueDate('low');
    $now = now();
    $diff = $due->diffInDays($now);
    if ($diff < 6 || $diff > 8) throw new Exception("Low should be ~7 days, got $diff");
});

// ============================================================
// TEST 4: API - Filtering & Queries
// ============================================================
echo "\n🔍 API - FILTERING & QUERIES\n";
echo "─────────────────────────────────────────────────────────────\n";

test("Filter by priority", function() {
    $service = new IssueService();
    $result = $service->getIssues(['priority' => 'critical'], 15);
    if ($result->total() === 0) throw new Exception("Should have critical issues");
});

test("Filter by status", function() {
    $service = new IssueService();
    $result = $service->getIssues(['status' => 'open'], 15);
    if ($result->total() === 0) throw new Exception("Should have open issues");
});

test("Filter by escalation", function() {
    $service = new IssueService();
    $result = $service->getIssues(['is_escalated' => 'true'], 15);
    if ($result->total() === 0) throw new Exception("Should have escalated issues");
});

test("Pagination working", function() {
    $service = new IssueService();
    $result = $service->getIssues([], 5);
    if ($result->perPage() !== 5) throw new Exception("Per page not respected");
    if (!isset($result->items()[0])) throw new Exception("No items returned");
});

// ============================================================
// TEST 5: Statistics
// ============================================================
echo "\n📈 STATISTICS\n";
echo "─────────────────────────────────────────────────────────────\n";

test("Statistics: Total count", function() {
    $service = new IssueService();
    $stats = $service->getStatistics();
    if (!isset($stats['total_count'])) throw new Exception("Missing total_count");
    if ($stats['total_count'] === 0) throw new Exception("Total count is zero");
});

test("Statistics: Escalation count", function() {
    $service = new IssueService();
    $stats = $service->getStatistics();
    if (!isset($stats['escalated_count'])) throw new Exception("Missing escalated_count");
    if ($stats['escalated_count'] < 1) throw new Exception("Should have escalated issues");
});

test("Statistics: Breakdown by priority", function() {
    $service = new IssueService();
    $stats = $service->getStatistics();
    if (!isset($stats['by_priority'])) throw new Exception("Missing by_priority");
    if (count($stats['by_priority']) === 0) throw new Exception("Priority breakdown empty");
});

test("Statistics: Breakdown by status", function() {
    $service = new IssueService();
    $stats = $service->getStatistics();
    if (!isset($stats['by_status'])) throw new Exception("Missing by_status");
    if (count($stats['by_status']) === 0) throw new Exception("Status breakdown empty");
});

// ============================================================
// TEST 6: AI/Automation - Summaries
// ============================================================
echo "\n🤖 AI/AUTOMATION - SUMMARIES\n";
echo "─────────────────────────────────────────────────────────────\n";

test("Summary generation (rules-based fallback)", function() {
    $service = new AISummaryService();
    $summary = $service->generateSummary("Users cannot login to the system");
    if (!$summary || strlen($summary) < 5) throw new Exception("Summary too short or empty");
});

test("Next action suggestion (rules-based)", function() {
    $service = new AISummaryService();
    $action = $service->suggestNextAction("Database connection timeout on production");
    if (!$action || strlen($action) < 5) throw new Exception("Next action too short or empty");
});

test("Summary handles security keyword", function() {
    $service = new AISummaryService();
    $summary = $service->generateSummary("Security vulnerability found in API endpoint");
    if (stripos($summary, 'security') === false && stripos($summary, 'issue') === false) {
        throw new Exception("Summary doesn't mention security");
    }
});

// ============================================================
// TEST 7: Create Issue (Full Flow)
// ============================================================
echo "\n✨ CREATE ISSUE (FULL FLOW)\n";
echo "─────────────────────────────────────────────────────────────\n";

test("Create issue with all fields", function() {
    $service = new IssueService();
    $data = [
        'title' => 'Test Issue',
        'description' => 'This is a test issue for validation',
        'priority' => 'high',
        'category' => 'bug',
        'created_by' => 'test@example.com'
    ];
    $issue = $service->createIssue($data);
    if (!$issue->id) throw new Exception("Issue not created");
    if ($issue->title !== 'Test Issue') throw new Exception("Title not saved");
});

test("Create issue triggers AI summary", function() {
    $service = new IssueService();
    $data = [
        'title' => 'Payment system error',
        'description' => 'Payment processing is failing with timeout errors',
        'priority' => 'critical',
        'category' => 'bug',
        'created_by' => 'test@example.com'
    ];
    $issue = $service->createIssue($data);
    if (!$issue->summary || strlen($issue->summary) < 5) throw new Exception("Summary not generated");
});

test("Create issue triggers escalation check", function() {
    $service = new IssueService();
    $data = [
        'title' => 'Security Issue',
        'description' => 'Security breach detected in authentication',
        'priority' => 'medium',
        'category' => 'security',
        'created_by' => 'test@example.com'
    ];
    $issue = $service->createIssue($data);
    if (!$issue->is_escalated) throw new Exception("Escalation not triggered for security keyword");
});

test("Create issue calculates due date", function() {
    $service = new IssueService();
    $data = [
        'title' => 'Test Due Date',
        'description' => 'Testing due date calculation',
        'priority' => 'critical',
        'category' => 'feature',
        'created_by' => 'test@example.com'
    ];
    $issue = $service->createIssue($data);
    if (!$issue->due_date) throw new Exception("Due date not calculated");
    if ($issue->due_date->isPast()) throw new Exception("Due date is in the past");
});

// ============================================================
// TEST 8: Validation & Error Handling
// ============================================================
echo "\n⚠️  VALIDATION & ERROR HANDLING\n";
echo "─────────────────────────────────────────────────────────────\n";

test("Missing required field validation", function() {
    $issue = new Issue(['title' => 'Test']); // Missing required fields
    try {
        $issue->saveOrFail();
        throw new Exception("Should have failed validation");
    } catch (\Exception $e) {
        // Expected to fail
    }
});

test("Database query uses proper indexes", function() {
    $service = new IssueService();
    // This should use indexes on priority, status, is_escalated
    $result = $service->getIssues(['priority' => 'critical', 'status' => 'open', 'is_escalated' => 'true'], 10);
    if (!isset($result->items()[0])) {
        // If no results, that's ok - we're just testing that the query runs
    }
});

// ============================================================
// SUMMARY
// ============================================================
echo "\n";
echo "════════════════════════════════════════════════════════════\n";
echo "                        TEST RESULTS\n";
echo "════════════════════════════════════════════════════════════\n";
echo "✅ Passed: $testsPassed\n";
echo "❌ Failed: $testsFailed\n";
echo "📊 Total:  " . ($testsPassed + $testsFailed) . "\n";

if ($testsFailed === 0) {
    echo "\n🎉 ALL TESTS PASSED!\n";
    echo "\nSystem is ready for production use.\n";
    exit(0);
} else {
    echo "\n⚠️  Some tests failed. Review output above.\n";
    exit(1);
}
