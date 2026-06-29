<section
    id="dataset"
    class="py-20 bg-gray-50"
>

<div class="max-w-screen-2xl mx-auto px-8">

    <div class="flex justify-between items-center mb-10">

        <div>

            <h2 class="text-4xl font-bold">

                Dataset Satu Data Gresik

            </h2>

            <p class="text-gray-500 mt-2">

                @if(request()->filled('keyword') || request()->filled('dinas'))

                <p class="text-gray-500 mt-2">

                    Ditemukan

                    <b>{{ $datasets->total() }}</b>

                    dataset

                    @if(request('keyword'))

                        untuk kata kunci

                        <b>"{{ request('keyword') }}"</b>

                    @endif

                </p>

                @else

                <p class="text-gray-500 mt-2">

                    Menampilkan seluruh dataset publik

                </p>

                @endif

            </p>

        </div>

    </div>

    <div class="grid lg:grid-cols-3 gap-8">

        @forelse($datasets as $dataset)

            <div
                class="bg-white
                rounded-2xl
                shadow-md
                hover:shadow-xl
                transition
                p-7"
            >

                <span
                    class="inline-block
                    px-3
                    py-1
                    rounded-full
                    bg-blue-100
                    text-blue-700
                    text-sm"
                >
                    {{ $dataset->template->dinas->nama_dinas }}
                </span>

                <h3
                    class="font-bold
                    text-2xl
                    mt-5"
                >

                    {{ $dataset->template->nama_dataset }}

                </h3>

                <p
                    class="text-gray-500
                    mt-4"
                >

                    {{ Str::limit($dataset->template->deskripsi,120) }}

                </p>

                <div
                    class="flex
                    justify-between
                    items-center
                    mt-8"
                >

                    <span
                        class="text-sm
                        text-gray-500"
                    >

                        Tahun

                        <b>

                            {{ $dataset->tahun }}

                        </b>

                    </span>

                    <a
                        href="{{route('public.dataset.show',$dataset)}}"
                        class="text-blue-600
                        font-semibold"
                    >

                        Detail →

                    </a>

                </div>

            </div>

            @empty

            <div class="col-span-3">

                <div
                    class="bg-white
                    rounded-3xl
                    shadow
                    border
                    border-gray-200
                    py-20
                    px-8
                    text-center"
                >

                    <div class="text-6xl mb-5">
                        🔍
                    </div>

                    <h3
                        class="text-3xl
                        font-bold
                        text-gray-800"
                    >
                        Dataset tidak ditemukan
                    </h3>

                    <p
                        class="text-gray-500
                        mt-4
                        max-w-xl
                        mx-auto"
                    >

                        Tidak ada dataset yang sesuai dengan pencarian Anda.

                        @if(request('keyword'))

                            <br><br>

                            Kata kunci:

                            <b>"{{ request('keyword') }}"</b>

                        @endif

                    </p>

                    <a
                        href="{{ route('public.index') }}"
                        class="inline-block
                            mt-8
                            bg-blue-600
                            hover:bg-blue-700
                            text-white
                            px-6
                            py-3
                            rounded-xl
                            transition"
                    >

                        Tampilkan Semua Dataset

                    </a>

                </div>

            </div>

            @endempty

    </div>

    <div class="mt-12">

        {{ $datasets->links() }}

    </div>

</div>

</section>