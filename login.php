<?php
require 'session_config.php';
require 'connect.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // find the user
  $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
  $stmt->execute([trim($_POST['username'] ?? '')]);
  $user = $stmt->fetch();
  // correct password? then log in
  if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    header('Location: index.php');
    exit;
  }
  $error = 'Incorrect username or password.';
}
?>
<?php
// Same header and footer as add.php
$pageTitle = 'Login | ZeNX-Learning';
require __DIR__ . '/header.php';
?>

  <div class="form-page">
    <section>
      <h2>Login</h2>
      <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
      <?php endif; ?>
      <form method="post">
        <input type="text" name="username" placeholder="Username">
        <input type="password" name="password" placeholder="Password">
        <button type="submit">Login</button>
      </form>
    </section>
  </div>

<?php require __DIR__ . '/footer.php'; ?>
