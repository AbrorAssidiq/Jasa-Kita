<?php require_once __DIR__.'/../../app/layout.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $identifier=trim($_POST['identifier']??'');$pw=$_POST['password']??'';
 if($pdo){$field=filter_var($identifier,FILTER_VALIDATE_EMAIL)?'email':'phone';$q=$pdo->prepare("SELECT * FROM users WHERE $field=? LIMIT 1");$q->execute([$identifier]);$u=$q->fetch();if($u&&password_verify($pw,$u['password_hash'])){$_SESSION['user']=['id'=>$u['id'],'name'=>$u['name'],'role'=>$u['role']];header('Location: '.role_home($u['role']));exit;}}
 $error='Email/nomor telepon atau kata sandi belum cocok.';
}
page_start('Masuk','guest','','login-page');
?><section class="login-layout" aria-labelledby="login-title">
 <div class="login-visual">
  <a class="login-logo" href="/public/guest/beranda.php" aria-label="Jasa Kita - beranda"><img src="/assets/img/logo.png" alt="Logo Jasa Kita" width="640" height="640"></a>
  <div class="login-hero"><img src="/assets/img/hero.png" alt="Penyedia jasa Jasa Kita di depan bengkel" width="1536" height="1024"></div>
  <p class="login-visual-copy">Temukan tenaga ahli yang tepat untuk setiap kebutuhan.</p>
 </div>
 <div class="login-card">
  <span class="eyebrow">JASA KITA</span>
  <h1 id="login-title">Selamat datang kembali</h1>
  <p class="login-description">Masuk untuk mengelola pesanan dan layananmu.</p>
  <form class="login-form" method="post" data-confirm>
   <?php if(!empty($error)):?><div class="notice" role="alert"><?=e($error)?></div><?php endif?>
   <div class="field"><label for="login-identifier">Email atau nomor telepon</label><input id="login-identifier" type="text" name="identifier" autocomplete="username" placeholder="nama@email.com atau 08xxxxxxxxxx" required></div>
   <div class="field"><label for="login-password">Kata sandi</label><div class="password-input-wrap"><input id="login-password" type="password" name="password" autocomplete="current-password" required><button class="password-toggle" type="button" aria-controls="login-password" aria-label="Tampilkan kata sandi" aria-pressed="false">Tampilkan</button></div></div>
   <button class="btn btn-primary login-submit" type="submit">Masuk</button>
  </form>
  <p class="login-register">Belum punya akun? <a href="/public/auth/register.php">Daftar sekarang</a></p>
 </div>
</section><?php page_end();