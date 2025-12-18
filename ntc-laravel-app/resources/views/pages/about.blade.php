@extends('layouts.app')

@section('header')
    @include('partials.header-inner', ['paginaActiva' => 'about'])
@endsection

@section('content')
    @include('pages.partials.about-content')
@endsection

@push('scripts')
    <script src="js/custom-nav.js"></script>
@endpush
