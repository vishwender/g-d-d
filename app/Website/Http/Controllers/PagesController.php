<?php

namespace App\Website\Http\Controllers;

use App\Website\Models\Page;

class PagesController extends Controller
{
    public function refund()
    {
        $page = Page::first() ?? new Page;

        return view('dashboard.refund', compact('page'));
    }
}
