<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;

class AboutController extends Controller
{
    public function index(Request $request): void
    {
        $this->view('about/index');
    }
}
