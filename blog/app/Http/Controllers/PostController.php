<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * LISTAR POST
     */
    public function index()
    {
        /**obtiene los post ordenados del mas reciente al mas antiguo y
         * los divide en paginas de 7 elementos
         */
        $posts = Post::latest()->paginate(7); //7 post por pagina
        //envia los post a la vista posts/index.blade-php
        return view('posts.index', compact('posts'));
    }

    /**
     * MOSTRAR FORMULARIO DE CREACION
     */
    public function create()
    {
        //muestra el formulario para crear un nuevo post
        return view('posts.create');
    }

    /**
     * GUARDAR POST
     */
    public function store(Request $request)
    {
        //valida los datos del formulario
        $request->validate([
            'titulo' => 'required|max:255',
            'contenido' => 'required',
        ]);

        //crea un nuevo post en la base de datos
        Post::create($request->all());

        //redirige al listado de post con un mensaje de exito
        return redirect()
            ->route('posts.index')
            ->with('success', 'Post creado exitosamente');
    }

    /**
     * MOSTRAR UN POST CONCRETO
     */
    public function show(Post $post)
    {
        //muestra un unico post
        return view('posts.show', compact('post'));
    }

    /**
     * MOSTRAR EL FORMULARIO DE EDICION
     */
    public function edit(Post $post)
    {
        //muestra el formulario para editar un post existente
        return view('posts.edit', compact('post'));
    }

    /**
     * ACTUALIZAR UN POST
     */
    public function update(Request $request, Post $post)
    {
        //valida los datos actualizados
        $request->validate([
            'titulo' => 'required|max:255',
            'contenido' => 'required',
        ]);

        //actualiza el post en la base de datos
        $post->update($request->all());

        //redirige al listado con mensaje de exito
        return redirect()
            ->route('posts.index')
            ->with('success', 'Post actualizado exitosamente');
    }

    /**
     * ELIMINAR UN POST
     */
    public function destroy(Post $post)
    {
        //elimina el post de la base de datos
        $post->delete();

        //redirige al listado con mensaje de exito
        return redirect()
            ->route('posts.index')
            ->with('success', 'Post eliminado exitosamente');
    }
}
