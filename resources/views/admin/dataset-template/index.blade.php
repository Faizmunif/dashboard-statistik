<x-layouts.admin-dinas title="Dataset Template">

    <div class="mb-6">

        <h1 class="text-2xl font-bold text-gray-800">
            Dataset Template
        </h1>

        <p class="text-gray-500">
            Daftar template dataset untuk dinas Anda.
        </p>

    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">

        <table class="w-full">

            <thead class="bg-gray-100">

                <tr>
                    <th class="p-3 text-left">
                        Nama Dataset
                    </th>

                    <th class="p-3 text-left">
                        Deskripsi
                    </th>

                    <th class="p-3 text-left">
                        Sumber Data
                    </th>

                    <th class="p-3 text-center">
                        Jumlah Kolom
                    </th>

                    <th class="p-3 text-center">
                        Status
                    </th>

                    <th class="p-3 text-center">
                        Aksi
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($templates as $template)

                    <tr class="border-t">

                        <td class="p-3 font-medium">
                            {{ $template->nama_dataset }}
                        </td>

                        <td class="p-3">
                            {{ $template->deskripsi ?? '-' }}
                        </td>

                        <td class="p-3">
                            {{ $template->sumber_data ?? '-' }}
                        </td>

                        <td class="p-3 text-center">
                            {{ count($template->kolom_template) }}
                        </td>

                        <td class="p-3 text-center">

                            @if($template->is_active)

                                <span class="px-2 py-1 rounded bg-green-100 text-green-700 text-sm">
                                    Aktif
                                </span>

                            @else

                                <span class="px-2 py-1 rounded bg-red-100 text-red-700 text-sm">
                                    Nonaktif
                                </span>

                            @endif

                        </td>

                        <td class="p-3 text-center">

                            <a
                                href="{{ route('admin.dataset-template.download', $template->id) }}"
                                class="px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700"
                            >
                                Download
                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="p-4 text-center text-gray-500">
                            Belum ada dataset template.
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</x-layouts.admin-dinas>