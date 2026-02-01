<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use PhpParser\Node\Stmt\Function_;
use Symfony\Component\HttpFoundation\Response;

class FrontController extends Controller
{
    public function home() {
     return Inertia::render('home');
     }

      public function about() {
     return Inertia::render('about');
     }
}
