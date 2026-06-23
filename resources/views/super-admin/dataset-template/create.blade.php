<x-layouts.admin title="Buat Dataset Template">

<h1 class="text-xl font-bold mb-4">Buat Dataset Template</h1>

<form method="POST" action="{{ route('dataset-template.store') }}">
    @csrf

    {{-- Nama Dataset --}}
    <div class="mb-3">
        <label>Nama Dataset</label>
        <input type="text" name="nama_dataset" class="w-full border p-2">
    </div>

    <div class="mb-3">  
        <label>Deskripsi</label>
        <textarea name="deskripsi" class="w-full border p-2"></textarea>
    </div>

    <div class="mb-3">
        <label>Sumber Data</label>
        <input type="text" name="sumber_data" class="w-full border p-2">
    </div>

    {{-- Dinas --}}
    <div class="mb-3">
        <label>Dinas</label>
        <select name="dinas_id" class="w-full border p-2">
            @foreach($dinas as $d)
                <option value="{{ $d->id }}">
                    {{ $d->nama_dinas }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Kolom Builder --}}
    <h3 class="font-bold mt-4 mb-2">Kolom Dataset</h3>

    <div id="columns-wrapper"></div>

    <button type="button"
        onclick="addColumn()"
        class="bg-gray-200 px-3 py-1 rounded mb-3">
        + Tambah Kolom
    </button>
    <script>
    document.querySelector('form').addEventListener('submit', function(e) {

        let count = document.querySelectorAll('#columns-wrapper > div').length;

        if (count < 2) {
            e.preventDefault();
            alert('Minimal harus ada 2 kolom dataset');
        }

    });
    </script>
    {{-- Submit --}}
    <div>
        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Simpan
        </button>
    </div>
</form>

<script>
function addColumn() {
    let wrapper = document.getElementById('columns-wrapper');

    let index = wrapper.children.length;

    wrapper.insertAdjacentHTML('beforeend', `
        <div class="border p-3 mb-2">

            <input type="text"
                name="kolom_template[${index}][label]"
                placeholder="Label Kolom"
                class="w-full mb-1 border p-2">

            <input type="text"
                name="kolom_template[${index}][key]"
                placeholder="Key (contoh: jumlah_siswa)"
                class="w-full mb-1 border p-2">

            <select name="kolom_template[${index}][type]"
                class="w-full border p-2">

                <option value="string">String</option>
                <option value="integer">Integer</option>
                <option value="decimal">Decimal</option>
                <option value="year">Year</option>
                <option value="date">Date</option>
                <option value="boolean">Boolean</option>

            </select>

        </div>
    `);
}
</script>

</x-layouts.admin>