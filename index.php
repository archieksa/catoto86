<?php
session_save_path('admin/sessions');
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Online Exam - Login</title>
    <link rel="stylesheet" href="vendor/bootstrap.min.css">
    <link rel="icon" href="images/login_logo.png" type="image/png">

    <style>
        body {
            margin: 0;
            height: 100vh;
            background: linear-gradient(to bottom, #2c3e50, #4ca1af);
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Inter', Arial, sans-serif;
        }

        .login-wrapper {
            max-width: 420px;
            width: 100%;
            padding: 20px;
        }

        .login-card {
            background: #ffffff;
            border-radius: 15px;
            padding: 35px 40px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.20);
            animation: slideUp 0.45s ease-out;
        }

        /* Smooth Animation */
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(25px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Logo Pulse Animation */
        .pulse {
            width: 150px;
            animation: pulse 1.3s infinite ease-in-out;
        }

        @keyframes pulse {
            0% { transform: scale(1); opacity: 0.9; }
            50% { transform: scale(1.12); opacity: 1; }
            100% { transform: scale(1); opacity: 0.9; }
        }

        .brand-title {
            color: #0A2342;
            font-size: 26px;
            font-weight: 700;
        }

        .subtitle {
            color: #6c757d;
            font-weight: 400;
            margin-top: -5px;
        }

        /* Input Styling */
        .form-control {
            border-radius: 8px;
            padding: 12px;
            border: 1px solid #ced4da;
            font-size: 15px;
        }

        /* Button Styling */
        .btn-primary {
            background: #1D3557;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-primary:hover {
            background: #152844;
        }

        /* Footer name */
        .dev-note {
            font-size: 13px;
            margin-top: 20px;
            color: #dff1ff;
        }

        @media (max-width: 480px) {
            .login-card { padding: 30px 25px; }
            .pulse { width: 120px; }
        }
    </style>
</head>

<body>

<div class="login-wrapper">
    <div class="login-card text-center">

        <!-- Logo -->
        <img src="images/Fal_logo.png" class="pulse mb-3" alt="Logo">

        <!-- Title -->
        <h3 class="brand-title">Online Examination</h3>
        <p class="subtitle">Secure Login Portal</p>

        <!-- Error Message -->
        <?php if (isset($_SESSION['login_error'])): ?>
            <div class="alert alert-danger text-center py-2">
                <?= htmlspecialchars($_SESSION['login_error']) ?>
            </div>
            <?php unset($_SESSION['login_error']); ?>
        <?php endif; ?>

        <!-- Login Form -->
        <form action="login_process.php" method="POST" class="text-start mt-3">
            <div class="mb-3">
                <label class="form-label fw-semibold">Username</label>
                <input type="text" name="username" class="form-control"
                       placeholder="Enter your falco number" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control"
                       placeholder="Enter your password" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 mt-2">🔑 Log In</button>
        </form>
    </div>

    <p class="text-center dev-note">
        Developed by <strong>Engr. Archie dela Cruz Catoto</strong>
    </p>
</div>

</body>
</html>
