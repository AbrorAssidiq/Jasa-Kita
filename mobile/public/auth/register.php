<?php
require_once __DIR__ . '/../../app/layout.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($password) >= 8) {
        try {
            $statement = $pdo->prepare(
                "INSERT INTO users(name, email, password_hash, role) VALUES(?, ?, ?, 'customer')"
            );
            $statement->execute([
                $name,
                $email,
                password_hash($password, PASSWORD_DEFAULT),
            ]);
            header('Location: /public/auth/login.php');
            exit;
        } catch (Throwable $exception) {
            $error = 'Email sudah digunakan atau data tidak valid.';
        }
    } else {
        $error = 'Lengkapi data dan gunakan kata sandi minimal 8 karakter.';
    }
}

page_start('Daftar', 'guest', '', 'register-page');
?>
<nav class="auth-switch" aria-label="Pilih halaman autentikasi">
    <a href="/public/auth/login.php">Masuk</a>
    <a href="/public/auth/register.php" aria-current="page">Daftar akun</a>
</nav>
<?php
section_heading(
    'Mulai dari sini',
    'Buat akun Jasa Kita',
    'Satu akun untuk memesan jasa dan mengembangkan peran sebagai penyedia jasa.'
);
?>
<form class="form" method="post" data-confirm>
    <?php if (!empty($error)): ?>
        <div class="notice"><?= e($error) ?></div>
    <?php endif; ?>
    <div class="field">
        <label>Nama lengkap</label>
        <input name="name" required>
    </div>
    <div class="field">
        <label>Email</label>
        <input type="email" name="email" required>
    </div>
    <div class="field">
        <label>Kata sandi</label>
        <input type="password" name="password" minlength="8" required>
    </div>
    <button class="btn btn-primary">Buat akun</button>
</form>
<?php page_end(); ?>
