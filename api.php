<?php
require __DIR__.'/config.php';
$action=$_GET['action']??'';
if ($action==='login') {
  require_csrf(); $s=settings();
  if (!$s || !password_verify((string)($_POST['password']??''),$s['password_hash']??'') || !hash_equals((string)($s['username']??''),(string)($_POST['username']??''))) json_response(['ok'=>false,'error'=>'Incorrect username or password.'],401);
  session_regenerate_id(true); $_SESSION['is_admin']=true; json_response(['ok'=>true]);
}
if ($action==='logout') { require_csrf(); $_SESSION=[]; session_destroy(); json_response(['ok'=>true]); }
if ($action==='start') {
  require_csrf(); $name=clean_text((string)($_POST['name']??''),80);
  if ($name==='') json_response(['ok'=>false,'error'=>'Please enter your name.'],422);
  $id=bin2hex(random_bytes(12)); $chat=['id'=>$id,'name'=>$name,'created_at'=>date(DATE_ATOM),'updated_at'=>date(DATE_ATOM),'status'=>'open','messages'=>[]];
  write_chat($id,$chat); $_SESSION['chat_id']=$id; json_response(['ok'=>true,'chat'=>$chat]);
}
if ($action==='send') {
  require_csrf(); $id=(string)($_POST['chat_id']??''); $chat=read_chat($id);
  if (!$chat) json_response(['ok'=>false,'error'=>'Chat not found.'],404);
  if (!is_admin() && (($_SESSION['chat_id']??'')!==$id)) json_response(['ok'=>false,'error'=>'Not allowed.'],403);
  $body=clean_text((string)($_POST['message']??''),2000); if ($body==='') json_response(['ok'=>false,'error'=>'Message is empty.'],422);
  $chat['messages'][]=['sender'=>is_admin()?'admin':'customer','text'=>$body,'time'=>date(DATE_ATOM)];
  $chat['updated_at']=date(DATE_ATOM); write_chat($id,$chat); json_response(['ok'=>true,'chat'=>$chat]);
}
if ($action==='poll') {
  $id=(string)($_GET['chat_id']??''); $chat=read_chat($id);
  if (!$chat) json_response(['ok'=>false,'error'=>'Chat not found.'],404);
  if (!is_admin() && (($_SESSION['chat_id']??'')!==$id)) json_response(['ok'=>false,'error'=>'Not allowed.'],403);
  json_response(['ok'=>true,'chat'=>$chat]);
}
if ($action==='list') { require_admin(); $list=[]; foreach(all_chats() as $c) $list[]=['id'=>$c['id'],'name'=>$c['name'],'updated_at'=>$c['updated_at'],'count'=>count($c['messages']??[]),'last'=>end($c['messages'])?:null]; json_response(['ok'=>true,'chats'=>$list]); }
if ($action==='export') {
  require_admin(); $rows=[['Chat ID','Customer','Created At','Sender','Message','Message Time']];
  foreach(all_chats() as $c) foreach(($c['messages']??[]) as $m) $rows[]=[$c['id'],$c['name'],$c['created_at'],$m['sender'],$m['text'],$m['time']];
  header('Content-Type: text/csv; charset=utf-8'); header('Content-Disposition: attachment; filename="nurasleep-chat-export-'.date('Y-m-d').'.csv"');
  $o=fopen('php://output','w'); fprintf($o,chr(0xEF).chr(0xBB).chr(0xBF)); foreach($rows as $r) fputcsv($o,$r); fclose($o); exit;
}
if ($action==='email_report') {
  require_admin(); $s=settings(); $to=trim((string)($s['report_email']??''));
  if (!$to || !filter_var($to,FILTER_VALIDATE_EMAIL)) json_response(['ok'=>false,'error'=>'Set a valid report email in setup/settings first.'],422);
  $chats=all_chats(); $total=0; $lines=['NuraSleep chat report - '.date('Y-m-d'),'Conversations: '.count($chats)];
  foreach($chats as $c) { $n=count($c['messages']??[]); $total+=$n; $lines[]=$c['name'].' — '.$n.' messages — last activity '.$c['updated_at']; }
  $lines[]='Total messages: '.$total;
  $ok=mail($to,'NuraSleep daily chat report - '.date('Y-m-d'),implode("\n",$lines),"From: ".($to));
  json_response(['ok'=>$ok,'message'=>$ok?'Report email submitted to server.':'Email could not be sent. Check hosting mail settings.']);
}
if ($action==='status') json_response(['ok'=>true,'admin'=>is_admin(),'customer_chat_id'=>$_SESSION['chat_id']??null]);
json_response(['ok'=>false,'error'=>'Unknown action.'],404);
