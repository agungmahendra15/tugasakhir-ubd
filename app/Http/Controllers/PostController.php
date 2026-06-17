<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with(['user', 'tags'])->latest()->get();

        return view('index', compact('posts'));
    }

    public function detail(Post $post)
    {
        $post->load(['user', 'tags']);

        return view('detail', compact('post'));
    }

    public function edit(Post $post)
    {
        $post->load('tags');
        $users = User::orderBy('name')->get();
        $tags = Tag::orderBy('nama')->get();

        return view('edit', compact('post', 'users', 'tags'));
    }

    public function indexTable()
    {
        $posts = Post::with(['user', 'tags'])->latest()->get();

        return view('index_table', compact('posts'));
    }

    public function create()
    {
        $users = User::orderBy('name')->get();
        $tags = Tag::orderBy('nama')->get();

        return view('create', compact('users', 'tags'));
    }

    public function store(Request $request)
    {
        $post = Post::create([
            'user_id' => $request->user_id,
            'title' => $request->title,
            'content' => $request->content,
        ]);

        if ($request->tags) {
            $post->tags()->attach($request->tags);
        }

        return redirect()->route('posts.table')->with('success', 'Blog berhasil ditambahkan.');
    }



    public function update(Request $request, Post $post)
    {

        $post->update([
            'user_id' => $request->user_id,
            'title' => $request->title,
            'content' => $request->content,
        ]);

        $post->tags()->sync($request->tags ?? []);

        return redirect()->route('posts.table')->with('success', 'Blog berhasil diperbarui.');
    }

    public function destroy(Post $post)
    {
        $post->tags()->detach();
        $post->delete();

        return redirect()->route('posts.table')->with('success', 'Blog berhasil dihapus.');
    }

    public function pdf()
    {
        $posts = Post::all();

        $pdf = Pdf::loadView(
            'datapdf',
            compact('posts')
        );

        return $pdf->download(
            'laporan.pdf'
        );
    }
}
