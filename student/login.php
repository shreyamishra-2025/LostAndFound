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

        // Find user by email
        $user = $db->users->findOne([
            'email' => $email
        ]);

        if (!$user) {

            $message = "Email is not registered.";

        } elseif (!password_verify($password, $user['password'])) {

            $message = "Incorrect password.";

        } else {

            // Create Session
            $_SESSION['user_id'] = (string)$user['_id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            // Redirect
            header("Location: ../");
exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Student Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:linear-gradient(135deg,#4e73df,#36b9cc);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.login-card{
    width:420px;
    background:#fff;
    border-radius:15px;
    padding:35px;
    box-shadow:0 10px 30px rgba(0,0,0,.2);
}

h1{
    text-align:center;
    color:#4e73df;
    font-weight:bold;
}

.subtitle{
    text-align:center;
    color:#666;
    margin-bottom:25px;
}

.btn-primary{
    width:100%;
}

</style>

<link rel="stylesheet" href="../assets/css/student-forms.css">

</head>

<body class="auth-shell">

<a class="auth-home-link" href="../"><span class="portal-brand-mark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="m4 7 8-4 8 4v10l-8 4-8-4V7Z"/><path d="m4.5 7.3 7.5 4 7.5-4M12 11.5V21"/></svg></span>Back to portal</a>

<div class="login-card">

<h1>Lost & Found Portal</h1>

<p class="subtitle">Student Login</p>

<?php if($message!=""){ ?>

<div class="alert alert-danger">

<?php echo $message; ?>

</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label class="form-label">Email Address</label>

<input
type="email"
name="email"
class="form-control"
placeholder="Enter your email"
required>

</div>

<div class="mb-3">

<label class="form-label">Password</label>

<input
type="password"
name="password"
class="form-control"
placeholder="Enter your password"
required>

</div>

<button
type="submit"
name="login"
class="btn btn-primary">

Login

</button>

</form>

<hr>

<p class="text-center">

Don't have an account?

<a href="register.php">Register</a>

</p>

</div>

</body>

</html>
