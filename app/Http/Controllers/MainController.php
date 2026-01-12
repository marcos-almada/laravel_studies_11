<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

        return view('create-post');

    }

    public function storePost(Request $request)
    {
        // gate
        if (Gate::denies('post.create')) {
            abort(403, 'Você não tem permissão para criar um post.');
        }

        // validar os dados do form
        $request->validate([
            'title' => 'required|min:3|max:100',
            'content' => 'required|min:3|max:1000',
        ],
        [
            'title.required' => 'O título é obrigatório.',
            'title.min' => 'O título deve ter no mínimo 3 caracteres.',
            'title.max' => 'O título deve ter no máximo 100 caracteres.',
            'content.required' => 'O conteúdo é obrigatório.',
            'content.min' => 'O conteúdo deve ter no mínimo 3 caracteres.',
            'content.max' => 'O conteúdo deve ter no máximo 1000 caracteres.',
        ]);

        // criar o post
        // $post = new Post();
        // $post->title = $validated['title'];
        // $post->content = $validated['content'];
        // $post->user_id = $request->user()->id;
        // $post->save();
        Post::create([
            'title' => $request->title,
            'content' => $request->content,
            'user_id' => Auth::user()->id,
        ]);



        return redirect()->route('dashboard');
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
