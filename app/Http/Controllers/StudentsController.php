<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class StudentsController extends Controller
{
    
    public function index() {
        return  inertia('Students/Index');
    }

    public function withData() {
        return inertia('Students/Index', [
            "name" => "Yasin ",
            "last_name"=> "Ahmed",
        ]);
    }

    public function withRouteParameters($name, $last_name) {
        return Inertia::render('Students/Index', [
            "name" => $name,
            "last_name"=> $last_name,
        ]);
    }

    public function withOptionalRouteParameters($name='Guest', $last_name='User') {
        return Inertia::render('Students/Index', [
            'name' => $name,
            'last_name'=> $last_name,
        ]);
    }
}
