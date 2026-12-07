<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\File;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::latest()->get();

        $views = collect(File::files(resource_path('views/Frontend/services')))
            ->filter(fn($file) => str_ends_with($file->getFilename(), '.blade.php'))
            ->map(fn($file) => str_replace('.blade.php', '', $file->getFilename()))
            ->reject(fn($view) => $view === 'index')
            ->sort()
            ->values();

        return view('Backend.dashboard', [
            'services' => $services,
            'views' => $views,
        ]);
    }

    /**
     * Create a service
     *
     * @param Request
     * @return RedirectResponse
     */
    public function create(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('createService', [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:services,slug',
            'view' => 'required|string|max:255',
            'pricing' => 'nullable|string',
        ]);

        Service::create($validated);

        return back()->with('success', 'Услугата беше създадена успешно.');
    }

    /**
     * Update the service info
     *
     * @param Request $request
     * @param Service $service
     */
    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => ['required', 'string', 'max:255', Rule::unique('services', 'slug')->ignore($service->id)],
            'view' => 'required|string|max:255',
            'pricing' => 'nullable|string',
        ]);

        $service->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Промените бяха запазени.',
            'service' => $service,
            'preview_url' => route('service.show', $service->slug),
        ]);
    }

    public function delete(Service $service)
    {
        $service->delete();

        return back()->with('success', 'Услугата беше изтрита успешно.');
    }
}
