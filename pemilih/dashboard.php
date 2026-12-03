<?php
$pageTitle = 'Dashboard Pemilih';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth-check.php';
if (($_SESSION['user_role'] ?? '') !== 'pemilih') redirect('/admin/dashboard.php');
require_once __DIR__ . '/../includes/sidebar-pemilih.php';

$period = activePeriod($pdo);
$userId = (int) $_SESSION['user_id'];
$contestantCount = (int) $pdo->query("SELECT COUNT(*) FROM kontestan WHERE status='aktif'")->fetchColumn();
$stmt = $pdo->prepare("SELECT kategori,kontestan_id,created_at FROM voting WHERE user_id=?");
$stmt->execute([$userId]); $history = $stmt->fetchAll();
$selected = array_column($history,'kategori');
$pendingCategory = array_diff(['Kakang','Senduk'],$selected);
?>
<main class="dashboard-layout"><div class="dashboard-main">
  <div class="dashboard-header"><div><small>Area Pemilih</small><h1>Selamat datang, <?= e($_SESSION['user_name']) ?></h1></div></div>
  <div class="row g-3 mb-4">
    <div class="col-md-4"><div class="dashboard-stat"><i class="bi bi-person-badge"></i><div><strong><?= $contestantCount ?></strong><span>Total Kontestan</span></div></div></div>
    <div class="col-md-4"><div class="dashboard-stat"><i class="bi bi-calendar-check"></i><div><strong><?= $period ? 'Aktif' : 'Tutup' ?></strong><span>Periode Voting</span></div></div></div>
    <div class="col-md-4"><div class="dashboard-stat"><i class="bi bi-check2-circle"></i><div><strong><?= count($history) ?>/2</strong><span>Suara Terpilih</span></div></div></div>
  </div>
  <?php if ($period): ?><div class="alert alert-success"><strong>Periode Aktif:</strong> <?= e($period['nama_periode']) ?> <span class="float-end"><?= e($period['tanggal_selesai']) ?></span></div><?php else: ?><div class="alert alert-warning">Tidak ada periode voting yang sedang aktif.</div><?php endif; ?>
  <?php if ($pendingCategory): ?><a href="<?= e($baseUrl) ?>/pemilih/voting.php" class="btn btn-maroon">Lanjutkan Voting</a><?php else: ?><div class="alert alert-info">Anda sudah memberikan suara untuk Kakang dan Senduk.</div><?php endif; ?>
</div></main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
