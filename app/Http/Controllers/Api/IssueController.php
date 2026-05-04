<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreIssueRequest;
use App\Http\Requests\UpdateIssueRequest;
use App\Models\Issue;
use App\Services\IssueService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class IssueController extends Controller
{
    private IssueService $issueService;

    public function __construct(IssueService $issueService)
    {
        $this->issueService = $issueService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['status', 'priority', 'category', 'is_escalated', 'search']);
        $perPage = $request->get('per_page', 15);
        
        $issues = $this->issueService->getIssues($filters, $perPage);

        return response()->json([
            'success' => true,
            'data' => $issues->items(),
            'pagination' => [
                'total' => $issues->total(),
                'per_page' => $issues->perPage(),
                'current_page' => $issues->currentPage(),
                'last_page' => $issues->lastPage(),
            ],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreIssueRequest $request): JsonResponse
    {
        try {
            $issue = $this->issueService->createIssue($request->validated());

            return response()->json([
                'success' => true,
                'data' => $issue,
                'message' => 'Issue created successfully',
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $issue = Issue::find($id);

        if (!$issue) {
            return response()->json([
                'success' => false,
                'error' => 'Issue not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $issue,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateIssueRequest $request, string $id): JsonResponse
    {
        $issue = Issue::find($id);

        if (!$issue) {
            return response()->json([
                'success' => false,
                'error' => 'Issue not found',
            ], 404);
        }

        $data = $request->validated();
        
        // Only update provided fields
        $issue->update(array_filter($data, function ($value) {
            return $value !== null;
        }));

        return response()->json([
            'success' => true,
            'data' => $issue->fresh(),
            'message' => 'Issue updated successfully',
        ]);
    }

    /**
     * Get statistics for dashboard
     */
    public function stats(): JsonResponse
    {
        $stats = $this->issueService->getStatistics();

        return response()->json([
            'success' => true,
            'data' => $stats,
        ]);
    }

    /**
     * Health check endpoint
     */
    public function health(): JsonResponse
    {
        return response()->json([
            'status' => 'OK',
            'timestamp' => date('c'),
        ]);
    }
}
