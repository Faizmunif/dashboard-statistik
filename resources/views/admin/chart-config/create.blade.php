<x-layouts.admin-dinas title="Konfigurasi Chart">

    <h1 class="text-3xl font-bold mb-8">
        Konfigurasi Chart
    </h1>

    <div class="bg-white rounded-xl shadow p-8">

        <h2 class="text-xl font-semibold mb-6">
            {{ $datasetTemplate->nama_dataset }}
        </h2>

        <form
            action="{{ route('admin.chart-config.store') }}"
            method="POST"
        >
            @csrf

            <input
                type="hidden"
                name="dataset_template_id"
                value="{{ $datasetTemplate->id }}"
            >

            {{-- Judul Chart --}}
            <div class="mb-5">

                <label class="block mb-2 font-medium">
                    Judul Chart
                </label>

                <input
                    type="text"
                    name="judul_chart"
                    value="{{ old('judul_chart') }}"
                    class="w-full border rounded-lg px-4 py-2"
                    required
                >

                @error('judul_chart')
                    <p class="text-red-500 text-sm mt-1">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            {{-- Jenis Chart --}}
            <div class="mb-5">

                <label class="block mb-2 font-medium">
                    Jenis Chart
                </label>

                <select
                    name="chart_type"
                    class="w-full border rounded-lg px-4 py-2"
                >

                    <option value="bar">Bar</option>
                    <option value="line">Line</option>
                    <option value="pie">Pie</option>
                    <option value="area">Area</option>
                    <option value="doughnut">Doughnut</option>

                </select>

            </div>

            {{-- Sumbu X --}}
            <div class="mb-5">

                <label class="block mb-2 font-medium">
                    Sumbu X
                </label>

                <select
                    name="sumbu_x"
                    class="w-full border rounded-lg px-4 py-2"
                >

                    @foreach($columns as $column)

                        <option
                            value="{{ $column['key'] }}"
                        >
                            {{ $column['label'] }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-5">

                <label class="block mb-2 font-medium">
                    Sumbu Y
                </label>

                <div class="grid grid-cols-2 gap-3">

                    @foreach($columns as $column)

                        <label
                            class="flex items-center gap-2 border rounded-lg px-3 py-2 hover:bg-gray-50"
                        >

                            <input
                                type="checkbox"
                                name="sumbu_y[]"
                                value="{{ $column['key'] }}"
                            >

                            {{ $column['label'] }}

                        </label>

                    @endforeach

                </div>

                @error('sumbu_y')
                    <p class="text-red-500 text-sm mt-2">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            {{-- Posisi --}}
            <div class="mb-5">

                <label class="block mb-2 font-medium">
                    Posisi Chart
                </label>

                <div class="flex gap-8">

                    <label class="flex items-center gap-2">

                        <input
                            type="radio"
                            name="position"
                            value="left"
                            checked
                        >

                        Kiri

                    </label>

                    <label class="flex items-center gap-2">

                        <input
                            type="radio"
                            name="position"
                            value="right"
                        >

                        Kanan

                    </label>

                </div>

            </div>

            {{-- Status --}}
            <div class="mb-8">

                <label class="flex items-center gap-2">

                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        checked
                    >

                    Aktifkan Chart

                </label>

            </div>

            {{-- Tombol --}}
            <div class="flex justify-end gap-3">

                <a
                    href="{{ route('admin.chart-config.index') }}"
                    class="px-6 py-2 rounded-lg border"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg"
                >
                    Simpan Konfigurasi
                </button>

            </div>

        </form>

    </div>

</x-layouts.admin-dinas>