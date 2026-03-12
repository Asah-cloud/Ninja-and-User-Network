<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ninja Network</title>

    @vite('resources/css/app.css')
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-100">

    <div class="bg-white shadow-xl rounded-2xl p-10 max-w-md w-full text-center">

        <h1 class="text-3xl font-bold text-gray-800 mb-4">
            Welcome to Ninja Network
        </h1>

        <p class="text-gray-600 mb-8">
            Click the buttons below to view the list of ninjas or users in our network.
        </p>

        <div class="space-y-4">
            <a href="/ninjas"
               class="block w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300">
                Find Ninjas
            </a>

            <a href="/users"
               class="block w-full bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition duration-300">
                Find Users
            </a>
        </div>

    </div>

</body>
</html>