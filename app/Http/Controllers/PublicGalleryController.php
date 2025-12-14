<?php

namespace App\Http\Controllers;

use App\Models\Gallery;

class PublicGalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::latest()->get();

        return view('public.galleries.index', compact('galleries'));
    }

    public function show(Gallery $gallery)
    {
        return view('public.galleries.show', compact('gallery'));
    }
}
