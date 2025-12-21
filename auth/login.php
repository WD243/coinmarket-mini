<?php
session_start();
include '../includes/db.php'; 
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = "Vui lòng nhập đầy đủ thông tin";
    } else {
        $sql = "SELECT * FROM users WHERE username = ? AND status = 1 LIMIT 1";
        $stmt = $conn->prepare($sql);
        if (!$stmt) die("Prepare failed: " . $conn->error);

        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($user = $result->fetch_assoc()) {
          
            if ($password === $user['password'] || password_verify($password, $user['password'])) {
            
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

          
                header("Location: ../pages/index.php");
                exit;
            } else {
                $error = "Sai mật khẩu";
            }
        } else {
            $error = "Tài khoản không tồn tại hoặc đã bị khóa";
        }
    }
}
?>

<?php include '../includes/header.php'; ?>

<link rel="stylesheet" href="../assets/css/auth.css">

<!-- Background decorative elements -->
<div class="bg-blob blob-1"></div>
<div class="bg-blob blob-2"></div>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h1 class="auth-title">Chào mừng trở lại</h1>
            <p class="auth-subtitle">Nhập thông tin đăng nhập để tiếp tục</p>
        </div>

        <?php if ($error): ?>
            <div class="error-message">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                <span><?= htmlspecialchars($error) ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php" class="auth-form">
            <div class="form-group">
                <input type="text" name="username" class="form-input" placeholder="Tên đăng nhập" required autocomplete="username">
                <div class="input-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                </div>
            </div>
            
            <div class="form-group">
                <input type="password" name="password" class="form-input" placeholder="Mật khẩu" required autocomplete="current-password">
                <div class="input-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                </div>
            </div>

            <button type="submit" class="btn-primary">
                Đăng nhập
            </button>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
