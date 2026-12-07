<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\File;

class FrontEndController extends Controller
{
    /** Welcome page */
public function welcome()
{
    $images = collect(File::files(public_path('images/welcome')))
        ->filter(fn ($file) => in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png', 'webp']))
        ->map(fn ($file) => asset('images/welcome/' . rawurlencode($file->getFilename())))
        ->values();

    return view('Frontend.welcome', compact('images'));
}
    /** Return the Privacy */
    public function terms()
    {
        return view('Frontend.legal.terms');
    }

    /** Contact page */
    public function contact (){
        return view('Frontend.contact');
    }

    /** About page */
    public function about()
    {
        return view('Frontend.about');
    }

    /** Kratko CV */
public function kratkoCV()
{
    $images = collect(File::files(public_path('images/kratkoCV')))
        ->filter(fn ($file) => in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png', 'webp']))
        ->map(fn ($file) => asset('images/kratkoCV/' . rawurlencode($file->getFilename())))
        ->values();

    return view('Frontend.kratko-cv', compact('images'));
}


    public function services()
    {
        return view('Frontend.services.index', [
            'services' => Service::orderBy('id')->get(),
        ]);
    }

    public function serviceShow(string $slug)
    {
        $service = Service::where('slug', $slug)->firstOrFail();

        return view('Frontend.services.' . $service->view, [
            'service' => $service,
            'services' => Service::orderBy('id')->get(),
        ]);
    }



}
