<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }} API Dashboard</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    
    <!-- Styles / Scripts -->
    @if (false)
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <style>
            :root {
                --primary: #6366f1;
                --primary-dark: #4f46e5;
                --secondary: #10b981;
                --danger: #ef4444;
                --dark: #0f172a;
                --dark-light: #1e293b;
                --gray: #64748b;
                --light: #f1f5f9;
                --radius: 12px;
                --transition: all 0.3s ease;
            }

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: 'Instrument Sans', sans-serif;
            }

            body {
                background-color: var(--dark);
                color: var(--light);
                line-height: 1.6;
                min-height: 100vh;
                padding: 20px;
            }

            .container {
                max-width: 1200px;
                margin: 0 auto;
            }

            header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 20px 0;
                margin-bottom: 30px;
                border-bottom: 1px solid var(--dark-light);
            }

            .logo {
                display: flex;
                align-items: center;
                gap: 12px;
            }

            .logo-icon {
                width: 40px;
                height: 40px;
                background: linear-gradient(135deg, var(--primary), var(--secondary));
                border-radius: 10px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-weight: 600;
                font-size: 18px;
            }

            h1 {
                font-size: 24px;
                font-weight: 600;
                background: linear-gradient(to right, var(--primary), var(--secondary));
                -webkit-background-clip: text;
                background-clip: text;
                color: transparent;
            }

            .api-status {
                display: flex;
                align-items: center;
                gap: 8px;
                padding: 8px 16px;
                background-color: var(--dark-light);
                border-radius: 20px;
                font-size: 14px;
            }

            .status-indicator {
                width: 10px;
                height: 10px;
                border-radius: 50%;
                background-color: var(--secondary);
                animation: pulse 2s infinite;
            }

            @keyframes pulse {
                0%, 100% { opacity: 1; }
                50% { opacity: 0.5; }
            }

            .dashboard {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
                gap: 25px;
            }

            .card {
                background-color: var(--dark-light);
                border-radius: var(--radius);
                padding: 25px;
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.2);
                transition: var(--transition);
                border: 1px solid transparent;
            }

            .card:hover {
                border-color: var(--primary);
                transform: translateY(-5px);
                box-shadow: 0 20px 25px -5px rgba(99, 102, 241, 0.1);
            }

            .card-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 20px;
                padding-bottom: 15px;
                border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            }

            .card-title {
                font-size: 18px;
                font-weight: 600;
                display: flex;
                align-items: center;
                gap: 10px;
            }

            .card-icon {
                width: 36px;
                height: 36px;
                border-radius: 8px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 16px;
            }

            .method {
                padding: 4px 12px;
                border-radius: 6px;
                font-size: 12px;
                font-weight: 600;
                text-transform: uppercase;
            }

            .get { background-color: rgba(16, 185, 129, 0.2); color: var(--secondary); }
            .post { background-color: rgba(99, 102, 241, 0.2); color: var(--primary); }
            .delete { background-color: rgba(239, 68, 68, 0.2); color: var(--danger); }

            .form-group {
                margin-bottom: 20px;
            }

            label {
                display: block;
                margin-bottom: 8px;
                font-size: 14px;
                font-weight: 500;
                color: #94a3b8;
            }

            input, textarea, select {
                width: 100%;
                padding: 12px 16px;
                background-color: rgba(0, 0, 0, 0.2);
                border: 1px solid rgba(255, 255, 255, 0.1);
                border-radius: 8px;
                color: var(--light);
                font-size: 15px;
                transition: var(--transition);
            }

            input:focus, textarea:focus, select:focus {
                outline: none;
                border-color: var(--primary);
                box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
            }

            textarea {
                min-height: 100px;
                resize: vertical;
            }

            .btn {
                padding: 12px 24px;
                border: none;
                border-radius: 8px;
                font-weight: 600;
                font-size: 15px;
                cursor: pointer;
                transition: var(--transition);
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
            }

            .btn-primary {
                background-color: var(--primary);
                color: white;
            }

            .btn-primary:hover {
                background-color: var(--primary-dark);
                transform: translateY(-2px);
            }

            .btn-secondary {
                background-color: transparent;
                color: var(--primary);
                border: 1px solid var(--primary);
            }

            .btn-secondary:hover {
                background-color: rgba(99, 102, 241, 0.1);
            }

            .btn-danger {
                background-color: var(--danger);
                color: white;
            }

            .btn-danger:hover {
                background-color: #dc2626;
                transform: translateY(-2px);
            }

            .response-container {
                margin-top: 25px;
                display: none;
            }

            .response-title {
                font-size: 14px;
                font-weight: 600;
                color: #94a3b8;
                margin-bottom: 10px;
                display: flex;
                align-items: center;
                gap: 8px;
            }

            .response-box {
                background-color: rgba(0, 0, 0, 0.2);
                border-radius: 8px;
                padding: 16px;
                font-family: monospace;
                font-size: 14px;
                max-height: 300px;
                overflow-y: auto;
                white-space: pre-wrap;
                border: 1px solid rgba(255, 255, 255, 0.05);
            }

            .success { color: var(--secondary); }
            .error { color: var(--danger); }

            .bulk-inputs {
                display: flex;
                flex-direction: column;
                gap: 10px;
            }

            .bulk-input-row {
                display: flex;
                gap: 10px;
            }

            .bulk-input-row input {
                flex: 1;
            }

            .add-input-btn, .remove-input-btn {
                width: 40px;
                height: 40px;
                border-radius: 8px;
                display: flex;
                align-items: center;
                justify-content: center;
                background-color: rgba(0, 0, 0, 0.2);
                border: 1px solid rgba(255, 255, 255, 0.1);
                color: var(--light);
                cursor: pointer;
                font-size: 18px;
                transition: var(--transition);
            }

            .add-input-btn:hover {
                background-color: var(--primary);
                border-color: var(--primary);
            }

            .remove-input-btn:hover {
                background-color: var(--danger);
                border-color: var(--danger);
            }

            .footer {
                margin-top: 50px;
                padding-top: 20px;
                border-top: 1px solid var(--dark-light);
                text-align: center;
                color: var(--gray);
                font-size: 14px;
            }

            @media (max-width: 768px) {
                .dashboard {
                    grid-template-columns: 1fr;
                }
                
                header {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 15px;
                }
                
                .api-status {
                    align-self: flex-start;
                }
                
                h1 {
                    font-size: 20px;
                }
            }

            /* Loading animation */
            .loading {
                display: none;
                width: 20px;
                height: 20px;
                border: 2px solid rgba(255, 255, 255, 0.3);
                border-radius: 50%;
                border-top-color: var(--primary);
                animation: spin 1s linear infinite;
            }

            @keyframes spin {
                to { transform: rotate(360deg); }
            }

            /* Toast notification */
            .toast {
                position: fixed;
                bottom: 20px;
                right: 20px;
                background-color: var(--dark-light);
                border-left: 4px solid var(--primary);
                padding: 16px 24px;
                border-radius: 8px;
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3);
                display: none;
                z-index: 1000;
                max-width: 350px;
            }

            .toast.show {
                display: block;
                animation: slideIn 0.3s ease;
            }

            @keyframes slideIn {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
            /* Messaging Feature Specific Styles */
.method-group {
    display: flex;
}

.tab-nav {
    display: flex;
    gap: 5px;
}

.tab-btn {
    padding: 10px 20px;
    background: transparent;
    border: none;
    color: #94a3b8;
    font-weight: 500;
    cursor: pointer;
    border-bottom: 2px solid transparent;
    transition: var(--transition);
}

.tab-btn:hover {
    color: var(--light);
}

.tab-btn.active {
    color: var(--primary);
    border-bottom-color: var(--primary);
}

.tab-content {
    display: none;
}

.tab-content.active {
    display: block;
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.response-actions {
    display: flex;
    gap: 8px;
    margin-left: auto;
}

.btn-secondary.small {
    padding: 6px 12px;
    font-size: 12px;
    border-radius: 6px;
}

/* Message Preview Styles */
.messages-preview {
    background: var(--dark-light);
    border-radius: var(--radius);
    padding: 20px;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.preview-container {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.message-preview-item {
    background: rgba(0, 0, 0, 0.2);
    border-radius: 10px;
    padding: 16px;
    border-left: 4px solid var(--primary);
    transition: var(--transition);
}

.message-preview-item:hover {
    transform: translateX(5px);
    background: rgba(0, 0, 0, 0.3);
}

.message-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 10px;
}

.message-sender {
    font-weight: 600;
    color: var(--primary);
    font-size: 15px;
}

.message-id {
    font-size: 12px;
    color: #94a3b8;
    background: rgba(0, 0, 0, 0.2);
    padding: 3px 8px;
    border-radius: 4px;
}

.message-content {
    line-height: 1.5;
    color: var(--light);
    margin-bottom: 12px;
}

.message-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 12px;
    color: #94a3b8;
}

.message-timestamp {
    display: flex;
    align-items: center;
    gap: 5px;
}

.message-actions {
    display: flex;
    gap: 8px;
}

.message-action-btn {
    background: transparent;
    border: 1px solid rgba(255, 255, 255, 0.1);
    color: #94a3b8;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 11px;
    cursor: pointer;
    transition: var(--transition);
}

.message-action-btn:hover {
    background: rgba(99, 102, 241, 0.1);
    color: var(--primary);
    border-color: var(--primary);
}

.empty-state {
    text-align: center;
    padding: 40px 20px;
    color: #94a3b8;
}

.empty-state-icon {
    font-size: 48px;
    margin-bottom: 15px;
    opacity: 0.5;
}

.empty-state h4 {
    margin-bottom: 10px;
    color: var(--light);
}

/* Character Counter */
.char-counter {
    text-align: right;
    font-size: 12px;
    color: #94a3b8;
    margin-top: 5px;
    transition: var(--transition);
}

.char-counter.warning {
    color: #f59e0b;
}

.char-counter.error {
    color: var(--danger);
}

/* Info Box */
.info-box {
    background: rgba(99, 102, 241, 0.1);
    border-left: 4px solid var(--primary);
    padding: 12px;
    border-radius: 8px;
}

/* Message Status Badges */
.status-badge {
    display: inline-block;
    padding: 3px 8px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: 600;
    margin-left: 8px;
}

.status-new {
    background: rgba(16, 185, 129, 0.2);
    color: var(--secondary);
}

.status-sent {
    background: rgba(99, 102, 241, 0.2);
    color: var(--primary);
}
        </style>
    @endif
</head>
<body>
    <div class="container">
        <header>
            <div class="logo">
                <div class="logo-icon">API</div>
                <h1>Dashboard</h1>
            </div>
            <div class="api-status">
                <div class="status-indicator"></div>
                <span>API Status: Connected</span>
            </div>
        </header>

        <main class="dashboard">
            <!-- Message Recommendations Card -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <div class="card-icon" style="background-color: rgba(16, 185, 129, 0.2); color: var(--secondary);">
                            💬
                        </div>
                        <span>Message Recommendations</span>
                    </div>
                    <div class="method get">GET</div>
                </div>
                <p style="margin-bottom: 20px; color: #94a3b8; font-size: 14px;">
                    Retrieve AI-generated message recommendations to improve your communication.
                </p>
                <form id="messageRecommendationsForm">
                    <div class="form-group">
                        <label for="context">Context (Optional)</label>
                        <input type="text" id="context" placeholder="E.g., welcoming a new user, promotional message, etc.">
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <span>Get Recommendations</span>
                        <div class="loading"></div>
                    </button>
                </form>
                <div class="response-container" id="messageRecommendationsResponse">
                    <div class="response-title">
                        <span>Response</span>
                    </div>
                    <div class="response-box"></div>
                </div>
            </div>

            <!-- Get Profanity Words Card -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <div class="card-icon" style="background-color: rgba(16, 185, 129, 0.2); color: var(--secondary);">
                            📋
                        </div>
                        <span>Get Profanity Words</span>
                    </div>
                    <div class="method get">GET</div>
                </div>
                <p style="margin-bottom: 20px; color: #94a3b8; font-size: 14px;">
                    Retrieve the complete list of profanity words in the filter database.
                </p>
                <form id="getProfanityForm">
                    <button type="submit" class="btn btn-primary">
                        <span>Get All Words</span>
                        <div class="loading"></div>
                    </button>
                </form>
                <div class="response-container" id="getProfanityResponse">
                    <div class="response-title">
                        <span>Response</span>
                    </div>
                    <div class="response-box"></div>
                </div>
            </div>

            <!-- Add Profanity Word Card -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <div class="card-icon" style="background-color: rgba(99, 102, 241, 0.2); color: var(--primary);">
                            ➕
                        </div>
                        <span>Add Profanity Word</span>
                    </div>
                    <div class="method post">POST</div>
                </div>
                <p style="margin-bottom: 20px; color: #94a3b8; font-size: 14px;">
                    Add a new word to the profanity filter database.
                </p>
                <form id="addProfanityForm">
                    <div class="form-group">
                        <label for="word">Word to Add</label>
                        <input type="text" id="word" placeholder="Enter profanity word" required>
                    </div>
                    <div class="form-group">
                        <label for="severity">Severity Level</label>
                        <select id="severity" required>
                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <span>Add Word</span>
                        <div class="loading"></div>
                    </button>
                </form>
                <div class="response-container" id="addProfanityResponse">
                    <div class="response-title">
                        <span>Response</span>
                    </div>
                    <div class="response-box"></div>
                </div>
            </div>

            <!-- Check Text for Profanity Card -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <div class="card-icon" style="background-color: rgba(99, 102, 241, 0.2); color: var(--primary);">
                            🔍
                        </div>
                        <span>Check Text for Profanity</span>
                    </div>
                    <div class="method post">POST</div>
                </div>
                <p style="margin-bottom: 20px; color: #94a3b8; font-size: 14px;">
                    Check if a text contains any profanity from the database.
                </p>
                <form id="checkProfanityForm">
                    <div class="form-group">
                        <label for="textToCheck">Text to Check</label>
                        <textarea id="textToCheck" placeholder="Enter text to check for profanity..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <span>Check Text</span>
                        <div class="loading"></div>
                    </button>
                </form>
                <div class="response-container" id="checkProfanityResponse">
                    <div class="response-title">
                        <span>Response</span>
                    </div>
                    <div class="response-box"></div>
                </div>
            </div>

            <!-- Bulk Check Text for Profanity Card -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <div class="card-icon" style="background-color: rgba(99, 102, 241, 0.2); color: var(--primary);">
                            📝
                        </div>
                        <span>Bulk Check for Profanity</span>
                    </div>
                    <div class="method post">POST</div>
                </div>
                <p style="margin-bottom: 20px; color: #94a3b8; font-size: 14px;">
                    Check multiple texts for profanity in a single request.
                </p>
                <form id="bulkCheckProfanityForm">
                    <div class="form-group">
                        <label for="bulkTexts">Texts to Check (One per line)</label>
                        <div class="bulk-inputs" id="bulkInputsContainer">
                            <div class="bulk-input-row">
                                <input type="text" class="bulk-text-input" placeholder="Enter text to check" required>
                                <button type="button" class="remove-input-btn" style="display: none;">-</button>
                            </div>
                        </div>
                        <div style="margin-top: 10px;">
                            <button type="button" class="add-input-btn" id="addBulkInput">+</button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <span>Bulk Check</span>
                        <div class="loading"></div>
                    </button>
                </form>
                <div class="response-container" id="bulkCheckProfanityResponse">
                    <div class="response-title">
                        <span>Response</span>
                    </div>
                    <div class="response-box"></div>
                </div>
            </div>

            <!-- Delete Profanity Word Card -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <div class="card-icon" style="background-color: rgba(239, 68, 68, 0.2); color: var(--danger);">
                            🗑️
                        </div>
                        <span>Delete Profanity Word</span>
                    </div>
                    <div class="method delete">DELETE</div>
                </div>
                <p style="margin-bottom: 20px; color: #94a3b8; font-size: 14px;">
                    Remove a word from the profanity filter database by its ID.
                </p>
                <form id="deleteProfanityForm">
                    <div class="form-group">
                        <label for="wordId">Word ID to Delete</label>
                        <input type="text" id="wordId" placeholder="Enter word ID" required>
                    </div>
                    <button type="submit" class="btn btn-danger">
                        <span>Delete Word</span>
                        <div class="loading"></div>
                    </button>
                </form>
                <div class="response-container" id="deleteProfanityResponse">
                    <div class="response-title">
                        <span>Response</span>
                    </div>
                    <div class="response-box"></div>
                </div>
            </div>
        </main>
    </div>

    <!-- Messaging Feature Card -->
<div class="card" style="margin-top: 5rem;">
    <div class="card-header">
        <div class="card-title">
            <div class="card-icon" style="background-color: rgba(139, 92, 246, 0.2); color: #8b5cf6;">
                ✉️
            </div>
            <span>Messaging System</span>
        </div>
        <div class="method-group">
            <span class="method get" style="margin-right: 5px;">GET</span>
            <span class="method post">POST</span>
        </div>
    </div>
    
    <!-- Tab Navigation -->
    <div class="tab-nav" style="margin-bottom: 20px; border-bottom: 1px solid rgba(255, 255, 255, 0.1);">
        <button class="tab-btn active" data-tab="getMessages">Get Messages</button>
        <button class="tab-btn" data-tab="sendMessage">Send Message</button>
    </div>
    
    <!-- Get Messages Tab -->
    <div class="tab-content active" id="getMessages">
        <p style="margin-bottom: 20px; color: #94a3b8; font-size: 14px;">
            Retrieve all messages from the system. Filter by user, date, or status.
        </p>
        <form id="getMessagesForm">
            <div class="form-group">
                <label for="userIdFilter">User ID (Optional)</label>
                <input type="text" id="userIdFilter" placeholder="Filter by user ID">
            </div>
            <div class="form-row" style="display: flex; gap: 15px; margin-bottom: 20px;">
                <div style="flex: 1;">
                    <label for="dateFrom">From Date (Optional)</label>
                    <input type="date" id="dateFrom">
                </div>
                <div style="flex: 1;">
                    <label for="dateTo">To Date (Optional)</label>
                    <input type="date" id="dateTo">
                </div>
            </div>
            <div class="form-group">
                <label for="statusFilter">Status (Optional)</label>
                <select id="statusFilter">
                    <option value="">All Messages</option>
                    <option value="sent">Sent</option>
                    <option value="delivered">Delivered</option>
                    <option value="read">Read</option>
                    <option value="failed">Failed</option>
                </select>
            </div>
            <div class="form-group">
                <label for="limit">Limit (Optional)</label>
                <input type="number" id="limit" placeholder="Number of messages to return" min="1" max="100" value="20">
            </div>
            <button type="submit" class="btn btn-primary">
                <span>Get Messages</span>
                <div class="loading"></div>
            </button>
        </form>
    </div>
    
    <!-- Send Message Tab -->
    <div class="tab-content" id="sendMessage">
        <p style="margin-bottom: 20px; color: #94a3b8; font-size: 14px;">
            Send a new message to a user. Supports text messages with optional metadata.
        </p>
        <form id="sendMessageForm">
            <div class="form-group">
                <label for="recipientId">Recipient ID *</label>
                <input type="text" id="recipientId" placeholder="User ID of recipient" required>
            </div>
            <div class="form-group">
                <label for="messageContent">Message Content *</label>
                <textarea id="messageContent" placeholder="Enter your message here..." rows="4" required></textarea>
            </div>
            <div class="form-group">
                <label for="messageType">Message Type</label>
                <select id="messageType">
                    <option value="text">Text</option>
                    <option value="notification">Notification</option>
                    <option value="alert">Alert</option>
                    <option value="system">System</option>
                </select>
            </div>
            <div class="form-group">
                <label for="priority">Priority</label>
                <select id="priority">
                    <option value="low">Low</option>
                    <option value="normal" selected>Normal</option>
                    <option value="high">High</option>
                    <option value="urgent">Urgent</option>
                </select>
            </div>
            <div class="form-group">
                <label for="metadata">Metadata (Optional JSON)</label>
                <textarea id="metadata" placeholder='{"key": "value", "reference": "123"}' rows="3"></textarea>
                <small style="color: #94a3b8; font-size: 12px; display: block; margin-top: 5px;">
                    Enter valid JSON data for additional message metadata
                </small>
            </div>
            <button type="submit" class="btn btn-primary">
                <span>Send Message</span>
                <div class="loading"></div>
            </button>
        </form>
    </div>
    
    <!-- Response Container -->
    <div class="response-container" id="messagingResponse">
        <div class="response-title">
            <span>Response</span>
            <div class="response-actions">
                <button class="btn-secondary small" id="copyResponseBtn" title="Copy response">
                    📋 Copy
                </button>
                <button class="btn-secondary small" id="clearResponseBtn" title="Clear response">
                    🗑️ Clear
                </button>
            </div>
        </div>
        <div class="response-box"></div>
    </div>
</div>

<!-- Messaging Feature Card -->
<div class="card" style="margin-top: 5rem;">
    <div class="card-header">
        <div class="card-title">
            <div class="card-icon" style="background-color: rgba(139, 92, 246, 0.2); color: #8b5cf6;">
                ✉️
            </div>
            <span>Messaging System</span>
        </div>
        <div class="method-group">
            <span class="method get" style="margin-right: 5px;">GET</span>
            <span class="method post">POST</span>
        </div>
    </div>
    
    <!-- Tab Navigation -->
    <div class="tab-nav" style="margin-bottom: 20px; border-bottom: 1px solid rgba(255, 255, 255, 0.1);">
        <button class="tab-btn active" data-tab="getMessages">Get All Messages</button>
        <button class="tab-btn" data-tab="sendMessage">Send New Message</button>
    </div>
    
    <!-- Get Messages Tab -->
    <div class="tab-content active" id="getMessages">
        <p style="margin-bottom: 20px; color: #94a3b8; font-size: 14px;">
            Retrieve all messages from the database. This will display all messages stored in the system.
        </p>
        <div class="form-group">
            <div class="info-box" style="background: rgba(99, 102, 241, 0.1); border-left: 4px solid var(--primary); padding: 12px; border-radius: 8px; margin-bottom: 20px;">
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 5px;">
                    <span style="color: var(--primary); font-weight: 600;">Endpoint:</span>
                    <code style="background: rgba(0, 0, 0, 0.2); padding: 4px 8px; border-radius: 4px; font-size: 13px;">GET /messages</code>
                </div>
                <div style="font-size: 13px; color: #94a3b8;">
                    No parameters required. Returns all messages in the database.
                </div>
            </div>
        </div>
        <form id="getMessagesForm">
            <button type="submit" class="btn btn-primary">
                <span>Get All Messages</span>
                <div class="loading"></div>
            </button>
        </form>
    </div>
    
    <!-- Send Message Tab -->
    <div class="tab-content" id="sendMessage">
        <p style="margin-bottom: 20px; color: #94a3b8; font-size: 14px;">
            Send a new message. Both sender and content fields are required.
        </p>
        <div class="form-group">
            <div class="info-box" style="background: rgba(99, 102, 241, 0.1); border-left: 4px solid var(--primary); padding: 12px; border-radius: 8px; margin-bottom: 20px;">
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 5px;">
                    <span style="color: var(--primary); font-weight: 600;">Endpoint:</span>
                    <code style="background: rgba(0, 0, 0, 0.2); padding: 4px 8px; border-radius: 4px; font-size: 13px;">POST /messages</code>
                </div>
                <div style="font-size: 13px; color: #94a3b8;">
                    Required fields: <strong>sender</strong> (string), <strong>content</strong> (string)
                </div>
            </div>
        </div>
        <form id="sendMessageForm">
            <div class="form-group">
                <label for="sender">Sender Name *</label>
                <input type="text" id="sender" placeholder="Enter sender name" required>
            </div>
            <div class="form-group">
                <label for="content">Message Content *</label>
                <textarea id="content" placeholder="Enter your message here..." rows="4" required></textarea>
                <div class="char-counter" style="text-align: right; font-size: 12px; color: #94a3b8; margin-top: 5px;">0/500 characters</div>
            </div>
            <button type="submit" class="btn btn-primary">
                <span>Send Message</span>
                <div class="loading"></div>
            </button>
        </form>
    </div>
    
    <!-- Response Container -->
    <div class="response-container" id="messagingResponse">
        <div class="response-title">
            <span>Response</span>
            <div class="response-actions">
                <button class="btn-secondary small" id="copyResponseBtn" title="Copy response">
                    📋 Copy
                </button>
                <button class="btn-secondary small" id="clearResponseBtn" title="Clear response">
                    🗑️ Clear
                </button>
            </div>
        </div>
        <div class="response-box"></div>
    </div>
    
    <!-- Messages Preview Container -->
    <div class="messages-preview" id="messagesPreview" style="display: none; margin-top: 25px;">
        <div class="response-title">
            <span>Messages Preview</span>
            <div class="response-actions">
                <button class="btn-secondary small" id="togglePreviewBtn" title="Toggle preview">
                    🔽 Collapse
                </button>
            </div>
        </div>
        <div class="preview-container" style="max-height: 400px; overflow-y: auto; margin-top: 10px;">
            <!-- Messages will be dynamically inserted here -->
        </div>
    </div>
</div>

    <!-- Toast Notification -->
    <div class="toast" id="toast">
        <div id="toastMessage">Operation completed successfully!</div>
    </div>

    <script>
        // Base URL for API calls
        const API_BASE_URL = window.location.origin;
        
        // Toast notification function
        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toastMessage');
            
            toastMessage.textContent = message;
            toast.className = 'toast';
            
            // Add border color based on type
            if (type === 'error') {
                toast.style.borderLeftColor = 'var(--danger)';
            } else if (type === 'success') {
                toast.style.borderLeftColor = 'var(--secondary)';
            } else {
                toast.style.borderLeftColor = 'var(--primary)';
            }
            
            toast.classList.add('show');
            
            // Hide after 3 seconds
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }
        
        // Show/hide loading spinner on button
        function setLoading(button, isLoading) {
            const spinner = button.querySelector('.loading');
            const buttonText = button.querySelector('span');
            
            if (isLoading) {
                spinner.style.display = 'block';
                buttonText.style.opacity = '0.7';
                button.disabled = true;
            } else {
                spinner.style.display = 'none';
                buttonText.style.opacity = '1';
                button.disabled = false;
            }
        }
        
        // Display API response
        function displayResponse(formId, data, isError = false) {
            const responseContainer = document.getElementById(formId + 'Response');
            const responseBox = responseContainer.querySelector('.response-box');
            
            // Format the response as JSON
            let formattedResponse;
            try {
                formattedResponse = JSON.stringify(data, null, 2);
            } catch (e) {
                formattedResponse = String(data);
            }
            
            responseBox.textContent = formattedResponse;
            responseBox.className = 'response-box ' + (isError ? 'error' : 'success');
            responseContainer.style.display = 'block';
            
            // Scroll to response
            responseContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
        
        // 1. Message Recommendations Form
        document.getElementById('messageRecommendationsForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const button = e.target.querySelector('button[type="submit"]');
            const context = document.getElementById('context').value;
            
            setLoading(button, true);
            
            try {
                // Build query string if context is provided
                const query = context ? `?context=${encodeURIComponent(context)}` : '';
                const response = await fetch(`${API_BASE_URL}/api/message-recommendations${query}`);
                const data = await response.json();
                
                if (response.ok) {
                    displayResponse('messageRecommendations', data);
                    showToast('Message recommendations retrieved successfully!');
                } else {
                    displayResponse('messageRecommendations', data, true);
                    showToast('Failed to retrieve recommendations', 'error');
                }
            } catch (error) {
                displayResponse('messageRecommendations', { error: error.message }, true);
                showToast('Network error occurred', 'error');
            } finally {
                setLoading(button, false);
            }
        });
        
        // 2. Get Profanity Words Form
        document.getElementById('getProfanityForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const button = e.target.querySelector('button[type="submit"]');
            
            setLoading(button, true);
            
            try {
                const response = await fetch(`${API_BASE_URL}/api/v1/profanity`);
                const data = await response.json();
                
                if (response.ok) {
                    displayResponse('getProfanity', data);
                    showToast('Profanity words retrieved successfully!');
                } else {
                    displayResponse('getProfanity', data, true);
                    showToast('Failed to retrieve profanity words', 'error');
                }
            } catch (error) {
                displayResponse('getProfanity', { error: error.message }, true);
                showToast('Network error occurred', 'error');
            } finally {
                setLoading(button, false);
            }
        });
        
        // 3. Add Profanity Word Form
        document.getElementById('addProfanityForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const button = e.target.querySelector('button[type="submit"]');
            const word = document.getElementById('word').value;
            const severity = document.getElementById('severity').value;
            
            setLoading(button, true);
            
            try {
                const response = await fetch(`${API_BASE_URL}/api/v1/profanity`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ word, severity }),
                });
                
                const data = await response.json();
                
                if (response.ok) {
                    displayResponse('addProfanity', data);
                    document.getElementById('addProfanityForm').reset();
                    showToast('Profanity word added successfully!');
                } else {
                    displayResponse('addProfanity', data, true);
                    showToast('Failed to add profanity word', 'error');
                }
            } catch (error) {
                displayResponse('addProfanity', { error: error.message }, true);
                showToast('Network error occurred', 'error');
            } finally {
                setLoading(button, false);
            }
        });
        
        // 4. Check Text for Profanity Form
        document.getElementById('checkProfanityForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const button = e.target.querySelector('button[type="submit"]');
            const textToCheck = document.getElementById('textToCheck').value;
            
            setLoading(button, true);
            
            try {
                const response = await fetch(`${API_BASE_URL}/api/v1/profanity/check`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ text: textToCheck }),
                });
                
                const data = await response.json();
                
                if (response.ok) {
                    displayResponse('checkProfanity', data);
                    showToast('Text checked for profanity successfully!');
                } else {
                    displayResponse('checkProfanity', data, true);
                    showToast('Failed to check text for profanity', 'error');
                }
            } catch (error) {
                displayResponse('checkProfanity', { error: error.message }, true);
                showToast('Network error occurred', 'error');
            } finally {
                setLoading(button, false);
            }
        });
        
        // 5. Bulk Check for Profanity Form
        // Add more input fields dynamically
        document.getElementById('addBulkInput').addEventListener('click', () => {
            const container = document.getElementById('bulkInputsContainer');
            const newRow = document.createElement('div');
            newRow.className = 'bulk-input-row';
            newRow.innerHTML = `
                <input type="text" class="bulk-text-input" placeholder="Enter text to check" required>
                <button type="button" class="remove-input-btn">-</button>
            `;
            container.appendChild(newRow);
            
            // Show remove buttons for all but the first input
            const removeButtons = container.querySelectorAll('.remove-input-btn');
            removeButtons.forEach(btn => btn.style.display = 'inline-block');
            removeButtons[0].style.display = 'none'; // Keep first button hidden
        });
        
        // Remove input field
        document.getElementById('bulkInputsContainer').addEventListener('click', (e) => {
            if (e.target.classList.contains('remove-input-btn')) {
                const row = e.target.closest('.bulk-input-row');
                if (row) {
                    row.remove();
                }
                
                // Hide remove button if only one input remains
                const removeButtons = document.querySelectorAll('.remove-input-btn');
                if (removeButtons.length <= 1) {
                    removeButtons[0].style.display = 'none';
                }
            }
        });
        
        // Submit bulk check form
        document.getElementById('bulkCheckProfanityForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const button = e.target.querySelector('button[type="submit"]');
            const inputs = document.querySelectorAll('.bulk-text-input');
            const texts = Array.from(inputs).map(input => input.value).filter(text => text.trim() !== '');
            
            if (texts.length === 0) {
                showToast('Please add at least one text to check', 'error');
                return;
            }
            
            setLoading(button, true);
            
            try {
                const response = await fetch(`${API_BASE_URL}/api/v1/profanity/bulk-check`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ texts }),
                });
                
                const data = await response.json();
                
                if (response.ok) {
                    displayResponse('bulkCheckProfanity', data);
                    showToast('Bulk text check completed successfully!');
                } else {
                    displayResponse('bulkCheckProfanity', data, true);
                    showToast('Failed to perform bulk check', 'error');
                }
            } catch (error) {
                displayResponse('bulkCheckProfanity', { error: error.message }, true);
                showToast('Network error occurred', 'error');
            } finally {
                setLoading(button, false);
            }
        });
        
        // 6. Delete Profanity Word Form
        document.getElementById('deleteProfanityForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const button = e.target.querySelector('button[type="submit"]');
            const wordId = document.getElementById('wordId').value;
            
            if (!wordId.trim()) {
                showToast('Please enter a word ID', 'error');
                return;
            }
            
            setLoading(button, true);
            
            try {
                const response = await fetch(`${API_BASE_URL}/api/v1/profanity/${wordId}`, {
                    method: 'DELETE',
                });
                
                // Handle both success and error responses
                let data;
                try {
                    data = await response.json();
                } catch (e) {
                    data = { message: response.ok ? 'Word deleted successfully' : 'Failed to delete word' };
                }
                
                if (response.ok) {
                    displayResponse('deleteProfanity', data);
                    document.getElementById('deleteProfanityForm').reset();
                    showToast('Profanity word deleted successfully!');
                } else {
                    displayResponse('deleteProfanity', data, true);
                    showToast('Failed to delete profanity word', 'error');
                }
            } catch (error) {
                displayResponse('deleteProfanity', { error: error.message }, true);
                showToast('Network error occurred', 'error');
            } finally {
                setLoading(button, false);
            }
        });
        
        // Initialize with one bulk input field
        document.addEventListener('DOMContentLoaded', () => {
            // Show the first remove button as hidden initially
            const firstRemoveBtn = document.querySelector('.remove-input-btn');
            if (firstRemoveBtn) {
                firstRemoveBtn.style.display = 'none';
            }
        });
        // Messaging Feature JavaScript

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Tab switching
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');
    
    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const tabId = this.getAttribute('data-tab');
            
            // Update active tab button
            tabBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            // Show corresponding tab content
            tabContents.forEach(content => {
                content.classList.remove('active');
                if (content.id === tabId) {
                    content.classList.add('active');
                }
            });
            
            // Clear response when switching tabs
            const responseContainer = document.getElementById('messagingResponse');
            responseContainer.style.display = 'none';
            
            // Hide messages preview
            const previewContainer = document.getElementById('messagesPreview');
            previewContainer.style.display = 'none';
        });
    });
    
    // Character counter for message content
    const contentInput = document.getElementById('content');
    if (contentInput) {
        const charCounter = contentInput.nextElementSibling;
        
        contentInput.addEventListener('input', function() {
            const length = this.value.length;
            charCounter.textContent = `${length}/500 characters`;
            
            // Update counter color based on length
            if (length > 450) {
                charCounter.className = 'char-counter warning';
            } else if (length > 500) {
                charCounter.className = 'char-counter error';
            } else {
                charCounter.className = 'char-counter';
            }
        });
    }
    
    // Copy response button
    const copyResponseBtn = document.getElementById('copyResponseBtn');
    if (copyResponseBtn) {
        copyResponseBtn.addEventListener('click', function() {
            const responseBox = document.querySelector('#messagingResponse .response-box');
            if (responseBox && responseBox.textContent) {
                navigator.clipboard.writeText(responseBox.textContent)
                    .then(() => {
                        showToast('Response copied to clipboard!', 'success');
                    })
                    .catch(err => {
                        showToast('Failed to copy response', 'error');
                        console.error('Copy failed:', err);
                    });
            }
        });
    }
    
    // Clear response button
    const clearResponseBtn = document.getElementById('clearResponseBtn');
    if (clearResponseBtn) {
        clearResponseBtn.addEventListener('click', function() {
            const responseBox = document.querySelector('#messagingResponse .response-box');
            if (responseBox) {
                responseBox.textContent = '';
                document.getElementById('messagingResponse').style.display = 'none';
                document.getElementById('messagesPreview').style.display = 'none';
                showToast('Response cleared', 'info');
            }
        });
    }
    
    // Toggle preview button
    const togglePreviewBtn = document.getElementById('togglePreviewBtn');
    if (togglePreviewBtn) {
        togglePreviewBtn.addEventListener('click', function() {
            const previewContainer = document.querySelector('.preview-container');
            if (previewContainer.style.display === 'none' || previewContainer.style.display === '') {
                previewContainer.style.display = 'block';
                this.innerHTML = '🔽 Collapse';
            } else {
                previewContainer.style.display = 'none';
                this.innerHTML = '▶️ Expand';
            }
        });
    }
});

