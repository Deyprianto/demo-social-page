<?php
$title = 'Register | AuthBoard';
ob_start();
?>
<div class="auth-container">
    <div class="auth-card">
        <h2>Create Account</h2>
        <form method="POST" action="/register" class="form">
            <div>
                <label>Full Name</label>
                <input type="text" name="name" placeholder="John Doe" required />
            </div>
            <div>
                <label>Email Address</label>
                <input type="email" name="email" placeholder="you@example.com" required />
            </div>
            <div>
                <label>Password</label>
                <input type="password" name="password" placeholder="At least 6 characters" required />
            </div>
            <button type="submit">Create Account</button>
        </form>
        <div class="auth-link">
            Already have an account? <a href="/login">Sign in</a>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layout.php';