<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<div class="login-container">
    <div class="login-info">
        <h1>Task Monitoring System</h1>
        <p>Manage and monitor programming tasks with real-time collaboration between programmers and QC personnel.</p>

        <div class="demo-accounts">
            <h3>Demo Accounts</h3>
            <div class="demo-account" onclick="fillLogin('admin@example.com', 'password123')">
                <div class="demo-role">Administrator</div>
                <div class="demo-email">admin@example.com</div>
            </div>
            <div class="demo-account" onclick="fillLogin('john.doe@example.com', 'password123')">
                <div class="demo-role">Programmer</div>
                <div class="demo-email">john.doe@example.com</div>
            </div>
            <div class="demo-account" onclick="fillLogin('mike.wilson@example.com', 'password123')">
                <div class="demo-role">QC Personnel</div>
                <div class="demo-email">mike.wilson@example.com</div>
            </div>
        </div>
    </div>

    <div class="login-form">
        <div class="form-header">
            <div class="logo">
                <svg viewBox="0 0 24 24">
                    <path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/>
                </svg>
                <span>TaskMon</span>
            </div>
            <h2>Welcome Back</h2>
            <p>Sign in to your account</p>
        </div>

        <div class="error-message" id="errorMessage"></div>

        <form id="loginForm" onsubmit="handleLogin(event)">
            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input type="email" class="form-input" id="email" name="email" required placeholder="Enter your email address">
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <div class="password-toggle">
                    <input type="password" class="form-input" id="password" name="password" required placeholder="Enter your password">
                    <button type="button" class="password-toggle-btn" onclick="togglePassword()">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="remember-me">
                <input type="checkbox" id="rememberMe" name="rememberMe">
                <label for="rememberMe">Remember me</label>
            </div>

            <button type="submit" class="login-btn" id="loginBtn">
                Sign In
            </button>
        </form>

        <div class="loading" id="loading">
            <svg viewBox="0 0 24 24" fill="currentColor">
                <path d="M12,4V2A10,10 0 0,0 2,12H4A8,8 0 0,1 12,4Z" />
            </svg>
            Signing in...
        </div>
    </div>
</div>
<?= $this->endSection() ?>