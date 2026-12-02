<?php
require_once 'connect.php';
require_once 'auth.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['signIn'])) {
    $username = trim($_POST['user'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Enter your username and password.';
    } else {
        $stmt = $conn->prepare('SELECT id, user, pass, category FROM users WHERE user = ? LIMIT 1');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $account = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        $validPassword = false;
        if ($account) {
            $validPassword = password_verify($password, $account['pass']);
            // One-time upgrade for accounts created before password hashing was introduced.
            if (!$validPassword && !password_get_info($account['pass'])['algo'] && hash_equals($account['pass'], $password)) {
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $upgrade = $conn->prepare('UPDATE users SET pass = ? WHERE id = ?');
                $upgrade->bind_param('si', $newHash, $account['id']);
                $upgrade->execute();
                $upgrade->close();
                $validPassword = true;
            }
        }
        if ($account && $validPassword) {
            session_regenerate_id(true);
            $_SESSION['user'] = $account['user'];
            $_SESSION['category'] = $account['category'];
            header('Location: ' . ($account['category'] === 'admin' ? 'adminpage.php' :
                ($account['category'] === 'staff' ? 'add_products.php' : 'shop_products.php')));
            exit();
        }
        $error = 'Incorrect username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"><link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container" id="signIn">
<h1 class="form-title">Sign In</h1>
<?php if ($error !== ''): ?><p role="alert" style="color:red;text-align:center"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
<form method="post" action="login.php">
<div class="input-group"><i class="fas fa-user"></i><input type="text" name="user" id="user" placeholder="Username" required><label for="user">Username</label></div>
<div class="input-group"><i class="fas fa-lock"></i><input type="password" name="password" id="password" placeholder="Password" required><label for="password">Password</label></div>
<input type="submit" class="btn" value="Sign In" name="signIn">
</form>
<div class="links"><p>Don't have an account yet?</p><a href="register.php">Sign Up</a></div>
</div>
<script src="design.js"></script>
</body></html>
