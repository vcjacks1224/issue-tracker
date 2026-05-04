<?php

namespace Database\Seeders;

use App\Models\Issue;
use App\Services\IssueService;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class IssueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $issueService = new IssueService();

        $sampleIssues = [
            [
                'title' => 'Security Breach in Login Module',
                'description' => 'Critical security breach detected in the login authentication system. Unauthorized access attempts are being recorded from multiple IP addresses. The breach appears to be related to SQL injection vulnerability in the password reset endpoint. This is a production down situation affecting all users.',
                'priority' => 'critical',
                'category' => 'bug',
                'status' => 'open',
                'created_by' => 'john.doe@company.com',
            ],
            [
                'title' => 'Production Database Performance Degradation',
                'description' => 'Database queries are running 5x slower than normal. The application is experiencing high outage potential due to slow query response times on the main database server. Response times averaging 30 seconds for simple queries. This is impacting the entire production environment.',
                'priority' => 'critical',
                'category' => 'infrastructure',
                'status' => 'open',
                'created_by' => 'jane.smith@company.com',
            ],
            [
                'title' => 'API Rate Limiting Not Working',
                'description' => 'The API rate limiting feature is not functioning properly. Users are able to make unlimited requests without hitting rate limits. This could lead to data loss or service abuse.',
                'priority' => 'high',
                'category' => 'bug',
                'status' => 'in_progress',
                'created_by' => 'mike.johnson@company.com',
            ],
            [
                'title' => 'Missing Error Handling in Payment Module',
                'description' => 'The payment processing module fails silently when payment gateway is unavailable. No error messages are returned to the user. This causes confusion and incomplete transactions.',
                'priority' => 'high',
                'category' => 'bug',
                'status' => 'open',
                'created_by' => 'alice.williams@company.com',
            ],
            [
                'title' => 'Feature Request: Dark Mode Support',
                'description' => 'Users have requested dark mode support for the web application. This feature would improve usability during night hours and reduce eye strain. Consider implementing using CSS variables or Tailwind dark mode.',
                'priority' => 'medium',
                'category' => 'feature',
                'status' => 'open',
                'created_by' => 'bob.brown@company.com',
            ],
            [
                'title' => 'Improve API Documentation',
                'description' => 'The API documentation is outdated and lacks examples. We need to update the documentation to include request/response examples, error codes, and authentication details.',
                'priority' => 'medium',
                'category' => 'documentation',
                'status' => 'open',
                'created_by' => 'carol.davis@company.com',
            ],
            [
                'title' => 'Update Dependencies and Security Patches',
                'description' => 'Several dependencies have security vulnerabilities. We need to update Laravel to the latest version and apply all security patches to ensure the application is secure.',
                'priority' => 'high',
                'category' => 'infrastructure',
                'status' => 'in_progress',
                'created_by' => 'david.miller@company.com',
            ],
            [
                'title' => 'Dashboard Performance Enhancement',
                'description' => 'The dashboard takes 8 seconds to load due to multiple database queries. We should implement caching and optimize the queries to improve performance.',
                'priority' => 'medium',
                'category' => 'enhancement',
                'status' => 'open',
                'created_by' => 'emma.wilson@company.com',
            ],
            [
                'title' => 'UI/UX Improvements for Mobile Users',
                'description' => 'Mobile users are reporting poor usability. The layout is not responsive and buttons are too small. We need to redesign the mobile interface for better user experience.',
                'priority' => 'medium',
                'category' => 'enhancement',
                'status' => 'resolved',
                'created_by' => 'frank.anderson@company.com',
            ],
            [
                'title' => 'Implement Two-Factor Authentication',
                'description' => 'Add two-factor authentication to improve account security. This feature should support email and SMS-based verification methods.',
                'priority' => 'high',
                'category' => 'feature',
                'status' => 'open',
                'created_by' => 'grace.taylor@company.com',
            ],
        ];

        foreach ($sampleIssues as $issueData) {
            // Use the service to create issues with auto-escalation and AI summaries
            try {
                $issueService->createIssue($issueData);
            } catch (\Exception $e) {
                \Log::error('Failed to seed issue', ['error' => $e->getMessage(), 'data' => $issueData]);
            }
        }

        $this->command->info('10 sample issues have been created.');
    }
}

