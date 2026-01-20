<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Lesson - <?= esc($course['title']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>
    <?= view('dashboard/navbar') ?>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Add Lesson to: <?= esc($course['title']) ?></div>
                    <div class="card-body">
                        <?php if(isset($validation)):?>
                            <div class="alert alert-danger"><?= $validation->listErrors() ?></div>
                        <?php endif;?>
                        <form action="/courses/<?= $course['id'] ?>/lessons/store" method="post">
                            <div class="mb-3">
                                <label for="title" class="form-label">Lesson Title</label>
                                <input type="text" name="title" class="form-control" id="title" required>
                            </div>
                            <div class="mb-3">
                                <label for="content" class="form-label">Content (Text or Video Embed)</label>
                                <textarea name="content" class="form-control" id="content" rows="10" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="order_index" class="form-label">Order</label>
                                <input type="number" name="order_index" class="form-control" id="order_index" value="1">
                            </div>
                            <button type="submit" class="btn btn-success">Save Lesson</button>
                            <a href="/courses/show/<?= $course['id'] ?>" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
  </body>
</html>
