<?php
$pageTitle = 'Daftar Kontestan';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
$filter = $_GET['kategori'] ?? '';
$search = trim($_GET['q'] ?? '');
$sql = "SELECT * FROM kontestan WHERE status='aktif'";
$params = [];
if (in_array($filter, ['Kakang','Senduk'], true)) { $sql .= " AND kategori=?"; $params[] = $filter; }
if ($search !== '') { $sql .= " AND (nama LIKE ? OR nomor_peserta LIKE ?)"; $params[] = "%$search%"; $params[] = "%$search%"; }
$sql .= " ORDER BY kategori, nomor_peserta";
$stmt = $pdo->prepare($sql); $stmt->execute($params); $contestants = $stmt->fetchAll();
?>
<main class="page-section">
  <div class="container">
    <div class="section-heading"><span>Peserta Pemilihan</span><h2>Daftar Kontestan</h2></div>
    <form class="row g-2 mb-4" method="get">
      <div class="col-md-4"><input class="form-control" name="q" placeholder="Cari nama atau nomor" value="<?= e($search) ?>"></div>
      <div class="col-md-3"><select class="form-select" name="kategori"><option value="">Semua Kategori</option><option <?= $filter==='Kakang'?'selected':'' ?>>Kakang</option><option <?= $filter==='Senduk'?'selected':'' ?>>Senduk</option></select></div>
      <div class="col-md-2"><button class="btn btn-maroon w-100">Cari</button></div>
    </form>
    <div class="row g-4">
      <?php foreach ($contestants as $person): ?>
      <div class="col-sm-6 col-lg-3">
        <article class="contestant-card">
          <img src="<?= e($baseUrl) ?>/<?= e($person['foto'] ?: 'assets/img/default.svg') ?>" alt="<?= e($person['nama']) ?>">
          <div class="contestant-card-body"><div class="category-pill"><?= e($person['kategori']) ?></div><small>No. <?= e($person['nomor_peserta']) ?></small><h3><?= e($person['nama']) ?></h3><p><?= e($person['asal_instansi'] ?: '-') ?></p><a class="btn btn-outline-maroon w-100" href="<?= e($baseUrl) ?>/pages/detail-kontestan.php?id=<?= (int)$person['id'] ?>">Detail</a></div>
        </article>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
