<?php
$pageTitle = 'Login';
require_once __DIR__ . '/../includes/header.php';

if (!empty($_SESSION['user_id'])) {
    redirect($_SESSION['user_role'] === 'admin' ? '/admin/dashboard.php' : '/pemilih/dashboard.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['nama'];
        $_SESSION['user_role'] = $user['role'];
        redirect($user['role'] === 'admin' ? '/admin/dashboard.php' : '/pemilih/dashboard.php');
    }
    $error = 'Email atau password salah.';
}
require_once __DIR__ . '/../includes/navbar.php';
?>
<main class="auth-page">
  <div class="container">
    <div class="auth-card mx-auto">
      <h1>Masuk Akun</h1>
      <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
      <form method="post">
        <?= csrfField() ?>
        <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required value="<?= e($_POST['email'] ?? '') ?>"></div>
        <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
        <button class="btn btn-maroon w-100" type="submit">Login</button>
      </form>
      <p class="mt-3 text-center">Belum punya akun? <a href="<?= e($baseUrl) ?>/auth/register.php">Daftar pemilih</a></p>
    </div>
  </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
