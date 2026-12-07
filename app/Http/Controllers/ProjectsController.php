<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProjectsController extends Controller
{

    // -------------------------------------------------------------------------------  //
    //                       BACK END  (Dashboard)                                      //
    // -------------------------------------------------------------------------------  //

    public function indexObjectsBE(): View
    {
        $all_projects = Project::orderBy('id', 'desc')->get();

        return view('Backend.gallery.index', [
            'projects' => $all_projects
        ]);
    }

    /** Return a single object
     *
     * @param string $slug
     * @return View
     */
    public function singleObjectBE($slug)
    {
        $project = Project::where('slug', $slug)->first();

        if (! $project) {
            return redirect()->route('dashboard.project.list');
        }

        return view('Backend.gallery.show', [
            'project' => $project,
        ]);
    }

    /** Return the Create object view */
    public function createObjectView()
    {
        return view('Backend.gallery.create');
    }


    /** Create an object
     * @param Request $request
     * @return RedirectResponse
     */
    public function createObject(Request $request)
    {
        $request->merge([
            'slug' => Str::slug($request->input('name')),
        ]);

        $validated = $request->validate([
            'name'                => 'required|string|max:255',
            'slug'                => 'required|string|max:255|unique:projects,slug',
            'city'                => 'required|string|max:255',
            'project_description' => 'nullable|string',
            'main_image'          => 'required|image|mimes:jpg,jpeg,png,webp|max:2080',
            'gallery'             => 'required|array|min:1',
            'gallery.*'           => 'image|mimes:jpg,jpeg,png,webp|max:2080',
        ], [
            'slug.unique' => 'Вече съществува проект с това име. Моля, изберете различно име.',
        ]);

        // Main image upload
        $mainImage = $request->file('main_image');
        $mainImageName = time() . '.' . $mainImage->getClientOriginalName();
        $mainImage->move(public_path('/images/projects'), $mainImageName);

        // Gallery upload
        $galleryImages = [];
        foreach ($request->file('gallery') as $image) {
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('/images/projects'), $imageName);
            $galleryImages[] = $imageName;
        }

        Project::create([
            'name'                => $validated['name'],
            'slug'                => $validated['slug'],
            'city'                => $validated['city'],
            'project_description' => $validated['project_description'],
            'main_image'          => $mainImageName,
            'gallery'             => $galleryImages,
        ]);

        return redirect()->route('dashboard.project.list')->with('success', 'Project created successfully!');
    }

    /** Update an object
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function updateObject(Request $request)
    {
        $originalSlug = $request->input('hiddenSlug');
        $project = Project::where('slug', $originalSlug)->first();

        if (!$project) {
            return redirect()->route('dashboard.project.list')->with('error', 'Project not found.');
        }


        $request->merge([
            'slug' => Str::slug($request->input('name')),
        ]);

        $validated = $request->validate([
            'name'                => 'required|string|max:255',
            'slug'                => 'required|string|max:255|unique:projects,slug,' . $project->id,
            'city'                => 'required|string|max:255',
            'project_description' => 'nullable|string',
            'main_image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2080',
            'gallery.*'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2080',
        ], [
            'slug.unique' => 'Вече съществува проект с това име. Моля, изберете различно име.',
        ]);


        $project->name                = $validated['name'];
        $project->slug                = $validated['slug'];
        $project->city                = $validated['city'];
        $project->project_description = $validated['project_description'];

        if ($request->hasFile('main_image')) {
            $mainImage = $request->file('main_image');
            $mainImageName = time() . '.' . $mainImage->getClientOriginalName();
            $mainImage->move(public_path('/images/projects'), $mainImageName);
            $project->main_image = $mainImageName;
        }



        if ($request->hasFile('gallery')) {
            $galleryImages = [];
            foreach ($request->file('gallery') as $image) {
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('/images/projects'), $imageName);
                $galleryImages[] = $imageName;
            }
            $project->gallery = $galleryImages;
        }


        $project->save();

        return redirect()
            ->route('dashboard.project.single', $project->slug)
            ->with('success', 'Project updated successfully!');
    }

    /** Delete an object
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function deleteObject(Request $request)
    {
        $slug = $request->input('projectId');

        $project = Project::where('id', $slug)->first();

        if (!$project) {
            return view('404');
        }

        $project->delete();

        return redirect()->route('dashboard.project.list')->with('deleteSuccess', 'Deleted successfully!');
    }
}
