<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($course['title']) ?> - Course Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>
    <?= view('dashboard/navbar') ?>

    <div class="container mt-5">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/courses">Courses</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= esc($course['title']) ?></li>
            </ol>
        </nav>

        <?php if(session()->getFlashdata('success')):?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif;?>

        <div class="card mb-4">
            <div class="card-body">
                <h1 class="card-title"><?= esc($course['title']) ?></h1>
                <h6 class="card-subtitle mb-2 text-muted">$<?= esc($course['price']) ?></h6>
                <p class="card-text"><?= esc($course['description']) ?></p>
            </div>
        </div>

        <h3>Lessons</h3>
        <?php if(session()->get('role') == 'instructor' || session()->get('role') == 'admin'): ?>
            <a href="/courses/<?= $course['id'] ?>/lessons/create" class="btn btn-primary mb-3">Add Lesson</a>
        <?php endif; ?>

        <div class="list-group">
            <?php if($lessons): ?>
                <?php foreach($lessons as $lesson): ?>
                    <a href="#" class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between">
                            <h5 class="mb-1"><?= esc($lesson['title']) ?></h5>
                            <small>Order: <?= esc($lesson['order_index']) ?></small>
                        </div>
                        <p class="mb-1"><?= esc($lesson['content']) ?></p>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="alert alert-info">No lessons added yet.</div>
            <?php endif; ?>
        </div>
    </div>
  </body>
</html>
