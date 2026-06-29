<x-layouts.admin-dinas title="Konfigurasi Chart">

    <h1 class="text-3xl font-bold mb-8">
        Edit Konfigurasi Chart
    </h1>

    <div class="bg-white rounded-xl shadow p-8">

        <h2 class="text-xl font-semibold mb-6">
            {{ $chartConfig->template->nama_dataset }}
        </h2>

        <form
            action="{{ route('admin.chart-config.update', $chartConfig) }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <input
                type="hidden"
                name="dataset_template_id"
                value="{{ $chartConfig->dataset_template_id }}"
            >

            {{-- Judul Chart --}}
            <div class="mb-5">

                <label class="block mb-2 font-medium">
                    Judul Chart
                </label>

                <input
                    type="text"
                    name="judul_chart"
                    value="{{ old('judul_chart', $chartConfig->judul_chart) }}"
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
                    required
                >

                    <option
                        value="bar"
                        @selected(old('chart_type', $chartConfig->chart_type) == 'bar')
                    >
                        Bar
                    </option>

                    <option
                        value="line"
                        @selected(old('chart_type', $chartConfig->chart_type) == 'line')
                    >
                        Line
                    </option>

                    <option
                        value="pie"
                        @selected(old('chart_type', $chartConfig->chart_type) == 'pie')
                    >
                        Pie
                    </option>

                    <option
                        value="area"
                        @selected(old('chart_type', $chartConfig->chart_type) == 'area')
                    >
                        Area
                    </option>

                    <option
                        value="doughnut"
                        @selected(old('chart_type', $chartConfig->chart_type) == 'doughnut')
                    >
                        Doughnut
                    </option>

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
                    required
                >

                    @foreach($columns as $column)

                        <option
                            value="{{ $column['key'] }}"
                            @selected(
                                old(
                                    'sumbu_x',
                                    $chartConfig->sumbu_x
                                ) == $column['key']
                            )
                        >
                            {{ $column['label'] }}
                        </option>

                    @endforeach

                </select>

            </div>

            {{-- Sumbu Y --}}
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
                                @checked(
                                    in_array(
                                        $column['key'],
                                        old(
                                            'sumbu_y',
                                            $chartConfig->sumbu_y ?? []
                                        )
                                    )
                                )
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
                            @checked(
                                old(
                                    'position',
                                    $chartConfig->position
                                ) == 'left'
                            )
                            required
                        >

                        Kiri

                    </label>

                    <label class="flex items-center gap-2">

                        <input
                            type="radio"
                            name="position"
                            value="right"
                            @checked(
                                old(
                                    'position',
                                    $chartConfig->position
                                ) == 'right'
                            )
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
                        @checked(
                            old(
                                'is_active',
                                $chartConfig->is_active ?? true
                            )
                        )
                    >

                    Aktifkan Chart

                </label>

            </div>

            {{-- Tombol --}}
            <div class="flex justify-end gap-3">

                <a
                    href="{{ route('admin.chart-config.index') }}"
                    class="px-6 py-2 rounded-lg border hover:bg-gray-100"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg"
                >
                    Update Konfigurasi
                </button>

            </div>

        </form>

    </div>

</x-layouts.admin-dinas>