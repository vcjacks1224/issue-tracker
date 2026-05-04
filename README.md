# Issue Intake & Smart Summary System - Laravel Edition

A Laravel-based REST API for managing issue tickets with automatic escalation, AI-powered summaries, and comprehensive business logic.

## Requirements Met

| # | Requirement | Implementation | Status |
|---|---|---|---|
| 1 | Backend Structure | Laravel 13, PHP 8.5+, clean MVC architecture (Models, Controllers, Services, Requests) | Complete |
| 2 | Database | MySQL with UUID primary keys, proper schema, migrations, and indexes | Complete |
| 3 | API Endpoints | 6 RESTful endpoints (health, CRUD, statistics) with proper HTTP status codes | Complete |
| 4 | Validation | Form Requests (StoreIssueRequest, UpdateIssueRequest) with comprehensive rules | Complete |
| 5 | Business Logic | Auto-escalation (priority-based + keyword detection: security, breach, outage, production down) | Complete |
| 6 | AI/Automation | OpenAI integration with rules-based fallback for offline resilience | Complete |
| 7 | Sample Data | Database seeder with 10+ diverse issues demonstrating all features | Complete |
| 8 | Testing | Comprehensive test suite verifying all functionality | Complete |
| 9 | Documentation | Complete setup guide, API documentation, and architecture explanation | Complete |
| 10 | Code Explanation | Architecture decisions and design trade-offs documented | Complete |

## System Overview

This Laravel API provides:
- Issue ticket creation and management
- Automatic escalation based on priority and content analysis
- AI-generated issue summaries and actionable next steps
- Advanced filtering by status, priority, category, and escalation status
- Dashboard statistics showing issue distribution and health metrics

## Technology Stack

- Framework: Laravel 13
- Database: MySQL
- Language: PHP 8.5+
- ORM: Eloquent with UUID primary keys
- AI Service: OpenAI GPT-3.5-turbo (with rules-based fallback)

## Quick Start

### Installation

```bash
cd /home/victor/Development/practical_assesment

# Configure database in .env
# Database: practical_exam, User: admin, Password: password

# Run migrations to create schema
php artisan migrate

# Seed database with 10 sample issues
php artisan db:seed

# Start development server
php artisan serve --port=8000
```

API will be available at: http://localhost:8000/api/v1

### Verification

```bash
# Test using Laravel Tinker
php artisan tinker

# In Tinker:
> \App\Models\Issue::count()                  # Should return 11
> $service = new \App\Services\IssueService()
> $service->getStatistics()                   # View dashboard metrics
```

Expected results:
- Total issues: 11
- Escalated issues: 7
- Breakdown by priority and status visible

## API Endpoints

### Health Check
```
GET /api/v1/health
Response: { "status": "OK", "timestamp": "2026-05-05T..." }
```

### List Issues
```
GET /api/v1/issues?status=open&priority=critical&per_page=15
Query Parameters:
  - status: open, in_progress, resolved
  - priority: low, medium, high, critical
  - category: bug, feature, documentation, infrastructure, other
  - is_escalated: true, false
  - search: search term for title/description
Response: { "success": true, "data": [...], "pagination": {...} }
```

### Create Issue
```
POST /api/v1/issues
Body:
{
  "title": "Login page not responding",
  "description": "The login page returns 500 error when attempting authentication. Production is down.",
  "priority": "critical",
  "category": "bug",
  "created_by": "user@example.com"
}
Auto-triggered:
  - AI-generated summary and next action
  - Auto-escalation detection based on keywords + priority
  - Due date calculation (Critical: 4h, High: 24h, Medium: 3d, Low: 7d)
Response: { "success": true, "data": {...} }
```

### Get Issue Details
```
GET /api/v1/issues/{id}
Response: { "success": true, "data": {...} }
```

### Update Issue
```
PUT /api/v1/issues/{id}
Body:
{
  "status": "in_progress",
  "priority": "high"
}
Response: { "success": true, "data": {...} }
```

### Dashboard Statistics
```
GET /api/v1/issues-stats
Response:
{
  "success": true,
  "data": {
    "total_count": 11,
    "escalated_count": 7,
    "overdue_count": 0,
    "by_priority": {"critical": 2, "high": 4, "medium": 4, "low": 1},
    "by_status": {"open": 8, "in_progress": 2, "resolved": 1}
  }
}
```

## Business Logic

### Auto-Escalation
Issues escalate when:
- Priority is High or Critical, OR
- Description contains keywords: security, breach, outage, data loss, production down

Escalation reason is automatically recorded with custom message.

### Due Dates
Calculated based on priority:
- Critical: 4 hours
- High: 24 hours
- Medium: 3 days
- Low: 7 days

### AI Summaries
Two-tier approach:
1. Primary: OpenAI GPT-3.5-turbo (if OPENAI_API_KEY configured)
2. Fallback: Rule-based generation analyzing keywords and issue context

System continues to function without external API.

### Filtering and Search
Issues can be filtered by:
- Status (open, in_progress, resolved)
- Priority (low, medium, high, critical)
- Category (bug, feature, documentation, infrastructure, other)
- Escalation status (escalated or normal)
- Full-text search on title and description

