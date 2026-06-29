<x-layouts.admin title="Dashboard">

    <h1 class="text-2xl font-bold mb-6">
        Dashboard Super Admin
    </h1>

    <div class="grid grid-cols-4 gap-6">

        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-500">
                Total Dinas
            </h3>

            <p class="text-3xl font-bold">
                {{ $totalDinas }}
            </p>
        </div>

        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-500">
                Total Dataset
            </h3>

            <p class="text-3xl font-bold">
                {{ $totalDataset }}
            </p>
        </div>

        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-500">
                Pending Approval
            </h3>

            <p class="text-3xl font-bold">
                {{$pendingApproval}}
            </p>
        </div>

        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-500">
                Total Download
            </h3>

            <p class="text-3xl font-bold">
                {{$totalDownload}}
            </p>
        </div>

    </div>

</x-layouts.admin>