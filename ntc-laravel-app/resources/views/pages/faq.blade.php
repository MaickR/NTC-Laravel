@extends('layouts.app')

@section('header')
    @include('partials.header-inner', ['paginaActiva' => 'faq'])
@endsection

@section('content')
    @include('pages.partials.faq-content')
@endsection

@push('scripts')
    <script src="js/custom-nav.js"></script>
    <script src="js/custom-accordian.js"></script>
@endpush
