<?php require 'config.php'; $u=login(); $id=(int)($_GET['id']??0); $err='';
$j=q('SELECT j.*,f.judul FROM jadwal j JOIN film f ON f.id=j.film_id WHERE j.id=?',$id)->fetch_assoc(); if(!$j) go('index.php');
$semua=[]; foreach(range('A','E') as $b) for($n=1;$n<=8;$n++) $semua[]="$b$n";
if($_SERVER['REQUEST_METHOD']==='POST'){
 $pilih=array_unique(array_intersect($_POST['kursi']??[],$semua));
 if(!$pilih) $err='Pilih minimal satu kursi.';
 else { $db->begin_transaction();
  try{ q('INSERT INTO pemesanan(user_id,jadwal_id,total) VALUES(?,?,?)',$u['id'],$id,count($pilih)*$j['harga']); $pid=$db->insert_id;
   foreach($pilih as $k) q('INSERT INTO kursi VALUES(?,?,?)',$pid,$id,$k);
   $db->commit(); go('riwayat.php'); }
  catch(mysqli_sql_exception){ $db->rollback(); $err='Kursi baru saja dipesan orang lain. Pilih kursi lain.'; }
 }
}
$isi=array_column(q('SELECT nomor FROM kursi WHERE jadwal_id=?',$id)->fetch_all(MYSQLI_ASSOC),'nomor');
head('Pilih kursi'); ?>
<h1><?=e($j['judul'])?></h1><p class="err"><?=e($err)?></p><form method="post"><?=csrf()?><div class="layar">Layar</div><div class="kursi">
<?php foreach($semua as $k): ?><label><input type="checkbox" name="kursi[]" value="<?=$k?>" <?=in_array($k,$isi)?'disabled':''?>><span><?=$k?></span></label><?php endforeach ?></div>
<p>Total: <strong id="total" data-harga="<?=$j['harga']?>">Rp 0</strong></p><button>Pesan tiket (simulasi bayar)</button></form>
<?php foot();
