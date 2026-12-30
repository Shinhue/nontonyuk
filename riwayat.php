<?php require 'config.php'; $u=login(); head('Tiket saya');
$r=q('SELECT p.id,p.total,f.judul,b.nama,j.waktu,GROUP_CONCAT(k.nomor ORDER BY k.nomor) kursi FROM pemesanan p JOIN jadwal j ON j.id=p.jadwal_id JOIN film f ON f.id=j.film_id JOIN bioskop b ON b.id=j.bioskop_id JOIN kursi k ON k.pemesanan_id=p.id WHERE p.user_id=? GROUP BY p.id ORDER BY p.id DESC',$u['id']); ?>
<h1>Tiket saya</h1><?php if(!$r->num_rows) echo '<p>Belum ada tiket. <a href="index.php">Pilih film</a>.</p>'; ?>
<div class="grid"><?php foreach($r as $t): ?><article class="tiket"><h2><?=e($t['judul'])?></h2><p><?=e($t['nama'])?><br><?=date('d/m/Y H:i',strtotime($t['waktu']))?></p>
<p>Kursi <?=e($t['kursi'])?><br><?=rp($t['total'])?></p><p>Kode NY-<?=$t['id']?></p></article><?php endforeach ?></div>
<?php foot();
