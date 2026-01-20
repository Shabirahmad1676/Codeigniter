<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Browse Courses - Course Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/css/style.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  </head>
  <body>
    <?= view('dashboard/navbar') ?>

    <div class="container mt-5" style="min-height: 60vh;">
        <h2>Available Courses</h2>
        <?php if(session()->getFlashdata('error')):?>
            <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
        <?php endif;?>
        
        <div class="row">
            <?php if($courses): ?>
                <?php foreach($courses as $course): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title"><?= $course['title'] ?></h5>
                            <h6 class="card-subtitle mb-2 text-muted">$<?= $course['price'] ?></h6>
                            <p class="card-text"><?= $course['description'] ?></p>
                            
                            <?php if(in_array($course['id'], $enrolledIds)): ?>
                                <button class="btn btn-secondary" disabled>Enrolled</button>
                            <?php else: ?>
                                <form action="/courses/enroll/<?= $course['id'] ?>" method="post">
                                    <button type="submit" class="btn btn-primary">Enroll Now</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <p>No courses available at the moment.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <?= view('dashboard/footer') ?>
  </body>
</html>
