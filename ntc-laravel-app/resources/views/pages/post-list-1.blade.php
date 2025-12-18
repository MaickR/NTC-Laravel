@extends('layouts.app')

@section('header')
    @include('partials.header-inner', ['paginaActiva' => 'blog'])
@endsection

@section('content')
    @include('pages.partials.post-list-1-content')
@endsection

@push('scripts')
    <script src="js/custom-nav.js"></script>
@endpush
