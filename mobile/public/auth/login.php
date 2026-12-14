<?php
require_once __DIR__ . '/../../app/layout.php';

if (!empty($_SESSION['user'])) {
    header('Location: ' . role_home($_SESSION['user']['role'] ?? 'customer'));
    exit;
}

$requestedRole = $_SERVER['REQUEST_METHOD'] === 'POST'
    ? ($_POST['requested_role'] ?? '')
    : ($_GET['role'] ?? '');

if (!is_string($requestedRole) || !in_array($requestedRole, ['customer', 'provider', 'admin'], true)) {
    $requestedRole = '';
}
$adminLoginPage = $requestedRole === 'admin';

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

page_start(
    $adminLoginPage ? 'Masuk Admin' : 'Masuk',
    $adminLoginPage ? 'admin' : 'guest',
    '',
    'login-page'
);
?>
<section class="login-layout" aria-labelledby="login-title">
    <a
    class="login-brand-bar"
    href="<?= $adminLoginPage ? '/' : '/public/guest/beranda.php' ?>"
    aria-label="<?= $adminLoginPage ? 'Portal Admin Jasa Kita' : 'Jasa Kita - beranda' ?>"
    >
        <img
            class="login-brand-logo"
            src="/assets/img/logo.png"
            alt="Logo Jasa Kita"
            width="48"
            height="48"
        >
        <span class="login-brand-name" aria-hidden="true">
            <span>JASA</span><span>KITA</span>
        </span>
    </a>
    <div class="login-illustration" aria-hidden="true">
        <img
            src="/assets/img/hero-transparent.png"
            alt=""
            width="280"
            height="187"
        >
    </div>
    <div class="login-visual">
        <a
            class="login-logo"
            href="<?= $adminLoginPage ? '/' : '/public/guest/beranda.php' ?>"
            aria-label="<?= $adminLoginPage ? 'Portal Admin Jasa Kita' : 'Jasa Kita - beranda' ?>"
        >
            <img
                src="/assets/img/logo.png"
                alt="Logo Jasa Kita"
                width="640"
                height="640"
            >
        </a>
        <?php if ($adminLoginPage): ?>
            <p class="login-visual-eyebrow">PORTAL WEB JASA KITA</p>
            <h2 class="login-visual-title">Kelola layanan dengan lebih terarah.</h2>
            <p class="login-visual-copy">
                Akses pengelolaan pesanan, pengguna, layanan, dan laporan dalam satu tempat.
            </p>
        <?php else: ?>
            <p class="login-visual-copy">
                Temukan tenaga ahli yang tepat untuk setiap kebutuhan.
            </p>
        <?php endif; ?>
    </div>

    <div class="login-card">
        <?php if (!$adminLoginPage): ?>
            <nav class="auth-switch" aria-label="Pilih halaman autentikasi">
                <a href="/public/auth/login.php" aria-current="page">Masuk</a>
                <a href="/public/auth/register.php">Daftar akun</a>
            </nav>
        <?php else: ?>
            <p class="login-eyebrow">AKSES KHUSUS ADMINISTRATOR</p>
        <?php endif; ?>
        <h1 id="login-title"><?= $adminLoginPage ? 'Masuk ke Portal Admin' : 'Selamat datang kembali' ?></h1>
        <p class="login-description"><?= $adminLoginPage
            ? 'Gunakan akun Admin Anda untuk membuka panel pengelolaan Jasa Kita.'
            : 'Masuk sebagai Pelanggan, Provider, atau Admin.' ?></p>

        <?php if ($authNotice !== ''): ?>
            <div class="notice" role="alert"><?= e($authNotice) ?></div>
        <?php endif; ?>

        <?php if (!$adminLoginPage): ?>
            <form class="guest-access" method="post" action="/public/auth/guest.php">
                <button class="btn btn-primary guest-access-button" type="submit">
                    Lanjutkan sebagai Pengunjung
                </button>
            </form>
        <?php endif; ?>

        <?php if (!$adminLoginPage): ?>
            <div class="login-divider">
                <span>atau masuk dengan akun</span>
            </div>
            <div class="login-role-links" aria-label="Pilih jenis akun">
                <a
                    class="<?= $requestedRole === 'customer' ? 'active' : '' ?>"
                    href="/public/auth/login.php?role=customer"
                    aria-label="Masuk sebagai Pelanggan"
                >Pelanggan</a>
                <a
                    class="<?= $requestedRole === 'provider' ? 'active' : '' ?>"
                    href="/public/auth/login.php?role=provider"
                    aria-label="Masuk sebagai Provider"
                >Provider</a>
                <a
                    class="<?= $requestedRole === 'admin' ? 'active' : '' ?>"
                    href="/public/auth/login.php?role=admin"
                    aria-label="Masuk sebagai Admin"
                >Admin</a>
            </div>
        <?php endif; ?>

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
                : ($requestedRole === 'admin'
                    ? 'Masuk sebagai Admin'
                    : ($requestedRole === 'customer' ? 'Masuk sebagai Pelanggan' : 'Masuk')) ?></button>
        </form>

        <a
            class="login-forgot-link"
            href="<?= $adminLoginPage
                ? '/public/auth/forgot-password.php?role=admin'
                : '/public/auth/forgot-password.php' ?>"
        >
            Lupa kata sandi?
        </a>
        <?php if (!$adminLoginPage): ?>
            <p class="login-register">
                Belum punya akun? <a href="/public/auth/register.php">Daftar sekarang</a>
            </p>
        <?php endif; ?>
    </div>
</section>
<?php page_end(); ?>
