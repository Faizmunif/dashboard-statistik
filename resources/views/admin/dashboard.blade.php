<x-layouts.admin-dinas title="Dashboard">

    <h1 class="text-3xl font-bold mb-8">
        Dashboard Admin
    </h1>

    {{-- ========================= --}}
    {{-- CARD STATISTIK --}}
    {{-- ========================= --}}

    <div class="grid grid-cols-4 gap-6">

        <div class="bg-white rounded-xl shadow p-6">

            <p class="text-gray-500 text-sm">
                Total Dataset
            </p>

            <h2 class="text-4xl font-bold mt-2">
                {{ $totalDataset }}
            </h2>

        </div>

        <div class="bg-yellow-50 rounded-xl shadow p-6">

            <p class="text-yellow-700 text-sm">
                Pending
            </p>

            <h2 class="text-4xl font-bold mt-2">
                {{ $pending }}
            </h2>

        </div>

        <div class="bg-blue-50 rounded-xl shadow p-6">

            <p class="text-blue-700 text-sm">
                Published
            </p>

            <h2 class="text-4xl font-bold mt-2">
                {{ $published }}
            </h2>

        </div>

        <div class="bg-red-50 rounded-xl shadow p-6">

            <p class="text-red-700 text-sm">
                Rejected
            </p>

            <h2 class="text-4xl font-bold mt-2">
                {{ $rejected }}
            </h2>

        </div>

    </div>

    {{-- ========================= --}}
    {{-- GRAFIK --}}
    {{-- ========================= --}}

    <div class="mt-8 bg-white rounded-xl shadow p-6">

        <h2 class="text-xl font-bold mb-6">
            Dataset per Tahun
        </h2>

        <div style="height:350px">

            <canvas id="tahunChart"></canvas>

        </div>

    </div>

    <div class="mt-8 bg-white rounded-xl shadow p-6">

        <h2 class="text-xl font-bold mb-5">
            Upload Terakhir 
        </h2>

        <div class="overflow-x-auto">

            <table class="min-w-full">

                <thead>

                    <tr class="border-b">

                        <th class="text-left py-3">
                            Dataset
                        </th>

                        <th class="text-left py-3">
                            Tahun
                        </th>

                        <th class="text-left py-3">
                            Status
                        </th>

                        <th class="text-left py-3">
                            Upload
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($uploadTerbaru as $item)

                        <tr class="border-b hover:bg-gray-50">

                            <td class="py-3">

                                {{ $item->template->nama_dataset }}

                            </td>

                            <td>

                                {{ $item->tahun }}

                            </td>

                            <td>

                                @if($item->status == 'published')

                                    <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm">

                                        Published

                                    </span>

                                @elseif($item->status == 'pending')

                                    <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-sm">

                                        Pending

                                    </span>

                                @elseif($item->status == 'rejected')

                                    <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-sm">

                                        Rejected

                                    </span>

                                @else

                                    <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-sm">

                                        Approved

                                    </span>

                                @endif

                            </td>

                            <td>

                                {{ $item->created_at->format('d M Y') }}

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="4" class="text-center py-6 text-gray-500">

                                Belum ada dataset.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>
    <script>

        document.addEventListener("DOMContentLoaded", function () {

            new Chart(

                document.getElementById("tahunChart"),

                {

                    type: "bar",

                    data: {

                        labels: @json($tahunLabels),

                        datasets: [

                            {

                                label: "Jumlah Dataset",

                                data: @json($tahunTotals),

                                borderWidth: 1,

                                borderRadius: 8,

                                backgroundColor: "#3B82F6",

                            }

                        ]

                    },

                    options: {

                        responsive: true,

                        maintainAspectRatio: false,

                        plugins: {

                            legend: {

                                display: false

                            }

                        },

                        scales: {

                            y: {

                                beginAtZero: true,

                                ticks: {

                                    precision: 0

                                }

                            }

                        }

                    }

                }

            );

        });

    </script>

</x-layouts.admin-dinas>