<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ninja Network</title>

    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

    @if (session('success'))
    <div id="flash" class="fixed top-4 right-4 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg">
        {{ session('success') }}
    </div>
    @endif
        
    <!-- Header -->
    <header class="bg-white shadow-md">
        <nav class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">

            <!-- Logo / Title -->
            <h1 class="text-xl font-bold text-gray-800">
                Ninja Network
            </h1>

            <!-- Links -->
            <div class="space-x-6">
                <a href="{{ route('ninjas.index') }}"
                   class="text-gray-600 hover:text-blue-600 font-medium transition">
                    View All Ninjas
                </a>

                <a href="{{ route('ninjas.create') }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    Create New Ninja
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