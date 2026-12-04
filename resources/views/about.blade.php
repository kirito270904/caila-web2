<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About — {{ $projectName }} | {{ $studentName }}</title>
    <style>
        :root {
            --bg: #f6f7f9;
            --surface: #ffffff;
            --surface-muted: #f9fafb;
            --border: #e5e7eb;
            --border-strong: #d1d5db;
            --text: #111827;
            --text-secondary: #4b5563;
            --text-muted: #6b7280;
            --accent: #f53003;
            --accent-soft: #fff1ee;
            --accent-border: #fecdc2;
            --badge-bg: #eef2ff;
            --badge-text: #3730a3;
            --green-bg: #ecfdf5;
            --green-text: #065f46;
            --green-border: #a7f3d0;
            --mono: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
            --sans: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--sans);
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
            padding: 28px 24px;
            -webkit-font-smoothing: antialiased;
        }

        .container {
            max-width: 980px;
            margin: 0 auto;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(17, 24, 39, 0.06);
            overflow: hidden;
        }

        .card-header {
            padding: 24px 28px 20px;
            border-bottom: 1px solid var(--border);
            background: linear-gradient(180deg, #ffffff 0%, #fcfcfd 100%);
            border-top: 4px solid var(--accent);
        }

        .header-top {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 14px;
        }

        .eyebrow-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 5px 12px;
            border-radius: 999px;
            background: var(--accent-soft);
            border: 1px solid var(--accent-border);
            color: var(--accent);
            font-size: 12.5px;
            font-weight: 600;
            letter-spacing: 0.01em;
        }

        .eyebrow-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--accent);
        }

        .route-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 11px;
            border-radius: 8px;
            background: var(--surface-muted);
            border: 1px solid var(--border-strong);
            font-family: var(--mono);
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text);
        }

        .route-pill .method {
            color: var(--accent);
        }

        h1 {
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--text);
            line-height: 1.2;
        }

        .subtitle {
            margin-top: 4px;
            font-size: 14px;
            color: var(--text-secondary);
        }

        .card-body {
            padding: 24px 28px;
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .section-title {
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-muted);
        }

        .profile-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .info-tile {
            background: var(--surface-muted);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 13px 16px;
        }

        .info-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 3px;
        }

        .info-value {
            font-size: 15px;
            font-weight: 600;
            color: var(--text);
            word-break: break-word;
        }

        .info-value.mono {
            font-family: var(--mono);
            font-size: 14.5px;
        }

        .runtime-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
        }

        .runtime-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 12px 14px;
        }

        .runtime-label {
            font-size: 11.5px;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 4px;
        }

        .runtime-value {
            font-family: var(--mono);
            font-size: 14px;
            font-weight: 700;
            color: var(--text);
        }

        .env-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 6px;
            background: var(--green-bg);
            border: 1px solid var(--green-border);
            color: var(--green-text);
            font-family: var(--mono);
            font-size: 13px;
            font-weight: 700;
        }

        .table-wrap {
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
        }

        thead {
            background: var(--surface-muted);
            border-bottom: 1px solid var(--border);
        }

        th {
            text-align: left;
            padding: 10px 14px;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
        }

        td {
            padding: 11px 14px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .method-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 6px;
            background: var(--badge-bg);
            color: var(--badge-text);
            font-family: var(--mono);
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .uri-code {
            font-family: var(--mono);
            font-size: 13px;
            font-weight: 600;
            color: var(--accent);
            white-space: nowrap;
        }

        .handler-code {
            font-family: var(--mono);
            font-size: 12.5px;
            color: var(--text-secondary);
        }

        .card-footer {
            padding: 15px 28px;
            background: var(--surface-muted);
            border-top: 1px solid var(--border);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-size: 13px;
            color: var(--text-muted);
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--accent);
            font-weight: 600;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 760px) {
            .profile-grid,
            .runtime-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <main class="container">
        <article class="card">
            <header class="card-header">
                <div class="header-top">
                    <span class="eyebrow-badge">
                        <span class="eyebrow-dot" aria-hidden="true"></span>
                        Lesson 1.5 — Explore Your First App
                    </span>
                    <span class="route-pill">
                        <span class="method">GET</span>
                        <span>/about</span>
                    </span>
                </div>
                <h1>{{ $studentName }}</h1>
                <p class="subtitle">{{ $courseLabel }} &middot; {{ $activityTitle }}</p>
            </header>

            <div class="card-body">
                <section aria-labelledby="profile-heading">
                    <div class="section-heading">
                        <h2 id="profile-heading" class="section-title">Student &amp; Project Details</h2>
                    </div>
                    <div class="profile-grid">
                        <div class="info-tile">
                            <div class="info-label">Student Name</div>
                            <div class="info-value">{{ $studentName }}</div>
                        </div>
                        <div class="info-tile">
                            <div class="info-label">Section</div>
                            <div class="info-value">{{ $section }}</div>
                        </div>
                        <div class="info-tile">
                            <div class="info-label">Project Name</div>
                            <div class="info-value mono">{{ $projectName }}</div>
                        </div>
                        <div class="info-tile">
                            <div class="info-label">Course &amp; Activity</div>
                            <div class="info-value">WEB 2 — {{ $activityTitle }}</div>
                        </div>
                    </div>
                </section>

                <section aria-labelledby="runtime-heading">
                    <div class="section-heading">
                        <h2 id="runtime-heading" class="section-title">Runtime Environment</h2>
                    </div>
                    <div class="runtime-grid">
                        <div class="runtime-card">
                            <div class="runtime-label">Laravel Version</div>
                            <div class="runtime-value">v{{ app()->version() }}</div>
                        </div>
                        <div class="runtime-card">
                            <div class="runtime-label">PHP Version</div>
                            <div class="runtime-value">{{ PHP_VERSION }}</div>
                        </div>
                        <div class="runtime-card">
                            <div class="runtime-label">App Environment</div>
                            <div class="runtime-value">
                                <span class="env-badge">{{ config('app.env') }}</span>
                            </div>
                        </div>
                        <div class="runtime-card">
                            <div class="runtime-label">Database Driver</div>
                            <div class="runtime-value">{{ config('database.default') }}</div>
                        </div>
                    </div>
                </section>

                <section aria-labelledby="routes-heading">
                    <div class="section-heading">
                        <h2 id="routes-heading" class="section-title">Route Overview</h2>
                    </div>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Method</th>
                                    <th>URI</th>
                                    <th>Name</th>
                                    <th>Handler / Purpose</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($routes as $route)
                                    <tr>
                                        <td><span class="method-badge">{{ $route['method'] }}</span></td>
                                        <td><span class="uri-code">{{ $route['uri'] }}</span></td>
                                        <td><span class="handler-code">{{ $route['name'] }}</span></td>
                                        <td>
                                            <div>{{ $route['purpose'] }}</div>
                                            <div class="handler-code">{{ $route['handler'] }}</div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>

            <footer class="card-footer">
                <span>Rendered via Blade template <code style="font-family: var(--mono);">resources/views/about.blade.php</code></span>
                <a class="back-link" href="{{ url('/') }}">&larr; Back to Welcome</a>
            </footer>
        </article>
    </main>
</body>
</html>
