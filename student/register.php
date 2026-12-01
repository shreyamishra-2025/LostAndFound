<?php

$message = "";

include '../config/database.php';

if (isset($_POST['register'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    if (empty($name) || empty($email) || empty($password) || empty($confirmPassword)) {

        $message = "All fields are required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";

    } elseif (strlen($password) < 6) {

        $message = "Password must be at least 6 characters.";

    } elseif ($password != $confirmPassword) {

        $message = "Passwords do not match.";

    }
    else {

    // Check if email already exists
    $existingUser = $db->users->findOne([
        'email' => $email
    ]);

    if ($existingUser) {

        $message = "Email is already registered.";

    } else {

        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert user
        $db->users->insertOne([
            'name' => $name,
            'email' => $email,
            'password' => $hashedPassword,
            'role' => 'student',
            'created_at' => date("Y-m-d H:i:s")
        ]);

        $message = "Registration Successful! You can now login.";

            $name = "";
            $email = "";
    }

}

}

?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration | Lost & Found Portal</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/student-forms.css">
</head>
<body class="auth-shell">

<a class="auth-home-link" href="../"><span class="portal-brand-mark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="m4 7 8-4 8 4v10l-8 4-8-4V7Z"/><path d="m4.5 7.3 7.5 4 7.5-4M12 11.5V21"/></svg></span>Back to portal</a>

<div class="auth-container">
    <div class="container">
    <div class="row justify-content-center">

        <div class="col-lg-5 col-md-7 col-sm-10">

           <div class="card auth-card">

               <div class="card-header auth-header">
                <div class="logo">
                    📦
                </div>
                    <h2>Lost & Found Portal</h2>
                    <p class="text-muted">Student Registration</p>
                </div>

                <div class="card-body">
                    <?php if($message != "") { ?>

                       <div class="alert <?php echo (str_contains($message, 'Registration Successful')) ? 'alert-success' : 'alert-danger'; ?>">
                             <?php echo $message; ?>

                        </div>

                    <?php } ?>

                    <form method="POST" action="">

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                          <input type="text" class="form-control" name="name" placeholder="Enter your full name" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                           <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" placeholder="Create password" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" name="confirm_password" placeholder="Confirm password" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="register" class="btn btn-primary">
                                 Register
                            </button>
                        </div>

                    </form>

                    <hr>

                    <p class="text-center">
                        Already have an account?
                        <a href="login.php">Login</a>
                    </p>

                </div>

            </div>

        </div>

    </div>
</div>
</div>
</body>
</html>
