<section class="py-20 bg-gray-50">

    <div class="max-w-screen-2xl mx-auto px-8">

        <div class="flex justify-between items-end mb-10">

            <div>

                <p class="text-blue-600 font-semibold">
                    Dataset
                </p>

                <h2 class="text-4xl font-bold mt-2">
                    Dataset Terbaru
                </h2>

                <p class="text-gray-500 mt-3">
                    Dataset yang baru dipublikasikan oleh perangkat daerah.
                </p>

            </div>

        </div>

        <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-8">

            @foreach($latestDatasets as $dataset)

                <div
                    class="bg-white rounded-2xl shadow-sm border border-gray-100
                    hover:shadow-xl hover:-translate-y-1
                    transition duration-300 p-7"
                >

                    <span
                        class="inline-block
                        bg-blue-100
                        text-blue-700
                        text-sm
                        px-3
                        py-1
                        rounded-full"
                    >
                        {{ $dataset->template->dinas->nama_dinas }}
                    </span>

                    <h3 class="text-2xl font-bold mt-5 leading-snug">

                        {{ $dataset->template->nama_dataset }}

                    </h3>

                    <p class="text-gray-500 mt-4 line-clamp-3">

                        {{ $dataset->template->deskripsi }}

                    </p>

                    <div
                        class="mt-8
                        flex
                        justify-between
                        items-center"
                    >

                        <span class="text-gray-400">

                            {{ $dataset->tahun }}

                        </span>

                        <a
                            href="#"
                            class="text-blue-600 font-semibold hover:underline"
                        >
                            Detail →
                        </a>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</section>