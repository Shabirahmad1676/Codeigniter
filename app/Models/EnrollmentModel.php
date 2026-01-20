<?php

namespace App\Models;

use CodeIgniter\Model;

class EnrollmentModel extends Model
{
    protected $table            = 'enrollments';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['student_id', 'course_id', 'enrolled_at'];

    protected $useTimestamps = false;
    protected $createdField  = 'enrolled_at'; // We can use this if we manually set it or enable timestamps

    // Validation
    protected $validationRules      = [
        'student_id' => 'required|integer',
        'course_id'  => 'required|integer',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;
    
    // Callbacks to automatically set enrolled_at
    protected $allowCallbacks = true;
    protected $beforeInsert   = ['setEnrolledAt'];

    protected function setEnrolledAt(array $data)
    {
        $data['data']['enrolled_at'] = date('Y-m-d H:i:s');
        return $data;
    }
}
