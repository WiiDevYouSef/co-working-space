<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Space;

class SpaceController extends Controller
{
    public function index()
    {
        $spaces = Space::where('status', 'available')->get();
        return view('spaces.index', compact('spaces'));
    }

    public function show(Space $space)
    {
        return view('spaces.show', compact('space'));
    }
}
