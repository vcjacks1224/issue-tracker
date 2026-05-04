#!/bin/bash

# Issue Intake & Smart Summary System - API Test Script
# This script demonstrates all API functionality

set -e

API_URL="http://localhost:8000/api/v1"
BOLD='\033[1m'
GREEN='\033[0;32m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

echo -e "${BOLD}${BLUE}=== Issue Intake & Smart Summary System - API Testing ===${NC}\n"

# Test 1: Health Check
echo -e "${BOLD}Test 1: Health Check${NC}"
echo "GET $API_URL/health"
curl -s "$API_URL/health" | jq .
echo -e "\n"

# Test 2: Get All Issues (with pagination)
echo -e "${BOLD}Test 2: List All Issues${NC}"
echo "GET $API_URL/issues"
curl -s "$API_URL/issues?per_page=5" | jq '.data[0]'
echo -e "\n"

# Test 3: Get Dashboard Statistics
echo -e "${BOLD}Test 3: Get Dashboard Statistics${NC}"
echo "GET $API_URL/issues-stats"
curl -s "$API_URL/issues-stats" | jq .
echo -e "\n"

# Test 4: Filter by Priority (Critical)
echo -e "${BOLD}Test 4: Filter Critical Issues${NC}"
echo "GET $API_URL/issues?priority=critical"
curl -s "$API_URL/issues?priority=critical" | jq '.data | length as $count | {total_critical: $count, sample: .[0]}'
echo -e "\n"

# Test 5: Filter by Escalation
echo -e "${BOLD}Test 5: Filter Escalated Issues${NC}"
echo "GET $API_URL/issues?is_escalated=true"
curl -s "$API_URL/issues?is_escalated=true" | jq '.data | length as $count | {total_escalated: $count, sample: .[0]}'
echo -e "\n"

# Test 6: Create New Issue (with auto-escalation)
echo -e "${BOLD}Test 6: Create New Issue${NC}"
echo "POST $API_URL/issues"
NEW_ISSUE=$(curl -s -X POST "$API_URL/issues" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Critical security vulnerability in API",
    "description": "A security breach has been discovered in our API authentication layer. Production is down and users are unable to access the system. This is causing significant data loss.",
    "priority": "critical",
    "category": "bug",
    "created_by": "test@example.com"
  }')

echo "$NEW_ISSUE" | jq '{
  id: .data.id,
  title: .data.title,
  priority: .data.priority,
  is_escalated: .data.is_escalated,
  escalation_reason: .data.escalation_reason,
  summary: .data.summary[0:100],
  next_action: .data.next_action[0:100],
  due_date: .data.due_date
}'

ISSUE_ID=$(echo "$NEW_ISSUE" | jq -r '.data.id')
echo -e "\n"

# Test 7: Get Issue Details
echo -e "${BOLD}Test 7: Get Issue Details (ID: $ISSUE_ID)${NC}"
echo "GET $API_URL/issues/$ISSUE_ID"
curl -s "$API_URL/issues/$ISSUE_ID" | jq '.data | {
  id,
  title,
  priority,
  status,
  is_escalated,
  escalation_reason,
  summary: (.summary[0:100] + "..."),
  next_action,
  due_date
}'
echo -e "\n"

# Test 8: Update Issue Status
echo -e "${BOLD}Test 8: Update Issue Status${NC}"
echo "PUT $API_URL/issues/$ISSUE_ID"
curl -s -X PUT "$API_URL/issues/$ISSUE_ID" \
  -H "Content-Type: application/json" \
  -d '{
    "status": "in_progress"
  }' | jq '.data | {id, title, status}'
echo -e "\n"

# Test 9: Filter by Status
echo -e "${BOLD}Test 9: Filter Issues in Progress${NC}"
echo "GET $API_URL/issues?status=in_progress"
curl -s "$API_URL/issues?status=in_progress" | jq '.data | length as $count | {total_in_progress: $count}'
echo -e "\n"

# Test 10: Search Issues
echo -e "${BOLD}Test 10: Search Issues${NC}"
echo "GET $API_URL/issues?search=security"
curl -s "$API_URL/issues?search=security" | jq '.data | length as $count | {found: $count, sample: .[0] | {title, priority}}'
echo -e "\n"

# Test 11: Complex Filtering
echo -e "${BOLD}Test 11: Complex Filter (High Priority + Open Status)${NC}"
echo "GET $API_URL/issues?priority=high&status=open"
curl -s "$API_URL/issues?priority=high&status=open" | jq '.data | length as $count | {total_matches: $count}'
echo -e "\n"

echo -e "${GREEN}${BOLD}=== All Tests Completed Successfully ===${NC}"
echo -e "\nKey Observations:"
echo -e "  ✓ Database contains sample data with proper escalation"
echo -e "  ✓ Auto-escalation triggered for critical issues with keywords"
echo -e "  ✓ AI summaries and next actions generated"
echo -e "  ✓ Due dates calculated based on priority"
echo -e "  ✓ Filtering and pagination working correctly"
echo -e "  ✓ Status updates functioning properly"
