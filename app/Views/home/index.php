<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome - Course Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/css/style.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  </head>
  <body>
    <?= view('dashboard/navbar') ?>

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container">
            <h1 class="display-3 fw-bold mb-4">Unlock Your Potential</h1>
            <p class="lead mb-4">Join thousands of learners mastering new skills today. expert instructors, high-quality content.</p>
            <?php if(!session()->get('isLoggedIn')): ?>
                <a href="/register" class="btn btn-primary btn-lg me-2">Get Started</a>
                <a href="/login" class="btn btn-outline-light btn-lg">Login</a>
            <?php else: ?>
                <a href="/courses/browse" class="btn btn-primary btn-lg">Browse Courses</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="container">
        <div class="text-center">
            <h2 class="section-title">Featured Courses</h2>
        </div>
        
        <div class="row">
            <?php if($featured_courses): ?>
                <?php foreach($featured_courses as $course): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title"><?= esc($course['title']) ?></h5>
                            <p class="card-text text-muted"><?= word_limiter(esc($course['description']), 20) ?></p>
                            <h6 class="text-primary fw-bold mb-3">$<?= esc($course['price']) ?></h6>
                            <a href="/courses/show/<?= $course['id'] ?>" class="btn btn-outline-primary w-100">View Details</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p>No courses available yet. Be the first to create one!</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="row mt-5 mb-5 align-items-center">
            <div class="col-md-6">
                <h2>Why Choose Us?</h2>
                <ul class="list-group list-group-flush bg-transparent">
                     <li class="list-group-item bg-transparent border-0 ps-0"><i class="bi bi-check-circle-fill text-primary"></i> Expert Instructors</li>
                     <li class="list-group-item bg-transparent border-0 ps-0"><i class="bi bi-check-circle-fill text-primary"></i> Lifetime Access</li>
                     <li class="list-group-item bg-transparent border-0 ps-0"><i class="bi bi-check-circle-fill text-primary"></i> Flexible Learning</li>
                </ul>
            </div>
            <div class="col-md-6">
                <div class="p-5 bg-white rounded shadow-sm">
                    <h4>"The best platform to learn CodeIgniter 4!"</h4>
                    <p class="text-muted">- Jane Doe, Web Developer</p>
                </div>
            </div>
        </div>
    </div>

    <?= view('dashboard/footer') ?>
  </body>
</html>
