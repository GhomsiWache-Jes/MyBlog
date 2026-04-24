<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
</head>
<body>
    <x-Navbar/>
    <main>
        @yield('content')
    </main>
    <x-footer/>
</body>
<script src="https://cdn.tailwindcss.com"></script>
</html>

