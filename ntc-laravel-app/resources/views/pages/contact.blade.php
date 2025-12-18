@extends('layouts.app')

@section('header')
    @include('partials.header-inner', ['paginaActiva' => 'contact'])
@endsection

@section('content')
    @include('pages.partials.contact-content')
@endsection

@push('scripts')
    <script src="js/custom-nav.js"></script>
@endpush
