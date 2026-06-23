<x-layouts.admin title="Tambah Dinas">

    <div class="max-w-3xl">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                Tambah Dinas
            </h1>

            <p class="text-gray-500">
                Tambahkan dinas baru ke dalam sistem.
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">

            <form action="{{ route('dinas.store') }}" method="POST">

                @csrf

                <div class="mb-5">

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Dinas
                    </label>

                    <input
                        type="text"
                        name="nama_dinas"
                        value="{{ old('nama_dinas') }}"
                        class="w-full rounded-lg border-gray-300"
                        required
                    >

                    @error('nama_dinas')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <div class="mb-5">

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Deskripsi
                    </label>

                    <textarea
                        name="deskripsi"
                        rows="4"
                        class="w-full rounded-lg border-gray-300"
                    >{{ old('deskripsi') }}</textarea>

                    @error('deskripsi')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <div class="mb-6">

                    <label class="inline-flex items-center gap-2">

                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            checked
                            class="rounded border-gray-300"
                        >

                        <span class="text-sm text-gray-700">
                            Aktif
                        </span>

                    </label>

                </div>

                <div class="flex gap-3">

                    <a
                        href="{{ route('dinas.index') }}"
                        class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700"
                    >
                        Simpan
                    </button>

                </div>

            </form>

        </div>

    </div>

</x-layouts.admin>