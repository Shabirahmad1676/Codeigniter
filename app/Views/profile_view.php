<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .card { border: 1px solid #ddd; padding: 20px; border-radius: 8px; width: 300px; }
        h1 { margin-top: 0; color: #333; }
        .badge { background: #007bff; color: white; padding: 5px 10px; border-radius: 4px; font-size: 0.8em; }
    </style>
</head>
<body>

    <div class="card">
        <h1>User Profile</h1>
        <p><strong>Name:</strong> <?= esc($username) ?></p>
        <p><strong>Role:</strong> <span class="badge"><?= esc($role) ?></span></p>
    </div>

</body>
</html>