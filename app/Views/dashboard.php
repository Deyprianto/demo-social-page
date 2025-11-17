<?php
$title = 'Dashboard | AuthBoard';
ob_start();
?>
<div class="dashboard-container">
    <div class="dashboard-card">
        <h2>Welcome, <?= htmlspecialchars($user['name']) ?>! 👋</h2>
        <p>Your email: <?= htmlspecialchars($user['email']) ?></p>
        <div class="dashboard-actions">
            <a href="/feed" class="dashboard-btn">Go to Feed</a>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';