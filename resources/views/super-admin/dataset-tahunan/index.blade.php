<x-layouts.admin title="Approval Dataset">

    <h1 class="text-2xl font-bold mb-6">
        Approval Dataset
    </h1>

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3">Dinas</th>
                    <th class="p-3">Dataset</th>
                    <th class="p-3">Tahun</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Uploader</th>
                    <th class="p-3">Tanggal Upload</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($datasets as $item)
                    <tr class="border-t">
                        <td class="p-3">
                            {{ $item->template->dinas->nama_dinas }}
                        </td>
                        <td class="p-3">
                            {{ $item->template->nama_dataset }}
                        </td>
                        <td class="p-3">
                            {{ $item->tahun }}
                        </td>
                        <td class="p-3">
                            @if($item->status == 'pending')

                                <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-800">
                                    Pending
                                </span>

                            @elseif($item->status == 'approved')

                                <span class="px-3 py-1 rounded-full bg-green-100 text-green-800">
                                    Approved
                                </span>

                            @elseif($item->status == 'rejected')

                                <span class="px-3 py-1 rounded-full bg-red-100 text-red-800">
                                    Rejected
                                </span>

                            @else

                                <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-800">
                                    Published
                                </span>

                            @endif
                        </td>
                        <td class="p-3">
                            {{ $item->uploader->name }}
                        </td>
                        <td class="p-3">
                            {{ $item->created_at->format('d M Y') }}
                        </td>
                        <td class="p-3">
                            <a
                                href="{{ route('dataset-tahunan.show', $item) }}"
                                class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded"
                            >
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center p-5">
                            Belum ada dataset.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</x-layouts.admin>