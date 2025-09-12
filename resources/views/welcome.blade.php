<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CLSU Motorpool System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900 flex items-center justify-center h-screen">

    <div class="text-center">
        <h1 class="text-4xl font-bold mb-6">Welcome to CLSU Motorpool Information System</h1>

        <p class="mb-6 text-lg">Please login to continue</p>

        <!-- ✅ Anchor link, hindi button -->
        <a href="{{ url('/login') }}" 
           class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg shadow hover:bg-blue-700 transition">
            Login
        </a>
    </div>

</body>
</html>
