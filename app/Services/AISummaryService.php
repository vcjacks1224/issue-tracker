<?php

namespace App\Services;

class AISummaryService
{
    private string $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.openai.api_key', '');
    }

    /**
     * Generate summary and next action for an issue
     */
    public function generateSummary(string $description): array
    {
        if ($this->apiKey) {
            return $this->generateWithOpenAI($description);
        }

        return $this->generateWithRules($description);
    }

    /**
     * Generate summary using OpenAI API
     */
    private function generateWithOpenAI(string $description): array
    {
        try {
            $client = new \GuzzleHttp\Client();
            
            $response = $client->post('https://api.openai.com/v1/chat/completions', [
                'headers' => [
                    'Authorization' => "Bearer {$this->apiKey}",
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'model' => 'gpt-3.5-turbo',
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'You are a helpful assistant that creates concise issue summaries and next actions. Keep responses brief and actionable.',
                        ],
                        [
                            'role' => 'user',
                            'content' => "Issue description:\n{$description}\n\nProvide a brief summary (1-2 sentences) and a clear next action. Format as:\nSUMMARY: [summary]\nNEXT_ACTION: [action]",
                        ],
                    ],
                    'temperature' => 0.7,
                    'max_tokens' => 150,
                ],
                'timeout' => 10,
            ]);

            $result = json_decode($response->getBody()->getContents(), true);
            $content = $result['choices'][0]['message']['content'] ?? '';

            return $this->parseAIResponse($content);
        } catch (\Exception $e) {
            \Log::warning('OpenAI API failed, falling back to rules', ['error' => $e->getMessage()]);
            return $this->generateWithRules($description);
        }
    }

    /**
     * Parse AI response into structured format
     */
    private function parseAIResponse(string $content): array
    {
        $summary = '';
        $nextAction = '';

        if (preg_match('/SUMMARY:\s*(.+?)(?=NEXT_ACTION:|$)/s', $content, $matches)) {
            $summary = trim($matches[1]);
        }

        if (preg_match('/NEXT_ACTION:\s*(.+?)$/s', $content, $matches)) {
            $nextAction = trim($matches[1]);
        }

        return [
            'summary' => $summary ?: $this->generateWithRules('')['summary'],
            'next_action' => $nextAction ?: $this->generateWithRules('')['next_action'],
        ];
    }

    /**
     * Generate summary and next action using rules-based approach
     */
    private function generateWithRules(string $description): array
    {
        // Extract key information from description
        $descLower = strtolower($description);
        $words = str_word_count($description, 1);
        $wordCount = count($words);

        // Determine issue type
        $type = 'general issue';
        if (str_contains($descLower, 'error') || str_contains($descLower, 'fail') || str_contains($descLower, 'bug')) {
            $type = 'error/bug';
        } elseif (str_contains($descLower, 'request') || str_contains($descLower, 'feature')) {
            $type = 'feature request';
        } elseif (str_contains($descLower, 'security') || str_contains($descLower, 'breach')) {
            $type = 'security issue';
        } elseif (str_contains($descLower, 'slow') || str_contains($descLower, 'performance')) {
            $type = 'performance issue';
        }

        // Generate summary
        $firstSentence = $this->getFirstSentence($description);
        $summary = "Reported {$type}. " . substr($firstSentence, 0, 80);
        if (strlen($firstSentence) > 80) {
            $summary .= '...';
        }

        // Generate next action
        if (str_contains($descLower, 'security') || str_contains($descLower, 'breach')) {
            $nextAction = 'Immediately review security implications and notify security team.';
        } elseif (str_contains($descLower, 'production')) {
            $nextAction = 'Investigate production environment impact and rollback if necessary.';
        } elseif (str_contains($descLower, 'urgent') || str_contains($descLower, 'critical')) {
            $nextAction = 'Escalate to senior team for immediate resolution.';
        } elseif (str_contains($descLower, 'error') || str_contains($descLower, 'fail')) {
            $nextAction = 'Review error logs and stack traces to identify root cause.';
        } elseif (str_contains($descLower, 'request') || str_contains($descLower, 'feature')) {
            $nextAction = 'Evaluate feasibility and add to product roadmap for review.';
        } else {
            $nextAction = 'Analyze issue details and create implementation plan.';
        }

        return [
            'summary' => $summary,
            'next_action' => $nextAction,
        ];
    }

    /**
     * Extract first sentence from description
     */
    private function getFirstSentence(string $text): string
    {
        $sentences = preg_split('/[.!?]+/', $text);
        return trim($sentences[0] ?? $text) ?: 'Issue reported';
    }
}
