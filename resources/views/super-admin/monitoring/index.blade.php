<x-layouts.admin title="Statistik Dataset">

<h1 class="text-3xl font-bold mb-8">
    Statistik Dataset
</h1>

{{-- ========================= --}}
{{-- CARD --}}
{{-- ========================= --}}

<div class="grid grid-cols-5 gap-5 mb-8">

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

    <div class="bg-green-50 rounded-xl shadow p-6">

        <p class="text-green-700 text-sm">
            Approved
        </p>

        <h2 class="text-4xl font-bold mt-2">
            {{ $approved }}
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
{{-- GRAFIK BESAR --}}
{{-- ========================= --}}

<div class="bg-white rounded-xl shadow p-8">

    <div class="flex justify-between items-center mb-6">

        <h2 class="text-xl font-bold">

            Dataset per Dinas

        </h2>

    </div>

    <div style="height:420px">

        <canvas id="chartDatasetPerDinas"></canvas>

    </div>

    <div class="grid grid-cols-2 gap-6 mt-8">

    <div class="bg-white rounded-xl shadow p-6">

        <h2 class="text-xl font-bold mb-4">
            Status Dataset
        </h2>

        <div style="height:350px">

            <canvas id="statusChart"></canvas>

        </div>

    </div>

    <div class="bg-white rounded-xl shadow p-6 flex items-center justify-center">

            <div class="bg-white rounded-xl shadow p-6">

                <h2 class="text-xl font-bold mb-4">
                    Upload Dataset per Tahun
                </h2>

                <div style="height:350px">

                    <canvas id="tahunChart"></canvas>

                </div>

            </div>

        </div>

    </div>  

</div>


<script>

document.addEventListener("DOMContentLoaded", function () {

    new Chart(

        document.getElementById("chartDatasetPerDinas"),

        {

            type: "bar",

            data: {

                labels: @json($labels),

                datasets: [

                    {

                        label: "Jumlah Dataset",

                        data: @json($totals),

                        borderWidth: 1,

                        borderRadius: 8,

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

                        beginAtZero: true

                    }

                }

            }

        }

    );
    
    new Chart(

        document.getElementById("statusChart"),

        {

            type: "pie",

            data: {

                labels: @json($statusLabels),

                datasets: [

                    {

                        data: @json($statusData),

                        backgroundColor: [

                            "#FACC15",
                            "#22C55E",
                            "#3B82F6",
                            "#EF4444",

                        ]

                    }

                ]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

            }

        }

    );

    new Chart(

        document.getElementById("tahunChart"),

        {

            type: "line",

            data: {

                labels: @json($tahunLabels),

                datasets: [

                    {

                        label: "Jumlah Dataset",

                        data: @json($tahunTotals),

                        tension: 0.3,

                        fill: false,

                        borderWidth: 3,

                        pointRadius: 5,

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

                        beginAtZero: true

                    }

                }

            }

        }

    );
});

</script>

</x-layouts.admin>