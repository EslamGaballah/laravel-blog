<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\PostImage;
use App\Traits\ImageUploadTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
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
        // $categories = Category::all();
        // $images = PostImage::all();

        return view('posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
            // policies
        //  $this->authorize('create', Post::class);

        // Gates
        if (Gate::denies('create-post') ) {
            abort(403, 'Unauthorized action: You cannot create posts.');
        }
        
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
                    'category_id' =>$data['category_id'],
                    'user_id' => Auth::id()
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
                    return back()->with('error', 'Failed to create post');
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
        $this->authorize('update', $post);

        $categories = Category::all();
         return view('posts.edit', compact ('post', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'exists:categories,id',
            'image.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'image_alt.*'  => 'nullable|string|max:255'
        ]);

         DB::beginTransaction();

            try {
                // for one or multipale images
                //  create posts
                $post->update([
                    'title' => $data['title'],
                    'content' => $data['content'],
                    'category_id' =>$data['category_id']
                ]);

                // update Images
                if ($request->hasFile('image')) {

                    // delete old images
                    $oldImages = $post->images;

                    if($oldImages){
                        foreach ($oldImages as $oldImage) {
                         $this->deleteImage($oldImage->image);
                        }
                        $post->images()->delete();
                    }

                    //  add new Images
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
                    return back()->with('error', 'Failed to update post');
            }

           return back()
            ->with('success', 'Post updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {

        //  $this->authorize('delete', $post);
          if (Gate::denies('delete', $post)) {
            return Redirect::route('posts.index')
                ->with('error', 'You are not authorized to delete this post.');
        }

         DB::beginTransaction();

        try {
            // Delete Images
            if ($post->images->isNotEmpty()) {
                foreach ($post->images as $image) {
                    $this->deleteImage($image->image);
                }
            // Delete image from database
            $post->images()->delete();
        }
        
        $post->delete();
        
        DB::commit();
        
    } catch (Throwable $e) {
        DB::rollBack();
        return Redirect::route('posts.index')
            ->with('error', 'Failed to delete post');
    }
        return Redirect::route('posts.index')
            ->with('success', 'Post Deleted!');

    }
}
