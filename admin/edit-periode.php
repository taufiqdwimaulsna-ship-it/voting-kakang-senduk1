<?php
$pageTitle='Edit Periode';
require_once __DIR__.'/../includes/header.php';
require_once __DIR__.'/../includes/admin-check.php';
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);$stmt=$pdo->prepare("SELECT * FROM periode_voting WHERE id=?");$stmt->execute([$id]);$period=$stmt->fetch();if(!$period)exit('Periode tidak ditemukan.');
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){verifyCsrf();$name=trim($_POST['nama_periode']??'');$start=str_replace('T',' ',$_POST['tanggal_mulai']??'');$end=str_replace('T',' ',$_POST['tanggal_selesai']??'');if(strlen($name)<3||strtotime($start)===false||strtotime($end)===false||strtotime($end)<=strtotime($start))$errors[]='Data periode tidak valid.';if(!$errors){try{$stmt=$pdo->prepare("UPDATE periode_voting SET nama_periode=?,tanggal_mulai=?,tanggal_selesai=? WHERE id=?");$stmt->execute([$name,$start,$end,$id]);flash('success','Periode berhasil diperbarui');redirect('/admin/periode.php');}catch(PDOException $e){error_log($e->getMessage());$errors[]='Periode gagal diperbarui.';}}}
else $_POST=$period;
require_once __DIR__.'/../includes/sidebar-admin.php';
?>
<main class="dashboard-layout"><div class="dashboard-main"><div class="dashboard-header"><h1>Edit Periode</h1></div><div class="content-card col-lg-7"><?php foreach($errors as $e):?><div class="alert alert-danger"><?=e($e)?></div><?php endforeach?><form method="post"><?=csrfField()?><div class="mb-3"><label class="form-label">Nama Periode</label><input name="nama_periode" class="form-control" required value="<?=e($_POST['nama_periode']??'')?>"></div><div class="mb-3"><label class="form-label">Tanggal Mulai</label><input type="datetime-local" name="tanggal_mulai" class="form-control" required value="<?=e(str_replace(' ','T',$_POST['tanggal_mulai']??''))?>"></div><div class="mb-3"><label class="form-label">Tanggal Selesai</label><input type="datetime-local" name="tanggal_selesai" class="form-control" required value="<?=e(str_replace(' ','T',$_POST['tanggal_selesai']??''))?>"></div><button class="btn btn-maroon">Simpan Perubahan</button></form></div></div></main>
<?php require_once __DIR__.'/../includes/footer.php'; ?>
