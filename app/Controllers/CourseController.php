<?php

namespace App\Controllers;

use App\Models\CourseModel;

class CourseController extends BaseController
{
    public function index()
    {
        $model = new CourseModel();
        
        $role = session()->get('role');
        $userId = session()->get('id');

        if ($role == 'instructor') {
            $data['courses'] = $model->where('instructor_id', $userId)->findAll();
        } else {
            // Admin lists all, or maybe students browse all?
            // For this controller (Management), let's assume it's for the logged in instructor
            $data['courses'] = $model->findAll();
        }
        
        return view('courses/index', $data);
    }

    public function create()
    {
        return view('courses/create');
    }

    public function store()
    {
        $model = new CourseModel();
        
        $rules = [
            'title'       => 'required|min_length[3]',
            'description' => 'required',
            'price'       => 'required|decimal'
        ];

        if ($this->validate($rules)) {
            $data = [
                'title'         => $this->request->getVar('title'),
                'description'   => $this->request->getVar('description'),
                'price'         => $this->request->getVar('price'),
                'instructor_id' => session()->get('id')
            ];

            $model->insert($data);
            return redirect()->to('/courses')->with('success', 'Course created successfully');
            return view('courses/create', ['validation' => $this->validator]);
        }
    }

    public function show($id)
    {
        $courseModel = new CourseModel();
        $course = $courseModel->find($id);

        if (!$course) {
            return redirect()->to('/courses')->with('error', 'Course not found');
        }

        // Get Lessons
        $lessonModel = new \App\Models\LessonModel();
        $data['lessons'] = $lessonModel->where('course_id', $id)->orderBy('order_index', 'ASC')->findAll();
        $data['course'] = $course;

        return view('courses/show', $data);
        return view('courses/show', $data);
    }

    public function edit($id)
    {
        $model = new CourseModel();
        $course = $model->find($id);

        if (!$course) {
            return redirect()->to('/courses')->with('error', 'Course not found');
        }

        if (session()->get('role') != 'admin' && $course['instructor_id'] != session()->get('id')) {
            return redirect()->to('/courses')->with('error', 'Unauthorized access');
        }

        return view('courses/edit', ['course' => $course]);
    }

    public function update($id)
    {
        $model = new CourseModel();
        $course = $model->find($id);

        if (!$course) {
            return redirect()->to('/courses')->with('error', 'Course not found');
        }

        if (session()->get('role') != 'admin' && $course['instructor_id'] != session()->get('id')) {
            return redirect()->to('/courses')->with('error', 'Unauthorized access');
        }

        $rules = [
            'title'       => 'required|min_length[3]',
            'description' => 'required',
            'price'       => 'required|decimal'
        ];

        if ($this->validate($rules)) {
            $data = [
                'title'       => $this->request->getVar('title'),
                'description' => $this->request->getVar('description'),
                'price'       => $this->request->getVar('price'),
            ];

            $model->update($id, $data);
            return redirect()->to('/courses')->with('success', 'Course updated successfully');
        } else {
            return view('courses/edit', ['course' => $course, 'validation' => $this->validator]);
        }
    }

    public function delete($id)
    {
        $model = new CourseModel();
        $course = $model->find($id);

        if (!$course) {
            return redirect()->to('/courses')->with('error', 'Course not found');
        }

        if (session()->get('role') != 'admin' && $course['instructor_id'] != session()->get('id')) {
            return redirect()->to('/courses')->with('error', 'Unauthorized access');
        }

        $model->delete($id);
        return redirect()->to('/courses')->with('success', 'Course deleted successfully');
    }
}
