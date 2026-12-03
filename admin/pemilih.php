<?php
$pageTitle='Data Pemilih';
require_once __DIR__.'/../includes/header.php';
require_once __DIR__.'/../includes/admin-check.php';
require_once __DIR__.'/../includes/sidebar-admin.php';
$search=trim($_GET['q']??'');$page=max(1,(int)($_GET['page']??1));$perPage=10;$offset=($page-1)*$perPage;$params=[];$where="WHERE u.role='pemilih'";
if($search!==''){$where.=" AND (u.nama LIKE ? OR u.email LIKE ? OR u.no_hp LIKE ?)";$like="%$search%";$params=[$like,$like,$like];}
$count=$pdo->prepare("SELECT COUNT(*) FROM users u $where");$count->execute($params);$total=(int)$count->fetchColumn();$pages=max(1,(int)ceil($total/$perPage));
$sql="SELECT u.*,COUNT(v.id) total_suara FROM users u LEFT JOIN voting v ON v.user_id=u.id $where GROUP BY u.id ORDER BY u.created_at DESC LIMIT $perPage OFFSET $offset";$stmt=$pdo->prepare($sql);$stmt->execute($params);$rows=$stmt->fetchAll();
?>
<main class="dashboard-layout"><div class="dashboard-main"><div class="dashboard-header"><div><small>Akun Pengguna</small><h1>Data Pemilih</h1></div></div><form class="row g-2 mb-3" method="get"><div class="col-md-4"><input name="q" class="form-control" placeholder="Cari nama, email, atau nomor HP" value="<?=e($search)?>"></div><div class="col-md-2"><button class="btn btn-maroon w-100">Cari</button></div></form><div class="content-card table-responsive"><table class="table align-middle"><thead><tr><th>Nama</th><th>Email</th><th>Nomor HP</th><th>Registrasi</th><th>Status Voting</th></tr></thead><tbody><?php foreach($rows as $row):?><tr><td><?=e($row['nama'])?></td><td><?=e($row['email'])?></td><td><?=e($row['no_hp']?:'-')?></td><td><?=e($row['created_at']?:'-')?></td><td><?= (int)$row['total_suara']>0?'<span class="badge bg-success">Sudah memilih</span>':'<span class="badge bg-secondary">Belum memilih</span>'?></td></tr><?php endforeach;?></tbody></table></div><?php if($pages>1):?><nav><ul class="pagination"><?php for($i=1;$i<=$pages;$i++):?><li class="page-item <?=$i==$page?'active':''?>"><a class="page-link" href="?q=<?=urlencode($search)?>&page=<?=$i?>"><?=$i?></a></li><?php endfor;?></ul></nav><?php endif;?></div></main>
<?php require_once __DIR__.'/../includes/footer.php'; ?>
