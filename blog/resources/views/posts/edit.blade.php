{{-- Usamos el layout base --}}
@extends('layout')

{{-- Titulo de la pagina --}}
@section('title', 'Editar Post')

{{-- Contenido principal --}}
@section('content')

    <h1>Editar Post</h1>

    {{-- Formulario de edicion --}}
    <form action="{{ route('posts.update', $post) }}" method="POST">

        {{-- Token de seguridad --}}
        @csrf

        {{-- Simulamos el metodo PUT --}}
        @method('PUT')

        {{-- Campo título --}}
        <div>
            <label for="titulo">Título</label><br>
            <input type="text"
                   name="titulo"
                   id="titulo"
                   value="{{ $post->titulo }}"
                   required>
        </div>

        <br>

        {{-- Campo contenido --}}
        <div>
            <label for="contenido">Contenido</label><br>
            <textarea name="contenido"
                      id="contenido"
                      rows="5"
                      required>{{ $post->contenido }}</textarea>
        </div>

        <br>

        <button type="submit">Actualizar</button>

    </form>

    <br>

    {{-- Enlace para volver al listado --}}
    <a href="{{ route('posts.index') }}">Volver al listado</a>

@endsection
