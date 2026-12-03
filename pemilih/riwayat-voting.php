<?php
$pageTitle = 'Riwayat Voting';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth-check.php';
require_once __DIR__ . '/../includes/sidebar-pemilih.php';
$stmt = $pdo->prepare("SELECT v.*,k.nama,k.nomor_peserta,p.nama_periode FROM voting v JOIN kontestan k ON k.id=v.kontestan_id JOIN periode_voting p ON p.id=v.periode_id WHERE v.user_id=? ORDER BY v.created_at DESC");
$stmt->execute([(int)$_SESSION['user_id']]); $history=$stmt->fetchAll();
?>
<main class="dashboard-layout"><div class="dashboard-main"><div class="dashboard-header"><div><small>Data Pribadi</small><h1>Riwayat Voting</h1></div></div><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Kontestan</th><th>Kategori</th><th>Periode</th><th>Waktu</th><th>Status</th></tr></thead><tbody><?php foreach($history as $row): ?><tr><td><?= e($row['nama']) ?> (<?= e($row['nomor_peserta']) ?>)</td><td><?= e($row['kategori']) ?></td><td><?= e($row['nama_periode']) ?></td><td><?= e($row['created_at']) ?></td><td><span class="badge bg-success">Tersimpan</span></td></tr><?php endforeach; ?></tbody></table></div></div></main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
