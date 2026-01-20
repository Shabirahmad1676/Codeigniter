<?php

namespace App\Controllers;

use App\Models\CourseModel;
use App\Models\EnrollmentModel;

class StudentController extends BaseController
{
    public function browse()
    {
        $courseModel = new CourseModel();
        // Exclude courses already enrolled in? For simplicity, show all and maybe mark enrolled status.
        // For now, just list all courses.
        $data['courses'] = $courseModel->findAll();
        
        // Let's get list of enrolled course IDs to disable button or show "Enrolled"
        $enrollmentModel = new EnrollmentModel();
        $studentId = session()->get('id');
        $enrollments = $enrollmentModel->where('student_id', $studentId)->findAll();
        $data['enrolledIds'] = array_column($enrollments, 'course_id');

        return view('student/browse', $data);
    }

    public function enroll($courseId)
    {
        $enrollmentModel = new EnrollmentModel();
        $studentId = session()->get('id');

        // Check if already enrolled
        $exists = $enrollmentModel->where('student_id', $studentId)
                                  ->where('course_id', $courseId)
                                  ->first();

        if ($exists) {
            return redirect()->back()->with('error', 'You are already enrolled in this course.');
        }

        $data = [
            'student_id' => $studentId,
            'course_id'  => $courseId
        ];

        $enrollmentModel->save($data);

        return redirect()->to('/my-courses')->with('success', 'Enrolled successfully!');
    }

    public function myCourses()
    {
        $enrollmentModel = new EnrollmentModel();
        $courseModel = new CourseModel();
        $studentId = session()->get('id');

        // Get enrollments
        $enrollments = $enrollmentModel->where('student_id', $studentId)->findAll();
        
        $courses = [];
        if (!empty($enrollments)) {
            $courseIds = array_column($enrollments, 'course_id');
            if (!empty($courseIds)) { // Check if array is not empty before querying
                $courses = $courseModel->whereIn('id', $courseIds)->findAll();
            }
        }

        $data['courses'] = $courses;
        return view('student/my_courses', $data);
    }
}
