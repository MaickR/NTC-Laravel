@extends('layouts.app')

@section('header')
    @include('partials.header-inner', ['paginaActiva' => 'about'])
@endsection

@section('content')
    @include('pages.partials.about-content')
@endsection

{{-- Scripts adicionales cargados desde layout --}}
