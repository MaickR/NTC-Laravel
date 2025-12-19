@extends('layouts.app')

@section('header')
    @include('partials.header-inner', ['paginaActiva' => 'login'])
@endsection

@section('content')
    @include('pages.partials.login-content')
@endsection

{{-- Scripts adicionales cargados desde layout --}}
