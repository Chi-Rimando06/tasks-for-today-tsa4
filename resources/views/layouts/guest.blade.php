<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>POS System</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 30px 15px;
            box-sizing: border-box;
        }

        .auth-brand {
            margin-bottom: 25px;
            color: #98244d;
            font-size: 32px;
            font-weight: bold;
            text-decoration: none;
        }

        .auth-card {
            width: 100%;
            max-width: 430px;
            padding: 30px;
            background: #fffaf8;
            border-radius: 18px;
            box-shadow: 8px 8px 0 #98244d;
            box-sizing: border-box;
        }

        .auth-card input[type="email"],
        .auth-card input[type="password"],
        .auth-card input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            margin-bottom: 16px;
            border: 1px solid #c98b9e;
            border-radius: 6px;
            box-sizing: border-box;
        }

        .auth-card label {
            color: #98244d;
            font-weight: bold;
        }

        .auth-card button {
            padding: 10px 18px;
            color: white;
            background: #98244d;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .auth-card a {
            color: #98244d;
        }

        .auth-card .flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .auth-card .block {
            display: block;
        }

        .auth-card .mt-4 {
            margin-top: 16px;
        }

        .auth-card .mt-6 {
            margin-top: 24px;
        }

        .auth-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 22px;
        }

        .auth-actions a {
            color: #98244d;
            font-weight: normal;
        }

        .auth-actions button {
            padding: 10px 18px;
            color: white;
            background: #98244d;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        .auth-actions button:hover {
            background: #7d1d3f;
        }
    </style>
</head>

<body>
    <div class="auth-wrapper">
        <a href="/" class="auth-brand">POS System</a>

        <div class="auth-card">
            {{ $slot }}
        </div>
    </div>
</body>

</html>