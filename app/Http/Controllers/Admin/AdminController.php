<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function pages()
    {
        return view('admin.pages.index');
    }

    public function shows()
    {
        return view('admin.shows.index');
    }

    public function galleries()
    {
        return view('admin.gallery.index');
    }
}
