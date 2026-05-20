<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Server Error</title>
    <style>
        body {
            margin: 0;
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: linear-gradient(180deg, #0f172a 0%, #020617 100%);
            color: #e2e8f0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            max-width: 640px;
            width: 100%;
            padding: 2rem;
            border: 1px solid rgba(148, 163, 184, 0.25);
            border-radius: 1rem;
            background: rgba(15, 23, 42, 0.92);
            box-shadow: 0 20px 60px rgba(15, 23, 42, 0.35);
        }
        h1 {
            margin: 0;
            font-size: 5rem;
            letter-spacing: -0.05em;
        }
        p {
            margin: 1rem 0;
            line-height: 1.8;
            color: #cbd5e1;
        }
        a {
            display: inline-block;
            margin-top: 1.5rem;
            padding: 0.85rem 1.35rem;
            border-radius: 0.75rem;
            background: #334155;
            color: #f8fafc;
            text-decoration: none;
            font-weight: 600;
        }
        a:hover {
            background: #475569;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>500</h1>
        <p class="text-xl font-semibold">Server error</p>
        <p>
            Sorry, something went wrong while creating the user. Our team has been notified and is looking into it.
            Please try again in a few moments.
        </p>
        <a href="{{ url()->previous() ?? route('admin.users.create') }}">Back to User Creation</a>
    </div>
</body>
</html>
