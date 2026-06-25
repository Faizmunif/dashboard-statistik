<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin Dinas' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">

    {{-- Sidebar --}}
    <aside class="w-64 bg-slate-800 text-white">

        <div class="p-6 border-b border-slate-700">
            <h2 class="text-xl font-bold">
                Portal Statistik
            </h2>

            <p class="text-sm text-slate-300 mt-1">
                {{ auth()->user()->dinas->nama_dinas }}
            </p>
        </div>

        <nav class="p-4 space-y-2">

            <a href="{{ route('admin.dashboard') }}"
               class="block px-4 py-2 rounded hover:bg-slate-700">
                Dashboard
            </a>

            <div class="pt-4">
                <p class="text-xs uppercase text-slate-400 mb-2">
                    Dataset
                </p>

                <a href="{{ route('admin.dataset-template.index') }}"
                   class="block px-4 py-2 rounded hover:bg-slate-700">
                    Dataset Template
                </a>

                <a
                    href="{{ route('admin.upload-data.create') }}"
                    class="block px-4 py-2 rounded hover:bg-slate-700">
                    Upload Data
                </a>

                <a href="{{ route('admin.dataset-tahunan.index') }}"
                   class="block px-4 py-2 rounded hover:bg-slate-700">
                    Data Tahunan
                </a>
            </div>

            <div class="pt-4">
                <p class="text-xs uppercase text-slate-400 mb-2">
                    Visualisasi
                </p>

                <a href="#"
                   class="block px-4 py-2 rounded text-slate-400 cursor-not-allowed">
                    Konfigurasi Chart
                </a>
            </div>

        </nav>

        <div class="absolute bottom-0 w-64 p-4">

            <a href="{{ route('admin.logout') }}"
               class="block text-center bg-red-600 hover:bg-red-700 px-4 py-2 rounded-lg">
                Logout
            </a>

        </div>

    </aside>

    {{-- Content --}}
    <main class="flex-1">

        <div class="bg-white shadow-sm px-8 py-4">

            <div class="flex justify-between items-center">

                <h1 class="font-semibold text-lg">
                    {{ $title ?? 'Admin Dinas' }}
                </h1>

                <div>
                    {{ auth()->user()->name }}
                </div>

            </div>

        </div>

        <div class="p-8">
            {{ $slot }}
        </div>

    </main>

</div>

</body>
</html>