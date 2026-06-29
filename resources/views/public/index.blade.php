@extends('public.layouts.app')

@section('content')

    @include('public.partials.navbar')

    <div class="pt-20">

        @include('public.partials.hero')

        @include('public.partials.search')

        @include('public.partials.dataset')

        @include('public.partials.last-dataset')

        @include('public.partials.top-dinas')
    </div>


@endsection