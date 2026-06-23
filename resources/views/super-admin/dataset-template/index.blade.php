<x-layouts.admin title="Dataset Template">

<div class="flex justify-between mb-4">
    <h1 class="text-xl font-bold">Dataset Template</h1>

    <a href="{{ route('dataset-template.create') }}"
       class="px-4 py-2 bg-blue-600 text-white rounded">
        + Tambah
    </a>
</div>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-2 mb-3 rounded">
        {{ session('success') }}
    </div>
@endif

<table class="w-full border">
    <thead>
        <tr class="bg-gray-100">
            <th class="p-2">Nama Dataset</th>
            <th class="p-2">Dinas</th>
            <th class="p-2">Status</th>
            <th class="p-2">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach($templates as $t)
            <tr class="border-t">
                <td class="p-2">{{ $t->nama_dataset }}</td>
                <td class="p-2">{{ $t->dinas->nama_dinas }}</td>
                <td class="p-2">
                    {{ $t->is_active ? 'Aktif' : 'Nonaktif' }}
                </td>

                <td class="p-2 flex gap-2">

                    <a href="{{ route('dataset-template.download', $t->id) }}"
                       class="px-3 py-1 bg-green-600 text-white rounded">
                        Download
                    </a>

                </td>
            </tr>
        @endforeach
    </tbody>
</table>

</x-layouts.admin>