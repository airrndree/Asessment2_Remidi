<?php
$pageTitle    = 'Dashboard';
$pageSubtitle = 'Selamat datang, ' . $_SESSION['user']['nama'];
$activePage   = 'dashboard';
require_once __DIR__ . '/../layouts/header.php';
?>

<?php if (isset($_SESSION['success'])): ?>
  <div class="alert alert-success"> <?= htmlspecialchars($_SESSION['success']) ?></div>
  <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<div class="stat-grid">
  <div class="stat-card">
    <div class="stat-icon blue"></div>
    <div>
      <div class="stat-value"><?= $totalLaporan ?></div>
      <div class="stat-label">Total Laporan</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon green"></div>
    <div>
      <div class="stat-value"><?= $totalRingan ?></div>
      <div class="stat-label">Status Ringan</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon yellow"></div>
    <div>
      <div class="stat-value"><?= $totalSedang ?></div>
      <div class="stat-label">Status Sedang</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon red"></div>
    <div>
      <div class="stat-value"><?= $totalBerat ?></div>
      <div class="stat-label">Status Berat</div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <span class="card-title">Laporan Terbaru</span>
    <a href="<?= BASE_URL ?>?page=laporan" class="btn btn-outline btn-sm">Lihat Semua</a>
  </div>
  <div class="card-body" style="padding:0">
    <?php if (empty($laporanTerbaru)): ?>
      <div class="empty-state">
        <div class="empty-icon"></div>
        <p>Belum ada laporan. Mulai dengan menambahkan laporan baru.</p>
        <a href="<?= BASE_URL ?>?page=laporan_tambah" class="btn btn-primary">Tambah Laporan</a>
      </div>
    <?php else: ?>
    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>Lokasi</th>
            <th>Waktu</th>
            <th>Jumlah</th>
            <th>Status</th>
            <th>Deskripsi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($laporanTerbaru as $l): ?>
          <tr>
            <td><?= htmlspecialchars($l['lokasi_fasilitas']) ?></td>
            <td><?= date('d/m/Y H:i', strtotime($l['waktu_laporan'])) ?></td>
            <td><?= $l['jumlah_fasilitas_rusak'] ?> unit</td>
            <td>
              <?php
              $badge = ['Ringan'=>'badge-ringan','Sedang'=>'badge-sedang','Berat'=>'badge-berat'];
              $cls   = $badge[$l['status_kerusakan']] ?? 'badge-ringan';
              ?>
              <span class="badge <?= $cls ?>"><?= $l['status_kerusakan'] ?></span>
            </td>
            <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
              <?= htmlspecialchars($l['deskripsi']) ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
