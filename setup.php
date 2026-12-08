<?php
require __DIR__.'/config.php';
$exists = is_file(__DIR__.'/admin_auth.php');
$error = '';
if (!$exists && $_SERVER['REQUEST_METHOD']==='POST') {
  $user = trim($_POST['username'] ?? '');
  $pass = $_POST['password'] ?? '';
  if (strlen($user)<4 || strlen($pass)<10) $error='Username minimal 4 karakter dan password minimal 10 karakter.';
  elseif (!preg_match('/^[a-zA-Z0-9_.-]+$/',$user)) $error='Username hanya boleh berisi huruf, angka, titik, garis bawah, dan strip.';
  else {
    $content = "<?php\nreturn ".var_export(['username'=>$user,'password_hash'=>password_hash($pass,PASSWORD_DEFAULT)],true).";\n";
    if (file_put_contents(__DIR__.'/admin_auth.php',$content,LOCK_EX)!==false) { header('Location: admin.php'); exit; }
    $error='Gagal menyimpan akun. Periksa izin tulis folder.';
  }
}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Setup Admin</title><link rel="stylesheet" href="style.css"></head><body class="admin-body"><main class="admin-card"><p class="eyebrow">WEDDING INVITATION</p><h1>Setup Admin</h1><?php if($exists): ?><p>Akun admin sudah dibuat. Halaman setup terkunci.</p><a class="gold-btn" href="admin.php">Ke halaman login</a><?php else: ?><p>Buat akun admin pertama kali. Simpan password dengan aman.</p><?php if($error): ?><p class="error"><?=e($error)?></p><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Username</label><input name="username" required minlength="4" autocomplete="username"><label>Password (minimal 10 karakter)</label><input type="password" name="password" required minlength="10" autocomplete="new-password"><button class="gold-btn">Buat akun admin</button></form><?php endif; ?></main></body></html>