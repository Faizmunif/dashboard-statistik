<nav
    class="fixed
           top-0
           left-0
           right-0
           z-50
           bg-white/90
           backdrop-blur-md
           border-b
           border-gray-200
           shadow-sm
           transition-all
           duration-300"
>
    <div
        class="max-w-screen-2xl mx-auto px-8 h-20

        flex
        items-center
        justify-between"
    >

        {{-- Logo --}}

        <div class="flex items-center gap-4">

            <img
                src="{{ asset('images/logo.png') }}"
                class="h-10"
            >

            <div>

                <h1
                    class="font-bold
                    text-2xl"
                >

                    Satu Data Gresik

                </h1>

                <p
                    class="text-sm
                    text-gray-500"
                >

                    Pemerintah Kabupaten Gresik

                </p>

            </div>

        </div>

        <div class="hidden lg:flex items-center gap-8 text-gray-700 font-medium ml-auto">

            <a 
                href="{{ route('public.index') }}"
                class="{{ request()->routeIs('public.index') 
                    ? 'text-blue-600 font-semibold' 
                    : 'text-gray-700 hover:text-blue-600' }}"
            >
                Beranda
            </a>

            <a href="#" class="hover:text-blue-600 transition-colors">
                Dataset
            </a>

            <a href="#" class="hover:text-blue-600 transition-colors">
                Statistik
            </a>

            <a href="#" class="hover:text-blue-600 transition-colors">
                Tentang
            </a>

        </div>

        {{-- Tombol Login --}}
        <a
            href="{{ route('login') }}"
            class="bg-blue-600 hover:bg-blue-700 transition text-white px-6 py-3 rounded-xl ml-8"
        >
            Login
        </a>

    </div>

</nav>