<section class="py-20 bg-white">

    <div class="max-w-screen-2xl mx-auto px-8">

        <div class="mb-10">

            <p class="text-blue-600 font-semibold">
                Statistik
            </p>

            <h2 class="text-4xl font-bold mt-2">
                Dinas dengan Dataset Terbanyak
            </h2>

            <p class="text-gray-500 mt-3">
                Perangkat daerah yang paling aktif mempublikasikan dataset.
            </p>

        </div>

        <div
            class="bg-gray-50
            rounded-3xl
            shadow-sm
            border
            border-gray-100
            overflow-hidden"
        >

            @foreach($topDinas as $index => $item)

                <div
                    class="flex
                    justify-between
                    items-center
                    px-8
                    py-6
                    border-b
                    last:border-none
                    hover:bg-white
                    transition"
                >

                    <div class="flex items-center gap-5">

                        <div
                            class="w-12
                            h-12
                            rounded-full
                            bg-blue-600
                            text-white
                            flex
                            items-center
                            justify-center
                            font-bold"
                        >

                            {{ $index + 1 }}

                        </div>

                        <div>

                            <h3
                                class="font-semibold
                                text-xl"
                            >

                                {{ $item->nama_dinas }}

                            </h3>

                        </div>

                    </div>

                    <span
                        class="bg-blue-100
                        text-blue-700
                        px-4
                        py-2
                        rounded-full
                        font-semibold"
                    >

                        {{ $item->total_dataset }}

                        Dataset

                    </span>

                </div>

            @endforeach

        </div>

    </div>

</section>