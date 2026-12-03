<?php
$pageTitle='Profil';
require_once __DIR__.'/../includes/header.php';
require_once __DIR__.'/../includes/auth-check.php';
require_once __DIR__.'/../includes/sidebar-pemilih.php';
$stmt=$pdo->prepare("SELECT nama,email,no_hp FROM users WHERE id=?");
$stmt->execute([(int)$_SESSION['user_id']]); $user=$stmt->fetch();
?>
<main class="dashboard-layout"><div class="dashboard-main"><div class="dashboard-header"><div><small>Akun</small><h1>Profil Pemilih</h1></div></div><div class="content-card"><dl class="row"><dt class="col-sm-3">Nama</dt><dd class="col-sm-9"><?=e($user['nama'])?></dd><dt class="col-sm-3">Email</dt><dd class="col-sm-9"><?=e($user['email'])?></dd><dt class="col-sm-3">Nomor HP</dt><dd class="col-sm-9"><?=e($user['no_hp'] ?: '-')?></dd></dl></div></div></main>
<?php require_once __DIR__.'/../includes/footer.php'; ?>
