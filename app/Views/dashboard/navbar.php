<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="/dashboard">CMS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <?php if(session()->get('role') == 'student'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= (uri_string() == 'courses/browse') ? 'active' : '' ?>" href="/courses/browse">Browse</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= (uri_string() == 'my-courses') ? 'active' : '' ?>" href="/my-courses">My Courses</a>
                    </li>
                <?php endif; ?>
                <?php if(session()->get('role') == 'instructor' || session()->get('role') == 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= (uri_string() == 'courses') ? 'active' : '' ?>" href="/courses">Manage Courses</a>
                    </li>
                <?php endif; ?>
                <?php if(session()->get('role') == 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= (strpos(uri_string(), 'admin') === 0) ? 'active' : '' ?>" href="/admin">Admin Panel</a>
                    </li>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <span class="nav-link">Welcome, <?= session()->get('username'); ?> (<?= session()->get('role'); ?>)</span>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/logout">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
