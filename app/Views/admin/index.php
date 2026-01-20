<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User Management - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/css/style.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  </head>
  <body>
    <?= view('dashboard/navbar') ?>

    <div class="container mt-5" style="min-height: 60vh;">
        <h2>User Management</h2>
        <?php if(session()->getFlashdata('success')):?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif;?>
        <?php if(session()->getFlashdata('error')):?>
            <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
        <?php endif;?>
        
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($users as $user): ?>
                <tr>
                    <td><?= $user['id'] ?></td>
                    <td><?= esc($user['username']) ?></td>
                    <td><?= esc($user['email']) ?></td>
                    <td>
                        <span class="badge bg-<?= ($user['role'] == 'admin') ? 'danger' : (($user['role'] == 'instructor') ? 'warning' : 'info') ?>">
                            <?= $user['role'] ?>
                        </span>
                    </td>
                    <td>
                        <?php if($user['id'] != session()->get('id')): ?>
                            <div class="btn-group" role="group">
                                <a href="/admin/role/<?= $user['id'] ?>/student" class="btn btn-sm btn-outline-info <?= ($user['role'] == 'student') ? 'active' : '' ?>">Student</a>
                                <a href="/admin/role/<?= $user['id'] ?>/instructor" class="btn btn-sm btn-outline-warning <?= ($user['role'] == 'instructor') ? 'active' : '' ?>">Instructor</a>
                                <a href="/admin/role/<?= $user['id'] ?>/admin" class="btn btn-sm btn-outline-danger <?= ($user['role'] == 'admin') ? 'active' : '' ?>" onclick="return confirm('Wait! Are you sure you want to make this user an Admin? They will have full access.')">Admin</a>
                            </div>
                        <?php else: ?>
                            <span class="text-muted">Current User</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?= view('dashboard/footer') ?>
  </body>
</html>
