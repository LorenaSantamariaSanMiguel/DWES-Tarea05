{{-- Usamos el layout base --}}
@extends('layout')

{{-- Titulo de la página --}}
@section('title', 'Listado de Posts')

{{-- Contenido principal --}}
@section('content')

    <h1>Listado de Posts</h1>

    <!-- Enlace para crear un nuevo post -->
    <a href="{{ route('posts.create') }}">Crear nuevo post</a>

    <hr>

    <!-- Listado de posts -->
    <ul>
        @foreach ($posts as $post)
            <li>
                <!-- Título del post -->
                <strong>{{ $post->titulo }}</strong>

                <!-- Enlaces -->
                <a href="{{ route('posts.show', $post) }}">Ver</a>
                <a href="{{ route('posts.edit', $post) }}">Editar</a>

                <!-- Formulario para eliminar -->
                <form action="{{ route('posts.destroy', $post) }}"
                      method="POST"
                      style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Eliminar</button>
                </form>
            </li>
        @endforeach
    </ul>

    <!-- Mostrar enlaces de paginacion -->
    {{ $posts->links() }}

@endsection