// 7. Get All Messages Form (GET /messages/)
document.getElementById('getMessagesForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const button = e.target.querySelector('button[type="submit"]');
    
    setLoading(button, true);
    
    try {
        const response = await fetch(`${API_BASE_URL}/api/messages`);
        const data = await response.json();
        
        if (response.ok) {
            // Display raw JSON response
            displayMessagingResponse(data);
            
            // Show messages preview
            showMessagesPreview(data);
            
            // Show success toast
            const messageCount = Array.isArray(data) ? data.length : 0;
            showToast(`Retrieved ${messageCount} message(s)`, 'success');
        } else {
            displayMessagingResponse(data, true);
            showToast('Failed to retrieve messages', 'error');
        }
    } catch (error) {
        displayMessagingResponse({ error: error.message }, true);
        showToast('Network error occurred', 'error');
    } finally {
        setLoading(button, false);
    }
});

// 8. Send Message Form (POST /messages/)
document.getElementById('sendMessageForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const button = e.target.querySelector('button[type="submit"]');
    
    const sender = document.getElementById('sender').value;
    const content = document.getElementById('content').value;
    
    // Validate required fields
    if (!sender.trim() || !content.trim()) {
        showToast('Sender and Content are required fields', 'error');
        return;
    }
    
    setLoading(button, true);
    
    try {
        const response = await fetch(`${API_BASE_URL}/api/messages`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                sender: sender,
                content: content
            }),
        });
        
        const data = await response.json();
        
        if (response.ok) {
            displayMessagingResponse(data);
            
            // Show success message
            const messageId = data.id || 'N/A';
            showToast(`Message sent successfully! ID: ${messageId}`, 'success');
            
            // Clear form on success
            document.getElementById('sendMessageForm').reset();
            
            // Reset character counter
            const charCounter = document.querySelector('#sendMessageForm .char-counter');
            if (charCounter) {
                charCounter.textContent = '0/500 characters';
                charCounter.className = 'char-counter';
            }
        } else {
            displayMessagingResponse(data, true);
            showToast('Failed to send message', 'error');
        }
    } catch (error) {
        displayMessagingResponse({ error: error.message }, true);
        showToast('Network error occurred', 'error');
    } finally {
        setLoading(button, false);
    }
});

