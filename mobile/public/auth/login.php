<?php
require_once __DIR__ . '/../../app/layout.php';

if (!empty($_SESSION['user'])) {
    header('Location: ' . role_home($_SESSION['user']['role'] ?? 'customer'));
    exit;
}

$requestedRole = $_SERVER['REQUEST_METHOD'] === 'POST'
    ? ($_POST['requested_role'] ?? '')
    : ($_GET['role'] ?? '');

if (!is_string($requestedRole) || !in_array($requestedRole, ['customer', 'provider'], true)) {
    $requestedRole = '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['identifier'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($pdo) {
        $field = filter_var($identifier, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';
        $query = $pdo->prepare("SELECT * FROM users WHERE $field = ? LIMIT 1");
        $query->execute([$identifier]);
        $user = $query->fetch();

        if (
            $user
            && password_verify($password, $user['password_hash'])
            && ($requestedRole === '' || $user['role'] === $requestedRole)
        ) {
            unset($_SESSION['guest'], $_SESSION['auth_notice']);
            $_SESSION['user'] = [
                'id' => $user['id'],
                'name' => $user['name'],
                'role' => $user['role'],
            ];
            header('Location: ' . role_home($user['role']));
            exit;
        }
    }

    $error = $requestedRole === ''
        ? 'Email/nomor telepon atau kata sandi belum cocok.'
        : 'Email/nomor telepon, kata sandi, atau jenis akun belum sesuai.';
}

$authNotice = $_SESSION['auth_notice'] ?? '';
unset($_SESSION['auth_notice']);

page_start('Masuk', 'guest', '', 'login-page');
?>
<section class="login-layout" aria-labelledby="login-title">
    <div class="login-visual">
        <a
            class="login-logo"
            href="/public/guest/beranda.php"
            aria-label="Jasa Kita - beranda"
        >
            <img
                src="/assets/img/logo.png"
                alt="Logo Jasa Kita"
                width="640"
                height="640"
            >
        </a>
        <div class="login-hero">
            <img
                src="/assets/img/hero.png"
                alt="Penyedia jasa Jasa Kita di depan bengkel"
                width="1536"
                height="1024"
            >
        </div>
        <p class="login-visual-copy">
            Temukan tenaga ahli yang tepat untuk setiap kebutuhan.
        </p>
    </div>

    <div class="login-card">
        <span class="eyebrow">JASA KITA</span>
        <h1 id="login-title">Selamat datang kembali</h1>
        <p class="login-description">
            Jelajahi layanan sebagai pengunjung, atau masuk untuk mengelola akun Pelanggan dan Provider.
        </p>

        <?php if ($authNotice !== ''): ?>
            <div class="notice" role="alert"><?= e($authNotice) ?></div>
        <?php endif; ?>

        <form class="guest-access" method="post" action="/public/auth/guest.php">
            <button class="btn btn-primary guest-access-button" type="submit">
                Lanjutkan sebagai Pengunjung
            </button>
        </form>

        <div class="login-divider">
            <span>atau masuk dengan akun</span>
        </div>

        <div class="login-role-links" aria-label="Pilih jenis akun">
            <a
                class="<?= $requestedRole === 'customer' ? 'active' : '' ?>"
                href="/public/auth/login.php?role=customer"
            >Masuk sebagai Pelanggan</a>
            <a
                class="<?= $requestedRole === 'provider' ? 'active' : '' ?>"
                href="/public/auth/login.php?role=provider"
            >Masuk sebagai Provider</a>
        </div>

        <form class="login-form" method="post" data-confirm>
            <?php if (!empty($error)): ?>
                <div class="notice" role="alert"><?= e($error) ?></div>
            <?php endif; ?>
            <input
                type="hidden"
                name="requested_role"
                value="<?= e($requestedRole) ?>"
            >
            <div class="field">
                <label for="login-identifier">Email atau nomor telepon</label>
                <input
                    id="login-identifier"
                    type="text"
                    name="identifier"
                    autocomplete="username"
                    placeholder="nama@email.com atau 08xxxxxxxxxx"
                    required
                >
            </div>
            <div class="field">
                <label for="login-password">Kata sandi</label>
                <div class="password-input-wrap">
                    <input
                        id="login-password"
                        type="password"
                        name="password"
                        autocomplete="current-password"
                        required
                    >
                    <button
                        class="password-toggle"
                        type="button"
                        aria-controls="login-password"
                        aria-label="Tampilkan kata sandi"
                        aria-pressed="false"
                    >Tampilkan</button>
                </div>
            </div>
            <button class="btn btn-primary login-submit" type="submit"><?= $requestedRole === 'provider'
                ? 'Masuk sebagai Provider'
                : ($requestedRole === 'customer' ? 'Masuk sebagai Pelanggan' : 'Masuk') ?></button>
        </form>

        <p class="login-register">
            Belum punya akun? <a href="/public/auth/register.php">Daftar sekarang</a>
        </p>
    </div>
</section>
<?php page_end(); ?>
