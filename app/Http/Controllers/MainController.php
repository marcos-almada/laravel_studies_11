<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MainController extends Controller
{
    //
    public function index(): View
    {
        // buscar os dados dos postes e do user que criou os postes
        $posts = Post::with('user')->get();


        return view('dashboard', [
            'posts' => $posts
        ]);
    }

    public function createPost(Request $request)
    {
        // gate
        if (Gate::denies('post.create')) {
            abort(403, 'Você não tem permissão para criar um post.');
        }

        echo 'verificando permissão para criar post...';

    }

    public function deletePost(Request $request, Post $post)
    {
        // gate


        if (Gate::denies('post.delete')) {
            abort(403, 'Você não tem permissão para deletar este post.');
        }

        echo 'verificando permissão para deletar post...';

    }
}
