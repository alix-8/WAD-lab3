<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class SkillsFavsController extends Controller
{
    public function index()
    {
        return view(view: 'skillsfavs');
    } 
}