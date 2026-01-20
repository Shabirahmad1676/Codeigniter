<?php

namespace App\Controllers;

class Profile extends BaseController
{
    public function index()
    {
        // We will pass this data to the view
        $data = [
            'username' => 'Shabir Ahmad',
            'role'     => 'Senior Engineer'
        ];

        return view('profile_view', $data);
    }

    public function show($name)
    {
        $data = [
            'username' => ucfirst($name),
            'role'     => 'Guest Visitor'
        ];
        return view('profile_view', $data);
    }
}