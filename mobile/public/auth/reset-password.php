<?php
require_once __DIR__ . '/../../app/layout.php';

$isAdminAuthFlow = ($_GET['role'] ?? $_POST['role'] ?? '') === 'admin';
header('Referrer-Policy: no-referrer');
header('Cache-Control: no-store, private');

$csrfSessionKey = 'password_reset_update_csrf';
if (empty($_SESSION[$csrfSessionKey]) || !is_string($_SESSION[$csrfSessionKey])) {
    $_SESSION[$csrfSessionKey] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION[$csrfSessionKey];
$token = $_SERVER['REQUEST_METHOD'] === 'POST'
    ? ($_POST['token'] ?? '')
    : ($_GET['token'] ?? '');
$token = is_string($token) ? $token : '';
$tokenIsWellFormed = preg_match('/\A[a-f0-9]{64}\z/i', $token) === 1;
$tokenHash = $tokenIsWellFormed ? hash('sha256', strtolower($token)) : '';
$error = '';
$canReset = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedCsrfToken = $_POST['csrf_token'] ?? '';
    $password = $_POST['password'] ?? '';
    $passwordConfirmation = $_POST['password_confirmation'] ?? '';

    if (!is_string($postedCsrfToken) || !hash_equals($csrfToken, $postedCsrfToken)) {
        $error = 'Permintaan tidak valid. Muat ulang halaman, lalu coba lagi.';
    } elseif (!$tokenIsWellFormed) {
        $error = 'Tautan reset tidak valid atau sudah kedaluwarsa.';
    } elseif (!is_string($password) || strlen($password) < 8) {
        $error = 'Kata sandi harus memiliki minimal 8 karakter.';
    } elseif (
        !is_string($passwordConfirmation)
        || !hash_equals($password, $passwordConfirmation)
    ) {
        $error = 'Konfirmasi kata sandi belum cocok.';
    } elseif (!$pdo) {
        $error = 'Layanan akun sedang tidak tersedia. Coba lagi nanti.';
    } else {
        try {
            $pdo->beginTransaction();
            $resetQuery = $pdo->prepare(
                'SELECT id, user_id
                 FROM password_resets
                 WHERE token_hash = ?
                   AND used_at IS NULL
                   AND expires_at > NOW()
                 LIMIT 1
                 FOR UPDATE'
            );
            $resetQuery->execute([$tokenHash]);
            $reset = $resetQuery->fetch();

            if (!$reset) {
                $pdo->rollBack();
                $error = 'Tautan reset tidak valid atau sudah kedaluwarsa.';
            } else {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                if ($passwordHash === false) {
                    $pdo->rollBack();
                    $error = 'Kata sandi baru tidak dapat disimpan. Coba lagi.';
                } else {
                    $updateUser = $pdo->prepare(
                        'UPDATE users SET password_hash = ? WHERE id = ?'
                    );
                    $updateUser->execute([$passwordHash, $reset['user_id']]);

                    if ($updateUser->rowCount() !== 1) {
                        $pdo->rollBack();
                        $error = 'Akun tidak ditemukan. Minta tautan reset yang baru.';
                    } else {
                        $pdo->prepare(
                            'UPDATE password_resets
                             SET used_at = NOW()
                             WHERE user_id = ? AND used_at IS NULL'
                        )->execute([$reset['user_id']]);
                        $pdo->commit();
                        $_SESSION['auth_notice'] =
                            'Kata sandi berhasil diubah. Silakan masuk dengan kata sandi baru.';
                        header(
                            'Location: /public/auth/login.php'
                            . ($isAdminAuthFlow ? '?role=admin' : '')
                        );
                        exit;
                    }
                }
            }
        } catch (PDOException $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('Jasa Kita password reset completion failed: ' . $exception->getMessage());
            $error = 'Kata sandi belum dapat diperbarui. Periksa database dan coba lagi.';
        }
    }
}

if ($tokenIsWellFormed && $pdo) {
    try {
        $validTokenQuery = $pdo->prepare(
            'SELECT id
             FROM password_resets
             WHERE token_hash = ?
               AND used_at IS NULL
               AND expires_at > NOW()
             LIMIT 1'
        );
        $validTokenQuery->execute([$tokenHash]);
        $canReset = (bool) $validTokenQuery->fetchColumn();
    } catch (PDOException $exception) {
        error_log('Jasa Kita password reset token lookup failed: ' . $exception->getMessage());
        $error = 'Pemulihan kata sandi belum siap. Pastikan database/schema.sql sudah diimpor.';
    }
}

if (!$canReset && $error === '') {
    $error = 'Tautan reset tidak valid atau sudah kedaluwarsa.';
}

page_start(
    'Buat kata sandi baru',
    $isAdminAuthFlow ? 'admin' : 'guest',
    '',
    $isAdminAuthFlow ? 'admin-auth-page' : ''
);
section_heading(
    'BANTUAN AKUN',
    'Buat kata sandi baru',
    'Gunakan kata sandi baru minimal 8 karakter.'
);
?>
<?php if ($error !== ''): ?>
    <div class="notice" role="alert"><?= e($error) ?></div>
<?php endif; ?>
<?php if ($canReset): ?>
    <form class="form" method="post">
        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
        <input type="hidden" name="token" value="<?= e($token) ?>">
        <?php if ($isAdminAuthFlow): ?>
            <input type="hidden" name="role" value="admin">
        <?php endif; ?>
        <div class="field">
            <label for="new-password">Kata sandi baru</label>
            <input
                id="new-password"
                type="password"
                name="password"
                autocomplete="new-password"
                minlength="8"
                required
            >
        </div>
        <div class="field">
            <label for="password-confirmation">Ulangi kata sandi baru</label>
            <input
                id="password-confirmation"
                type="password"
                name="password_confirmation"
                autocomplete="new-password"
                minlength="8"
                required
            >
        </div>
        <button class="btn btn-primary" type="submit">Simpan kata sandi baru</button>
    </form>
<?php else: ?>
    <p class="login-register">
        <a href="<?= $isAdminAuthFlow
            ? '/public/auth/forgot-password.php?role=admin'
            : '/public/auth/forgot-password.php' ?>">Minta tautan reset yang baru</a>
    </p>
<?php endif; ?>
<p class="login-register">
    <a href="<?= $isAdminAuthFlow
        ? '/public/auth/login.php?role=admin'
        : '/public/auth/login.php' ?>">Kembali ke halaman Masuk</a>
</p>
<?php page_end(); ?>
