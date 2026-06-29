<div class="relative -mt-14 z-20">

    <div
        class="max-w-screen-xl
        mx-auto
        px-8"
    >

        <div
            class="bg-white
            rounded-3xl
            shadow-2xl
            p-8
            border
            border-gray-100"
        >

            <h2
                class="text-2xl
                font-bold
                text-gray-800
                mb-6"
            >
                Cari Dataset
            </h2>

            <form
                action="{{ route('public.index') }}"
                method="GET"
            >

                <div class="grid lg:grid-cols-12 gap-4">

                    {{-- Keyword --}}
                    <div class="lg:col-span-5">

                        <input
                            type="text"
                            name="keyword"
                            value="{{ request('keyword') }}"
                            placeholder="Cari nama dataset..."
                            class="w-full
                                   rounded-xl
                                   border
                                   border-gray-300
                                   px-5
                                   py-4
                                   focus:ring-2
                                   focus:ring-blue-500"
                        >

                    </div>

                    {{-- Dinas --}}
                    <div class="lg:col-span-4">

                        <select
                            name="dinas"
                            class="w-full
                                   rounded-xl
                                   border
                                   border-gray-300
                                   px-5
                                   py-4
                                   focus:ring-2
                                   focus:ring-blue-500"
                        >
                            <option value="">
                                Semua Dinas
                            </option>

                            @foreach($dinas as $item)

                                <option
                                    value="{{ $item->id }}"
                                    @selected(request('dinas') == $item->id)
                                >
                                    {{ $item->nama_dinas }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    {{-- Button --}}
                    <div class="lg:col-span-3">

                        <button
                            type="submit"
                            class="w-full
                                   bg-blue-600
                                   hover:bg-blue-700
                                   text-white
                                   rounded-xl
                                   py-4
                                   font-semibold
                                   transition"
                        >
                            Cari Dataset
                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>