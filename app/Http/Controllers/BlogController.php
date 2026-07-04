<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::all();

        return view('index', compact('blogs'));
    }

    public function blog_list()
    {
        $blogs = Blog::all();
        return view('blog_list', ['blogs' => $blogs]);
    }

    public function blog_create()
    {
        return view('blog_create');
    }

    public function blog_store(Request $request)
    {

        Blog::create($request->all());

        return redirect()->route('blog_list');
    }

    public function blog_edit($id)
    {
        $blog = Blog::findOrFail($id);
        return view('blog_edit', compact('blog'));
    }

    public function blog_update(Request $request, $id)
    {
        $blog = Blog::findOrFail($id);

        $blog->update($request->all());

        return redirect()->route('blog_list')->with('success', 'Blog updated successfully!');
    }

    public function blog_destroy($id)
    {
        $blog = Blog::findOrFail($id);
        $blog->delete();

        return redirect()->route('blog_list')->with('success', 'Blog deleted successfully!');
    }
}
