<?php
$pageTitle    = 'Data Laporan';
$pageSubtitle = 'Daftar laporan kerusakan fasilitas kampus';
$activePage   = 'laporan';
require_once __DIR__ . '/../layouts/header.php';
?>

<?php if (isset($_SESSION['success'])): ?>
  <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']) ?></div>
  <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<div class="card">
  <div class="card-header">
    <span class="card-title">Daftar Laporan Saya</span>
    <a href="<?= BASE_URL ?>?page=laporan_tambah" class="btn btn-primary btn-sm">Tambah Laporan</a>
  </div>
  <div class="card-body" style="padding:0">
    <?php if (empty($laporans)): ?>
      <div class="empty-state">
        <div class="empty-icon"></div>
        <p>Belum ada laporan yang tercatat. Tambahkan laporan pertama Anda.</p>
        <a href="<?= BASE_URL ?>?page=laporan_tambah" class="btn btn-primary">Tambah Laporan</a>
      </div>
    <?php else: ?>
    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Lokasi Fasilitas</th>
            <th>Waktu Laporan</th>
            <th>Jumlah Rusak</th>
            <th>Status</th>
            <th>Deskripsi</th>
            <th>Foto Bukti</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($laporans as $i => $l): ?>
          <?php
          $badge = ['Ringan'=>'badge-ringan','Sedang'=>'badge-sedang','Berat'=>'badge-berat'];
          $cls   = $badge[$l['status_kerusakan']] ?? 'badge-ringan';
          ?>
          <tr>
            <td><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($l['lokasi_fasilitas']) ?></td>
            <td><?= date('d/m/Y H:i', strtotime($l['waktu_laporan'])) ?></td>
            <td><?= $l['jumlah_fasilitas_rusak'] ?> unit</td>
            <td><span class="badge <?= $cls ?>"><?= $l['status_kerusakan'] ?></span></td>
            <td style="max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap" title="<?= htmlspecialchars($l['deskripsi']) ?>">
              <?= htmlspecialchars($l['deskripsi']) ?>
            </td>
            <td>
              <?php if ($l['foto_bukti']): ?>
                <a href="<?= BASE_URL ?>Uploads/<?= htmlspecialchars($l['foto_bukti']) ?>" target="_blank">
                  <img src="<?= BASE_URL ?>Uploads/<?= htmlspecialchars($l['foto_bukti']) ?>"
                       class="photo-thumb" alt="Foto bukti"
                       onerror="this.style.display='none';this.nextSibling.style.display='inline'">
                  <span class="photo-link" style="display:none">Lihat</span>
                </a>
              <?php else: ?>—<?php endif; ?>
            </td>
            <td>
              <div style="display:flex;gap:6px">
                <a href="<?= BASE_URL ?>?page=laporan_edit&id=<?= $l['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="<?= BASE_URL ?>?page=laporan_hapus&id=<?= $l['id'] ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('Yakin ingin menghapus laporan ini?')">Hapus</a>
              </div>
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
