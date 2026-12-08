<?php
namespace App\Http\Controllers;
class TaskController extends Controller
{
    public function index()
    {
        $title = 'MVC demo';
        $topics = ['Model', 'View', 'Controller'];
        $student = (object) ['name' => 'Demo student', 'course' => 'Laravel'];
        return view('mvc', compact('title', 'topics', 'student'));
    }
}
