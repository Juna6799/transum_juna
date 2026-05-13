<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title>Transum - Transportasi Jakarta</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        html, body {
            margin: 0;
            min-height: 100%;
            background: #1E1E1E;
            color: white;
        }
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
        }
        .desktop-frame {
            width: 100vw;
            height: 100vh;
            background: #1E1E1E;
            overflow: auto;
            position: relative;
            padding-bottom: 120px;
        }
        .btn-green {
            background: #4CAF82;
            border-radius: 30px;
            color: white;
            font-weight: 700;
            font-style: italic;
        }
        .btn-purple {
            background: #5B2D8E;
            border-radius: 30px;
            color: white;
            font-weight: 700;
            font-style: italic;
        }
        .bottom-nav {
            position: fixed;
            bottom: 0;
            width: 100vw;
            background: #1E1E1E;
            border-top: 1px solid #333;
        }
    </style>
</head>
<body>
    <div class="desktop-frame">
        @yield('content')
    </div>
</body>
</html>