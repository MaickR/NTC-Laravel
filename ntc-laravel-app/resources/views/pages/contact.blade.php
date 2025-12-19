@extends('layouts.app')

@section('header')
    @include('partials.header-inner', ['paginaActiva' => 'contact'])
@endsection

@section('content')
    @include('pages.partials.contact-content')
@endsection

{{-- Scripts adicionales cargados desde layout --}}
