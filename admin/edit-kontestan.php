<?php
$pageTitle='Edit Kontestan';
require_once __DIR__.'/../includes/header.php';
require_once __DIR__.'/../includes/admin-check.php';
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);$stmt=$pdo->prepare("SELECT * FROM kontestan WHERE id=?");$stmt->execute([$id]);$person=$stmt->fetch();if(!$person){http_response_code(404);exit('Kontestan tidak ditemukan.');}
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){verifyCsrf();$number=trim($_POST['nomor_peserta']??'');$name=trim($_POST['nama']??'');$category=$_POST['kategori']??'';$photo=$person['foto'];if(!preg_match('/^[A-Za-z0-9-]{1,10}$/',$number)||strlen($name)<3||!in_array($category,['Kakang','Senduk'],true)){$errors[]='Data kontestan tidak valid.';}else{if(!empty($_FILES['foto']['name'])){try{$photo=saveContestantPhoto($_FILES['foto']);}catch(RuntimeException $e){$errors[]=$e->getMessage();}}if(!$errors){try{$sql="UPDATE kontestan SET nomor_peserta=?,nama=?,kategori=?,foto=?,asal_instansi=?,visi=?,misi=?,deskripsi=?,status=? WHERE id=?";$stmt=$pdo->prepare($sql);$stmt->execute([$number,$name,$category,$photo,trim($_POST['asal_instansi']??''),trim($_POST['visi']??''),trim($_POST['misi']??''),trim($_POST['deskripsi']??''),$_POST['status']??'aktif',$id]);flash('success','Kontestan berhasil diperbarui');redirect('/admin/kontestan.php');}catch(PDOException $e){error_log($e->getMessage());$errors[]='Data kontestan gagal diperbarui.';}}}}
$_POST=array_merge($person,$_POST);
require_once __DIR__.'/../includes/sidebar-admin.php';
?>
<main class="dashboard-layout"><div class="dashboard-main"><div class="dashboard-header"><h1>Edit Kontestan</h1></div><div class="content-card"><div class="col-lg-8"><?php foreach($errors as $e):?><div class="alert alert-danger"><?=e($e)?></div><?php endforeach?><form method="post" enctype="multipart/form-data"><?=csrfField()?><?php require __DIR__.'/_form-kontestan.php';?><div class="mb-3"><label class="form-label">Status</label><select name="status" class="form-select"><option value="aktif" <?=($person['status']==='aktif')?'selected':''?>>Aktif</option><option value="nonaktif" <?=($person['status']==='nonaktif')?'selected':''?>>Nonaktif</option></select></div><button class="btn btn-maroon">Simpan Perubahan</button></form></div></div></div></main>
<?php require_once __DIR__.'/../includes/footer.php'; ?>
