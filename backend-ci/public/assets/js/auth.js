const APP_CONFIG = window.APP_CONFIG || {};
const API_URL = APP_CONFIG.apiUrl || '';
const DASHBOARD_URL = APP_CONFIG.dashboardUrl || '/';
// Check if user is already logged in BEFORE page renders to prevent flickering
// Only redirect if we're on the login page to prevent infinite loops
(async function checkAuth() {
    const currentPath = window.location.pathname;
    const isLoginPage = currentPath.includes('/login');

    // Safety check: if we just came from the dashboard and are now on login page,
    // it might be a loop. Stop auto-redirecting.
    if (isLoginPage && document.referrer && document.referrer.includes(DASHBOARD_URL)) {
        console.warn('Potential redirect loop detected from dashboard');
        return;
    }

    if (isLoginPage) {
        const storedUser = localStorage.getItem('user');
        if (storedUser) {
            try {
                const userData = JSON.parse(storedUser);
                // Only redirect if we have valid user data with an ID
                if (userData && userData.id) {
                    // Verify with server before redirecting to prevent loops
                    try {
                        const response = await fetch(`${API_URL}/check-auth`, {
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            credentials: 'include'
                        });

                        if (response.ok) {
                            window.location.href = DASHBOARD_URL;
                        } else {
                            // Session expired or invalid on server
                            console.log('Session expired, clearing local storage');
                            localStorage.removeItem('user');
                            localStorage.removeItem('rememberMe');
                        }
                    } catch (err) {
                        console.error('Auth check failed:', err);
                        // If server is down or unreachable, better to stay on login page
                        // than to loop infinitely
                    }
                }
            } catch (e) {
                // Invalid data, clean up
                localStorage.removeItem('user');
            }
        }
    }
})();

function focusPasswordField() {
    document.getElementById('password').focus();
}

window.fillLogin = function fillLogin(email, password) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = password;
    document.getElementById('email').focus();
    setTimeout(focusPasswordField, 200);
};

window.togglePassword = function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleBtn = document.querySelector('.password-toggle-btn');

    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleBtn.innerHTML = `
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 7c2.76 0 5 2.24 5 5 0 .65-.13 1.26-.36 1.83l2.92 2.92c1.51-1.26 2.7-2.89 3.43-4.75-1.73-4.39-6-7.5-11-7.5-1.4 0-2.74.25-3.98.7l2.16 2.16C10.74 7.13 11.35 7 12 7zM2 4.27l2.28 2.28.46.46C3.08 8.3 1.78 10.02 1 12c1.73 4.39 6 7.5 11 7.5 1.55 0 3.03-.3 4.38-.84l.42.42L19.73 22 21 20.73 3.27 3 2 4.27zM7.53 9.8l1.55 1.55c-.05.21-.08.43-.08.65 0 1.66 1.34 3 3 3 .22 0 .44-.03.65-.08l1.55 1.55c-.67.33-1.41.53-2.2.53-2.76 0-5-2.24-5-5 0-.79.2-1.53.53-2.2zm4.31-.78l3.15 3.15.02-.16c0-1.66-1.34-3-3-3l-.17.01z"/>
            </svg>
        `;
    } else {
        passwordInput.type = 'password';
        toggleBtn.innerHTML = `
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
            </svg>
        `;
    }
};

window.handleLogin = async function handleLogin(event) {
    event.preventDefault();

    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    const rememberMe = document.getElementById('rememberMe').checked;
    const loginBtn = document.getElementById('loginBtn');
    const loading = document.getElementById('loading');
    const errorMessage = document.getElementById('errorMessage');

    loginBtn.disabled = true;
    loginBtn.textContent = 'Signing in...';
    loading.style.display = 'block';
    errorMessage.style.display = 'none';

    try {
        const response = await fetch(`${API_URL}/login`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ email, password }),
            credentials: 'include',
        });

        const data = await response.json();
        const payload = data.data || data;

        if (response.ok && payload && payload.user) {
            localStorage.setItem('user', JSON.stringify(payload.user));

            if (rememberMe) {
                localStorage.setItem('rememberMe', 'true');
                localStorage.setItem('userEmail', email);
            } else {
                localStorage.removeItem('rememberMe');
                localStorage.removeItem('userEmail');
            }

            loginBtn.textContent = 'Success! Redirecting...';
            setTimeout(() => {
                window.location.href = DASHBOARD_URL;
            }, 1000);
        } else {
            throw new Error((data && data.message) || 'Login failed');
        }
    } catch (error) {
        errorMessage.textContent = error.message || 'Login failed. Please try again.';
        errorMessage.style.display = 'block';
        loginBtn.disabled = false;
        loginBtn.textContent = 'Sign In';
        loading.style.display = 'none';
    }
};

document.addEventListener('DOMContentLoaded', () => {
    const rememberMe = localStorage.getItem('rememberMe');
    const userEmail = localStorage.getItem('userEmail');

    if (rememberMe === 'true' && userEmail) {
        document.getElementById('email').value = userEmail;
        document.getElementById('rememberMe').checked = true;
        focusPasswordField();
    } else {
        document.getElementById('email').focus();
    }

    document.getElementById('loginForm').addEventListener('keypress', (event) => {
        if (event.key === 'Enter') {
            event.preventDefault();
            window.handleLogin(event);
        }
    });

    document.querySelectorAll('.form-input').forEach((input) => {
        input.addEventListener('focus', function onFocus() {
            this.style.transform = 'scale(1.02)';
        });

        input.addEventListener('blur', function onBlur() {
            this.style.transform = 'scale(1)';
        });
    });
});
