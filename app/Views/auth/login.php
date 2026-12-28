<div class="login-wrap">
  <form class="login-card" method="post" action="<?= e(url('auth', 'login')) ?>" autocomplete="off">
    <?= Csrf::field() ?>
    <div class="brand brand-lg"><span class="brand-mark">K</span><span>Penilaian KPI</span></div>
    <h2>Masuk ke Sistem</h2>
    <p class="muted">Gunakan username atau NIK dan password Anda.</p>
    <?php if ($error): ?>
      <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>
    <label for="username">Username / NIK</label>
    <input class="input" type="text" id="username" name="username" value="<?= e($login) ?>" required autofocus>
    <label for="password">Password</label>
    <input class="input" type="password" id="password" name="password" required>
    <button class="btn btn-primary btn-block" type="submit">Masuk</button>
  </form>
</div>
