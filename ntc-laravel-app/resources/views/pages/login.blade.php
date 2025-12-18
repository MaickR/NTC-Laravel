@extends('layouts.app')

@section('header')
    @include('partials.header-inner', ['paginaActiva' => 'login'])
@endsection

@section('content')
    @include('pages.partials.login-content')
@endsection

@push('scripts')
    <script src="js/custom-nav.js"></script>
@endpush
