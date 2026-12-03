<?php
require_once __DIR__.'/../config/app.php';
require_once __DIR__.'/../includes/csrf.php';
require_once __DIR__.'/../includes/admin-check.php';
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);$token=$_GET['csrf']??'';if(!hash_equals($_SESSION['csrf_token']??'',$token)){http_response_code(403);exit('Permintaan tidak valid.');}if(!$id)redirect('/admin/kontestan.php');
$stmt=$pdo->prepare("SELECT COUNT(*) FROM voting WHERE kontestan_id=?");$stmt->execute([$id]);if((int)$stmt->fetchColumn()>0){$pdo->prepare("UPDATE kontestan SET status='nonaktif' WHERE id=?")->execute([$id]);flash('success','Kontestan dinonaktifkan karena memiliki suara.');}else{$pdo->prepare("DELETE FROM kontestan WHERE id=?")->execute([$id]);flash('success','Kontestan berhasil dihapus.');}redirect('/admin/kontestan.php');
