<?php
require __DIR__.'/config.php';
require_admin(); if($_SERVER['REQUEST_METHOD']!=='POST') { http_response_code(405); exit('Method not allowed'); }
verify_csrf(); $data=wedding_data();
$allowed=['couple'=>['groom','bride','groomParents','brideParents'],'event'=>['date','time','venue','address','maps','quote','quoteSource'],'story'=>['title','text'],'gift'=>['bank','account','holder','address']];
foreach($allowed as $group=>$keys) foreach($keys as $key) if(isset($_POST[$group][$key])) $data[$group][$key]=trim((string)$_POST[$group][$key]);
$uploadDir=__DIR__.'/uploads';
if(!is_dir($uploadDir)) mkdir($uploadDir,0755,true);
$finfo=new finfo(FILEINFO_MIME_TYPE); $mimeMap=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
foreach(['cover','couple','groom','bride','gallery1','gallery2','gallery3','gallery4'] as $key) {
  if(!isset($_FILES['photos']['tmp_name'][$key]) || $_FILES['photos']['error'][$key]===UPLOAD_ERR_NO_FILE) continue;
  $tmp=$_FILES['photos']['tmp_name'][$key];
  if($_FILES['photos']['error'][$key]!==UPLOAD_ERR_OK || $_FILES['photos']['size'][$key]>5*1024*1024) continue;
  $mime=$finfo->file($tmp); if(!isset($mimeMap[$mime]) || !getimagesize($tmp)) continue;
  $name=$key.'-'.bin2hex(random_bytes(8)).'.'.$mimeMap[$mime];
  if(move_uploaded_file($tmp,$uploadDir.'/'.$name)) $data['photos'][$key]='uploads/'.$name;
}
if(!save_wedding_data($data)) { http_response_code(500); exit('Gagal menyimpan data. Periksa izin tulis data.json.'); }
header('Location: admin.php?saved=1'); exit;
