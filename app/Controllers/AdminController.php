<?php

namespace App\Controllers;

use App\Models\UserModel;

class AdminController extends BaseController
{
    public function index()
    {
        // Enforce Admin Access
        if (session()->get('role') != 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Access Denied: Admins Only');
        }

        $userModel = new UserModel();
        $data['users'] = $userModel->findAll();

        return view('admin/index', $data);
    }

    public function toggleRole($userId, $newRole)
    {
        // Enforce Admin Access
        if (session()->get('role') != 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Access Denied');
        }

        $userModel = new UserModel();
        $allowedRoles = ['admin', 'instructor', 'student'];

        if (!in_array($newRole, $allowedRoles)) {
             return redirect()->back()->with('error', 'Invalid role selected');
        }

        $userModel->update($userId, ['role' => $newRole]);

        return redirect()->back()->with('success', 'User role updated successfully');
    }
}
