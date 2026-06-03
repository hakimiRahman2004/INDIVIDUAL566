<?php
session_start();
$error = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Hardcoded Credentials (Requirement 3.1a)
    if ($username === "admin" && $password === "12345") {
        $_SESSION['user'] = "Warehouse Manager";
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Log In | FIFO System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #1e293b; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { width: 400px; border-radius: 15px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
    </style>
</head>
<body>
    <div class="card login-card p-4">
        <div class="text-center mb-4">
            <h3 class="fw-bold text-primary">KING'S FIFO</h3>
            <p class="text-muted small">Please log in to access the dashboard</p>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-danger small p-2 text-center"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold">Username</label>
                <input type="text" name="username" class="form-control" placeholder="admin" required>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-bold">Password</label>
                <input type="password" name="password" class="form-control" placeholder="12345" required>
            </div>
            <button type="submit" name="login" class="btn btn-primary w-100 fw-bold py-2">LOG IN</button>
        </form>
        <div class="text-center mt-3">
            <small class="text-muted">Use <strong>admin / 12345</strong></small>
        </div>
    </div>
</body>
</html>