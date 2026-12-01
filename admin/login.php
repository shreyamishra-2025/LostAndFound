<?php

session_start();

include '../config/database.php';

$message = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Validation
    if (empty($email) || empty($password)) {

        $message = "All fields are required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";

    } else {

        // Find user
        $user = $db->users->findOne([
            'email' => $email
        ]);

        if (!$user) {

            $message = "Email is not registered.";

        } elseif (!password_verify($password, $user['password'])) {

            $message = "Incorrect password.";

        } elseif (($user['role'] ?? '') !== 'admin') {

            $message = "Access denied. Admin account required.";

        } else {

            // Create admin session
            $_SESSION['admin_id'] = (string)$user['_id'];
            $_SESSION['admin_name'] = $user['name'];
            $_SESSION['admin_email'] = $user['email'];
            $_SESSION['admin_role'] = $user['role'];

            // Redirect to admin dashboard
            header("Location: dashboard.php");
            exit();
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Admin Login | Lost & Found Portal</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Custom CSS -->
    <link
        rel="stylesheet"
        href="../assets/css/style.css">

    <style>

        .admin-login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .admin-login-card {
            width: 100%;
            max-width: 450px;
            background: white;
            border-radius: 18px;
            padding: 35px;
            box-shadow: 0 10px 35px rgba(0,0,0,0.20);
        }

        .admin-icon {
            font-size: 55px;
            text-align: center;
            margin-bottom: 10px;
        }

        .admin-title {
            text-align: center;
            color: #4e73df;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .admin-subtitle {
            text-align: center;
            color: #777;
            margin-bottom: 30px;
        }

        .btn-admin {
            background: #4e73df;
            border: none;
            color: white;
            padding: 10px;
            font-weight: 500;
        }

        .btn-admin:hover {
            background: #2e59d9;
            color: white;
        }

        .back-login {
            text-align: center;
            margin-top: 20px;
        }

    </style>

    <link rel="stylesheet" href="../assets/css/admin-ui.css">
</head>

<body class="admin-auth-shell">

<div class="admin-login-container">

    <div class="admin-login-card">

        <div class="admin-icon">
            🔐
        </div>

        <h2 class="admin-title">
            Admin Login
        </h2>

        <p class="admin-subtitle">
            Lost & Found Portal
        </p>


        <?php if ($message != "") { ?>

            <div class="alert alert-danger">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php } ?>


        <form method="POST" action="">

            <!-- Email -->

            <div class="mb-3">

                <label class="form-label">
                    Email Address
                </label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Enter admin email"
                    required>

            </div>


            <!-- Password -->

            <div class="mb-3">

                <label class="form-label">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Enter admin password"
                    required>

            </div>


            <!-- Login -->

            <div class="d-grid">

                <button
                    type="submit"
                    name="login"
                    class="btn btn-admin">

                    Login as Admin

                </button>

            </div>

        </form>


        <div class="back-login">

            <a href="../student/login.php">
                ← Back to Student Login
            </a>

        </div>

    </div>

</div>

</body>

</html>
