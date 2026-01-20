<?php

namespace App\Controllers;

use App\Models\CourseModel;
use App\Models\LessonModel;

class LessonController extends BaseController
{
    public function create($courseId)
    {
        $courseModel = new CourseModel();
        $course = $courseModel->find($courseId);

        if (!$course) {
            return redirect()->to('/courses')->with('error', 'Course not found');
        }

        // Verify ownership (only instructor of the course can add lessons)
        if (session()->get('role') != 'admin' && $course['instructor_id'] != session()->get('id')) {
            return redirect()->to('/courses')->with('error', 'Unauthorized access');
        }

        return view('lessons/create', ['course' => $course]);
    }

    public function store($courseId)
    {
        $courseModel = new CourseModel();
        $lessonModel = new LessonModel();
        
        $course = $courseModel->find($courseId);
        if (!$course) {
            return redirect()->to('/courses')->with('error', 'Course not found');
        }
        
        // Verify ownership
        if (session()->get('role') != 'admin' && $course['instructor_id'] != session()->get('id')) {
            return redirect()->to('/courses')->with('error', 'Unauthorized access');
        }

        $rules = [
            'title'   => 'required|min_length[3]',
            'content' => 'required'
        ];

        if ($this->validate($rules)) {
            $data = [
                'course_id'   => $courseId,
                'title'       => $this->request->getVar('title'),
                'content'     => $this->request->getVar('content'),
                'order_index' => $this->request->getVar('order_index') ?? 1
            ];

            $lessonModel->insert($data);
            return redirect()->to("/courses/show/$courseId")->with('success', 'Lesson added successfully');
        } else {
            return view('lessons/create', ['course' => $course, 'validation' => $this->validator]);
        }
    }
}
