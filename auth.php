<?php require 'config.php';
if(isset($_GET['keluar'])){ session_destroy(); go('auth.php'); }
$daftar=isset($_GET['daftar']); $err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $un=trim($_POST['username']); $pw=$_POST['password'];
 if($daftar){
  $nama=trim($_POST['nama']);
  if(!$nama||!$un||strlen($pw)<6) $err='Isi semua kolom. Password minimal 6 karakter.';
  else try{ q('INSERT INTO users(nama,username,password) VALUES(?,?,?)',$nama,$un,password_hash($pw,PASSWORD_DEFAULT)); go('auth.php'); }
   catch(mysqli_sql_exception){ $err='Username sudah dipakai.'; }
 } else {
  $u=q('SELECT * FROM users WHERE username=?',$un)->fetch_assoc();
  if($u && password_verify($pw,$u['password'])){ session_regenerate_id(true); $_SESSION['user']=$u; go('index.php'); }
  $err='Username atau password salah.';
 }
}
head($daftar?'Daftar':'Masuk'); ?>
<form method="post" class="box"><h1><?=$daftar?'Daftar akun':'Masuk'?></h1><p class="err"><?=e($err)?></p><?=csrf()?>
<?php if($daftar): ?><label>Nama<input name="nama" required></label><?php endif ?>
<label>Username<input name="username" required></label><label>Password<input type="password" name="password" required></label>
<button><?=$daftar?'Daftar':'Masuk'?></button>
<a href="auth.php<?=$daftar?'':'?daftar=1'?>"><?=$daftar?'Sudah punya akun? Masuk':'Belum punya akun? Daftar'?></a></form>
<?php foot();
