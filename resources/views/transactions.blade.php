<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fraud Detection Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --bg: #0b0f1a;
            --surface: #111827;
            --surface-2: #1a2233;
            --surface-3: #1f2d42;
            --border: rgba(255, 255, 255, 0.07);
            --border-glow: rgba(56, 189, 248, 0.3);
            --text-primary: #f0f4ff;
            --text-secondary: #8b9ab5;
            --text-muted: #4f617a;
            --accent: #38bdf8;
            --accent-dim: rgba(56, 189, 248, 0.1);
            --accent-glow: rgba(56, 189, 248, 0.2);
            --danger: #f87171;
            --danger-dim: rgba(248, 113, 113, 0.1);
            --success: #34d399;
            --success-dim: rgba(52, 211, 153, 0.1);
            --warning: #fbbf24;
            --warning-dim: rgba(251, 191, 36, 0.1);
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text-primary);
            min-height: 100vh;
            padding: 0;
        }

        /* Grid background */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(56, 189, 248, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(56, 189, 248, 0.03) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
            z-index: 0;
        }

        .wrapper {
            position: relative;
            z-index: 1;
            max-width: 900px;
            margin: 0 auto;
            padding: 2.5rem 1.5rem 4rem;
        }

        /* Header */
        .header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2.5rem;
        }

        .header-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: var(--accent-dim);
            border: 1px solid var(--border-glow);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .header-icon svg {
            width: 22px;
            height: 22px;
            stroke: var(--accent);
        }

        .header-text h1 {
            font-size: 1.35rem;
            font-weight: 600;
            letter-spacing: -0.02em;
            color: var(--text-primary);
        }

        .header-text p {
            font-size: 0.82rem;
            color: var(--text-muted);
            margin-top: 2px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .status-badge {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.75rem;
            color: var(--success);
            background: var(--success-dim);
            border: 1px solid rgba(52, 211, 153, 0.2);
            border-radius: 20px;
            padding: 4px 12px;
            font-weight: 500;
        }

        .status-badge span {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--success);
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.4;
            }
        }

        /* Stats row */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 1.5rem;
        }

        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1rem 1.2rem;
        }

        .stat-label {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-muted);
            margin-bottom: 6px;
        }

        .stat-value {
            font-size: 1.5rem;
            font-weight: 600;
            letter-spacing: -0.03em;
            color: var(--text-primary);
        }

        .stat-value.danger {
            color: var(--danger);
        }

        .stat-value.success {
            color: var(--success);
        }

        .stat-value.warning {
            color: var(--warning);
        }

        .stat-sub {
            font-size: 0.75rem;
            color: var(--text-muted);
            margin-top: 2px;
        }

        /* Main card */
        .main-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
        }

        .card-header {
            padding: 1.2rem 1.5rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-header-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--accent);
        }

        .card-header h2 {
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text-primary);
        }

        .card-header span {
            margin-left: auto;
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        .card-body {
            padding: 1.5rem;
        }

        /* Input section */
        .input-label {
            display: block;
            font-size: 0.78rem;
            font-weight: 500;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
        }

        .tx-input {
            width: 100%;
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0.85rem 1rem;
            font-family: 'DM Mono', monospace;
            font-size: 0.82rem;
            color: var(--text-primary);
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .tx-input::placeholder {
            color: var(--text-muted);
        }

        .tx-input:focus {
            border-color: var(--border-glow);
            box-shadow: 0 0 0 3px var(--accent-glow);
        }

        .input-hint {
            margin-top: 6px;
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        .input-hint code {
            font-family: 'DM Mono', monospace;
            background: var(--surface-3);
            padding: 1px 5px;
            border-radius: 4px;
            color: var(--accent);
            font-size: 0.72rem;
        }

        /* Divider */
        .divider {
            border: none;
            border-top: 1px solid var(--border);
            margin: 1.5rem 0;
        }

        /* Submit button */
        .btn-analyze {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--accent);
            color: #0b0f1a;
            border: none;
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.88rem;
            font-weight: 600;
            cursor: pointer;
            letter-spacing: -0.01em;
            transition: opacity 0.2s, transform 0.1s;
        }

        .btn-analyze:hover {
            opacity: 0.88;
        }

        .btn-analyze:active {
            transform: scale(0.98);
        }

        .btn-analyze svg {
            width: 16px;
            height: 16px;
            stroke: #0b0f1a;
        }

        /* Result section */
        .result-section {
            margin-top: 1.5rem;
        }

        .result-box {
            border-radius: 12px;
            padding: 1.2rem 1.4rem;
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }

        .result-box.fraud {
            background: var(--danger-dim);
            border: 1px solid rgba(248, 113, 113, 0.25);
        }

        .result-box.legit {
            background: var(--success-dim);
            border: 1px solid rgba(52, 211, 153, 0.25);
        }

        .result-box.unknown {
            background: var(--accent-dim);
            border: 1px solid var(--border-glow);
        }

        .result-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .result-box.fraud .result-icon {
            background: rgba(248, 113, 113, 0.15);
        }

        .result-box.legit .result-icon {
            background: rgba(52, 211, 153, 0.15);
        }

        .result-box.unknown .result-icon {
            background: var(--accent-dim);
        }

        .result-icon svg {
            width: 18px;
            height: 18px;
        }

        .result-box.fraud .result-icon svg {
            stroke: var(--danger);
        }

        .result-box.legit .result-icon svg {
            stroke: var(--success);
        }

        .result-box.unknown .result-icon svg {
            stroke: var(--accent);
        }

        .result-content h3 {
            font-size: 0.88rem;
            font-weight: 600;
            margin-bottom: 3px;
        }

        .result-box.fraud .result-content h3 {
            color: var(--danger);
        }

        .result-box.legit .result-content h3 {
            color: var(--success);
        }

        .result-box.unknown .result-content h3 {
            color: var(--accent);
        }

        .result-content p {
            font-size: 0.8rem;
            color: var(--text-secondary);
            line-height: 1.5;
        }

        /* Error state */
        .result-box.error-state {
            background: var(--warning-dim);
            border: 1px solid rgba(251, 191, 36, 0.25);
        }

        .result-box.error-state .result-icon {
            background: rgba(251, 191, 36, 0.15);
        }

        .result-box.error-state .result-icon svg {
            stroke: var(--warning);
        }

        .result-box.error-state .result-content h3 {
            color: var(--warning);
        }

        /* Footer */
        .card-footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .footer-info {
            font-size: 0.72rem;
            color: var(--text-muted);
        }

        .model-tag {
            font-size: 0.72rem;
            color: var(--text-muted);
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 3px 8px;
            font-family: 'DM Mono', monospace;
        }

        @media (max-width: 600px) {
            .stats-row {
                grid-template-columns: 1fr 1fr;
            }

            .stats-row .stat-card:last-child {
                grid-column: 1 / -1;
            }

            .header {
                flex-wrap: wrap;
            }

            .status-badge {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

    <div class="wrapper">

        <div class="header">
            <div class="header-icon">
                <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                </svg>
            </div>
            <div class="header-text">
                <h1>Transaction Fraud Detection</h1>
                <p>ML-powered risk analysis engine</p>
            </div>
            <div class="status-badge">
                <span></span>
                Model active
            </div>
        </div>

        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-label">Transactions Checked</div>
                <div class="stat-value">48,291</div>
                <div class="stat-sub">Last 30 days</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Fraud Detected</div>
                <div class="stat-value danger">1.2%</div>
                <div class="stat-sub">583 flagged</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Model Accuracy</div>
                <div class="stat-value success">99.4%</div>
                <div class="stat-sub">F1 score: 0.96</div>
            </div>
        </div>

        <div class="main-card">
            <div class="card-header">
                <div class="card-header-dot"></div>
                <h2>Analyze Transaction</h2>
                <span>Real-time inference</span>
            </div>

            <div class="card-body">
                <form method="POST" action="/transactions/predict">
                    @csrf

                    <label class="input-label" for="features">Transaction Feature Vector</label>
                    <div class="input-wrapper">
                        <input
                            class="tx-input"
                            type="text"
                            id="features"
                            name="features"
                            placeholder="0,-1.359807,-0.072781,2.536347,1.378155,..."
                            autocomplete="off"
                            spellcheck="false">
                    </div>
                    <p class="input-hint">
                        Enter comma-separated feature values. Expected format: <code>time, V1, V2, ..., V28, amount</code>
                    </p>

                    <hr class="divider">

                    <button type="submit" class="btn-analyze">
                        <svg fill="none" viewBox="0 0 24 24" stroke-width="2" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 15.803 7.5 7.5 0 0016.803 15.803z" />
                        </svg>
                        Run Analysis
                    </button>

                    @if(isset($result))
                    <div class="result-section">
                        @php
                    
                        
                        $prediction = $result['prediction'] ?? 'Error';
                        $isFraud = strtolower($prediction) === 'fraud';
                        $isLegit = strtolower($prediction) === 'normal';
                        $isError = stripos($prediction, 'error') !== false;
                        @endphp
                        
                    

                        @if($isError)
                        <div class="result-box error-state">
                            <div class="result-icon">
                                <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                </svg>
                            </div>
                            <div class="result-content">
                                <h3>Prediction Error</h3>
                                <p>Unable to process the transaction. Please verify your input and try again.</p>
                            </div>
                        </div>

                        @elseif($isFraud)
                        <div class="result-box fraud">
                            <div class="result-icon">
                                <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                </svg>
                            </div>
                            <div class="result-content">
                                <h3>Fraudulent Transaction Detected</h3>
                                <p>This transaction has been flagged as potentially fraudulent. Immediate review is recommended.</p>
                            </div>
                        </div>

                        @elseif($isLegit)
                        <div class="result-box legit">
                            <div class="result-icon">
                                <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                </svg>
                            </div>
                            <div class="result-content">
                                <h3>Transaction Cleared</h3>
                                <p>No fraudulent patterns detected. This transaction appears legitimate.</p>
                            </div>
                        </div>

                        @else
                        <div class="result-box unknown">
                            <div class="result-icon">
                                <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 3v1.5M4.5 8.25H3m18 0h-1.5M4.5 12H3m18 0h-1.5m-15 3.75H3m18 0h-1.5M8.25 19.5V21M12 3v1.5m0 15V21m3.75-18v1.5m0 15V21m-9-1.5h10.5a2.25 2.25 0 002.25-2.25V6.75a2.25 2.25 0 00-2.25-2.25H6.75A2.25 2.25 0 004.5 6.75v10.5a2.25 2.25 0 002.25 2.25zm.75-12h9v9h-9v-9z" />
                                </svg>
                            </div>
                            <div class="result-content">
                                <h3>Prediction: {{ $prediction }}</h3>
                                <p>The model returned a result. Verify the output matches your expected classification labels.</p>
                            </div>
                        </div>
                        @endif
                    </div>
                    @endif

                </form>
            </div>

            <div class="card-footer">
                <span class="footer-info">Powered by supervised ML classification</span>
                <span class="model-tag">v1.0.0</span>
            </div>
        </div>

    </div>

</body>

</html>