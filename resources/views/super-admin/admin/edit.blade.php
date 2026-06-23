<x-layouts.admin title="Edit Admin">

    <div class="max-w-3xl">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                Edit Admin
            </h1>

            <p class="text-gray-500">
                Edit akun admin untuk dinas terkait.
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">

            <form action="{{ route('admin.update', $admin) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-5">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Admin
                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name', $admin->name) }}"
                            class="w-full rounded-lg border-gray-300"
                            required
                        >

                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            value="{{ old('email', $admin->email) }}"
                            class="w-full rounded-lg border-gray-300"
                            required
                        >

                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Dinas
                        </label>

                        <select
                            name="dinas_id"
                            class="w-full rounded-lg border-gray-300"
                            required
                        >
                            <option value="">
                                Pilih Dinas
                            </option>

                            @foreach($dinas as $item)

                                <option
                                    value="{{ $item->id }}"
                                    {{ old('dinas_id', $admin->dinas_id) == $item->id ? 'selected' : '' }}
                                >
                                    {{ $item->nama_dinas }}
                                </option>

                            @endforeach

                        </select>

                        @error('dinas_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            class="w-full rounded-lg border-gray-300"
                        >
                        <p class="mt-1 text-sm text-gray-500">
                            Kosongkan jika tidak ingin mengubah password.
                        </p>

                        @error('password')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Konfirmasi Password
                        </label>

                        <input
                            type="password"
                            name="password_confirmation"
                            class="w-full rounded-lg border-gray-300"
                        >
                        <p class="mt-1 text-sm text-gray-500">
                            Kosongkan jika tidak ingin mengubah password.
                        </p>
                    </div>

                </div>

                <div class="flex gap-3 mt-6">

                    <a
                        href="{{ route('admin.index') }}"
                        class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700"
                    >
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </div>

</x-layouts.admin>