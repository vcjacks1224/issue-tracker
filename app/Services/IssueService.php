<?php

namespace App\Services;

use App\Models\Issue;
use Carbon\Carbon;

class IssueService
{
    /**
     * Check if issue should be escalated based on priority and keywords
     */
    public function checkEscalation(string $priority, string $description): array
    {
        $escalationKeywords = ['security', 'breach', 'outage', 'data loss', 'production down', 'critical', 'urgent'];
        $description_lower = strtolower($description);
        
        $shouldEscalate = false;
        $reason = null;

        if (in_array($priority, ['high', 'critical'])) {
            $shouldEscalate = true;
            $reason = "Priority is {$priority}";
        }

        foreach ($escalationKeywords as $keyword) {
            if (str_contains($description_lower, $keyword)) {
                $shouldEscalate = true;
                $reason = $reason ? "{$reason}; Contains keyword: {$keyword}" : "Contains keyword: {$keyword}";
            }
        }

        return [
            'is_escalated' => $shouldEscalate,
            'escalation_reason' => $reason,
        ];
    }

    /**
     * Calculate due date based on priority
     */
    public function calculateDueDate(string $priority): ?Carbon
    {
        $dueDateMap = [
            'critical' => 4,    // 4 hours
            'high' => 24,       // 24 hours
            'medium' => 72,     // 3 days
            'low' => 168,       // 7 days
        ];

        $hours = $dueDateMap[$priority] ?? null;
        
        if ($hours === null) {
            return null;
        }

        return Carbon::now()->addHours($hours);
    }

    /**
     * Create new issue with auto-escalation and due date
     */
    public function createIssue(array $data): Issue
    {
        $escalation = $this->checkEscalation($data['priority'], $data['description']);
        
        $issueData = [
            'title' => $data['title'],
            'description' => $data['description'],
            'priority' => $data['priority'],
            'category' => $data['category'],
            'status' => $data['status'] ?? 'open',
            'is_escalated' => $escalation['is_escalated'],
            'escalation_reason' => $escalation['escalation_reason'],
            'due_date' => $this->calculateDueDate($data['priority']),
            'created_by' => $data['created_by'] ?? null,
        ];

        $issue = Issue::create($issueData);

        // Generate AI summary and next action
        $aiService = new \App\Services\AISummaryService();
        $aiResult = $aiService->generateSummary($issue->description);
        
        $issue->update([
            'summary' => $aiResult['summary'],
            'next_action' => $aiResult['next_action'],
        ]);

        return $issue->fresh();
    }

    /**
     * Get issues with filters and pagination
     */
    public function getIssues(array $filters = [], int $perPage = 15): \Illuminate\Pagination\LengthAwarePaginator
    {
        $query = Issue::query();

        if (isset($filters['status']) && $filters['status']) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['priority']) && $filters['priority']) {
            $query->where('priority', $filters['priority']);
        }

        if (isset($filters['category']) && $filters['category']) {
            $query->where('category', $filters['category']);
        }

        if (isset($filters['is_escalated']) && $filters['is_escalated'] !== null) {
            $query->where('is_escalated', filter_var($filters['is_escalated'], FILTER_VALIDATE_BOOLEAN));
        }

        if (isset($filters['search']) && $filters['search']) {
            $search = '%' . $filters['search'] . '%';
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', $search)
                  ->orWhere('description', 'like', $search);
            });
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    /**
     * Get statistics for dashboard
     */
    public function getStatistics(): array
    {
        $totalCount = Issue::count();
        $byStatus = Issue::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();
        $byPriority = Issue::selectRaw('priority, count(*) as count')
            ->groupBy('priority')
            ->pluck('count', 'priority')
            ->toArray();
        $escalatedCount = Issue::where('is_escalated', true)->count();
        $overdueCount = Issue::where('due_date', '<', Carbon::now())
            ->whereNotIn('status', ['resolved', 'closed'])
            ->count();

        return [
            'total_count' => $totalCount,
            'escalated_count' => $escalatedCount,
            'overdue_count' => $overdueCount,
            'by_status' => $byStatus,
            'by_priority' => $byPriority,
        ];
    }
}
