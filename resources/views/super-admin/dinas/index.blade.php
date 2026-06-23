<x-layouts.admin title="Manajemen Dinas">

    <div class="flex justify-between items-center mb-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Manajemen Dinas
            </h1>

            <p class="text-gray-500">
                Kelola daftar dinas Kabupaten Gresik
            </p>
            @if (session('success'))
                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-green-700">
                    {{ session('success') }}
                </div>
            @endif
        </div>

        <a href="{{ route('dinas.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
            + Tambah Dinas
        </a>

    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">

        <table class="w-full">

            <thead class="bg-gray-50">

                <tr>

                    <th class="px-6 py-3 text-left">
                        Nama Dinas
                    </th>

                    <th class="px-6 py-3 text-left">
                        Status
                    </th>

                    <th class="px-6 py-3 text-left">
                        Dibuat
                    </th>

                    <th class="px-6 py-3 text-center">
                        Aksi
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($dinas as $item)

                    <tr class="border-t">

                        <td class="px-6 py-4">
                            {{ $item->nama_dinas }}
                        </td>

                        <td class="px-6 py-4">

                            @if($item->is_active)

                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded">
                                    Aktif
                                </span>

                            @else

                                <span class="bg-red-100 text-red-700 px-2 py-1 rounded">
                                    Nonaktif
                                </span>

                            @endif

                        </td>

                        <td class="px-6 py-4">
                            {{ $item->created_at->format('d M Y') }}
                        </td>

                        <td class="px-6 py-4 text-center">

                            <div class="flex items-center justify-center gap-4">

                                {{-- <a
                                    href="{{ route('dinas.edit', $item) }}"
                                    class="text-blue-600 hover:text-blue-800"
                                >
                                    Edit
                                </a> --}}

                                <form
                                    action="{{ route('dinas.toggle-status', $item) }}"
                                    method="POST"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        class="{{ $item->is_active
                                            ? 'text-red-600 hover:text-red-800'
                                            : 'text-green-600 hover:text-green-800' }}"
                                    >
                                        {{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4" class="text-center py-10 text-gray-500">
                            Belum ada data dinas
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</x-layouts.admin>