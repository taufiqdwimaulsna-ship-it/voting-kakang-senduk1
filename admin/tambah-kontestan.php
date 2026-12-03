<?php
$pageTitle='Tambah Kontestan';
require_once __DIR__.'/../includes/header.php';
require_once __DIR__.'/../includes/admin-check.php';
require_once __DIR__.'/../includes/sidebar-admin.php';
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){verifyCsrf();$number=trim($_POST['nomor_peserta']??'');$name=trim($_POST['nama']??'');$category=$_POST['kategori']??'';$photo='';
if(!preg_match('/^[A-Za-z0-9-]{1,10}$/',$number))$errors[]='Nomor peserta tidak valid.';
if(strlen($name)<3)$errors[]='Nama tidak valid.';
if(!in_array($category,['Kakang','Senduk'],true))$errors[]='Kategori tidak valid.';
if(!empty($_FILES['foto']['name'])){try{$photo=saveContestantPhoto($_FILES['foto']);}catch(RuntimeException $e){$errors[]=$e->getMessage();}}
if(!$errors){try{$sql="INSERT INTO kontestan (nomor_peserta,nama,kategori,foto,asal_instansi,visi,misi,deskripsi,status) VALUES (?,?,?,?,?,?,?,?,?)";$stmt=$pdo->prepare($sql);$stmt->execute([$number,$name,$category,$photo,trim($_POST['asal_instansi']??''),trim($_POST['visi']??''),trim($_POST['misi']??''),trim($_POST['deskripsi']??''),'aktif']);flash('success','Kontestan berhasil ditambahkan');redirect('/admin/kontestan.php');}catch(PDOException $e){error_log($e->getMessage());$errors[]='Nomor peserta atau data kontestan sudah digunakan.';}}}
?>
<main class="dashboard-layout"><div class="dashboard-main"><div class="dashboard-header"><div><small>Data Kontestan</small><h1>Tambah Kontestan</h1></div></div><div class="content-card"><div class="row"><div class="col-lg-8"><?php foreach($errors as $e):?><div class="alert alert-danger"><?=e($e)?></div><?php endforeach;?><form method="post" enctype="multipart/form-data"><?=csrfField()?><?php require __DIR__.'/_form-kontestan.php';?><button class="btn btn-maroon">Simpan</button></form></div></div></div></div></main>
<?php require_once __DIR__.'/../includes/footer.php'; ?>
