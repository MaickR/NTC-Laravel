@extends('layouts.app')

@section('header')
    @include('partials.header-inner', ['paginaActiva' => ''])
@endsection

@section('content')
    @include('pages.partials.error-404-content')
@endsection

@push('scripts')
    <script src="js/custom-nav.js"></script>
@endpush
