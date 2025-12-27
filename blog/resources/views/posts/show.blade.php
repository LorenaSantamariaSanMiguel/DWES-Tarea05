{{-- Usamos el layout base --}}
@extends('layout')

{{-- Titulo de la página --}}
@section('title', $post->titulo)

{{-- Contenido principal --}}
@section('content')

    <h1>{{ $post->titulo }}</h1>

    <p>{{ $post->contenido }}</p>

    <hr>

    {{-- Enlaces de navegacion --}}
    <a href="{{ route('posts.edit', $post) }}">Editar</a> |
    <a href="{{ route('posts.index') }}">Volver al listado</a>

@endsection
