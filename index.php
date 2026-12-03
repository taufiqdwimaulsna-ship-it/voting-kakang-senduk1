<?php
$pageTitle = 'Pemilihan Kakang Senduk Ponorogo';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

$period = activePeriod($pdo);
$kakangCount = (int) $pdo->query("SELECT COUNT(*) FROM kontestan WHERE kategori='Kakang' AND status='aktif'")->fetchColumn();
$sendukCount = (int) $pdo->query("SELECT COUNT(*) FROM kontestan WHERE kategori='Senduk' AND status='aktif'")->fetchColumn();
$voteCount = (int) $pdo->query("SELECT COUNT(*) FROM voting")->fetchColumn();
$featured = $pdo->query("SELECT * FROM kontestan WHERE status='aktif' ORDER BY kategori, nomor_peserta LIMIT 4")->fetchAll();
?>
<main>
  <section class="hero-section">
    <div class="hero-overlay"></div>
    <div class="container position-relative">
      <div class="row align-items-center min-vh-75">
        <div class="col-lg-8 text-white">
          <span class="hero-badge">Ponorogo Berbudaya</span>
          <h1 class="hero-title">PEMILIHAN KAKANG SENDUK PONOROGO</h1>
          <p class="hero-subtitle">Ajang Pemilihan Generasi Muda Berprestasi, Berbudaya, dan Menginspirasi.</p>
          <div class="d-flex flex-wrap gap-3 mt-4">
            <a href="<?= e($baseUrl) ?>/pages/kontestan.php" class="btn btn-gold btn-lg"><i class="bi bi-grid"></i> Lihat Kontestan</a>
            <a href="<?= e($baseUrl) ?>/pemilih/voting.php" class="btn btn-outline-light btn-lg"><i class="bi bi-check2-circle"></i> Mulai Voting</a>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section class="stats-section">
    <div class="container">
      <div class="row g-3">
        <div class="col-6 col-lg-3"><div class="stat-card"><i class="bi bi-person-standing"></i><strong><?= $kakangCount ?></strong><span>Kontestan Kakang</span></div></div>
        <div class="col-6 col-lg-3"><div class="stat-card"><i class="bi bi-person-standing-dress"></i><strong><?= $sendukCount ?></strong><span>Kontestan Senduk</span></div></div>
        <div class="col-6 col-lg-3"><div class="stat-card"><i class="bi bi-ballot"></i><strong><?= $voteCount ?></strong><span>Suara Masuk</span></div></div>
        <div class="col-6 col-lg-3"><div class="stat-card"><i class="bi bi-calendar2-check"></i><strong><?= $period ? 'Aktif' : 'Tutup' ?></strong><span>Status Voting</span></div></div>
      </div>
    </div>
  </section>
  <section class="section-space">
    <div class="container">
      <div class="section-heading"><span>Kontestan Unggulan</span><h2>Kenali Para Peserta</h2></div>
      <div class="row g-4">
        <?php foreach ($featured as $person): ?>
          <div class="col-sm-6 col-lg-3">
            <article class="contestant-card">
              <img src="<?= e($baseUrl) ?>/<?= e($person['foto'] ?: 'assets/img/default.svg') ?>" alt="<?= e($person['nama']) ?>">
              <div class="contestant-card-body">
                <div class="category-pill"><?= e($person['kategori']) ?></div>
                <small>No. <?= e($person['nomor_peserta']) ?></small>
                <h3><?= e($person['nama']) ?></h3>
                <p><?= e($person['asal_instansi'] ?: '-') ?></p>
                <a class="btn btn-outline-maroon w-100" href="<?= e($baseUrl) ?>/pages/detail-kontestan.php?id=<?= (int) $person['id'] ?>">Detail</a>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
