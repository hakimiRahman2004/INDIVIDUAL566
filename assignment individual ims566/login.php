<?php
/**
 * FIFO SYSTEM - LOGIN & REGISTER (SIMULATION)
 * File: login.php
 */
session_start();

// 1. Hardcoded Credentials (Default)
$admin_user = "admin";
$admin_pass = "12345";

$error = "";
$success = "";

// 2. Registration Logic (Simulated via Session)
if (isset($_POST['register'])) {
    $_SESSION['stored_user'] = $_POST['reg_user'];
    $_SESSION['stored_pass'] = $_POST['reg_pass'];
    $success = "Account successfully registered! Please log in.";
}

// 3. User Login Processing
if (isset($_POST['login'])) {
    $input_user = $_POST['user'];
    $input_pass = $_POST['pass'];

    // Check against default credentials or session-stored mock users
    $is_stored_user = (isset($_SESSION['stored_user']) && $input_user === $_SESSION['stored_user'] && $input_pass === $_SESSION['stored_pass']);
    $is_admin = ($input_user === $admin_user && $input_pass === $admin_pass);

    if ($is_admin || $is_stored_user) {
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $input_user;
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KING'S FIFO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
    body { 
        font-family: 'Inter', sans-serif; 
        /* Replace the image file name below with your actual file name */
        background-image: url('warehouse.jpg'); 
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
        height: 100vh; 
        display: flex; 
        align-items: center; 
        justify-content: center;
        margin: 0;
    }

    /* Dark overlay to make the authentication form stand out */
    body::before {
        content: "";
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0, 0, 0, 0.5); /* Opacity adjustment (0.5 = 50%) */
        z-index: -1;
    }

    .auth-card {
        background: rgba(255, 255, 255, 0.95); /* Slight transparency layer */
        padding: 2.5rem;
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        width: 100%;
        max-width: 400px;
        position: relative;
    }
    
    .nav-pills .nav-link { color: #666; font-weight: 600; }
    .nav-pills .nav-link.active { background-color: #1a222d; }
    .form-control:focus { border-color: #1a222d; box-shadow: none; }
</style>
</head>
<body>

<div class="auth-card">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-dark">KING'S <span class="text-info">FIFO</span></h2>
        <p class="text-muted small">Logistics & Industrial Management</p>
    </div>

    <?php if($error): ?>
        <div class="alert alert-danger py-2 small text-center"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <?php if($success): ?>
        <div class="alert alert-success py-2 small text-center"><?php echo $success; ?></div>
    <?php endif; ?>

    <ul class="nav nav-pills nav-fill mb-4" id="pills-tab" role="tablist">
        <li class="nav-item">
            <button class="nav-link active" id="tab-login" data-bs-toggle="pill" data-bs-target="#content-login">Log In</button>
        </li>
        <li class="nav-item">
            <button class="nav-link" id="tab-reg" data-bs-toggle="pill" data-bs-target="#content-reg">Register</button>
        </li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="content-login">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Username</label>
                    <input type="text" name="user" class="form-control" placeholder="admin" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Password</label>
                    <input type="password" name="pass" class="form-control" placeholder="12345" required>
                </div>
                <button type="submit" name="login" class="btn btn-primary w-100 fw-bold py-2">LOG IN</button>
            </form>
            <div class="mt-3 text-center">
                <small class="text-muted">Default: <strong>admin / 12345</strong></small>
            </div>
        </div>

        <div class="tab-pane fade" id="content-reg">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold">New Username</label>
                    <input type="text" name="reg_user" class="form-control" placeholder="e.g. kimi" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">New Password</label>
                    <input type="password" name="reg_pass" class="form-control" placeholder="e.g. Aisya@1709" required>
                </div>
                <button type="submit" name="register" class="btn btn-dark w-100 fw-bold py-2">Register Account</button>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>