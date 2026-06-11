<?php
$pageTitle    = 'Tambah Laporan';
$pageSubtitle = 'Catat kerusakan fasilitas kampus baru';
$activePage   = 'tambah';
$extraScript  = <<<JS
<script>
document.getElementById('foto_bukti').addEventListener('change', function(e) {
  const file = e.target.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = (ev) => {
    const img = document.getElementById('previewImg');
    img.src = ev.target.result;
    img.style.display = 'block';
    document.querySelector('.upload-text').innerHTML = '<strong>' + file.name + '</strong>';
  };
  reader.readAsDataURL(file);
});

document.getElementById('jumlah_fasilitas_rusak').addEventListener('input', function() {
  const v = parseInt(this.value);
  const el = document.getElementById('statusHint');
  
  if (!v || v < 1) { 
    el.textContent = ''; 
    return; 
  }
  
  if (v <= 3) {
  el.textContent = '→ Status: Ringan';
} else if (v <= 5) {
  el.textContent = '→ Status: Sedang';
} else if (v >= 6) { 
  el.textContent = '→ Status: Berat';
}
});

</script>
JS;
require_once __DIR__ . '/../layouts/header.php';
?>

<div style="max-width:700px; margin: 0 auto; padding-top: 40px">
  <div class="card">
    <div class="card-header">
      <span class="card-title">Form Laporan Kerusakan</span>
      <a href="<?= BASE_URL ?>?page=laporan" class="btn btn-outline btn-sm">← Kembali</a>
    </div>
    <div class="card-body">
      <form method="POST" action="<?= BASE_URL ?>?page=laporan_tambah" enctype="multipart/form-data" novalidate>

        <div class="form-row">
          <div class="form-group">
            <label for="lokasi_fasilitas">Lokasi Fasilitas</label>
            <select id="lokasi_fasilitas" name="lokasi_fasilitas"
                    class="form-control <?= !empty($errors['lokasi']) ? 'is-invalid' : '' ?>" required>
              <option value="">-- Pilih Lokasi --</option>
              <?php
              $lokasiList = ['Gedung A','Gedung B','Gedung C','Ruang Kelas','Laboratorium','Perpustakaan','Kantin','Toilet','Aula','Lapangan'];
              foreach ($lokasiList as $loc):
                $sel = ($old['lokasi'] ?? '') === $loc ? 'selected' : '';
              ?>
              <option value="<?= $loc ?>" <?= $sel ?>><?= $loc ?></option>
              <?php endforeach; ?>
            </select>
            <?php if (!empty($errors['lokasi'])): ?><span class="invalid-feedback"><?= $errors['lokasi'] ?></span><?php endif; ?>
          </div>
          <div class="form-group">
            <label for="waktu_laporan">Waktu Laporan</label>
            <input type="datetime-local" id="waktu_laporan" name="waktu_laporan"
                   class="form-control <?= !empty($errors['waktu']) ? 'is-invalid' : '' ?>"
                   value="<?= htmlspecialchars($old['waktu'] ?? date('Y-m-d\TH:i')) ?>" required>
            <?php if (!empty($errors['waktu'])): ?><span class="invalid-feedback"><?= $errors['waktu'] ?></span><?php endif; ?>
          </div>
        </div>

        <div class="form-group">
          <label for="jumlah_fasilitas_rusak">Jumlah Fasilitas Rusak</label>
          <input type="number" id="jumlah_fasilitas_rusak" name="jumlah_fasilitas_rusak" min="1"
                 class="form-control <?= !empty($errors['jumlah']) ? 'is-invalid' : '' ?>"
                 placeholder="Masukkan jumlah" value="<?= htmlspecialchars($old['jumlah'] ?? '') ?>" required>
          <span class="form-hint" id="statusHint" style="color:var(--primary);font-weight:600"></span>
          <span class="form-hint">1–2 = Ringan | 3–5 = Sedang | >5 = Berat</span>
          <?php if (!empty($errors['jumlah'])): ?><span class="invalid-feedback"><?= $errors['jumlah'] ?></span><?php endif; ?>
        </div>

        <div class="form-group">
          <label for="deskripsi">Deskripsi Kerusakan</label>
          <textarea id="deskripsi" name="deskripsi"
                    class="form-control <?= !empty($errors['deskripsi']) ? 'is-invalid' : '' ?>"
                    placeholder="Jelaskan kondisi kerusakan secara singkat dan jelas..." required><?= htmlspecialchars($old['deskripsi'] ?? '') ?></textarea>
          <?php if (!empty($errors['deskripsi'])): ?><span class="invalid-feedback"><?= $errors['deskripsi'] ?></span><?php endif; ?>
        </div>

        <div class="form-group">
          <label>Foto Bukti Kerusakan</label>
          <label for="foto_bukti" class="upload-area">
            <div class="upload-icon"></div>
            <div class="upload-text">Klik untuk upload foto atau <strong>drag & drop</strong></div>
            <div class="form-hint">Format: JPG, JPEG, PNG — Maks. 5MB</div>
            <img id="previewImg" class="preview-img" alt="Preview">
          </label>
          <input type="file" id="foto_bukti" name="foto_bukti" accept=".jpg,.jpeg,.png" style="display:none">
          <?php if (!empty($errors['foto'])): ?><span class="invalid-feedback" style="display:block"><?= $errors['foto'] ?></span><?php endif; ?>
        </div>

        <div style="display:flex;gap:10px;justify-content:flex-end">
          <a href="<?= BASE_URL ?>?page=laporan" class="btn btn-outline">Batal</a>
          <button type="submit" class="btn btn-primary">Simpan Laporan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
