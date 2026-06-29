<x-layouts.admin-dinas>

<div class="mb-6">

    <h2 class="text-2xl font-bold">
        {{ $datasetTahunan->template->nama_dataset }}
    </h2>

    <div class="mt-2 text-gray-600">
        Tahun: {{ $datasetTahunan->tahun }}
    </div>

    <div>
        Status: {{ ucfirst($datasetTahunan->status) }}
    </div>

    @if($datasetTahunan->status == 'approved')

    <div class="mt-6 rounded-lg border border-green-300 bg-green-50 p-5">

        <h3 class="text-lg font-semibold text-green-700">

            Dataset telah disetujui.

        </h3>

        @if($datasetTahunan->reviewer)

            <p class="text-sm mt-3 text-gray-600">

                Direview oleh
                <strong>{{ $datasetTahunan->reviewer->name }}</strong>

                @if($datasetTahunan->reviewed_at)

                    •
                    {{ $datasetTahunan->reviewed_at->format('d M Y H:i') }}

                @endif

            </p>

        @endif

    </div>

    @endif
    @if($datasetTahunan->status == 'rejected')

    <div class="mt-6 rounded-lg border border-red-300 bg-red-50 p-5">

        <h3 class="text-lg font-semibold text-red-700 mb-3">
            Catatan Reviewer
        </h3>

        <p class="text-gray-700 whitespace-pre-line">
            {{ $datasetTahunan->catatan_reviewer }}
        </p>

        @if($datasetTahunan->reviewer)

            <div class="mt-4 text-sm text-gray-500">

                Direview oleh
                <strong>{{ $datasetTahunan->reviewer->name }}</strong>

                @if($datasetTahunan->reviewed_at)

                    •
                    {{ $datasetTahunan->reviewed_at->format('d M Y H:i') }}

                @endif

            </div>

        @endif

    </div>

    @endif                                      
    <div>
        Jumlah Baris:
        {{ $datasetTahunan->datasetIsis->count() }}
    </div>

</div>

<div class="bg-white shadow rounded-lg overflow-x-auto">

    <table class="w-full border-collapse">

        @php
            $firstRow =
                $datasetTahunan
                    ->datasetIsis
                    ->first();
        @endphp

        @if($firstRow)

            <thead>

                <tr class="bg-gray-100">

                    @foreach(array_keys($firstRow->row_data) as $header)

                        <th class="border p-3 text-left">
                            {{ $header }}
                        </th>

                    @endforeach

                </tr>

            </thead>

            <tbody>

                @foreach(
                    $datasetTahunan->datasetIsis
                    as $row
                )

                    <tr>

                        @foreach(
                            $row->row_data
                            as $value
                        )

                            <td class="border p-3">
                                {{ $value }}
                            </td>

                        @endforeach

                    </tr>

                @endforeach

            </tbody>

        @endif

    </table>

</div>

<div class="mt-6">

    <a
        href="{{ route('admin.dataset-tahunan.index') }}"
        class="bg-gray-500 text-white px-4 py-2 rounded"
    >
        Kembali
    </a>

</div>

</x-layouts.admin-dinas>