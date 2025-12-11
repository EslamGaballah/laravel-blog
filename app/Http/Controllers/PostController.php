<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Comment;
use App\Models\PostImage;
use App\Traits\ImageUploadTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Throwable;

class PostController extends Controller
{
    use ImageUploadTrait;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::all();
        $categories = Category::all();
        $images = PostImage::all();

        return view('posts.index', compact('posts', 'categories', 'images'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $posts = new Post();
        $categories = Category::all();

         return view('posts.create', compact('posts', 'categories'));
    }
    

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'exists:categories,id',
            'image.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'image_alt.*'  => 'nullable|string|max:255'
        ]);

        // for one image
        //  if ($request->hasFile('image')) {
        //     $data['image'] = $this->uploadImage($request->file('image'), 'posts');
        // }
        //  $post = Post::create($data);

         DB::beginTransaction();

            try {
                // for one or multipale images
                //  create posts
                $post = Post::create([
                    'title' => $data['title'],
                    'content' => $data['content'],
                    'category_id' =>$data['category_id']
                ]);
                // create images
                if ($request->hasFile('image')) {
                    foreach ($request->file('image') as $index => $imageFile) {

                        $path = $this->uploadImage($imageFile, 'posts');

                        $image_alt = $request->image_alt[$index] ?? null;

                        // post_images table
                        PostImage::create([
                            'post_id'    => $post->id,
                            'image' => $path,
                            'image_alt'   => $image_alt,
                        ]);
                    }
                }
                DB::commit();

            } catch (Throwable $e) {
                    DB::rollBack();
                    throw $e;
            }

         return Redirect::route('posts.index')
        // return back()
            ->with('success', 'Post Created Successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        
         $comments = $post->comments()->whereNull('parent_id')->with( 'replies.user')->get();

        return view('posts.show', compact ('post','comments'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        $categories = Category::all();
         return view('posts.edit', compact ('post', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'exists:categories,id'
        ]);

        $data = $request->all();
          $post->update($data);

           
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();

        return Redirect::route('posts.index')
            ->with('success', 'Post Deleted!');

    }
}
