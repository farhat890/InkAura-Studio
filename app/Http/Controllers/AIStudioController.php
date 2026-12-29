<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AIStudioController extends Controller
{
    public function index()
    {
        return view('ai-studio.index');
    }
}