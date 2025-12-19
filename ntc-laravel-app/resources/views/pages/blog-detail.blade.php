@extends('layouts.app')

@section('header')
    @include('partials.header-inner', ['paginaActiva' => 'blog'])
@endsection

@section('content')
    @include('pages.partials.blog-detail-content')
@endsection

{{-- Scripts adicionales cargados desde layout --}}
