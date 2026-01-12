<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $posts = [
            [
                'user_id' => 1,
                'title' => 'Primeiro Poste Do Administrador',
                'content' => 'Este é o primeiro poste do administrador. Seja bem-vindo ao nosso blog!'
            ],
            [
                'user_id' => 1,
                'title' => 'nota Importante do Administrador',
                'content' => 'Todos os usuários devem atualizar suas senhas regularmente para garantir a segurança de suas contas.'
            ],
            [
                'user_id' => 2,
                'title' => 'Olá a Todos, Boa Tarde!',
                'content' => 'Oii, Meu nome é João e estou muito feliz em fazer parte desta comunidade.'
            ],
            [
                'user_id' => 1,
                'title' => 'Bem vindo joão',
                'content' => 'Bem vindo joão! Estamos felizes em tê-lo conosco.'
            ],
            [
                'user_id' => 2,
                'title' => 'muito obrigado!',
                'content' => 'Obrigado! Estou ansioso para contribuir e aprender com todos vocês.'
            ]
        ];

        DB::table('posts')->insert($posts);
    }
}
