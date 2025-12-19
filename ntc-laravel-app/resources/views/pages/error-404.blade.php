@extends('layouts.app')

@section('header')
    @include('partials.header-inner', ['paginaActiva' => ''])
@endsection

@section('content')
    @include('pages.partials.error-404-content')
@endsection

{{-- Scripts adicionales cargados desde layout --}}
