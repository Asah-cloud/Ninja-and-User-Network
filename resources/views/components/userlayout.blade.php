<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Network</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

    <!-- Header -->
    <header class="bg-white shadow-md">
        <nav class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">

            <!-- Logo -->
            <h1 class="text-xl font-bold text-gray-800">
                User Network
            </h1>

            <!-- Links -->
            <div class="space-x-6">
                <a href="{{ route('users.index') }}"
                   class="text-gray-600 hover:text-green-600 font-medium transition">
                    View All Users
                </a>

                <a href="{{ route('users.create') }}"
                   class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                    Create New User
                </a>
            </div>

        </nav>
    </header>

    <!-- Main Content -->
    <main class="flex-grow max-w-6xl mx-auto px-6 py-10 w-full">
        {{ $slot }}
    </main>

</body>
</html>