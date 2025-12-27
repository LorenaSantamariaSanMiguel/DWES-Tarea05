{{-- Usamos el layout base --}}
@extends('layout')

{{-- Titulo de la pagina --}}
@section('title', 'Crear nuevo post')

{{-- Contenido principal --}}
@section('content')

    <h1>Crear nuevo post</h1>

    {{-- Mostrar errores de validacion --}}
    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Formulario --}}
    <form action="{{ route('posts.store') }}" method="POST">

        {{-- Token de seguridad obligatorio --}}
        @csrf

        {{-- Campo titulo --}}
        <div>
            <label for="titulo">Título</label><br>
            <input type="text" name="titulo" id="titulo" value="{{ old('titulo') }}">
        </div>

        <br>

        {{-- Campo contenido --}}
        <div>
            <label for="contenido">Contenido</label><br>
            <textarea name="contenido" id="contenido" rows="5">{{ old('contenido') }}</textarea>
        </div>

        <br>

        {{-- Botón de envio --}}
        <button type="submit">Guardar post</button>

    </form>

    <br>

    {{-- Enlace para volver al listado --}}
    <a href="{{ route('posts.index') }}">Volver al listado</a>

@endsection
