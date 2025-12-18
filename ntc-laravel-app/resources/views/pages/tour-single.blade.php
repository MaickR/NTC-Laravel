@extends('layouts.app')

@section('header')
    @include('partials.header-inner', ['paginaActiva' => ''])
@endsection

@section('content')
    @include('pages.partials.tour-single-content')
@endsection

@push('scripts')
    <script src="js/custom-accordian.js"></script>
    <script src="js/custom-nav.js"></script>
@endpush
