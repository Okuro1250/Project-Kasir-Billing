<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class BantuanController extends Controller
{
    public function index(): View
    {
        return view('bantuan.index');
    }
}
