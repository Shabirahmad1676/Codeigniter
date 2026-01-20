<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Course Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/css/style.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  </head>
  <body>
    <?= view('dashboard/navbar') ?>

    <div class="container mt-5" style="min-height: 60vh;">
        <h1>Dashboard</h1>
        <p>Welcome to your dashboard.</p>
        
        <?php if(session()->get('role') == 'instructor' || session()->get('role') == 'admin'): ?>
            <div class="card mt-3">
                <div class="card-header">Instructor Actions</div>
                <div class="card-body">
                    <a href="/courses/create" class="btn btn-success">Create New Course</a>
                    <a href="/courses" class="btn btn-primary">Manage Courses</a>
                </div>
            </div>
        <?php endif; ?>

        <?php if(session()->get('role') == 'student'): ?>
            <div class="card mt-3">
                <div class="card-header">Student Actions</div>
                <div class="card-body">
                    <a href="/courses/browse" class="btn btn-primary">Browse Courses</a>
                    <a href="/my-courses" class="btn btn-secondary">My Enrolled Courses</a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <?= view('dashboard/footer') ?>
  </body>
</html>
