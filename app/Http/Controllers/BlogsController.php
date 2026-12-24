<?php

namespace App\Http\Controllers;

use App\Models\Blogs;
use App\Models\BlogRating;
use App\Models\BlogComment;
use Illuminate\Support\Str;
use App\Http\Requests\BlogRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class BlogsController extends Controller
{
    public function blog()
    {
        $blogs = Blogs::with(['user', 'images', 'comments'])
            ->where('active_status', 1)
            ->withCount(['ratings', 'comments'])
            ->orderBy('id', 'desc')
            ->paginate(15);
        $blogCount = Blogs::count();

        return view('users.blog', compact('blogs', 'blogCount'));
    }

    public function createBlogPage()
    {
        return view('users.createBlog');
    }

    public function createBlogPost(BlogRequest $request)
    {
        // Validate request
        // dd($request->all());
        // dd($request->file('blog_img'));

        $blog = Blogs::create([
            'user_id' => Auth::id(),
            'title'   => $request->input('title'),
            'content' => $request->input('content'),
        ]);

        if ($request->hasFile('blog_img')) {
            foreach ($request->file('blog_img') as $file) {
                $userId    = Auth::id();
                $uniqueId  = Str::uuid()->toString();
                $extension = $file->getClientOriginalExtension();

                $filename = "u{$userId}_{$uniqueId}.{$extension}";

                // Move file to public/images/blogImages
                $file->move(public_path('images/blogImages'), $filename);

                // Save relative path to DB (you need BlogImage model & relation set)
                $blog->images()->create([
                    'blog_image_url' => "images/blogImages/{$filename}",
                ]);
            }
        }

        return redirect()->back()->with('success', 'Upload Successful successfully!');
    }

    public function editBlogPage($id)
    {

        $blog = Blogs::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('users.edit_blogs', compact('blog'));
    }

    public function deleteBlog($id)
    {

        $blog = Blogs::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();
        $blog->delete();

        return back();
    }

    public function editBlogPost(Request $request, $id)
    {
        $blog = Blogs::where('id', $id)
            ->where('user_id', Auth::id()) // Only allow owner to edit
            ->firstOrFail();

        $blog->update([
            'title'   => $request->input('title'),
            'content' => $request->input('content'),
        ]);

        return back()->with('success', 'Blog updated successfully!');
    }

    public function toggleStar($id)
    {
        $blog = Blogs::with('ratings')->findOrFail($id);
        $userId = Auth::id();

        $existing = $blog->ratings->where('user_id', $userId)->first();

        if ($existing) {
            $existing->delete();
        } else {
            $blog->ratings()->create([
                'user_id' => $userId,
                'rating_status' => 1,
            ]);
        }

        $blog->blog_ratings = $blog->ratings()->count();
        $blog->save();

        return back()->with('success', $existing ? 'Star removed successfully!' : 'Star added successfully!');
    }

    public function addComment(Request $request, $blog_id)
    {
        $request->validate([
            'comment' => 'required|string|max:1000',
        ]);

        // Create comment
        BlogComment::create([
            'blog_id' => $blog_id,
            'user_id' => Auth::id(),
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Comment added successfully!');
    }


    public function admin_blog()
    {
        $blogs = Blogs::with(['user', 'images', 'comments'])
            ->withCount(['ratings', 'comments'])
            ->orderBy('id', 'desc')
            ->paginate(5);
        $blogCount = Blogs::count();
        return view('admin.adminBlog', compact('blogs', 'blogCount'));
    }

    public function admin_suspend_blog($id)
    {
        $blog = Blogs::findOrFail($id);
        $blog->active_status = 0;
        $blog->save();

        return back()->with('success', 'Upload Successful successfully!');
    }

    public function admin_unsuspend_blog($id)
    {
        $blog = Blogs::findOrFail($id);
        $blog->active_status = 1;
        $blog->save();
        return back()->with('success', 'Upload Successful successfully!');
    }
}