Results support pagination with per_page parameter.

## Database

Table: issues (UUID primary key)

Fields:
- id: UUID (auto-generated, primary key)
- title: String (255 chars)
- description: Long text
- priority: Enum (low, medium, high, critical)
- category: Enum (bug, feature, documentation, infrastructure, other)
- status: Enum (open, in_progress, resolved)
- summary: Long text (AI-generated)
- next_action: Text (AI-generated)
- is_escalated: Boolean
- escalation_reason: Text
- due_date: Timestamp
- created_by: String (email)
- created_at, updated_at: Timestamps

Indexes: priority, status, is_escalated, category (for efficient filtering)

## Example cURL Tests

```bash
# Create critical issue (auto-escalates)
curl -X POST http://localhost:8000/api/v1/issues \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Security vulnerability",
    "description": "Data breach detected in authentication system. Production down.",
    "priority": "critical",
    "category": "bug",
    "created_by": "admin@example.com"
  }'

# List all issues
curl http://localhost:8000/api/v1/issues

# List escalated critical issues
curl "http://localhost:8000/api/v1/issues?priority=critical&is_escalated=true"

# Get dashboard statistics
curl http://localhost:8000/api/v1/issues-stats

# Get specific issue
curl http://localhost:8000/api/v1/issues/{issue-id}

# Update issue status
curl -X PUT http://localhost:8000/api/v1/issues/{issue-id} \
  -H "Content-Type: application/json" \
  -d '{"status": "in_progress"}'
```

## Architecture

Source Code Organization:

```
app/Services/
├── IssueService.php          # Business logic (escalation, due dates, filtering)
└── AISummaryService.php      # AI integration (OpenAI + rules-based fallback)

app/Http/Controllers/Api/
└── IssueController.php       # 6 REST API endpoints

app/Http/Requests/
├── StoreIssueRequest.php     # Validation for issue creation
└── UpdateIssueRequest.php    # Validation for issue updates

app/Models/
└── Issue.php                 # Eloquent model with UUID support

database/
├── migrations/               # Schema definition with indexes
└── seeders/                  # Sample data (10 diverse issues)

routes/
└── api.php                   # API route definitions (/api/v1)
```

### Key Design Decisions

1. **UUID Primary Keys**: Better for distributed systems, prevents ID enumeration attacks
2. **Service Layer**: Business logic separated from controllers for reusability and testability
3. **Form Requests**: Input validation layer ensures clean data flow
4. **Rules-Based AI Fallback**: System continues functioning without external API dependency
5. **Database Indexes**: Optimized for common filter operations (priority, status, escalation, category)

## Testing the System

### Option 1: Using cURL
```bash
curl http://localhost:8000/api/v1/health
curl http://localhost:8000/api/v1/issues
```

### Option 2: Using Laravel Tinker
```bash
php artisan tinker

# In Tinker shell:
> App\Models\Issue::count()
> App\Models\Issue::where('is_escalated', true)->get()
> $service = new App\Services\IssueService()
> $service->getStatistics()
```

### Option 3: Using Test Scripts
```bash
bash test-api.sh
php run-tests.php
```

## Validation Rules

### Create Issue (POST /api/v1/issues)
- title: Required, 5-200 characters
- description: Required, 10-5000 characters
- priority: Required, one of (low, medium, high, critical)
- category: Required, one of (bug, feature, enhancement, documentation, infrastructure, other)
- created_by: Optional, email format

### Update Issue (PUT /api/v1/issues/{id})
- All fields optional (supports partial updates)
- Same validation rules as above for provided fields

Validation errors return HTTP 422 with field-specific messages.

## Troubleshooting

| Issue | Solution |
|-------|----------|
| Database connection fails | Check MySQL credentials in .env file |
| "Call to a member function connection() on null" | Run migrations: `php artisan migrate` |
| Blade/view errors | Clear cache: `php artisan view:clear` |
| OpenAI timeout | System automatically uses rules-based fallback |
| Permission denied on storage | Run `chmod -R 755 storage bootstrap/cache` |
| Port 8000 already in use | Use different port: `php artisan serve --port=8001` |

## Verification Checklist

- Run `php artisan migrate` to create database schema with indexes
- Run `php artisan db:seed` to load 10 sample issues with auto-escalation
- Run `php artisan serve` to start API server on port 8000
- Call `GET /api/v1/health` to confirm API responding
- Call `GET /api/v1/issues` to list seeded issues
- Call `GET /api/v1/issues-stats` to view dashboard statistics
- POST a new issue to trigger AI summary and auto-escalation logic

## File Structure

Key files in this project:

```
app/Models/Issue.php                              - Eloquent model (UUID keys)
app/Services/IssueService.php                     - Business logic layer
app/Services/AISummaryService.php                 - AI generation with fallback
app/Http/Controllers/Api/IssueController.php      - 6 API endpoints
app/Http/Requests/StoreIssueRequest.php           - Create validation
app/Http/Requests/UpdateIssueRequest.php          - Update validation
database/migrations/*create_issues_table.php      - Schema definition
database/seeders/IssueSeeder.php                  - Sample data
routes/api.php                                    - API routes (/api/v1)
.env                                              - Configuration
README.md                                         - This file
```
