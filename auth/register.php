<?php
$pageTitle = 'Registrasi Pemilih';
require_once __DIR__ . '/../includes/header.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $noHp = trim($_POST['no_hp'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['konfirmasi_password'] ?? '';

    if (strlen($nama) < 3) $errors[] = 'Nama minimal 3 karakter.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
    if (!preg_match('/^[0-9+\-\s]{8,20}$/', $noHp)) $errors[] = 'Nomor HP tidak valid.';
    if (strlen($password) < 8) $errors[] = 'Password minimal 8 karakter.';
    if ($password !== $confirm) $errors[] = 'Konfirmasi password tidak sama.';

    if (!$errors) {
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $errors[] = 'Email sudah terdaftar.';
        } else {
            $insert = $pdo->prepare("INSERT INTO users (nama,email,no_hp,password,role) VALUES (?,?,?,?,'pemilih')");
            $insert->execute([$nama, $email, $noHp, password_hash($password, PASSWORD_DEFAULT)]);
            flash('success', 'Registrasi berhasil. Silakan login.');
            redirect('/auth/login.php');
        }
    }
}
require_once __DIR__ . '/../includes/navbar.php';
?>
<main class="auth-page">
  <div class="container">
    <div class="auth-card mx-auto">
      <h1>Registrasi Pemilih</h1>
      <?php foreach ($errors as $error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endforeach; ?>
      <form method="post">
        <?= csrfField() ?>
        <div class="mb-3"><label class="form-label">Nama Lengkap</label><input name="nama" class="form-control" required value="<?= e($_POST['nama'] ?? '') ?>"></div>
        <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required value="<?= e($_POST['email'] ?? '') ?>"></div>
        <div class="mb-3"><label class="form-label">Nomor HP</label><input name="no_hp" class="form-control" required value="<?= e($_POST['no_hp'] ?? '') ?>"></div>
        <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" minlength="8" required></div>
        <div class="mb-3"><label class="form-label">Konfirmasi Password</label><input type="password" name="konfirmasi_password" class="form-control" minlength="8" required></div>
        <button class="btn btn-maroon w-100" type="submit">Daftar</button>
      </form>
    </div>
  </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
