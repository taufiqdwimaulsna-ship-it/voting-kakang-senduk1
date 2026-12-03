<?php
$pageTitle = 'Voting';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth-check.php';
if (($_SESSION['user_role'] ?? '') !== 'pemilih') redirect('/admin/dashboard.php');
require_once __DIR__ . '/../includes/sidebar-pemilih.php';
$period = activePeriod($pdo);
$userId = (int) $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT kategori,kontestan_id FROM voting WHERE user_id=? AND periode_id=?");
$stmt->execute([$userId, $period['id'] ?? 0]); $votes = $stmt->fetchAll();
$voted = array_column($votes,'kategori');
?>
<main class="dashboard-layout"><div class="dashboard-main">
  <div class="dashboard-header"><div><small>Pemilihan Digital</small><h1>Halaman Voting</h1></div></div>
  <?php if (!$period): ?><div class="alert alert-warning">Voting tidak dapat dibuka karena periode tidak aktif.</div><?php else: ?>
    <?php foreach (['Kakang','Senduk'] as $category): ?>
      <section class="mb-5"><h3 class="mb-3">Kontestan <?= e($category) ?></h3>
      <?php if (in_array($category,$voted,true)): ?><div class="alert alert-success">Suara untuk kategori <?= e($category) ?> sudah dipilih dan tidak dapat diubah.</div><?php endif; ?>
      <div class="row g-3">
      <?php $stmt=$pdo->prepare("SELECT * FROM kontestan WHERE kategori=? AND status='aktif' ORDER BY nomor_peserta"); $stmt->execute([$category]); foreach($stmt->fetchAll() as $person): ?>
        <div class="col-md-6 col-lg-4"><article class="contestant-card compact"><img src="<?= e($baseUrl) ?>/<?= e($person['foto'] ?: 'assets/img/default.svg') ?>" alt=""><div class="contestant-card-body"><small>No. <?= e($person['nomor_peserta']) ?></small><h3><?= e($person['nama']) ?></h3><p><?= e($person['asal_instansi'] ?: '-') ?></p>
        <form method="post" action="<?= e($baseUrl) ?>/proses/simpan-voting.php"><?= csrfField() ?><input type="hidden" name="kontestan_id" value="<?= (int)$person['id'] ?>"><button type="button" class="btn btn-maroon w-100 vote-button" data-name="<?= e($person['nama']) ?>" <?= in_array($category,$voted,true)?'disabled':'' ?>>Pilih</button></form>
        </div></article></div>
      <?php endforeach; ?>
      </div></section>
    <?php endforeach; ?>
  <?php endif; ?>
</div></main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
