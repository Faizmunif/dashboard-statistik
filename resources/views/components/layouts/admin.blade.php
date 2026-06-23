<!DOCTYPE html>
<html lang="id">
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

    <div class="p-5 border-b border-slate-700 text-center">
        <h1 class="font-bold text-lg bg-gradient-to-r from-blue-500 to-emerald-500 bg-clip-text text-transparent">
            Satu Data Gresik
        </h1>
    </div>

        <nav class="p-4 space-y-2">

            <a href="/super-admin"
               class="block px-3 py-2 rounded hover:bg-slate-700 text-white-800">
                Dashboard
            </a>

            <a href="{{ route('admin.index') }}"
               class="block px-3 py-2 rounded hover:bg-slate-700 text-white-800">
                User Admin
            </a>

            <a href="{{ route('dinas.index') }}"
            class="block px-3 py-2 rounded hover:bg-slate-700 text-white-800">
                Dinas
            </a>

            <a href="{{ route('dataset-template.index') }}"
               class="block px-3 py-2 rounded hover:bg-slate-700 text-white-800">
                Dataset Master
            </a>

            <a href="#"
               class="block px-3 py-2 rounded hover:bg-slate-700 text-white-800">
                Approval Dataset
            </a>

            <a href="#"
               class="block px-3 py-2 rounded hover:bg-slate-700 text-white-800">
                Monitoring
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left block px-3 py-2 rounded hover:bg-slate-700 text-white-800">
                    Logout
                </button>
            </form>
        </nav>

    </aside>

    <!-- Main Content -->
    <main class="flex-1">

        <header class="bg-white shadow px-6 py-4 flex justify-between">

            <h2 class="font-semibold text-xl">
                {{ $title ?? 'Dashboard' }}
            </h2>

            <div>
                {{ auth()->user()->name }}
            </div>

        </header>

        <div class="p-6">
            {{ $slot }}
        </div>

    </main>

</div>

</body>
</html>