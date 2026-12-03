<?php
$pageTitle='Tambah Periode';
require_once __DIR__.'/../includes/header.php';
require_once __DIR__.'/../includes/admin-check.php';
require_once __DIR__.'/../includes/sidebar-admin.php';
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){verifyCsrf();$name=trim($_POST['nama_periode']??'');$start=$_POST['tanggal_mulai']??'';$end=$_POST['tanggal_selesai']??'';$start=str_replace('T',' ',$start);$end=str_replace('T',' ',$end);if(strlen($name)<3||strtotime($start)===false||strtotime($end)===false||strtotime($end)<=strtotime($start))$errors[]='Nama atau rentang waktu periode tidak valid.';if(!$errors){try{$stmt=$pdo->prepare("INSERT INTO periode_voting (nama_periode,tanggal_mulai,tanggal_selesai,status) VALUES (?,?,?,?)");$stmt->execute([$name,$start,$end,'Nonaktif']);flash('success','Periode berhasil ditambahkan');redirect('/admin/periode.php');}catch(PDOException $e){error_log($e->getMessage());$errors[]='Periode gagal disimpan.';}}}
?>
<main class="dashboard-layout"><div class="dashboard-main"><div class="dashboard-header"><h1>Tambah Periode</h1></div><div class="content-card col-lg-7"><?php foreach($errors as $e):?><div class="alert alert-danger"><?=e($e)?></div><?php endforeach?><form method="post"><?=csrfField()?> <div class="mb-3"><label class="form-label">Nama Periode</label><input name="nama_periode" class="form-control" required value="<?=e($_POST['nama_periode']??'')?>"></div><div class="mb-3"><label class="form-label">Tanggal Mulai</label><input type="datetime-local" name="tanggal_mulai" class="form-control" required value="<?=e($_POST['tanggal_mulai']??'')?>"></div><div class="mb-3"><label class="form-label">Tanggal Selesai</label><input type="datetime-local" name="tanggal_selesai" class="form-control" required value="<?=e($_POST['tanggal_selesai']??'')?>"></div><button class="btn btn-maroon">Simpan</button></form></div></div></main>
<?php require_once __DIR__.'/../includes/footer.php'; ?>
