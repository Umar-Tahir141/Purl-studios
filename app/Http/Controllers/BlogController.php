<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Public blog: /blogs (paginated card grid) and /blog/{slug} (one post).
 * Posts are defined in config/blog.php; each body is a Blade partial in
 * resources/views/blog/posts/{slug}.blade.php - no database needed.
 */
class BlogController extends Controller
{
    public function index(Request $request)
    {
        $posts   = collect(config('blog.posts', []));
        $perPage = (int) config('blog.per_page', 9);
        $page    = max(1, (int) $request->query('page', 1));
        $last    = max(1, (int) ceil($posts->count() / $perPage));

        // /blogs?page=99 must not render an empty, indexable page.
        abort_if($page > $last, 404);

        $paginator = new LengthAwarePaginator(
            $posts->forPage($page, $perPage)->values(),
            $posts->count(),
            $perPage,
            $page,
            ['path' => route('blogs')]
        );

        return view('blog.index', ['posts' => $paginator]);
    }

    public function show(string $slug)
    {
        $posts = collect(config('blog.posts', []));
        $post  = $posts->firstWhere('slug', $slug);

        abort_unless($post && view()->exists('blog.posts.' . $slug), 404);

        // Up to 3 other posts for "Keep reading".
        $related = $posts->where('slug', '!=', $slug)->take(3)->values();

        return view('blog.show', compact('post', 'related'));
    }
}
