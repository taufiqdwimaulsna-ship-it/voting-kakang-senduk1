<?php
$pageTitle='Dashboard Administrator';
require_once __DIR__.'/../includes/header.php';
require_once __DIR__.'/../includes/admin-check.php';
require_once __DIR__.'/../includes/sidebar-admin.php';
$kontestan=(int)$pdo->query("SELECT COUNT(*) FROM kontestan")->fetchColumn();
$pemilih=(int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='pemilih'")->fetchColumn();
$kakang=(int)$pdo->query("SELECT COUNT(*) FROM voting WHERE kategori='Kakang'")->fetchColumn();
$senduk=(int)$pdo->query("SELECT COUNT(*) FROM voting WHERE kategori='Senduk'")->fetchColumn();
$period=activePeriod($pdo);
$rows=$pdo->query("SELECT k.nama,k.kategori,COUNT(v.id) suara FROM kontestan k LEFT JOIN voting v ON v.kontestan_id=k.id WHERE k.status='aktif' GROUP BY k.id,k.nama,k.kategori ORDER BY suara DESC,k.nama")->fetchAll();
?>
<main class="dashboard-layout"><div class="dashboard-main"><div class="dashboard-header"><div><small>Administrator</small><h1>Dashboard</h1></div></div>
<div class="row g-3 mb-4">
<div class="col-md-3"><div class="dashboard-stat"><i class="bi bi-person-badge"></i><div><strong><?=$kontestan?></strong><span>Total Kontestan</span></div></div></div>
<div class="col-md-3"><div class="dashboard-stat"><i class="bi bi-people"></i><div><strong><?=$pemilih?></strong><span>Total Pemilih</span></div></div></div>
<div class="col-md-3"><div class="dashboard-stat"><i class="bi bi-person-standing"></i><div><strong><?=$kakang?></strong><span>Suara Kakang</span></div></div></div>
<div class="col-md-3"><div class="dashboard-stat"><i class="bi bi-person-standing-dress"></i><div><strong><?=$senduk?></strong><span>Suara Senduk</span></div></div></div></div>
<div class="row g-4"><div class="col-lg-8"><div class="content-card"><h4>Perolehan Suara Kontestan</h4><canvas id="contestantChart"></canvas></div></div><div class="col-lg-4"><div class="content-card"><h4>Periode Aktif</h4><?php if($period):?><strong><?=e($period['nama_periode'])?></strong><p class="mb-1"><?=e($period['tanggal_mulai'])?> s/d</p><p><?=e($period['tanggal_selesai'])?></p><?php else:?><p class="text-muted">Tidak ada periode aktif saat ini.</p><?php endif;?></div></div></div>
</div></main>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('contestantChart'),{type:'bar',data:{labels:<?=json_encode(array_column($rows,'nama'))?>,datasets:[{label:'Jumlah Suara',data:<?=json_encode(array_map('intval',array_column($rows,'suara')))?>,backgroundColor:'#7b1e2b'}]},options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,ticks:{precision:0}}}}});
</script>
<?php require_once __DIR__.'/../includes/footer.php'; ?>
