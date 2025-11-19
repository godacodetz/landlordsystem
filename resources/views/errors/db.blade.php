<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>System Error</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            background: #f5f5f5;
            font-family: 'Roboto', sans-serif;
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .error-box {
            max-width: 450px;
            background: white;
            padding: 40px 30px;
            border-radius: 10px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        }

        .error-icon {
            font-size: 60px;
            color: #808080;
            margin-bottom: 15px;
        }

        .error-title {
            font-size: 22px;
            color: #4a4a4a;
            margin-bottom: 10px;
            font-weight: 500;
        }

        .error-message {
            font-size: 16px;
            color: #6c6c6c;
            margin-bottom: 18px;
        }

        .error-hint {
            font-size: 14px;
            color: #9a9a9a;
        }

        .reload-btn {
            margin-top: 20px;
            padding: 8px 18px;
            background: #2196f3;
            border: none;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }

        .reload-btn:hover {
            background: #1976d2;
        }
    </style>
</head>

<body>

    <div class="error-box">
        <div class="error-icon">
            <i class="bi bi-emoji-frown"></i>
        </div>

        <div class="error-title">This page can’t be loaded</div>

        <div class="error-message">
            {{ $message ?? 'An unexpected system error occurred.' }}
        </div>

        <div class="error-hint">
            Try again later or contact system administrator.
        </div>

        <button class="reload-btn" onclick="location.reload()">
            Reload
        </button>
    </div>

</body>

</html>
