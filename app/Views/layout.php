<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'AuthBoard' ?></title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <?php if (!empty($_SESSION['user'])): ?>
        <nav class="main-nav">
            <div class="nav-container">
                <a href="/feed" class="nav-brand">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                    AuthBoard
                </a>
                <div class="nav-links">
                    <a href="/feed" class="nav-link">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                        Feed
                    </a>
                    <a href="/dashboard" class="nav-link">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                        Profile
                    </a>
                    <a href="/logout" class="nav-link">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                        Logout
                    </a>
                </div>
                <div class="nav-user">
                    <div class="user-avatar"><?= strtoupper(substr($_SESSION['user']['name'], 0, 1)) ?></div>
                    <span><?= htmlspecialchars($_SESSION['user']['name']) ?></span>
                </div>
            </div>
        </nav>
    <?php endif; ?>

    <main class="main-content">
        <?php echo $content; ?>
    </main>

    <?php if (empty($_SESSION['user'])): ?>
        <footer class="auth-footer">
            <small>AuthBoard © 2025 - Modern Social Platform</small>
        </footer>
    <?php endif; ?>
</body>
</html>