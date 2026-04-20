<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Jobs\SendEmailJob;
use App\Models\AboutUsUpperSetting;
use App\Models\Blog;
use App\Models\BlogFolder;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;

class PublicController extends Controller
{
    public function blogs()
    {
        // Don't cache Eloquent paginators (page-dependent + cache poisoning risk on schema/class changes).
        $blog_folders = BlogFolder::select('id', 'folder_name')->orderBy('folder_name')->get();
        $blogs = Blog::with(['BlogMedia' => function ($q) {
                $q->where('media_type', 'image')->select('id', 'blog_id', 'media');
            }])
            ->whereNull('folder_id')
            ->select('id', 'heading', 'folder_id', 'created_at')
            ->orderBy('id', 'desc')
            ->paginate(12);

        return view('public.blogs', compact('blogs', 'blog_folders'));
    }

    public function folderBlogs($folder_id)
    {
        $folder = BlogFolder::select('id', 'folder_name')->findOrFail($folder_id);
        $blogs = Blog::with(['BlogMedia' => function ($q) {
            $q->where('media_type', 'image')->select('id', 'blog_id', 'media');
        }])
        ->where('folder_id', $folder_id)
        ->select('id', 'heading', 'folder_id', 'created_at')
        ->orderBy('id', 'desc')
        ->paginate(12);

        return view('public.folder-blogs', compact('blogs', 'folder'));
    }

    public function blog($blog_id)
    {
        $blog = Blog::with('BlogMedia')->find($blog_id);
        if (! $blog) {
            return redirect('/blogs');
        }
        return view('public.blog', compact('blog'));
    }

    public function reviews()
    {
        // Real columns on `reviews`: id, image, comment, ratings, reviewer, profession, email, created_at
        $reviews = Review::select('id', 'reviewer', 'profession', 'ratings', 'comment', 'created_at')
            ->orderBy('id', 'desc')
            ->paginate(12);

        return view('public.reviews', compact('reviews'));
    }

    public function storeReview(Request $request)
    {
        $data = $request->validate([
            'reviewer' => 'required|string|max:120',
            'email' => 'required|email|max:160',
            'profession' => 'nullable|string|max:120',
            'ratings' => 'required|integer|between:1,5',
            'comment' => 'required|string|max:2000',
        ]);

        Review::create($data);

        return redirect('reviews')->with('success', 'Thanks! Your review has been submitted.');
    }

    public function aboutUs()
    {
        // about_us_upper_settings columns: heading, sub_heading, content, image, status — no `value` column.
        $heading = AboutUsUpperSetting::where('section', 'heading')->orderBy('id')->value('content');
        $cards = AboutUsUpperSetting::where('section', 'card')->where('status', 1)->orderBy('id', 'desc')->get();
        $team = AboutUsUpperSetting::where('section', 'member')->where('status', 1)->orderBy('id', 'desc')->get();

        return view('public.about-us', compact('heading', 'cards', 'team'));
    }

    public function contactUs()
    {
        return view('public.contact-us');
    }

    public function contactUsMail(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:80',
            'last_name' => 'required|string|max:80',
            'email' => 'required|email|max:160',
            'subject' => 'nullable|string|max:180',
            'message' => 'required|string|max:5000',
        ]);

        dispatch(new SendEmailJob($data, 'contact-us'));

        return redirect('contact-us')->with('message', 'Message has been sent successfully!');
    }

    public function privacyPolicy()
    {
        return view('public.privacy-policy');
    }
}
