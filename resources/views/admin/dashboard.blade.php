<x-layouts.admin-dinas title="Dashboard">

<div class="space-y-6">

    <div>
        <h1 class="text-3xl font-bold text-gray-800">
            Dashboard Admin Dinas
        </h1>

        <p class="text-gray-500">
            Selamat datang,
            {{ auth()->user()->name }}
        </p>

        <p class="text-sm text-gray-400">
            {{ auth()->user()->dinas->nama_dinas }}
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <div class="bg-white rounded-xl shadow p-6">

            <h3 class="text-gray-500">
                Total Dataset Template
            </h3>

            <p class="text-4xl font-bold text-blue-600 mt-2">
                {{ $totalDataset }}
            </p>

        </div>

        <div class="bg-white rounded-xl shadow p-6">

            <h3 class="text-gray-500">
                Total Data Tahunan
            </h3>

            <p class="text-4xl font-bold text-green-600 mt-2">
                {{ $totalDataTahunan }}
            </p>

        </div>

    </div>

    <div class="bg-white rounded-xl shadow p-6">

        <h2 class="text-lg font-semibold mb-4">
            Dataset Terbaru
        </h2>

        <div class="overflow-hidden border rounded-lg">

            <table class="w-full">

                <thead class="bg-gray-100">

                    <tr>
                        <th class="text-left p-3">
                            Nama Dataset
                        </th>

                        <th class="text-left p-3">
                            Status
                        </th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($latestDatasets as $dataset)

                        <tr class="border-t">

                            <td class="p-3">
                                {{ $dataset->nama_dataset }}
                            </td>

                            <td class="p-3">

                                @if($dataset->is_active)

                                    <span class="text-green-600">
                                        Aktif
                                    </span>

                                @else

                                    <span class="text-red-600">
                                        Nonaktif
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="2" class="p-4 text-center text-gray-500">
                                Belum ada dataset.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

</x-layouts.admin-dinas>