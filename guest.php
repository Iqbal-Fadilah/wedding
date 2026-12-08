<?php
require __DIR__.'/config.php';
header('Content-Type: application/json; charset=utf-8');
if($_SERVER['REQUEST_METHOD']!=='POST') { http_response_code(405); echo json_encode(['ok'=>false]); exit; }
$name=trim($_POST['name']??''); $message=trim($_POST['message']??''); $attendance=$_POST['attendance']??'';
if(!$name || !$message || !in_array($attendance,['Hadir','Tidak hadir'],true) || strlen($name)>80 || strlen($message)>1000) { http_response_code(422); echo json_encode(['ok'=>false,'message'=>'Mohon lengkapi formulir.']); exit; }
$file=__DIR__.'/wishes.json'; $items=is_file($file)?json_decode(file_get_contents($file),true):[]; if(!is_array($items)) $items=[];
$items[]=['name'=>$name,'message'=>$message,'attendance'=>$attendance,'created_at'=>date('c')];
if(file_put_contents($file,json_encode(array_slice($items,-300),JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE),LOCK_EX)===false) { http_response_code(500); echo json_encode(['ok'=>false]); exit; }
echo json_encode(['ok'=>true,'message'=>'Terima kasih atas doa dan ucapannya!']);