// Helper function to display messages in a preview
function showMessagesPreview(messages) {
    const previewContainer = document.getElementById('messagesPreview');
    const messagesContainer = previewContainer.querySelector('.preview-container');
    
    // Clear previous preview
    messagesContainer.innerHTML = '';
    
    // Check if messages is an array
    if (!Array.isArray(messages)) {
        messagesContainer.innerHTML = `
            <div class="empty-state">
                <div class="empty-state-icon">📭</div>
                <h4>No Messages Found</h4>
                <p>The response does not contain an array of messages</p>
            </div>
        `;
        previewContainer.style.display = 'block';
        return;
    }
    
    // If no messages
    if (messages.length === 0) {
        messagesContainer.innerHTML = `
            <div class="empty-state">
                <div class="empty-state-icon">📭</div>
                <h4>No Messages Found</h4>
                <p>The database is currently empty. Send your first message!</p>
            </div>
        `;
        previewContainer.style.display = 'block';
        return;
    }
    
    // Create message items for each message
    messages.forEach((message, index) => {
        const messageElement = document.createElement('div');
        messageElement.className = 'message-preview-item';
        
        // Format timestamp
        let timestamp = 'Unknown time';
        if (message.created_at) {
            timestamp = new Date(message.created_at).toLocaleString();
        } else if (message.timestamp) {
            timestamp = new Date(message.timestamp).toLocaleString();
        }
        
        // Create message HTML
        messageElement.innerHTML = `
            <div class="message-header">
                <div>
                    <span class="message-sender">${escapeHtml(message.sender || 'Unknown')}</span>
                    ${message.id ? `<span class="message-id">ID: ${message.id}</span>` : ''}
                </div>
                <span class="message-timestamp">🕒 ${timestamp}</span>
            </div>
            <div class="message-content">${escapeHtml(message.content || 'No content')}</div>
            <div class="message-footer">
                <div>
                    Message ${index + 1} of ${messages.length}
                </div>
                <div class="message-actions">
                    <button class="message-action-btn" onclick="copyMessageContent('${escapeHtml(message.content || '')}')">
                        📋 Copy
                    </button>
                </div>
            </div>
        `;
        
        messagesContainer.appendChild(messageElement);
    });
    
    // Show the preview container
    previewContainer.style.display = 'block';
    
    // Update toggle button text
    const toggleBtn = document.getElementById('togglePreviewBtn');
    if (toggleBtn) {
        toggleBtn.innerHTML = '🔽 Collapse';
    }
}

// Helper function to display messaging response
function displayMessagingResponse(data, isError = false) {
    const responseContainer = document.getElementById('messagingResponse');
    const responseBox = responseContainer.querySelector('.response-box');
    
    // Format the response as JSON
    let formattedResponse;
    try {
        formattedResponse = JSON.stringify(data, null, 2);
    } catch (e) {
        formattedResponse = String(data);
    }
    
    responseBox.textContent = formattedResponse;
    responseBox.className = 'response-box ' + (isError ? 'error' : 'success');
    responseContainer.style.display = 'block';
    
    // Scroll to response
    responseContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

// Helper function to escape HTML (for safety)
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Helper function to copy message content
function copyMessageContent(content) {
    if (!content) return;
    
    navigator.clipboard.writeText(content)
        .then(() => {
            showToast('Message content copied!', 'success');
        })
        .catch(err => {
            showToast('Failed to copy content', 'error');
        });
}
    </script>
</body>
</html>