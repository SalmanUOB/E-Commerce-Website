<?php
require_once 'connect.php';
require_once 'auth.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['signUp'])) {
    $username = trim($_POST['user'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['pass'] ?? '';
    $confirm = $_POST['cpass'] ?? '';

    if ($username === '' || $email === '' || $password === '' || $confirm === '') {
        $error = 'Complete all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid email address.';
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z\d]).{8,}$/', $password)) {
        $error = 'Password must be at least 8 characters and include lowercase, uppercase, a number, and a symbol.';
    } elseif (!hash_equals($password, $confirm)) {
        $error = 'Passwords do not match.';
    } else {
        $check = $conn->prepare('SELECT id FROM users WHERE user = ? OR email = ? LIMIT 1');
        $check->bind_param('ss', $username, $email);
        $check->execute();
        $exists = $check->get_result()->num_rows > 0;
        $check->close();

        if ($exists) {
            $error = 'Username or email is already registered.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $category = 'user';
            $insert = $conn->prepare('INSERT INTO users (email, user, pass, category) VALUES (?, ?, ?, ?)');
            $insert->bind_param('ssss', $email, $username, $hash, $category);
            $insert->execute();
            $insert->close();
            header('Location: login.php?registered=1');
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Register</title><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"><link rel="stylesheet" href="styles.css"></head>
<body><div class="container" id="signup"><h1 class="form-title">Register</h1>
<?php if ($error !== ''): ?><p role="alert" style="color:red;text-align:center"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
<form method="post" action="register.php">
<div class="input-group"><i class="fas fa-user"></i><input type="text" name="user" id="user" placeholder="Username" required><label for="user">Username</label></div>
<div class="input-group"><i class="fas fa-envelope"></i><input type="email" name="email" id="email" placeholder="Email" required><label for="email">Email</label></div>
<div class="input-group"><i class="fas fa-lock"></i><input type="password" name="pass" id="password" placeholder="Password" required><label for="password">Password</label></div>
<div class="input-group"><i class="fas fa-lock"></i><input type="password" name="cpass" id="cpass" placeholder="Confirm Password" required><label for="cpass">Confirm Password</label></div>
<input type="submit" class="btn" value="Sign Up" name="signUp"></form>
<div class="links"><p>Already have an account?</p><a href="login.php">Sign In</a></div></div><script src="design.js"></script></body></html>
