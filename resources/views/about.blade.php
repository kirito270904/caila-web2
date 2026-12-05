<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - {{ $projectName }}</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #ffffff;
            color: #1f2937;
            margin: 0;
            padding: 36px 24px;
            line-height: 1.5;
        }
        .page {
            max-width: 780px;
            margin: 0 auto;
        }
        h1 {
            font-size: 24px;
            margin: 0 0 4px 0;
            color: #111827;
        }
        .sub {
            font-size: 14px;
            color: #4b5563;
            margin: 0 0 22px 0;
        }
        h2 {
            font-size: 15px;
            margin: 22px 0 8px 0;
            color: #111827;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            font-size: 14px;
        }
        th, td {
            text-align: left;
            padding: 8px 10px;
            border: 1px solid #d1d5db;
            vertical-align: top;
        }
        th {
            background: #f9fafb;
            font-weight: 600;
            width: 190px;
        }
        .routes-table th {
            width: auto;
        }
        code {
            font-family: Consolas, monospace;
            font-size: 13px;
        }
        .footer {
            margin-top: 20px;
            font-size: 13px;
            color: #6b7280;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        a {
            color: #2563eb;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="page">
        <h1>{{ $studentName }}</h1>
        <p class="sub">{{ $courseLabel }} - {{ $activityTitle }}</p>

        <h2>Student and Project Info</h2>
        <table>
            <tr>
                <th>Student Name</th>
                <td>{{ $studentName }}</td>
            </tr>
            <tr>
                <th>Section</th>
                <td>{{ $section }}</td>
            </tr>
            <tr>
                <th>Project Name</th>
                <td><code>{{ $projectName }}</code></td>
            </tr>
            <tr>
                <th>Laravel / PHP Version</th>
                <td>Laravel {{ app()->version() }} / PHP {{ PHP_VERSION }}</td>
            </tr>
            <tr>
                <th>Environment / Database</th>
                <td><code>{{ config('app.env') }}</code> / <code>{{ config('database.default') }}</code></td>
            </tr>
        </table>

        <h2>Routes</h2>
        <table class="routes-table">
            <thead>
                <tr>
                    <th>Method</th>
                    <th>URI</th>
                    <th>Name</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($routes as $route)
                    <tr>
                        <td><code>{{ $route['method'] }}</code></td>
                        <td><code>{{ $route['uri'] }}</code></td>
                        <td><code>{{ $route['name'] }}</code></td>
                        <td>{{ $route['purpose'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="footer">
            <span>View: <code>resources/views/about.blade.php</code></span>
            <a href="{{ url('/') }}">Back to Welcome</a>
        </div>
    </div>
</body>
</html>
