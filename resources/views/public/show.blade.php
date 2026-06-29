@extends('public.layouts.app')

@section('content')

@include('public.partials.navbar')

<div class="bg-slate-50 min-h-screen pt-20">

    <div class="max-w-screen-2xl mx-auto px-8 py-0">

        {{-- Tombol kembali --}}
        <a
            href="{{ route('public.index') }}"
            class="text-blue-600 hover:text-blue-700 font-medium"
        >
            ← Kembali ke Dashboard
        </a>

        {{-- Header --}}
        <div class="mt-6 bg-white rounded-3xl shadow-sm border p-8">

            <div class="flex justify-between items-start">

                <div>

                    <h1 class="text-4xl font-bold text-slate-800">

                        {{ $datasetTahunan->template->nama_dataset }}

                    </h1>

                    <p class="text-gray-500 mt-3">

                        {{ $datasetTahunan->template->deskripsi }}

                    </p>

                </div>

                <a
                    href="{{ route('admin.dataset-tahunan.download',$datasetTahunan) }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl"
                >
                    Download Dataset
                </a>

            </div>

            {{-- Metadata --}}
            <div class="grid md:grid-cols-4 gap-6 mt-8">

                <div>

                    <p class="text-sm text-gray-500">

                        Dinas

                    </p>

                    <h4 class="font-semibold">

                        {{ $datasetTahunan->template->dinas->nama_dinas }}

                    </h4>

                </div>

                <div>

                    <p class="text-sm text-gray-500">

                        Tahun

                    </p>

                    <h4 class="font-semibold">

                        {{ $datasetTahunan->tahun }}

                    </h4>

                </div>

                <div>

                    <p class="text-sm text-gray-500">

                        Jumlah Data

                    </p>

                    <h4 class="font-semibold">

                        {{ $datasetTahunan->datasetIsis->count() }}

                    </h4>

                </div>

                <div>

                    <p class="text-sm text-gray-500">

                        Status

                    </p>

                    <span
                        class="inline-block bg-green-100 text-green-700 px-3 py-1 rounded-full"
                    >
                        Published
                    </span>

                </div>

            </div>

            <div class="grid lg:grid-cols-3 gap-8 mt-8">

                {{-- Visualisasi --}}
                <div class="lg:col-span-2">

                    <div
                        class="bg-white
                        rounded-3xl
                        shadow-sm
                        border
                        p-8"
                    >

                        <h2
                            class="text-2xl
                            font-bold
                            mb-6"
                        >
                            Visualisasi Data
                        </h2>

                        <div class="h-[420px]">
                            <canvas id="datasetChart"></canvas>
                        </div>

                    </div>

                </div>

                {{-- Informasi --}}
                <div>

                    <div
                        class="bg-white
                        rounded-3xl
                        shadow-sm
                        border
                        p-8"
                    >

                        <h2
                            class="text-xl
                            font-bold
                            mb-6"
                        >
                            Informasi Dataset
                        </h2>

                        <div class="space-y-5">

                            <div>

                                <p class="text-gray-500 text-sm">

                                    Organisasi

                                </p>

                                <p class="font-semibold">

                                    {{ $datasetTahunan->template->dinas->nama_dinas }}

                                </p>

                            </div>

                            <div>

                                <p class="text-gray-500 text-sm">

                                    Tahun

                                </p>

                                <p class="font-semibold">

                                    {{ $datasetTahunan->tahun }}

                                </p>

                            </div>

                            <div>

                                <p class="text-gray-500 text-sm">

                                    Total Record

                                </p>

                                <p class="font-semibold">

                                    {{ $datasetTahunan->datasetIsis->count() }}

                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <div class="mt-8">

                <div
                    class="bg-white
                    rounded-3xl
                    shadow-sm
                    border
                    p-8"
                >

                    <h2
                        class="text-2xl
                        font-bold
                        mb-6"
                    >
                        Preview Data
                    </h2>

                    <div class="overflow-x-auto">

                        <table
                            class="min-w-full
                            divide-y
                            divide-gray-200"
                        >

                            @php
                                $rows = $datasetTahunan->datasetIsis;

                                $headers = [];

                                if ($rows->count()) {
                                    $headers = array_keys($rows->first()->row_data);
                                }
                            @endphp

                            <thead class="bg-slate-50">

                            <tr>

                            @foreach($headers as $header)

                            <th class="px-4 py-3 text-left">

                            {{ ucwords(str_replace('_',' ',$header)) }}

                            </th>

                            @endforeach

                            </tr>

                            </thead>

                            <tbody>

                            @foreach($rows->take(18) as $row)

                            @php

                            $data = $row->row_data;

                            @endphp

                            <tr class="border-t">

                            @foreach($headers as $header)

                            <td class="px-4 py-3">

                            {{ $data[$header] ?? '-' }}

                            </td>

                            @endforeach

                            </tr>

                            @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const chartConfig = @json($chartConfig);

const rows = @json(
    $datasetTahunan->datasetIsis->pluck('row_data')
);

const chartTypeMap = {
    bar: 'bar',
    line: 'line',
    pie: 'pie',
    doughnut: 'doughnut',
    radar: 'radar',
    polar: 'polarArea'
};

const colors = [
    '#3b82f6',
    '#10b981',
    '#f59e0b',
    '#ef4444',
    '#8b5cf6',
    '#06b6d4',
    '#84cc16',
    '#ec4899',
    '#f97316',
    '#6366f1',
    '#14b8a6',
    '#eab308',
    '#22c55e',
    '#dc2626',
    '#7c3aed',
    '#2563eb',
    '#0d9488',
    '#ca8a04'
];

if (chartConfig) {

    const labels = rows.map(row => row[chartConfig.sumbu_x]);

    let datasets = [];

    if (
        chartConfig.chart_type === 'pie' ||
        chartConfig.chart_type === 'doughnut'
    ) {

        datasets.push({
            label: chartConfig.sumbu_y[0],
            data: rows.map(row => Number(row[chartConfig.sumbu_y[0]])),
            backgroundColor: colors,
            borderColor: colors
        });

    } else {

        chartConfig.sumbu_y.forEach((field, index) => {

            datasets.push({

                label: field.replaceAll('_', ' '),

                data: rows.map(row => Number(row[field])),

                borderColor: colors[index],

                backgroundColor: colors[index],

                borderWidth: 2,

                tension: 0.3,

                fill: false

            });

        });

    }

    new Chart(

        document.getElementById('datasetChart'),

        {

            type: chartTypeMap[chartConfig.chart_type] ?? 'bar',

            data: {

                labels,

                datasets

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    title: {

                        display: true,

                        text: chartConfig.judul_chart

                    }

                }

            }

        }

    );

}

</script>
@endsection