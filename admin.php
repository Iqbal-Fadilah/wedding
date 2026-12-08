<?php
require __DIR__.'/config.php';
if (isset($_GET['logout'])) { $_SESSION=[]; session_destroy(); header('Location: admin.php'); exit; }
$error='';
if (!is_admin() && $_SERVER['REQUEST_METHOD']==='POST') {
  verify_csrf(); $auth=admin_config();
  if ($auth && hash_equals($auth['username'],trim($_POST['username']??'')) && password_verify($_POST['password']??'',$auth['password_hash'])) {
    session_regenerate_id(true); $_SESSION['wedding_admin']=true; header('Location: admin.php'); exit;
  }
  $error='Username atau password salah.';
}
$data=wedding_data();
$fields=[
 'couple'=>['groom'=>'Nama mempelai pria','bride'=>'Nama mempelai wanita','groomParents'=>'Orang tua mempelai pria','brideParents'=>'Orang tua mempelai wanita'],
 'event'=>['date'=>'Tanggal acara (YYYY-MM-DD)','time'=>'Waktu acara','venue'=>'Nama lokasi','address'=>'Alamat lokasi','maps'=>'Link Google Maps','quote'=>'Kutipan pembuka','quoteSource'=>'Sumber kutipan'],
 'story'=>['title'=>'Judul cerita','text'=>'Cerita perjalanan cinta'],
 'gift'=>['bank'=>'Nama bank','account'=>'Nomor rekening','holder'=>'Nama pemilik rekening','address'=>'Alamat hadiah']
];
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Undangan</title><link rel="stylesheet" href="style.css"></head><body class="admin-body"><main class="admin-wrap"><?php if(!is_admin()): ?><section class="admin-card"><p class="eyebrow">PRIVATE ACCESS</p><h1>Admin Login</h1><p>Masuk untuk mengubah konten undangan.</p><?php if(!is_file(__DIR__.'/admin_auth.php')): ?><p class="error">Akun belum dibuat. Buka <a href="setup.php">setup.php</a> terlebih dahulu.</p><?php endif; ?><?php if($error): ?><p class="error"><?=e($error)?></p><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Username</label><input name="username" required autocomplete="username"><label>Password</label><input type="password" name="password" required autocomplete="current-password"><button class="gold-btn">Login</button></form><a class="back-link" href="index.php">← Lihat undangan</a></section><?php else: ?>
<header class="admin-head"><div><p class="eyebrow">WEDDING CONTROL PANEL</p><h1>Kelola Undangan</h1><p>Perubahan tersimpan akan langsung tampil di halaman publik.</p></div><nav><a href="index.php" target="_blank">Lihat undangan ↗</a><a href="?logout=1">Keluar</a></nav></header>
<?php if(isset($_GET['saved'])): ?><p class="success">Perubahan berhasil disimpan.</p><?php endif; ?>
<form action="save.php" method="post" enctype="multipart/form-data" class="editor-form"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<?php foreach($fields as $group=>$items): ?><section class="editor-card"><h2><?=e(ucfirst($group))?></h2><?php foreach($items as $key=>$label): ?><label><?=e($label)?><?php if(in_array($key,['text','quote','address']) && in_array($group,['story','event','gift'])): ?><textarea name="<?=e($group)?>[<?=e($key)?>]" rows="3"><?=e($data[$group][$key]??'')?></textarea><?php else: ?><input name="<?=e($group)?>[<?=e($key)?>]" value="<?=e($data[$group][$key]??'')?>"><?php endif; ?></label><?php endforeach; ?></section><?php endforeach; ?>
<section class="editor-card"><h2>Foto Undangan</h2><p class="muted">Unggah JPG, PNG atau WebP. Ukuran maksimal 5 MB per foto. Foto lama akan tetap digunakan jika tidak memilih file baru.</p><div class="upload-grid"><?php foreach(['cover'=>'Sampul utama','couple'=>'Foto Our Journey','groom'=>'Foto mempelai pria','bride'=>'Foto mempelai wanita','gallery1'=>'Galeri 1','gallery2'=>'Galeri 2','gallery3'=>'Galeri 3','gallery4'=>'Galeri 4'] as $key=>$label): ?><label><?=e($label)?><input type="file" name="photos[<?=e($key)?>]" accept="image/jpeg,image/png,image/webp"><?php if(!empty($data['photos'][$key])): ?><img src="<?=e($data['photos'][$key])?>" alt="" class="preview"><?php endif; ?></label><?php endforeach; ?></div></section><button class="gold-btn save-wide">Simpan Semua Perubahan</button></form><?php endif; ?></main></body></html>