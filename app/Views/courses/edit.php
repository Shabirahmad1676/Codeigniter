<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Course - Course Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>
    <?= view('dashboard/navbar') ?>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Edit Course</div>
                    <div class="card-body">
                        <?php if(isset($validation)):?>
                            <div class="alert alert-danger"><?= $validation->listErrors() ?></div>
                        <?php endif;?>
                        <form action="/courses/update/<?= $course['id'] ?>" method="post">
                            <div class="mb-3">
                                <label for="title" class="form-label">Course Title</label>
                                <input type="text" name="title" class="form-control" id="title" value="<?= esc($course['title']) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea name="description" class="form-control" id="description" rows="5" required><?= esc($course['description']) ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="price" class="form-label">Price</label>
                                <input type="number" step="0.01" name="price" class="form-control" id="price" value="<?= esc($course['price']) ?>" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Update Course</button>
                            <a href="/courses" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
  </body>
</html>
