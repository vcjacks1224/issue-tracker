<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Issue Intake & Smart Summary System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .header {
            background: white;
            padding: 30px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .header h1 {
            color: #333;
            margin-bottom: 10px;
        }

        .header p {
            color: #666;
            font-size: 14px;
        }

        .layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .card h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 18px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: 500;
            font-size: 14px;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-family: inherit;
            font-size: 14px;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        button {
            background: #667eea;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            width: 100%;
            margin-top: 10px;
        }

        button:hover {
            background: #5568d3;
        }

        button:active {
            transform: scale(0.98);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }

        .stat-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 4px;
            border-left: 4px solid #667eea;
        }

        .stat-label {
            color: #666;
            font-size: 12px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .stat-value {
            color: #333;
            font-size: 24px;
            font-weight: bold;
        }

        .filters {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .filter-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 10px;
        }

        .filter-row select {
            padding: 8px;
            font-size: 13px;
        }

        .issues-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
            max-height: 600px;
            overflow-y: auto;
        }

        .issue-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 4px;
            border-left: 4px solid #667eea;
            cursor: pointer;
            transition: all 0.2s;
        }

        .issue-item:hover {
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transform: translateX(5px);
        }

        .issue-item.critical {
            border-left-color: #e74c3c;
        }

        .issue-item.high {
            border-left-color: #f39c12;
        }

        .issue-item.medium {
            border-left-color: #3498db;
        }

        .issue-item.low {
            border-left-color: #2ecc71;
        }

        .issue-title {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .issue-meta {
            display: flex;
            gap: 10px;
            margin-bottom: 8px;
            flex-wrap: wrap;
        }

        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: 500;
            text-transform: uppercase;
        }

        .badge-priority {
            background: #fee;
            color: #c33;
        }

        .badge-status {
            background: #efe;
            color: #3c3;
        }

        .badge-escalated {
            background: #fdd;
            color: #c00;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.6; }
        }

        .issue-summary {
            color: #666;
            font-size: 13px;
            line-height: 1.4;
            margin-top: 8px;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 8px;
            max-width: 600px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .modal-header h3 {
            color: #333;
        }

        .close-btn {
            background: none;
            border: none;
            color: #666;
            font-size: 24px;
            cursor: pointer;
            width: auto;
            padding: 0;
            margin-top: 0;
        }

        .detail-row {
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .detail-label {
            color: #666;
            font-size: 12px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .detail-value {
            color: #333;
            font-weight: 500;
        }

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            display: none;
        }

        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            display: none;
        }

        .loading {
            color: #667eea;
            font-style: italic;
        }

        @media (max-width: 768px) {
            .layout {
                grid-template-columns: 1fr;
            }

            .filter-row {
                grid-template-columns: repeat(2, 1fr);
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎯 Issue Intake & Smart Summary System</h1>
            <p>Create, manage, and track issues with AI-powered summaries and intelligent escalation</p>
        </div>

        <div class="layout">
            <!-- Create Issue Panel -->
            <div class="card">
                <h2>Create New Issue</h2>
                <div id="successMessage" class="success-message"></div>
                <div id="errorMessage" class="error-message"></div>

                <form id="createIssueForm">
                    <div class="form-group">
                        <label for="title">Title *</label>
                        <input type="text" id="title" name="title" required minlength="5" maxlength="200" placeholder="Brief issue title">
                    </div>

                    <div class="form-group">
                        <label for="description">Description *</label>
                        <textarea id="description" name="description" required minlength="10" maxlength="5000" placeholder="Detailed description of the issue"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="priority">Priority *</label>
                        <select id="priority" name="priority" required>
                            <option value="">-- Select Priority --</option>
                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High</option>
                            <option value="critical">Critical</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="category">Category *</label>
                        <select id="category" name="category" required>
                            <option value="">-- Select Category --</option>
                            <option value="bug">Bug</option>
                            <option value="feature">Feature Request</option>
                            <option value="enhancement">Enhancement</option>
                            <option value="documentation">Documentation</option>
                            <option value="infrastructure">Infrastructure</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="created_by">Created By</label>
                        <input type="email" id="created_by" name="created_by" placeholder="your.email@company.com">
                    </div>

                    <button type="submit">Create Issue</button>
                </form>
            </div>

            <!-- Issues List & Dashboard -->
            <div class="card">
                <h2>Dashboard & Issues</h2>

                <div class="stats-grid">
                    <div class="stat-box">
                        <div class="stat-label">Total Issues</div>
                        <div class="stat-value" id="totalCount">-</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Escalated</div>
                        <div class="stat-value" id="escalatedCount">-</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Overdue</div>
                        <div class="stat-value" id="overdueCount">-</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Critical</div>
                        <div class="stat-value" id="criticalCount">-</div>
                    </div>
                </div>

                <div class="filters">
                    <div class="filter-row">
                        <select id="filterStatus">
                            <option value="">All Statuses</option>
                            <option value="open">Open</option>
                            <option value="in_progress">In Progress</option>
                            <option value="resolved">Resolved</option>
                            <option value="closed">Closed</option>
                            <option value="escalated">Escalated</option>
                        </select>

                        <select id="filterPriority">
                            <option value="">All Priorities</option>
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                            <option value="critical">Critical</option>
                        </select>

                        <select id="filterCategory">
                            <option value="">All Categories</option>
                            <option value="bug">Bug</option>
                            <option value="feature">Feature</option>
                            <option value="enhancement">Enhancement</option>
                            <option value="documentation">Documentation</option>
                            <option value="infrastructure">Infrastructure</option>
                            <option value="other">Other</option>
                        </select>

                        <select id="filterEscalation">
                            <option value="">All Issues</option>
                            <option value="true">Escalated Only</option>
                            <option value="false">Non-Escalated</option>
                        </select>
                    </div>
                    <button onclick="loadIssues()">Apply Filters</button>
                </div>

                <div class="issues-list" id="issuesList">
                    <div class="loading">Loading issues...</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Modal -->
    <div class="modal" id="detailModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Issue Details</h3>
                <button class="close-btn" onclick="closeModal()">&times;</button>
            </div>
            <div id="detailContent"></div>
        </div>
    </div>

    <script>
        const API_BASE = '/api/v1';

        // Form submission
        document.getElementById('createIssueForm').addEventListener('submit', async (e) => {
            e.preventDefault();

            const formData = {
                title: document.getElementById('title').value,
                description: document.getElementById('description').value,
                priority: document.getElementById('priority').value,
                category: document.getElementById('category').value,
                created_by: document.getElementById('created_by').value || null,
            };

            try {
                const response = await fetch(`${API_BASE}/issues`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(formData)
                });

                const data = await response.json();

                if (response.ok) {
                    showSuccess('Issue created successfully! AI summary generated automatically.');
                    document.getElementById('createIssueForm').reset();
                    loadIssues();
                } else {
                    showError(data.error || 'Failed to create issue');
                }
            } catch (error) {
                showError('Error: ' + error.message);
            }
        });

        // Load issues with filters
        async function loadIssues() {
            const filters = {
                status: document.getElementById('filterStatus').value,
                priority: document.getElementById('filterPriority').value,
                category: document.getElementById('filterCategory').value,
                is_escalated: document.getElementById('filterEscalation').value,
            };

            const params = new URLSearchParams();
            Object.entries(filters).forEach(([key, value]) => {
                if (value) params.append(key, value);
            });

            try {
                const response = await fetch(`${API_BASE}/issues?${params}`);
                const data = await response.json();

                if (data.success) {
                    renderIssues(data.data);
                }
            } catch (error) {
                console.error('Error loading issues:', error);
            }
        }

        // Render issues list
        function renderIssues(issues) {
            const container = document.getElementById('issuesList');

            if (!issues.length) {
                container.innerHTML = '<div class="loading">No issues found</div>';
                return;
            }

            container.innerHTML = issues.map(issue => `
                <div class="issue-item ${issue.priority}" onclick="showDetails('${issue.id}')">
                    <div class="issue-title">${escapeHtml(issue.title)}</div>
                    <div class="issue-meta">
                        <span class="badge badge-priority">${issue.priority}</span>
                        <span class="badge badge-status">${issue.status}</span>
                        ${issue.is_escalated ? '<span class="badge badge-escalated">🚨 Escalated</span>' : ''}
                    </div>
                    <div class="issue-summary">${escapeHtml(issue.summary || 'No summary')}</div>
                </div>
            `).join('');
        }

        // Show issue details
        async function showDetails(issueId) {
            try {
                const response = await fetch(`${API_BASE}/issues/${issueId}`);
                const data = await response.json();

                if (data.success) {
                    const issue = data.data;
                    const modal = document.getElementById('detailModal');
                    const content = document.getElementById('detailContent');

                    content.innerHTML = `
                        <div class="detail-row">
                            <div class="detail-label">Title</div>
                            <div class="detail-value">${escapeHtml(issue.title)}</div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Description</div>
                            <div class="detail-value">${escapeHtml(issue.description)}</div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Priority</div>
                            <div class="detail-value"><span class="badge badge-priority">${issue.priority}</span></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Category</div>
                            <div class="detail-value">${issue.category}</div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Status</div>
                            <div class="detail-value"><span class="badge badge-status">${issue.status}</span></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">AI Summary</div>
                            <div class="detail-value">${escapeHtml(issue.summary || 'No summary')}</div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Next Action</div>
                            <div class="detail-value">${escapeHtml(issue.next_action || 'No action')}</div>
                        </div>
                        ${issue.is_escalated ? `
                            <div class="detail-row">
                                <div class="detail-label">⚠️ Escalation Reason</div>
                                <div class="detail-value">${escapeHtml(issue.escalation_reason)}</div>
                            </div>
                        ` : ''}
                        ${issue.due_date ? `
                            <div class="detail-row">
                                <div class="detail-label">Due Date</div>
                                <div class="detail-value">${new Date(issue.due_date).toLocaleString()}</div>
                            </div>
                        ` : ''}
                        <div class="detail-row">
                            <div class="detail-label">Created By</div>
                            <div class="detail-value">${escapeHtml(issue.created_by || 'Unknown')}</div>
                        </div>
                    `;
                    modal.classList.add('active');
                }
            } catch (error) {
                showError('Error loading issue details: ' + error.message);
            }
        }

        // Close modal
        function closeModal() {
            document.getElementById('detailModal').classList.remove('active');
        }

        // Load stats
        async function loadStats() {
            try {
                const response = await fetch(`${API_BASE}/issues-stats`);
                const data = await response.json();

                if (data.success) {
                    const stats = data.data;
                    document.getElementById('totalCount').textContent = stats.total_count;
                    document.getElementById('escalatedCount').textContent = stats.escalated_count;
                    document.getElementById('overdueCount').textContent = stats.overdue_count;
                    document.getElementById('criticalCount').textContent = stats.by_priority.critical || 0;
                }
            } catch (error) {
                console.error('Error loading stats:', error);
            }
        }

        // Utilities
        function showSuccess(message) {
            const el = document.getElementById('successMessage');
            el.textContent = message;
            el.style.display = 'block';
            setTimeout(() => el.style.display = 'none', 5000);
        }

        function showError(message) {
            const el = document.getElementById('errorMessage');
            el.textContent = message;
            el.style.display = 'block';
            setTimeout(() => el.style.display = 'none', 5000);
        }

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Init on page load
        window.addEventListener('load', () => {
            loadIssues();
            loadStats();
            setInterval(loadStats, 30000); // Refresh stats every 30s
        });

        // Close modal on outside click
        document.getElementById('detailModal').addEventListener('click', (e) => {
            if (e.target.id === 'detailModal') closeModal();
        });
    </script>
</body>
</html>
