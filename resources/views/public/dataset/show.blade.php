@extends('public.layouts.app')

@section('content')

@include('public.partials.navbar')

<div class="max-w-screen-2xl mx-auto py-14 px-8">

    <h1 class="text-4xl font-bold">

        {{ $datasetTahunan->template->nama_dataset }}

    </h1>

    <p class="mt-4 text-gray-600">

        {{ $datasetTahunan->template->deskripsi }}

    </p>

</div>

@endsection