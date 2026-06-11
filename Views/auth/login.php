<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — SmartCampus</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>Assets/css/style.css">
</head>
<body>
<div class="auth-wrapper">
  <div class="auth-card">
    <div class="auth-logo">
      <img src="assets/css/download.png" alt="Logo SmartCampus" style="width: 70px; height: auto; display: block; margin: 0 auto 15px auto;">
      <h1>SmartCampus</h1>
      <p>Facility Report System</p>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
      <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']) ?></div>
      <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (!empty($errors['general'])): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($errors['general']) ?></div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>?page=login" novalidate>
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" class="form-control <?= !empty($errors['email']) ? 'is-invalid' : '' ?>"
               placeholder="operator@kampus.ac.id" value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>
        <?php if (!empty($errors['email'])): ?><span class="invalid-feedback"><?= $errors['email'] ?></span><?php endif; ?>
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" class="form-control <?= !empty($errors['password']) ? 'is-invalid' : '' ?>"
               placeholder="••••••••" required>
        <?php if (!empty($errors['password'])): ?><span class="invalid-feedback"><?= $errors['password'] ?></span><?php endif; ?>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center">Masuk</button>
    </form>

    <p style="text-align:center;margin-top:18px;font-size:.85rem;color:var(--text-muted)">
      Belum punya akun? <a href="<?= BASE_URL ?>?page=register" style="color:var(--primary);font-weight:600">Daftar sekarang</a>
    </p>
  </div>
</div>
</body>
</html>
