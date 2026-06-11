<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrasi — SmartCampus</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>Assets/css/style.css">
</head>
<body>
<div class="auth-wrapper">
  <div class="auth-card" style="max-width:460px">
    <div class="auth-logo">
      <img src="assets/css/download.png" alt="Logo SmartCampus" style="width: 70px; height: auto; display: block; margin: 0 auto 15px auto;">
      <h1>Buat Akun</h1>
      <p>SmartCampus Facility Report</p>
    </div>

    <form method="POST" action="<?= BASE_URL ?>?page=register" novalidate>
      <div class="form-group">
        <label for="nama">Nama Lengkap</label>
        <input type="text" id="nama" name="nama" class="form-control <?= !empty($errors['nama']) ? 'is-invalid' : '' ?>"
               placeholder="Nama lengkap Anda" value="<?= htmlspecialchars($old['nama'] ?? '') ?>" required>
        <?php if (!empty($errors['nama'])): ?><span class="invalid-feedback"><?= $errors['nama'] ?></span><?php endif; ?>
      </div>
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" class="form-control <?= !empty($errors['email']) ? 'is-invalid' : '' ?>"
               placeholder="email@kampus.ac.id" value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>
        <?php if (!empty($errors['email'])): ?><span class="invalid-feedback"><?= $errors['email'] ?></span><?php endif; ?>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" class="form-control <?= !empty($errors['password']) ? 'is-invalid' : '' ?>"
                 placeholder="Min. 6 karakter" required>
          <?php if (!empty($errors['password'])): ?><span class="invalid-feedback"><?= $errors['password'] ?></span><?php endif; ?>
        </div>
        <div class="form-group">
          <label for="confirm_password">Konfirmasi Password</label>
          <input type="password" id="confirm_password" name="confirm_password"
                 class="form-control <?= !empty($errors['confirm_password']) ? 'is-invalid' : '' ?>"
                 placeholder="Ulangi password" required>
          <?php if (!empty($errors['confirm_password'])): ?><span class="invalid-feedback"><?= $errors['confirm_password'] ?></span><?php endif; ?>
        </div>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center">Daftar</button>
    </form>

    <p style="text-align:center;margin-top:18px;font-size:.85rem;color:var(--text-muted)">
      Sudah punya akun? <a href="<?= BASE_URL ?>?page=login" style="color:var(--primary);font-weight:600">Masuk</a>
    </p>
  </div>
</div>
</body>
</html>
