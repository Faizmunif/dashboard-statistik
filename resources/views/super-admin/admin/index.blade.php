<x-layouts.admin title="Manajemen Admin">

    @if(session('success'))
        <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex justify-between items-center mb-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Manajemen Admin
            </h1>

            <p class="text-gray-500">
                Kelola akun admin dinas.
            </p>
        </div>

        <a
            href="{{ route('admin.create') }}"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg"
        >
            + Tambah Admin
        </a>

    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">

        <table class="w-full">

            <thead class="bg-gray-50">

                <tr>
                    <th class="px-6 py-3 text-left">Nama</th>
                    <th class="px-6 py-3 text-left">Email</th>
                    <th class="px-6 py-3 text-left">Dinas</th>
                    <th class="px-6 py-3 text-left">Status</th>
                    <th class="px-6 py-3 text-left">Aksi</th>
                </tr>

            </thead>

            <tbody>

                @forelse($admins as $admin)

                    <tr class="border-t">

                        <td class="px-6 py-4">
                            {{ $admin->name }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $admin->email }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $admin->dinas?->nama_dinas }}
                        </td>

                        <td class="px-6 py-4">

                            @if($admin->is_active)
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

                            <div class="flex items-center gap-4">

                                <a
                                    href="{{ route('admin.edit', $admin) }}"
                                    class="text-blue-600 hover:text-blue-800"
                                >
                                    Edit
                                </a>

                                <form
                                    action="{{ route('admin.toggle-status', $admin) }}"
                                    method="POST"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        class="{{ $admin->is_active
                                            ? 'text-red-600 hover:text-red-800'
                                            : 'text-green-600 hover:text-green-800' }}"
                                    >
                                        {{ $admin->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="text-center py-10 text-gray-500">
                            Belum ada admin.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</x-layouts.admin>