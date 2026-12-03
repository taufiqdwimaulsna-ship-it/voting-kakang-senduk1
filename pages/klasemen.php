<?php
$pageTitle = 'Klasemen';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';

function rankings(PDO $pdo, string $category): array {
    $sql = "SELECT k.id,k.nomor_peserta,k.nama,k.foto,k.asal_instansi,
                   COUNT(v.id) AS suara
            FROM kontestan k
            LEFT JOIN voting v ON v.kontestan_id=k.id AND v.kategori=?
            WHERE k.kategori=? AND k.status='aktif'
            GROUP BY k.id,k.nomor_peserta,k.nama,k.foto,k.asal_instansi
            ORDER BY suara DESC,k.nama ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$category,$category]);
    $rows = $stmt->fetchAll();
    $total = array_sum(array_column($rows,'suara'));
    $rank = 0;
    $previous = null;
    foreach ($rows as &$row) {
        if ($row['suara'] !== $previous) { $rank++; $previous = $row['suara']; }
        $row['rank'] = $rank;
        $row['persentase'] = $total ? round(($row['suara']/$total)*100,2) : 0;
    }
    return $rows;
}
$kakang = rankings($pdo,'Kakang');
$senduk = rankings($pdo,'Senduk');
?>
<main class="page-section">
  <div class="container">
    <div class="section-heading"><span>Perolehan Suara</span><h2>Klasemen Pemilihan</h2></div>
    <?php foreach ([['Kakang',$kakang],['Senduk',$senduk]] as [$title,$rows]): ?>
      <div class="ranking-section mb-5">
        <h3 class="mb-3"><i class="bi bi-trophy-fill text-gold"></i> Kontestan <?= e($title) ?></h3>
        <div class="table-responsive"><table class="table table-ranking align-middle">
          <thead><tr><th>Ranking</th><th>Peserta</th><th>Asal Instansi</th><th class="text-end">Suara</th><th class="text-end">Persentase</th></tr></thead>
          <tbody>
          <?php foreach ($rows as $row): ?>
            <tr><td><span class="rank-badge rank-<?= (int)$row['rank'] ?>"><?= (int)$row['rank'] ?></span></td><td><div class="d-flex align-items-center gap-3"><img class="ranking-photo" src="<?= e($baseUrl) ?>/<?= e($row['foto'] ?: 'assets/img/default.svg') ?>" alt=""><div><strong><?= e($row['nama']) ?></strong><small class="d-block text-muted"><?= e($row['nomor_peserta']) ?></small></div></div></td><td><?= e($row['asal_instansi'] ?: '-') ?></td><td class="text-end"><strong><?= (int)$row['suara'] ?></strong></td><td class="text-end"><?= e($row['persentase']) ?>%</td></tr>
          <?php endforeach; ?>
          </tbody>
        </table></div>
      </div>
    <?php endforeach; ?>
  </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
