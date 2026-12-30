<?php
session_start();
date_default_timezone_set('Asia/Jakarta');
$db = new mysqli('localhost','root','','db_nontonyuk',3307);
function q($sql, ...$p){ global $db; $s=$db->prepare($sql); $s->execute($p); return $s->get_result(); }
function e($v){ return htmlspecialchars((string)$v); }
function rp($n){ return 'Rp '.number_format($n,0,',','.'); }
function go($u){ header("Location: $u"); exit; }
function login(){ if(empty($_SESSION['user'])) go('auth.php'); return $_SESSION['user']; }
$_SESSION['csrf'] ??= bin2hex(random_bytes(16));
if($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf'], $_POST['csrf']??'')) die('Sesi tidak valid, muat ulang halaman.');
function csrf(){ return '<input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">'; }
function head($t){ $u=$_SESSION['user']??null; ?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($t)?> - NontonYuk</title><link rel="stylesheet" href="style.css"></head><body>
<nav><a class="brand" href="index.php">NontonYuk</a>
<?php if($u): ?><a href="riwayat.php">Tiket saya</a><?php if($u['role']==='admin'): ?><a href="admin.php">Admin</a><?php endif ?><a href="auth.php?keluar=1">Keluar</a>
<?php else: ?><a href="auth.php">Masuk</a><?php endif ?></nav><main>
<?php }
function foot(){ echo '</main><script src="script.js"></script></body></html>'; }
