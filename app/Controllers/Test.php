<?php

namespace App\Controllers;

class Test extends BaseController
{
    public function index()
    {
        return '<h1>Hello Class!</h1><p>I have officially started CodeIgniter 4.</p>';
    }

    // The $name variable will catch whatever is typed in the URL
    public function greet($name)
    {
        return "<h1>Welcome, $name!</h1><p>We generated this page dynamically.</p>";
    }
}