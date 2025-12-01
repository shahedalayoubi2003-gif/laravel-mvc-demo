<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $title = "Welcome to My Laravel MVC App!";
        return view('home', compact('title'));
    }

    public function about()
    {
        $info = "This page provides information about our Laravel application and its purpose.";
        return view('about', compact('info'));
    }

    public function features()
    {
        $features = [
            'MVC Architecture',
            'Blade Templating Engine',
            'Eloquent ORM',
            'Routing System',
            'Middleware Support'
        ];
        return view('features', compact('features'));
    }

    public function team()
    {
        $teamMembers = [
            ['name' => 'Ahmed Ali', 'role' => 'Developer'],
            ['name' => 'Sara Khalil', 'role' => 'Designer'],
            ['name' => 'Mohammed Saleh', 'role' => 'Project Manager'],
            ['name' => 'Yasmine Saadia', 'role' => 'Tester']
        ];
        return view('team', compact('teamMembers'));
    }
}

