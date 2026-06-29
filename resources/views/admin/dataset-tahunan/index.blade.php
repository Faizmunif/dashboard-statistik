<x-layouts.admin-dinas title="Data Tahunan">

<div class="bg-white rounded-xl shadow p-6">

    <h2 class="text-xl font-bold mb-4">
        Data Tahunan
    </h2>

    @if(session('success'))
        <div
            class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded"
        >
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full border">

        <thead class="bg-gray-100">

            <tr>
                <th class="p-3 border">
                    Dataset
                </th>

                <th class="p-3 border">
                    Tahun
                </th>

                <th class="p-3 border">
                    Status
                </th>

                <th class="p-3 border">
                    Jumlah Data
                </th>
                <th class="border p-3">
                    Aksi
                </th>
            </tr>

        </thead>

        <tbody>

            @forelse($dataTahunan as $item)

                <tr>

                    <td class="border p-3">
                        {{ $item->template->nama_dataset }}
                    </td>

                    <td class="border p-3">
                        {{ $item->tahun }}
                    </td>

                    <td class="border p-3">
                        {{ ucfirst($item->status) }}
                    </td>

                    <td class="border p-3">
                        {{ $item->datasetIsis->count() }}
                    </td>
                    <td class="border p-3">

                        <div class="flex gap-2">

                            <a
                                href="{{ route('admin.dataset-tahunan.download', $item) }}"
                                class="bg-blue-500 text-white px-3 py-2 rounded hover:bg-blue-600"
                            >
                                Download
                            </a>

                            <a
                                href="{{ route('admin.dataset-tahunan.show', $item) }}"
                                class="bg-green-500 text-white px-3 py-2 rounded hover:bg-green-600">
                                Detail
                            </a>

                            <form
                                action="{{ route('admin.dataset-tahunan.destroy', $item) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus dataset ini?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="bg-red-500 text-white px-3 py-2 rounded hover:bg-red-600"
                                >
                                    Hapus
                                </button>
                            </form>

                        </div>

                    </td>
                </tr>

            @empty

                <tr>

                    <td
                        colspan="4"
                        class="text-center p-4"
                    >
                        Belum ada data.
                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>


</div>

</x-layouts.admin-dinas>