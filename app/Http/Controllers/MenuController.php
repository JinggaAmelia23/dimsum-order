<?php

namespace App\Http\Controllers;

use App\Models\Menu;

class MenuController extends Controller
{
    public function index()
    {
        return view('menus.index', [
            'menus' => Menu::orderBy('name')->get(),
        ]);
    }
}
