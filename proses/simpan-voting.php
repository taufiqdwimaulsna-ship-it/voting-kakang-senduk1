<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth-check.php';
verifyCsrf();
if (($_SESSION['user_role'] ?? '') !== 'pemilih') redirect('/admin/dashboard.php');

$kontestanId = filter_input(INPUT_POST,'kontestan_id',FILTER_VALIDATE_INT);
if (!$kontestanId) { flash('error','Kontestan tidak valid.'); redirect('/pemilih/voting.php'); }
$period = activePeriod($pdo);
if (!$period) { flash('error','Periode voting tidak aktif atau telah berakhir.'); redirect('/pemilih/voting.php'); }

try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("SELECT id,kategori,status FROM kontestan WHERE id=? LIMIT 1 FOR UPDATE");
    $stmt->execute([$kontestanId]);
    $contestant = $stmt->fetch();
    if (!$contestant || $contestant['status'] !== 'aktif') throw new RuntimeException('Kontestan tidak tersedia.');

    $stmt = $pdo->prepare("SELECT id FROM voting WHERE user_id=? AND kategori=? AND periode_id=? LIMIT 1");
    $stmt->execute([(int)$_SESSION['user_id'],$contestant['kategori'],(int)$period['id']]);
    if ($stmt->fetch()) throw new RuntimeException('Suara untuk kategori ini sudah digunakan.');

    $insert = $pdo->prepare("INSERT INTO voting (user_id,kontestan_id,periode_id,kategori) VALUES (?,?,?,?)");
    $insert->execute([(int)$_SESSION['user_id'],$kontestanId,(int)$period['id'],$contestant['kategori']]);
    $pdo->commit();
    flash('success','Suara berhasil disimpan.');
} catch (PDOException $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log($e->getMessage());
    flash('error','Suara gagal disimpan.');
} catch (RuntimeException $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    flash('error',$e->getMessage());
}
redirect('/pemilih/voting.php');
