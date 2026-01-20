<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $courseModel = new \App\Models\CourseModel();
        // Get 3 random or latest courses as featured
        $data['featured_courses'] = $courseModel->orderBy('created_at', 'DESC')->limit(3)->find();
        return view('home/index', $data);
    }
}
