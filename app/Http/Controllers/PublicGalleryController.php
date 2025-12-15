<?php

namespace App\Http\Controllers;

use App\Models\Gallery;

class PublicGalleryController extends Controller
{
    // LISTADO DE GALERÍAS
    public function index()
    {
        $galleries = Gallery::latest()->get();

        return view('public.galleries.index', compact('galleries'));
    }

    public function show(Gallery $gallery)
    {
        // Laravel ya resolvió por slug
        return view('public.galleries.show', compact('gallery'));
    }
}
