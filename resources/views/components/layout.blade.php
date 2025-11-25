<html>

<head>
    <title>Example Website</title>
    <link rel="stylesheet" href="{{ asset('/css/styles.css') }}">
</head>

<body>
    <nav>
        <h1>Welcome to my Website</h1>
        <hr>
    </nav>

    {{ $slot }}

    <footer>
        <hr/>
        2025 example.com
    </footer>
</body>

</html>
