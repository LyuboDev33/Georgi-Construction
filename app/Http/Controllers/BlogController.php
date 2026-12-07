<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BlogController extends Controller
{
    /** Return the view on the Front end */
    public function blog(): View
    {
        $blogs = Blog::orderBy('id', 'desc')->get();

        return view('Frontend.blog.index', [
            'blogs' => $blogs,
        ]);
    }

    /** Show an article on the front end
     * @param string $article_slug
     * @return View
     */
    public function article($article_slug)
    {
        $article = Blog::where('blog_slug', $article_slug)->first();

        if (!$article) {
            return view('404');
        }

        return view('Frontend.blog.show', [
            'article' => $article,
        ]);
    }

    /** Return the Dashboard Index view */
    public function index()
    {
        $blogs = Blog::orderBy('id', 'desc')->get();

        return view('Backend.blog.index', [
            'blogs' => $blogs,
        ]);
    }

    /** Show a single article in the Dashboard
     * @param string $slug
     * @return View
     */
    public function show($slug)
    {
        $blog = Blog::where('blog_slug', $slug)->first();

        if (!$blog) {
            return view('notFoundBlog');
        }

        return view('Backend.blog.show', [
            'blog' => $blog,
        ]);
    }

    /** Get the Create Article view */
    public function createBlogView()
    {
        return view('Backend.blog.create');
    }

    /** Create an article
     * @param Request $request
     * @return RedirectResponse
     */
    public function create(Request $request): RedirectResponse
    {
        $validated = $request->validate([

            'blog_image' => ['required', 'image', 'mimes:jpeg,jpg,png', 'max:2048'],
            // 'blog_gallery' => ['required', 'array'],
            // 'blog_gallery.*' => ['image', 'mimes:jpeg,jpg,png', 'max:2048'],
            'blog_name' => ['required', 'string', 'max:255'],
            'blog_content' => ['required', 'string'],

        ], [

            'blog_image.image' => 'Файлът трябва да е изображение.',
            'blog_image.mimes' => 'Позволени формати: jpg, jpeg, png.',
            'blog_image.max'   => 'Максимален размер: 2MB.',

            'blog_gallery.required' => 'Моля качете галерия.',
            'blog_gallery.array'    => 'Галерията е невалидна.',
            'blog_gallery.*.image'  => 'Всеки файл трябва да е изображение.',
            'blog_gallery.*.mimes'  => 'Позволени формати: jpg, jpeg, png.',
            'blog_gallery.*.max'    => 'Максимален размер: 2MB.',

        ]);


        $slug = Str::slug($validated['blog_name']);

        $existingBlog = Blog::where('blog_slug', $slug)->exists();

        if ($existingBlog) {
            return back()
                ->withErrors(['blog_name' => 'Статия със същото име вече съществува.'])
                ->withInput();
        }


        $mainImage = $request->file('blog_image');
        $mainImageName = time() . '_' . preg_replace('/\s+/', '', $mainImage->getClientOriginalName());
        $mainImage->move(public_path('/images/blog'), $mainImageName);


        // $galleryImages = [];

        // foreach ($request->file('blog_gallery') as $galleryImage) {
        //     $galleryImageName = time() . '_' . uniqid() . '_' . preg_replace('/\s+/', '', $galleryImage->getClientOriginalName());
        //     $galleryImage->move(public_path('/images/blog'), $galleryImageName);
        //     $galleryImages[] = $galleryImageName;
        // }

        Blog::create([
            'blog_name'    => $validated['blog_name'],
            'blog_slug'    => $slug,
            'blog_content' => $validated['blog_content'],
            'blog_image'   => $mainImageName,
            // 'blog_gallery' => json_encode($galleryImages),
            'author_id'    => Auth::id(),
        ]);

        return redirect()
            ->route('dashboard.blog.index')
            ->with(
                'successUploadingBlog',
                'Успешно качихте статията.'
            );
    }

    /**
     * Update an article
     */
    /**
     * Update article
     */
    public function update(Request $request, string $blogSlug): RedirectResponse
    {
        $blog = Blog::where('blog_slug', $blogSlug)->first();

        if (!$blog) {
            return redirect()
                ->route('dashboard.blog.index')
                ->with(
                    'errorUpdatingBlog',
                    'Статията не съществува!'
                );
        }

        $validated = $request->validate([
            'blog_name' => [ 'required','string', 'max:255'],
            'blog_content' => [ 'required','string' ],
            'blog_image' => [ 'nullable', 'image', 'mimes:jpeg,jpg,png','max:2048'],
        ], [
            'blog_name.required' => 'Името на статията е задължително.',
            'blog_content.required' => 'Съдържанието е задължително.',
            'blog_image.image' => 'Файлът трябва да е изображение.',
            'blog_image.mimes' => 'Файлът трябва да е jpg, jpeg или png.',
            'blog_image.max'   => 'Изображението не може да надвишава 2MB!',

        ]);


        $newSlug = Str::slug($validated['blog_name']);

        $slugExists = Blog::where('blog_slug', $newSlug)
            ->where('id', '!=', $blog->id)
            ->exists();

        if ($slugExists) {
            return back()
                ->withErrors([
                    'blog_name' => 'Статия със същото име вече съществува.'
                ])
                ->withInput();
        }

        $imageName = $blog->blog_image;


        if ($request->hasFile('blog_image')) {
            $file = $request->file('blog_image');
            $imageName = time() . '_' . preg_replace(  '/\s+/', '', $file->getClientOriginalName() );
            $file->move(  public_path('/images/blog'), $imageName );
        }

        $blog->update([
            'blog_name'    => $validated['blog_name'],
            'blog_slug'    => $newSlug,
            'blog_content' => $validated['blog_content'],
            'blog_image'   => $imageName,
        ]);

        return redirect()
            ->route( 'dashboard.blog.show', $newSlug )
            ->with('successUpdatingBlog', 'Статията беше обновена успешно!');
    }

    /**
     * Delete an article
     */
    public function delete(Request $request): RedirectResponse
    {
        $blog = Blog::where('id', $request->blogId)->first();

        if (!$blog) {
            return redirect()
                ->route('dashboard.blog.index')
                ->with(
                    'errorDeletingBlog',
                    'Упс... тази статия не съществува!'
                );
        }

        $blog->delete();

        return redirect()
            ->route('dashboard.blog.index')
            ->with(
                'successDeletingBlog',
                'Успешно изтрихте статията!'
            );
    }
}
