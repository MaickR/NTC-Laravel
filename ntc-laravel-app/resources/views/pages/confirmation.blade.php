@extends('layouts.app')

@section('header')
    @include('partials.header-inner', ['paginaActiva' => ''])
@endsection

@section('content')
    @include('pages.partials.confirmation-content')
@endsection

@push('scripts')
    <script src="js/custom-swiper.js"></script>
    <script src="js/custom-nav.js"></script>
@endpush
