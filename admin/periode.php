<?php
$pageTitle='Periode Voting';
require_once __DIR__.'/../includes/header.php';
require_once __DIR__.'/../includes/admin-check.php';
require_once __DIR__.'/../includes/sidebar-admin.php';
$rows=$pdo->query("SELECT * FROM periode_voting ORDER BY tanggal_mulai DESC")->fetchAll();
?>
<main class="dashboard-layout"><div class="dashboard-main"><div class="dashboard-header"><div><small>Pengaturan Waktu</small><h1>Periode Voting</h1></div><a class="btn btn-maroon" href="<?=e($baseUrl)?>/admin/tambah-periode.php"><i class="bi bi-plus"></i> Tambah Periode</a></div><div class="content-card table-responsive"><table class="table align-middle"><thead><tr><th>Nama Periode</th><th>Mulai</th><th>Selesai</th><th>Status</th><th>Aksi</th></tr></thead><tbody><?php foreach($rows as $row):?><tr><td><?=e($row['nama_periode'])?></td><td><?=e($row['tanggal_mulai'])?></td><td><?=e($row['tanggal_selesai'])?></td><td><span class="badge <?=$row['status']==='Aktif'?'bg-success':'bg-secondary'?>"><?=e($row['status'])?></span></td><td><a class="btn btn-sm btn-outline-primary" href="<?=e($baseUrl)?>/admin/edit-periode.php?id=<?=(int)$row['id']?>">Edit</a><form method="post" action="<?=e($baseUrl)?>/proses/proses-periode.php" class="d-inline"><?=csrfField()?><input type="hidden" name="id" value="<?=(int)$row['id']?>"><input type="hidden" name="action" value="<?=$row['status']==='Aktif'?'nonaktif':'aktif'?>"><button class="btn btn-sm <?=$row['status']==='Aktif'?'btn-outline-danger':'btn-outline-success'?>"><?=$row['status']==='Aktif'?'Nonaktifkan':'Aktifkan'?></button></form></td></tr><?php endforeach;?></tbody></table></div></div></main>
<?php require_once __DIR__.'/../includes/footer.php'; ?>
