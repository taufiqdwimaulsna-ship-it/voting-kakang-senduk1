<?php
$pageTitle='Hasil Voting';
require_once __DIR__.'/../includes/header.php';
require_once __DIR__.'/../includes/admin-check.php';
require_once __DIR__.'/../includes/sidebar-admin.php';
$periodId=filter_input(INPUT_GET,'periode_id',FILTER_VALIDATE_INT);$periods=$pdo->query("SELECT id,nama_periode FROM periode_voting ORDER BY tanggal_mulai DESC")->fetchAll();
$where=$periodId?'WHERE v.periode_id=?':'';
$params=$periodId?[$periodId]:[];
$sql="SELECT k.nomor_peserta,k.nama,k.kategori,COUNT(v.id) total_suara FROM kontestan k LEFT JOIN voting v ON v.kontestan_id=k.id ".($periodId?'AND v.periode_id=?':'')." GROUP BY k.id,k.nomor_peserta,k.nama,k.kategori ORDER BY k.kategori,total_suara DESC,k.nama";
$stmt=$pdo->prepare($sql);$stmt->execute($params);$rows=$stmt->fetchAll();
$totals=['Kakang'=>0,'Senduk'=>0];foreach($rows as $row)$totals[$row['kategori']]+=(int)$row['total_suara'];
?>
<main class="dashboard-layout"><div class="dashboard-main"><div class="dashboard-header"><div><small>Laporan</small><h1>Hasil Voting</h1></div></div><form class="row mb-3" method="get"><div class="col-md-4"><select name="periode_id" class="form-select"><option value="">Semua Periode</option><?php foreach($periods as $p):?><option value="<?=(int)$p['id']?>" <?=$periodId==$p['id']?'selected':''?>><?=e($p['nama_periode'])?></option><?php endforeach?></select></div><div class="col-md-2"><button class="btn btn-maroon w-100">Filter</button></div></form><div class="content-card table-responsive"><table class="table align-middle"><thead><tr><th>Ranking</th><th>Kontestan</th><th>Kategori</th><th>Suara</th><th>Persentase</th></tr></thead><tbody><?php $rank=[];foreach($rows as $row){$category=$row['kategori'];$rank[$category]=($rank[$category]??0)+1;$pct=$totals[$category]?round($row['total_suara']/$totals[$category]*100,2):0;?><tr><td><?=$rank[$category]?></td><td><?=e($row['nama'])?> (<?=e($row['nomor_peserta'])?>)</td><td><?=e($category)?></td><td><?= (int)$row['total_suara']?></td><td><?=$pct?>%</td></tr><?php }?></tbody></table></div></div></main>
<?php require_once __DIR__.'/../includes/footer.php'; ?>
