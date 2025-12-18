@extends('layouts.app')

@section('header')
    @include('partials.header-inner', ['paginaActiva' => 'gallery'])
@endsection

@section('content')
    @include('pages.partials.gallery-content')
@endsection

@push('scripts')
    <script src="js/custom-nav.js"></script>
@endpush
