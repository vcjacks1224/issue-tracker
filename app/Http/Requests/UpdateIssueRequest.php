<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateIssueRequest extends FormRequest
    {
        /**
         * Determine if the user is authorized to make this request.
         */
        public function authorize(): bool
        {
            return true;
        }

        /**
         * Get the validation rules that apply to the request.
         *
         * @return array<string, ValidationRule|array<mixed>|string>
         */
        public function rules(): array
        {
            return [
                'title' => 'nullable|string|min:5|max:200',
                'description' => 'nullable|string|min:10|max:5000',
                'priority' => 'nullable|in:low,medium,high,critical',
                'category' => 'nullable|in:bug,feature,enhancement,documentation,infrastructure,other',
                'status' => 'nullable|in:open,in_progress,resolved,closed,escalated',
                'created_by' => 'nullable|string|max:255',
            ];
        }
    }