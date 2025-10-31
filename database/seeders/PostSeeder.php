<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        
        if ($users->isEmpty()) {
            $this->command->warn('There are no users in the database. Run UserSeeder first.');
            return;
        }

        $posts = [
            [
                'title' => 'Bienvenido a nuestro blog',
                'content' => 'Este es el primer post de nuestro blog. ¡Bienvenidos todos los lectores! Aquí compartiremos contenido interesante sobre tecnología, desarrollo web y mucho más.',
                'user_id' => $users->first()->id,
            ],
            [
                'title' => 'Introducción a Laravel',
                'content' => 'Laravel es un framework de PHP elegante y con una sintaxis expresiva. Facilita tareas comunes como autenticación, enrutamiento, sesiones y caché.',
                'user_id' => $users->first()->id,
            ],
            [
                'title' => 'Gestión de permisos con Spatie',
                'content' => 'Spatie Laravel Permission proporciona una manera flexible de manejar roles y permisos en aplicaciones Laravel. Es fácil de usar y muy potente.',
                'user_id' => $users->count() > 1 ? $users->skip(1)->first()->id : $users->first()->id,
            ],
            [
                'title' => 'API REST con Laravel',
                'content' => 'Crear APIs RESTful con Laravel es sencillo y poderoso. Laravel Sanctum proporciona un sistema de autenticación ligero para SPAs y aplicaciones móviles.',
                'user_id' => $users->count() > 1 ? $users->skip(1)->first()->id : $users->first()->id,
            ],
            [
                'title' => 'React y TypeScript',
                'content' => 'React con TypeScript ofrece una experiencia de desarrollo robusta con tipado estático, lo que ayuda a prevenir errores y mejorar la mantenibilidad del código.',
                'user_id' => $users->count() > 2 ? $users->skip(2)->first()->id : $users->first()->id,
            ],
            [
                'title' => 'Ant Design para interfaces modernas',
                'content' => 'Ant Design es una biblioteca de componentes de React de nivel empresarial con docenas de componentes útiles para construir interfaces elegantes.',
                'user_id' => $users->count() > 2 ? $users->skip(2)->first()->id : $users->first()->id,
            ],
        ];

        foreach ($posts as $post) {
            Post::create($post);
        }

        $this->command->info('Successfully created sample posts.');
    }
}
