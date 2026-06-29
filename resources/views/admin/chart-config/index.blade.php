<x-layouts.admin-dinas title="Konfigurasi Chart">

<h1 class="text-3xl font-bold mb-8">

    Konfigurasi Chart

</h1>

<div class="bg-white rounded-xl shadow overflow-hidden">

    <table class="min-w-full">

        <thead class="bg-gray-100">

            <tr>

                <th class="px-6 py-3 text-left">

                    Dataset

                </th>

                <th class="px-6 py-3 text-left">

                    Status

                </th>

                <th class="px-6 py-3 text-center">

                    Aksi

                </th>

            </tr>

        </thead>

        <tbody>

            @foreach($templates as $template)

                <tr class="border-t">

                    <td class="px-6 py-4">

                        {{ $template->nama_dataset }}

                    </td>

                    <td class="px-6 py-4">

                        @if($template->chartConfigs->count())

                            <span class="text-green-600 font-medium">

                                Sudah dikonfigurasi

                            </span>

                        @else

                            <span class="text-red-600 font-medium">

                                Belum dikonfigurasi

                            </span>

                        @endif

                    </td>

                    <td class="px-6 py-4 text-center">

                        @if($template->chartConfigs->count())

                            <a
                            href="{{ route('admin.chart-config.edit', $template->chartConfigs->first()) }}"
                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">
                            Edit</a>

                        @else

                            <a
                            href="{{ route('admin.chart-config.create',$template) }}"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                            Konfigurasi</a>

                        @endif

                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>

</div>

</x-layouts.admin-dinas>