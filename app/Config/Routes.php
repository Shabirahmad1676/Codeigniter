<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Authentication Routes
$routes->get('/login', 'AuthController::login');
$routes->post('/login/auth', 'AuthController::attemptLogin');
$routes->get('/register', 'AuthController::register');
$routes->post('/register/save', 'AuthController::attemptRegister');
$routes->get('/logout', 'AuthController::logout');

// Dashboard (Protected)
$routes->get('/dashboard', 'DashboardController::index', ['filter' => 'auth']);

// Course Management Routes (Protected)
$routes->group('courses', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'CourseController::index');
    $routes->get('create', 'CourseController::create');
    $routes->post('store', 'CourseController::store');
    $routes->get('edit/(:num)', 'CourseController::edit/$1');
    $routes->post('update/(:num)', 'CourseController::update/$1');
    $routes->get('delete/(:num)', 'CourseController::delete/$1');
    $routes->get('show/(:num)', 'CourseController::show/$1');

    // Lesson Routes
    $routes->get('(:num)/lessons/create', 'LessonController::create/$1');
    $routes->post('(:num)/lessons/store', 'LessonController::store/$1');
    $routes->post('enroll/(:num)', 'StudentController::enroll/$1');
});

// Student Routes (Protected via AuthFilter)
$routes->group('', ['filter' => 'auth'], function($routes) {
    $routes->get('courses/browse', 'StudentController::browse'); 
    // $routes->get('enroll/(:num)', 'StudentController::enroll/$1'); // Moved to courses group as POST
    $routes->get('my-courses', 'StudentController::myCourses');
});

// Admin Routes (Protected via AuthFilter which runs for all but creates a group for organization)
$routes->group('admin', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'AdminController::index');
    $routes->get('role/(:num)/(:segment)', 'AdminController::toggleRole/$1/$2');
});


// Profile Routes (Existing)
$routes->get('profile', 'Profile::index');
$routes->get('profile/(:segment)', 'Profile::show/$1');
