<?php require 'config.php'; if(login()['role']!=='admin') go('index.php'); $err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $a=$_POST['aksi']; $id=(int)($_POST['id']??0);
 if($a==='film'){ $d=[trim($_POST['judul']),trim($_POST['genre']),(int)$_POST['durasi']];
  $id ? q('UPDATE film SET judul=?,genre=?,durasi=? WHERE id=?',...[...$d,$id]) : q('INSERT INTO film(judul,genre,durasi) VALUES(?,?,?)',...$d); }
 if($a==='hapusfilm') q('DELETE FROM film WHERE id=?',$id);
 if($a==='jadwal') q('INSERT INTO jadwal(film_id,bioskop_id,waktu,harga) VALUES(?,?,?,?)',$_POST['film'],$_POST['bioskop'],str_replace('T',' ',$_POST['waktu']),(int)$_POST['harga']);
 if($a==='hapusjadwal') q('DELETE FROM jadwal WHERE id=?',$id);
 go('admin.php');
}
$edit=q('SELECT * FROM film WHERE id=?',(int)($_GET['edit']??0))->fetch_assoc();
$film=q('SELECT * FROM film')->fetch_all(MYSQLI_ASSOC);
function hapus($aksi,$id){ return '<form method="post" class="hapus">'.csrf().'<input type="hidden" name="aksi" value="'.$aksi.'"><input type="hidden" name="id" value="'.$id.'"><button>Hapus</button></form>'; }
head('Admin'); ?>
<h1><?=$edit?'Ubah film':'Tambah film'?></h1>
<form method="post" class="box"><?=csrf()?><input type="hidden" name="aksi" value="film"><input type="hidden" name="id" value="<?=$edit['id']??0?>">
<label>Judul<input name="judul" value="<?=e($edit['judul']??'')?>" required></label><label>Genre<input name="genre" value="<?=e($edit['genre']??'')?>" required></label>
<label>Durasi (menit)<input type="number" min="1" name="durasi" value="<?=$edit['durasi']??''?>" required></label><button>Simpan film</button></form>
<table><?php foreach($film as $f): ?><tr><td><?=e($f['judul'])?></td><td><a href="?edit=<?=$f['id']?>">Ubah</a></td><td><?=hapus('hapusfilm',$f['id'])?></td></tr><?php endforeach ?></table>
<h1>Tambah jadwal</h1><form method="post" class="box"><?=csrf()?><input type="hidden" name="aksi" value="jadwal">
<label>Film<select name="film"><?php foreach($film as $f) echo "<option value='{$f['id']}'>".e($f['judul']).'</option>'; ?></select></label>
<label>Bioskop<select name="bioskop"><?php foreach(q('SELECT * FROM bioskop') as $b) echo "<option value='{$b['id']}'>".e($b['nama']).'</option>'; ?></select></label>
<label>Waktu<input type="datetime-local" name="waktu" required></label><label>Harga<input type="number" min="1000" name="harga" required></label><button>Simpan jadwal</button></form>
<table><?php foreach(q('SELECT j.id,j.waktu,f.judul FROM jadwal j JOIN film f ON f.id=j.film_id ORDER BY j.waktu') as $j): ?><tr><td><?=e($j['judul'])?></td><td><?=e($j['waktu'])?></td><td><?=hapus('hapusjadwal',$j['id'])?></td></tr><?php endforeach ?></table>
<?php foot();
