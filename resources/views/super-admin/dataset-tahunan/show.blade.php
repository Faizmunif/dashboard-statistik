<x-layouts.admin title="Detail Dataset">

<div class="bg-white rounded-lg shadow p-6 mb-6">

    <h2 class="text-2xl font-bold mb-6">

        Detail Dataset

    </h2>

    <div class="grid grid-cols-2 gap-6">

        <div>

            <p class="text-gray-500">Dinas</p>

            <p class="font-semibold">
                {{ $datasetTahunan->template->dinas->nama_dinas }}
            </p>

        </div>

        <div>

            <p class="text-gray-500">Dataset</p>

            <p class="font-semibold">
                {{ $datasetTahunan->template->nama_dataset }}
            </p>

        </div>

        <div>

            <p class="text-gray-500">Uploader</p>

            <p class="font-semibold">
                {{ $datasetTahunan->uploader->name }}
            </p>

        </div>

        <div>

            <p class="text-gray-500">Tahun</p>

            <p class="font-semibold">
                {{ $datasetTahunan->tahun }}
            </p>

        </div>

        <div>

            <p class="text-gray-500">Status</p>

            @if($datasetTahunan->status == 'pending')

                <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-800">
                    Pending
                </span>

            @elseif($datasetTahunan->status == 'approved')

                <span class="px-3 py-1 rounded-full bg-green-100 text-green-800">
                    Approved
                </span>

            @elseif($datasetTahunan->status == 'rejected')

                <span class="px-3 py-1 rounded-full bg-red-100 text-red-800">
                    Rejected
                </span>

            @else

                <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-800">
                    Published
                </span>

            @endif

        </div>

        <div>

            <p class="text-gray-500">Jumlah Data</p>

            <p class="font-semibold">
                {{ $datasetTahunan->datasetIsis->count() }} Baris
            </p>

        </div>

    </div>

</div>

<div class="bg-white rounded-lg shadow overflow-x-auto">

    @php
        $firstRow = $datasetTahunan->datasetIsis->first();
    @endphp

    @if($firstRow)

    <table class="w-full">

        <thead class="bg-gray-100">

        <tr>

            @foreach(array_keys($firstRow->row_data) as $header)

                <th class="border p-3">

                    {{ $header }}

                </th>

            @endforeach

        </tr>

        </thead>

        <tbody>

        @foreach($datasetTahunan->datasetIsis as $row)

            <tr>

                @foreach($row->row_data as $value)

                    <td class="border p-3">

                        {{ $value }}

                    </td>

                @endforeach

            </tr>

        @endforeach

        </tbody>

    </table>

    @endif

</div>

<div class="mt-6 flex gap-3">

    <a
        href="{{ route('dataset-tahunan.index') }}"
        class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded"
    >
        Kembali
    </a>

    @if($datasetTahunan->status == 'pending')

        <form
            action="{{ route('dataset-tahunan.approve',$datasetTahunan) }}"
            method="POST"
        >

            @csrf
            @method('PATCH')

            <button
                onclick="return confirm('Approve dataset ini?')"
                class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded"
            >
                Approve Dataset
            </button>

        </form>

        <button
            type="button"
            onclick="openRejectModal()"
            class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded"
        >
            Reject Dataset
        </button>

    @endif

    @if($datasetTahunan->status === 'approved')

    <form
        action="{{ route('dataset-tahunan.publish', $datasetTahunan) }}"
        method="POST"
    >
        @csrf
        @method('PATCH')

        <button
            type="submit"
            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded font-medium"
        >
            Publish
        </button>

    </form>

    @endif

</div>

<div
    id="rejectModal"
    class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50"
>

    <div class="bg-white rounded-xl shadow-xl w-full max-w-lg p-6">

        <h2 class="text-xl font-bold mb-2">

            Reject Dataset

        </h2>

        <p class="text-gray-600 mb-5">

            Apakah Anda yakin ingin menolak dataset ini?

        </p>

        <form
            action="{{ route('dataset-tahunan.reject',$datasetTahunan) }}"
            method="POST"
        >

            @csrf
            @method('PATCH')

            <label class="block font-medium mb-2">

                Catatan Reviewer

            </label>

            <textarea
                name="catatan_reviewer"
                rows="5"
                class="w-full border rounded-lg p-3"
                placeholder="Tuliskan alasan penolakan..."
                required
            >{{ old('catatan_reviewer') }}</textarea>

            @error('catatan_reviewer')

                <p class="text-red-500 mt-2">

                    {{ $message }}

                </p>

            @enderror

            <div class="flex justify-end gap-3 mt-6">

                <button
                    type="button"
                    onclick="closeRejectModal()"
                    class="bg-gray-300 hover:bg-gray-400 px-5 py-2 rounded"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded"
                >
                    Tolak Dataset
                </button>

            </div>

        </form>

    </div>

</div>

<script>

function openRejectModal()
{
    document
        .getElementById('rejectModal')
        .classList
        .remove('hidden');
}

function closeRejectModal()
{
    document
        .getElementById('rejectModal')
        .classList
        .add('hidden');
}

</script>
@if($errors->has('catatan_reviewer'))

<script>

openRejectModal();

</script>

@endif

</x-layouts.admin>