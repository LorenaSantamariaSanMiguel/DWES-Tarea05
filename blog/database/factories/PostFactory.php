<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;


 // Factory del modelo Post. Sirve para generar datos falsos (de prueba) para la tabla posts usando la libreria Faker

class PostFactory extends Factory
{

    // Define como es un Post "falso".  Este metodo se ejecuta cada vez que se crea un Post con la factory
    public function definition(): array
    {
        return [

            // Campo titulo: faker->sentence() genera una frase corta aleatoria que simula el titulo de un post
            'titulo' => $this->faker->sentence(),

            // Campo contenido: faker->paragraph(5) genera un texto con 5 frases que simula el contenido del post
            'contenido' => $this->faker->paragraph(5),

        ];
    }
}
