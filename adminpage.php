<?php
require_once 'connect.php';
require_once 'auth.php';
require_role(['admin']);

$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['AddStaff'])) {
    $username = trim($_POST['user'] ?? '');
    $password = $_POST['pass'] ?? '';
    if ($username === '' || $password === '') {
        $error = 'Enter a username and password.';
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z\d]).{8,}$/', $password)) {
        $error = 'Password must be at least 8 characters and include lowercase, uppercase, a number, and a symbol.';
    } else {
        $check = $conn->prepare('SELECT id FROM users WHERE user = ? LIMIT 1');
        $check->bind_param('s', $username);
        $check->execute();
        $exists = $check->get_result()->num_rows > 0;
        $check->close();
        if ($exists) {
            $error = 'Username already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $category = 'staff';
            $stmt = $conn->prepare('INSERT INTO users (email, user, pass, category) VALUES (?, ?, ?, ?)');
            $email = '';
            $stmt->bind_param('ssss', $email, $username, $hash, $category);
            $stmt->execute();
            $stmt->close();
            $success = 'Staff account created.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Admin Page</title><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"><link rel="stylesheet" href="adminstyle.css"></head>
<body><h1 style="color:red;text-align:center;font-family:Times New Roman">Welcome Back Admin</h1>
<div class="container" id="signup"><h1 class="form-title">Create Staff Account</h1>
<?php if ($error !== ''): ?><p role="alert" style="color:red;text-align:center"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
<?php if ($success !== ''): ?><p role="status" style="color:green;text-align:center"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
<form method="post" action="adminpage.php"><div class="input-group"><i class="fas fa-user"></i><input type="text" name="user" id="user" placeholder="Username" required><label for="user">Username</label></div>
<div class="input-group"><i class="fas fa-lock"></i><input type="password" name="pass" id="password" placeholder="Password" required><label for="password">Password</label></div>
<input type="submit" class="btn" value="Add Staff" name="AddStaff"><a class="linkk" href="logout.php">Logout</a></form></div></body></html>
