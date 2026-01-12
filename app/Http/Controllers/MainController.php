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

        echo 'criar post...';

    }

    public function deletePost($id)
    {
        $post = Post::find($id);
        // gate


        if (Gate::denies('post.delete', $post)) {
            abort(403, 'Você não tem permissão para deletar este post.');
        }

        // deletar o post
        $post->delete();

        return redirect()->route('dashboard');
    }
}
