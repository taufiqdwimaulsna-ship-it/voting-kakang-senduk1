<?php
$pageTitle='Manajemen Kontestan';
require_once __DIR__.'/../includes/header.php';
require_once __DIR__.'/../includes/admin-check.php';
require_once __DIR__.'/../includes/sidebar-admin.php';
$rows=$pdo->query("SELECT k.*,COUNT(v.id) total_suara FROM kontestan k LEFT JOIN voting v ON v.kontestan_id=k.id GROUP BY k.id ORDER BY k.kategori,k.nomor_peserta")->fetchAll();
?>
<main class="dashboard-layout"><div class="dashboard-main"><div class="dashboard-header"><div><small>Data Master</small><h1>Kontestan</h1></div><a class="btn btn-maroon" href="<?=e($baseUrl)?>/admin/tambah-kontestan.php"><i class="bi bi-plus"></i> Tambah Kontestan</a></div>
<div class="content-card table-responsive"><table class="table align-middle"><thead><tr><th>Foto</th><th>No.</th><th>Nama</th><th>Kategori</th><th>Status</th><th>Suara</th><th>Aksi</th></tr></thead><tbody><?php foreach($rows as $row):?><tr><td><img class="ranking-photo" src="<?=e($baseUrl.'/'.($row['foto'] ?: 'assets/img/default.svg'))?>" alt=""></td><td><?=e($row['nomor_peserta'])?></td><td><?=e($row['nama'])?></td><td><?=e($row['kategori'])?></td><td><span class="badge <?=$row['status']==='aktif'?'bg-success':'bg-secondary'?>"><?=e($row['status'])?></span></td><td><?= (int)$row['total_suara']?></td><td><a class="btn btn-sm btn-outline-primary" href="<?=e($baseUrl)?>/admin/edit-kontestan.php?id=<?=(int)$row['id']?>"><i class="bi bi-pencil"></i></a><a class="btn btn-sm btn-outline-danger delete-confirm" href="<?=e($baseUrl)?>/admin/hapus-kontestan.php?id=<?=(int)$row['id']?>&csrf=<?=e(csrfToken())?>" data-name="<?=e($row['nama'])?>"><i class="bi bi-trash"></i></a></td></tr><?php endforeach;?></tbody></table></div></div></main>
<script src="<?=e($baseUrl)?>/assets/js/admin.js"></script>
<?php require_once __DIR__.'/../includes/footer.php'; ?>
