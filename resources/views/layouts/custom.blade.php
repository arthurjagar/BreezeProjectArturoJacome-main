<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Custom Layout</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 p-8">
    <header class="mb-8">
        @yield('logo')
    </header>

    <main class="bg-white p-6 rounded shadow">
        @yield('content')
    </main>
</body>
</html>