<?php
session_start();

$login_error = $_SESSION['login_error'] ?? "";
$register_error = $_SESSION['register_error'] ?? "";
$register_success = $_SESSION['register_success'] ?? "";
unset($_SESSION['login_error'], $_SESSION['register_error'], $_SESSION['register_success']);
?>
<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login / Register - Grading System</title>
<link rel="stylesheet" href="style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css">
<style>
body {
    background:
        linear-gradient(135deg, rgba(247,250,252,0.85), rgba(237,242,247,0.85)),
        url("uniDay.jpg");
    background-size: cover;
    background-position: center;
    min-height: 100vh;
}
body.dark { 
    background: linear-gradient(135deg, rgba(26,32,44,0.85), rgba(45,55,72,0.85)), url("uniDay.jpg"); 
    color: #f7fafc; 
}
.card { animation: fadeIn 0.5s ease-out; transition: all 0.4s; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
#switchMode { cursor: pointer; color: #0d6efd; text-decoration: underline; }
</style>
</head>
<body class="d-flex align-items-center" style="min-height: 100vh;">
<div class="container d-flex flex-column justify-content-center py-4 px-3 px-sm-4 px-md-5" style="max-width: 600px;">
    <div class="text-center mb-5">
        <h2 class="mt-3 mb-2 fw-bold">Redemptio Academy</h2>
        <p class="text-muted" id="formTitle">Access grading system online</p>
    </div>
    <div class="card shadow-sm">
        <div class="card-body p-4 p-sm-5">
            <?php if($login_error): ?>
                <div class="alert alert-danger text-center"><?= htmlspecialchars($login_error) ?></div>
            <?php elseif($register_error): ?>
                <div class="alert alert-danger text-center"><?= htmlspecialchars($register_error) ?></div>
            <?php elseif($register_success): ?>
                <div class="alert alert-success text-center"><?= htmlspecialchars($register_success) ?></div>
            <?php endif; ?>

            <form id="loginForm" action="auth.php" method="POST">
                <input type="hidden" name="action" value="login">
                <div class="mb-3">
                    <label for="loginEmail" class="form-label">Email address</label>
                    <input type="email" class="form-control" id="loginEmail" name="email" required placeholder="Enter your email">
                </div>
                <div class="mb-3">
                    <label for="loginPassword" class="form-label">Password</label>
                    <input type="password" class="form-control" id="loginPassword" name="password" required placeholder="Enter your password">
                </div>
                <div class="mb-3">
                    <label for="loginRole" class="form-label">Login as</label>
                    <select class="form-select" id="loginRole" name="role" required>
                        <option value="">Select your role</option>
                        <option value="admin">Administrator</option>
                        <option value="professor">Professor</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2">Sign in</button>
            </form>

            <form id="registerForm" action="auth.php" method="POST" style="display: none;">
                <input type="hidden" name="action" value="register">
                <div class="mb-3">
                    <label for="registerEmail" class="form-label">Email address</label>
                    <input type="email" class="form-control" id="registerEmail" name="email" required placeholder="Enter your email">
                </div>
                <div class="mb-3">
                    <label for="registerPassword" class="form-label">Password</label>
                    <input type="password" class="form-control" id="registerPassword" name="password" required placeholder="Enter your password">
                </div>
                <div class="mb-3">
                    <label for="registerRole" class="form-label">Role</label>
                    <select class="form-select" id="registerRole" name="role" required>
                        <option value="">Select role</option>
                        <option value="admin">Administrator</option>
                        <option value="professor">Professor</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-success w-100 py-2">Register</button>
            </form>

            <p class="mt-3 text-center">
                <span id="switchMode">Didn't have an account? Register</span>
            </p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const loginForm = document.getElementById('loginForm');
const registerForm = document.getElementById('registerForm');
const switchMode = document.getElementById('switchMode');
const formTitle = document.getElementById('formTitle');

switchMode.addEventListener('click', () => {
    if(loginForm.style.display !== "none") {
        loginForm.style.display = "none";
        registerForm.style.display = "block";
        switchMode.innerText = "You already have an account? Login";
        formTitle.innerText = "Register your account";
    } else {
        loginForm.style.display = "block";
        registerForm.style.display = "none";
        switchMode.innerText = "Didn't have an account? Register";
        formTitle.innerText = "Access grading system online";
    }
});
</script>
</body>
</html>
