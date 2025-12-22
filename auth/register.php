<?php
session_start();
include '../includes/db.php';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');

    // 1. Validate inputs
    if ($username === '' || $password === '' || $confirm_password === '') {
        $error = "Please fill in all fields";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters";
    } else {
        // 2. Check if username already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Username is already taken";
        } else {
            // 3. Register new user
            // Mã hóa mật khẩu trước khi lưu (Bắt buộc)
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $role = 'user'; // Mặc định là user thường
            $status = 1;    // Mặc định là Active

            $insert_stmt = $conn->prepare("INSERT INTO users (username, password, role, status) VALUES (?, ?, ?, ?)");
            $insert_stmt->bind_param("sssi", $username, $hashed_password, $role, $status);

            if ($insert_stmt->execute()) {
                $success = "Registration successful! You can now login.";
                // Reset form
                $username = ''; 
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}
?>

<?php include '../includes/header.php'; ?>

<link rel="stylesheet" href="../assets/css/auth.css">

<div class="bg-blob blob-1"></div>
<div class="bg-blob blob-2"></div>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h1 class="auth-title">Create Account</h1>
            <p class="auth-subtitle">Join us to track your favorite coins</p>
        </div>

        <?php if ($error): ?>
            <div class="error-message">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                <span><?= htmlspecialchars($error) ?></span>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success-message" style="background: rgba(0, 200, 83, 0.1); color: #00c853; padding: 10px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 8px; font-size: 14px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                <span><?= htmlspecialchars($success) ?> <a href="login.php" style="color: inherit; text-decoration: underline; font-weight: bold;">Login now</a></span>
            </div>
        <?php endif; ?>

        <form method="POST" action="register.php" class="auth-form">
            <div class="form-group">
                <input type="text" name="username" class="form-input" placeholder="Username" value="<?= htmlspecialchars($username ?? '') ?>" required autocomplete="username">
                <div class="input-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                </div>
            </div>
            
            <div class="form-group">
                <input type="password" name="password" class="form-input" placeholder="Password" required autocomplete="new-password">
                <div class="input-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                </div>
            </div>

            <div class="form-group">
                <input type="password" name="confirm_password" class="form-input" placeholder="Confirm Password" required autocomplete="new-password">
                <div class="input-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                </div>
            </div>

            <button type="submit" class="btn-primary">
                Register
            </button>
        </form>

        <div class="auth-footer" style="text-align: center; margin-top: 20px; font-size: 14px; color: #8892b0;">
            Already have an account? <a href="login.php" style="color: #64ffda; text-decoration: none; font-weight: 500;">Login</a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>