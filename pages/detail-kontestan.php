<?php
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
require_once __DIR__ . '/../includes/header.php';
$stmt = $pdo->prepare("SELECT * FROM kontestan WHERE id=? AND status='aktif' LIMIT 1");
$stmt->execute([$id]); $person = $stmt->fetch();
if (!$person) { http_response_code(404); require_once __DIR__ . '/../includes/navbar.php'; echo '<main class="page-section"><div class="container"><div class="alert alert-warning">Kontestan tidak ditemukan.</div></div></main>'; require_once __DIR__ . '/../includes/footer.php'; exit; }
$pageTitle = e($person['nama']);
require_once __DIR__ . '/../includes/navbar.php';
?>
<main class="page-section">
  <div class="container">
    <div class="row g-5 align-items-start">
      <div class="col-lg-5"><img class="detail-photo" src="<?= e($baseUrl) ?>/<?= e($person['foto'] ?: 'assets/img/default.svg') ?>" alt="<?= e($person['nama']) ?>"></div>
      <div class="col-lg-7"><span class="category-pill"><?= e($person['kategori']) ?></span><h1><?= e($person['nama']) ?></h1><p class="text-muted">Nomor Peserta <?= e($person['nomor_peserta']) ?> · <?= e($person['asal_instansi'] ?: '-') ?></p><hr><h4>Visi</h4><p><?= nl2br(e($person['visi'] ?: '-')) ?></p><h4>Misi</h4><p><?= nl2br(e($person['misi'] ?: '-')) ?></p><h4>Deskripsi</h4><p><?= nl2br(e($person['deskripsi'] ?: '-')) ?></p><a href="<?= e($baseUrl) ?>/pemilih/voting.php" class="btn btn-maroon btn-lg">Pilih Kontestan Ini</a></div>
    </div>
  </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
