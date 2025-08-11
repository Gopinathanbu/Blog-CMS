<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $stmt = $conn->prepare('SELECT id, username, password_hash FROM users WHERE username = ? LIMIT 1');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $res = $stmt->get_result();
    $user = $res->fetch_assoc();
    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['admin_id'] = $user['id'];
        header('Location: /admin/index.php');
        exit;
    } else {
        $err = 'Invalid credentials';
    }
}

require_once __DIR__ . '/../includes/header.php';
?>
<h2>Admin Login</h2>
<?php if ($err): ?><p class="error"><?php echo $err; ?></p><?php endif; ?>
<form method="post">
  <label>Username<br><input type="text" name="username" required></label><br>
  <label>Password<br><input type="password" name="password" required></label><br>
  <button type="submit">Login</button>
</form>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>