<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreIssueRequest extends FormRequest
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
                'title' => 'required|string|min:5|max:200',
                'description' => 'required|string|min:10|max:5000',
                'priority' => 'required|in:low,medium,high,critical',
                'category' => 'required|in:bug,feature,enhancement,documentation,infrastructure,other',
                'status' => 'nullable|in:open,in_progress,resolved,closed,escalated',
                'created_by' => 'nullable|string|max:255',
            ];
        }
    }