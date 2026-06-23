<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-slate-800 text-white">

        <div class="p-5 border-b border-slate-700">
            <h1 class="font-bold text-lg">
                Dashboard Gresik
            </h1>
        </div>

        <nav class="p-4 space-y-2">

            <a href="/super-admin"
               class="block px-3 py-2 rounded hover:bg-slate-700">
                Dashboard
            </a>

            <a href="#"
               class="block px-3 py-2 rounded hover:bg-slate-700">
                User Admin
            </a>

            <a href="#"
               class="block px-3 py-2 rounded hover:bg-slate-700">
                Dinas
            </a>

            <a href="#"
               class="block px-3 py-2 rounded hover:bg-slate-700">
                Dataset Master
            </a>

            <a href="#"
               class="block px-3 py-2 rounded hover:bg-slate-700">
                Approval Dataset
            </a>

            <a href="#"
               class="block px-3 py-2 rounded hover:bg-slate-700">
                Monitoring
            </a>

        </nav>

    </aside>

    <!-- Content -->
    <main class="flex-1">

        <header class="bg-white shadow px-6 py-4">
            <h2 class="font-semibold text-xl">
                {{ $title ?? 'Dashboard' }}
            </h2>
        </header>

        <div class="p-6">
            {{ $slot }}
        </div>

    </main>

</div>

</body>
</html>