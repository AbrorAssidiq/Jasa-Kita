<?php
require_once __DIR__ . '/../../app/layout.php';

$isAdminAuthFlow = ($_GET['role'] ?? $_POST['role'] ?? '') === 'admin';
$csrfSessionKey = 'password_reset_request_csrf';
if (empty($_SESSION[$csrfSessionKey]) || !is_string($_SESSION[$csrfSessionKey])) {
    $_SESSION[$csrfSessionKey] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION[$csrfSessionKey];
$notice = $_SESSION['password_reset_notice'] ?? '';
unset($_SESSION['password_reset_notice']);
$error = '';

$mailFrom = trim(getenv('MAIL_FROM') ?: '');
$baseUrl = rtrim(BASE_URL, '/');
$baseUrlParts = parse_url($baseUrl);
$baseUrlParts = is_array($baseUrlParts) ? $baseUrlParts : [];
$baseScheme = strtolower($baseUrlParts['scheme'] ?? '');
$baseHost = strtolower($baseUrlParts['host'] ?? '');
$isLocalHttpHost = in_array($baseHost, ['localhost', '127.0.0.1', '::1', '[::1]'], true);
$validBaseUrl = filter_var($baseUrl, FILTER_VALIDATE_URL) !== false
    && ($baseScheme === 'https' || ($baseScheme === 'http' && $isLocalHttpHost))
    && empty($baseUrlParts['user'])
    && empty($baseUrlParts['pass'])
    && empty($baseUrlParts['path'])
    && empty($baseUrlParts['query'])
    && empty($baseUrlParts['fragment']);
$mailConfigured = filter_var($mailFrom, FILTER_VALIDATE_EMAIL) !== false
    && $validBaseUrl
    && function_exists('mail');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedToken = $_POST['csrf_token'] ?? '';
    $emailInput = $_POST['email'] ?? '';
    $email = is_string($emailInput) ? trim($emailInput) : '';

    if (!is_string($postedToken) || !hash_equals($csrfToken, $postedToken)) {
        $error = 'Permintaan tidak valid. Muat ulang halaman, lalu coba lagi.';
    } elseif (
        strlen($email) > 190
        || !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {
        $error = 'Masukkan alamat email yang valid.';
    } elseif (!$pdo) {
        $error = 'Layanan akun sedang tidak tersedia. Coba lagi nanti.';
    } elseif (!$mailConfigured) {
        $error = 'Pemulihan email belum dikonfigurasi. Hubungi administrator.';
    } else {
        $remoteAddress = $_SERVER['REMOTE_ADDR'] ?? '';
        $requestIp = filter_var($remoteAddress, FILTER_VALIDATE_IP)
            ? $remoteAddress
            : '0.0.0.0';

        try {
            $pdo->exec(
                'DELETE FROM password_resets
                 WHERE created_at < DATE_SUB(NOW(), INTERVAL 30 DAY)'
            );
            $rateLimit = $pdo->prepare(
                'SELECT COUNT(*) FROM password_resets
                 WHERE request_ip = ?
                   AND created_at >= DATE_SUB(NOW(), INTERVAL 15 MINUTE)'
            );
            $rateLimit->execute([$requestIp]);

            if ((int) $rateLimit->fetchColumn() >= 5) {
                $error = 'Terlalu banyak permintaan. Silakan coba lagi beberapa menit lagi.';
            } else {
                $userQuery = $pdo->prepare(
                    'SELECT id FROM users WHERE email = ? LIMIT 1'
                );
                $userQuery->execute([$email]);
                $user = $userQuery->fetch();

                if ($user) {
                    $pdo->prepare(
                        'UPDATE password_resets
                         SET used_at = NOW()
                         WHERE user_id = ? AND used_at IS NULL'
                    )->execute([$user['id']]);

                    $token = bin2hex(random_bytes(32));
                    $tokenHash = hash('sha256', $token);
                    $insert = $pdo->prepare(
                        'INSERT INTO password_resets
                            (user_id, token_hash, request_ip, expires_at)
                         VALUES (?, ?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR))'
                    );
                    $insert->execute([$user['id'], $tokenHash, $requestIp]);
                    $resetId = $pdo->lastInsertId();

                    $resetUrl = $baseUrl
                        . '/public/auth/reset-password.php?token='
                        . rawurlencode($token)
                        . ($isAdminAuthFlow ? '&role=admin' : '');
                    $subject = 'Reset kata sandi Jasa Kita';
                    $message = "Kami menerima permintaan untuk mengatur ulang kata sandi akun Jasa Kita Anda.\r\n\r\n"
                        . "Buka tautan berikut dalam satu jam untuk membuat kata sandi baru:\r\n"
                        . $resetUrl
                        . "\r\n\r\nJika Anda tidak meminta reset kata sandi, abaikan email ini.";
                    $headers = "From: Jasa Kita <{$mailFrom}>\r\n"
                        . "MIME-Version: 1.0\r\n"
                        . "Content-Type: text/plain; charset=UTF-8\r\n";

                    if (!mail($email, $subject, $message, $headers)) {
                        $pdo->prepare(
                            'UPDATE password_resets SET used_at = NOW() WHERE id = ?'
                        )->execute([$resetId]);
                        error_log('Jasa Kita could not hand off a password reset email to the configured mail transport.');
                    }
                } else {
                    $pdo->prepare(
                        'INSERT INTO password_resets (user_id, token_hash, request_ip, expires_at)
                         VALUES (NULL, NULL, ?, NULL)'
                    )->execute([$requestIp]);
                }

                $_SESSION['password_reset_notice'] =
                    'Jika email tersebut terdaftar, tautan reset akan dikirim. Periksa folder Spam; jika tidak menerima email, hubungi administrator.';
                header(
                    'Location: /public/auth/forgot-password.php'
                    . ($isAdminAuthFlow ? '?role=admin' : '')
                );
                exit;
            }
        } catch (PDOException $exception) {
            error_log('Jasa Kita password reset request failed: ' . $exception->getMessage());
            $error = 'Pemulihan kata sandi belum siap. Pastikan database/schema.sql sudah diimpor.';
        }
    }
}

page_start(
    'Lupa kata sandi',
    $isAdminAuthFlow ? 'admin' : 'guest',
    '',
    $isAdminAuthFlow ? 'admin-auth-page' : ''
);
section_heading(
    'BANTUAN AKUN',
    'Lupa kata sandi?',
    'Masukkan email yang terhubung ke akun Anda. Jika terdaftar, kami akan mengirim tautan untuk membuat kata sandi baru.'
);
?>
<?php if ($notice !== ''): ?>
    <div class="notice" role="status"><?= e($notice) ?></div>
<?php endif; ?>
<?php if ($error !== ''): ?>
    <div class="notice" role="alert"><?= e($error) ?></div>
<?php endif; ?>
<form class="form" method="post">
    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
    <div class="field">
        <label for="reset-email">Email akun</label>
        <input
            id="reset-email"
            type="email"
            name="email"
            autocomplete="email"
            required
        >
    </div>
    <button class="btn btn-primary" type="submit">Kirim tautan reset</button>
</form>
<p class="login-register">
    <a href="<?= $isAdminAuthFlow
        ? '/public/auth/login.php?role=admin'
        : '/public/auth/login.php' ?>">Kembali ke halaman Masuk</a>
</p>
<?php page_end(); ?>
