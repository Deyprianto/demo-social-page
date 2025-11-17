<?php
$title = 'Login | AuthBoard';
ob_start();
?>
<div class="auth-container">
    <div class="auth-card">
        <h2>Welcome Back</h2>
        <form method="POST" action="/login" class="form">
            <div>
                <label>Email Address</label>
                <input type="email" name="email" placeholder="you@example.com" required />
            </div>
            <div>
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required />
            </div>
            <button type="submit">Sign In</button>
        </form>
        <div class="auth-link">
            Don't have an account? <a href="/register">Create one</a>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layout.php';