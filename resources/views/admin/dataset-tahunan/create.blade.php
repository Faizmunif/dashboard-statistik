<x-layouts.admin-dinas title="Upload Data">

<div class="max-w-3xl">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            Upload Data Tahunan
        </h1>

        <p class="text-gray-500">
            Upload dataset berdasarkan template yang tersedia.
        </p>
    </div>

    @if(session('success'))
        <div class="mb-4 bg-green-100 text-green-700 p-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm p-6">

        <form
            action="{{ route('admin.upload-data.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            <div class="space-y-5">

                <div>
                    <label class="block mb-2 font-medium">
                        Dataset Template
                    </label>

                    <select
                        name="dataset_template_id"
                        class="w-full rounded-lg border-gray-300"
                        required
                    >
                        <option value="">
                            Pilih Dataset
                        </option>

                        @foreach($templates as $template)

                            <option
                                value="{{ $template->id }}"
                            >
                                {{ $template->nama_dataset }}
                            </option>

                        @endforeach

                    </select>
                </div>

                <div>
                    <label class="block mb-2 font-medium">
                        Tahun
                    </label>

                    <input
                        type="number"
                        name="tahun"
                        value="{{ old('tahun') }}"
                        min="2000"
                        max="{{ date('Y') }}"
                        class="w-full rounded-lg border-gray-300"
                        required
                    >

                    @error('tahun')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label class="block mb-2 font-medium">
                        File Excel
                    </label>

                    <input
                        type="file"
                        name="file_excel"
                        accept=".xlsx,.xls"
                        class="w-full"
                        required
                    >

                    @error('file_excel')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

            </div>

            <div class="mt-6">

                <button
                    type="submit"
                    class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700"
                >
                    Upload Dataset
                </button>

            </div>

        </form>

    </div>

</div>

</x-layouts.admin-dinas>