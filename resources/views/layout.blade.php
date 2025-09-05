<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #ffffff;
            color: #333;
        }
        nav {
            background-color: #FFD700;
            padding: 15px;
            text-align: center;
        }
        nav a {
            margin: 0 15px;
            text-decoration: none;
            font-weight: bold;
            color: #000;
        }
        nav a:hover {
            color: #fff;
        }
        .container {
            padding: 40px;
            text-align: center;
        }
        h1 {
            color: #FFD700;
        }
        p {
            font-size: 20px;
            line-height: 1.6;
        }
        .mission {
            text-align: left;
            display: inline-block;
            line-height: 1.6;
            margin-top: 20px;
            font-size: 20px;
        }
        footer {
            background-color: #f8f8f8;
            padding: 10px;
            text-align: center;
            border-top: 1px solid #eee;
            margin-top: 40px;
        }
    </style>
</head>
<body>
    <nav>
        <a href="/home">Home</a>
        <a href="/about">About</a>
        <a href="/contact">Contact</a>
    </nav>
    <div class="container">
        @yield('content')
    </div>
    <footer>
        <p>&copy; {{ date('Y') }} My Laravel Project</p>
    </footer>
</body>
</html>
