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
    <aside
        class="w-64 bg-slate-800 text-white fixed left-0 top-0 h-screen overflow-y-auto"
    >

    <div class="p-5 border-b border-slate-700 text-center">
        <h1 class="font-bold text-lg bg-gradient-to-r from-blue-500 to-emerald-500 bg-clip-text text-transparent">
            Satu Data Gresik
        </h1>
    </div>

    <nav class="p-4 flex flex-col min-h-screen">

        {{-- Dashboard --}}
        <div class="mb-6">
            <a href="{{ route('super-admin.dashboard') }}"
            class="block px-3 py-2 rounded hover:bg-slate-700">
                Dashboard
            </a>
        </div>

        {{-- MASTER DATA --}}
        <div class="mb-6">
            <p class="text-xs uppercase text-slate-400 font-semibold px-3 mb-2">
                Master Data
            </p>
            <a href="{{ route('dinas.index') }}"
            class="block px-3 py-2 rounded hover:bg-slate-700">
                Dinas
            </a>
            <a href="{{ route('admin.index') }}"
            class="block px-3 py-2 rounded hover:bg-slate-700">
                User Admin
            </a>
            <a href="{{ route('dataset-template.index') }}"
            class="block px-3 py-2 rounded hover:bg-slate-700">
                Dataset Master
            </a>
        </div>

        {{-- VERIFIKASI --}}
        <div class="mb-6">
            <p class="text-xs uppercase text-slate-400 font-semibold px-3 mb-2">
                Verifikasi
            </p>
            <a href="{{ route('dataset-tahunan.index') }}"
            class="block px-3 py-2 rounded hover:bg-slate-700">
                Approval Dataset
            </a>
        </div>

        {{-- MONITORING --}}
        <div class="mb-6">
            <p class="text-xs uppercase text-slate-400 font-semibold px-3 mb-2">
                Monitoring
            </p>
            <a href="{{ route('monitoring.index') }}"
            class="block px-3 py-2 rounded hover:bg-slate-700">
                Statistik Dataset
            </a>
        </div>

        {{-- LOGOUT (Diberi class mt-auto agar menempel di paling bawah) --}}
        <form method="POST" action="{{ route('logout') }}" class="mt-auto">
            @csrf
            <button
                type="submit"
                class="w-full text-left block px-3 py-2 rounded hover:bg-red-700 bg-red-600"
            >
                Logout
            </button>
        </form>

    </nav>

    </aside>

    <!-- Main Content -->
    <main class="flex-1 ml-64">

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

{{-- SweetAlert2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function () {

    Swal.fire({

        icon: 'success',

        title: 'Berhasil',

        text: @json(session('success')),

        timer: 2200,

        timerProgressBar: true,

        showConfirmButton: false,

    });

});
</script>
@endif

@if(session('error'))
<script>
document.addEventListener('DOMContentLoaded', function () {

    Swal.fire({

        icon: 'error',

        title: 'Gagal',

        text: @json(session('error')),

        confirmButtonColor: '#dc2626',

    });

});
</script>
@endif

@if(session('warning'))
<script>
document.addEventListener('DOMContentLoaded', function () {

    Swal.fire({

        icon: 'warning',

        title: 'Perhatian',

        text: @json(session('warning')),

        confirmButtonColor: '#f59e0b',

    });

});

</script>
@endif

@if ($errors->any())
<script>
document.addEventListener('DOMContentLoaded', function () {

    Swal.fire({

        icon: 'error',

        title: 'Validasi Gagal',

        text: 'Silakan periksa kembali data yang Anda isi.',

        confirmButtonColor: '#dc2626',

    });

});
</script>
@endif

</body>
</html>