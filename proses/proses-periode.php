<?php
require_once __DIR__.'/../config/app.php';
require_once __DIR__.'/../includes/csrf.php';
require_once __DIR__.'/../includes/admin-check.php';
verifyCsrf();
$id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);$action=$_POST['action']??'';
if(!$id||!in_array($action,['aktif','nonaktif'],true))redirect('/admin/periode.php');
try{$pdo->beginTransaction();$period=$pdo->prepare("SELECT * FROM periode_voting WHERE id=? FOR UPDATE");$period->execute([$id]);$row=$period->fetch();if(!$row)throw new RuntimeException('Periode tidak ditemukan.');
if($action==='aktif'){if(strtotime($row['tanggal_mulai'])>time())throw new RuntimeException('Periode belum mencapai tanggal mulai.');if(strtotime($row['tanggal_selesai'])<time())throw new RuntimeException('Periode sudah melewati tanggal selesai.');$pdo->prepare("UPDATE periode_voting SET status='Nonaktif'")->execute();$pdo->prepare("UPDATE periode_voting SET status='Aktif' WHERE id=?")->execute([$id]);flash('success','Periode berhasil diaktifkan.');}else{$pdo->prepare("UPDATE periode_voting SET status='Nonaktif' WHERE id=?")->execute([$id]);flash('success','Periode berhasil dinonaktifkan.');}$pdo->commit();}
catch(PDOException $e){if($pdo->inTransaction())$pdo->rollBack();error_log($e->getMessage());flash('error','Periode gagal diperbarui.');}catch(RuntimeException $e){if($pdo->inTransaction())$pdo->rollBack();flash('error',$e->getMessage());}redirect('/admin/periode.php');
