<nav class="navbar navbar-expand-lg navbar-dark bg-maroon fixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= e($baseUrl) ?>/index.php">
      <span class="brand-mark"><i class="bi bi-award-fill"></i></span> Kakang Senduk
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item"><a class="nav-link" href="<?= e($baseUrl) ?>/index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= e($baseUrl) ?>/pages/kontestan.php">Daftar Kontestan</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= e($baseUrl) ?>/pages/klasemen.php">Klasemen</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= e($baseUrl) ?>/pages/tentang.php">Tentang</a></li>
        <?php if (!empty($_SESSION['user_id'])): ?>
          <?php $dashboard = $_SESSION['user_role'] === 'admin' ? '/admin/dashboard.php' : '/pemilih/dashboard.php'; ?>
          <li class="nav-item"><a class="btn btn-gold ms-lg-2" href="<?= e($baseUrl . $dashboard) ?>">Dashboard</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?= e($baseUrl) ?>/auth/login.php">Login</a></li>
          <li class="nav-item"><a class="btn btn-gold ms-lg-2" href="<?= e($baseUrl) ?>/auth/register.php">Registrasi</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
