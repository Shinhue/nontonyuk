<?php require 'config.php'; head('Film');
$r=q('SELECT j.*,f.judul,f.genre,f.durasi,b.nama bioskop FROM jadwal j JOIN film f ON f.id=j.film_id JOIN bioskop b ON b.id=j.bioskop_id ORDER BY j.waktu'); ?>
<header class="hero"><h1>Mau nonton apa hari ini?</h1><p>Pilih film, tentukan kursimu, tiket langsung tersimpan.</p></header>
<h2>Jadwal tayang</h2><?php if(!$r->num_rows) echo '<p>Belum ada jadwal tayang.</p>'; ?><div class="grid">
<?php foreach($r as $j): ?><article class="film">
<?php $p="poster/{$j['film_id']}.jpg"; $ada=is_file(__DIR__."/$p"); ?>
<div class="poster p<?=$j['film_id']%3?>" <?php if($ada): ?>style="background:url(<?=$p?>) center/cover"<?php endif ?>><?php if(!$ada): ?><h3><?=e($j['judul'])?></h3><?php endif ?></div>
<div class="info"><p><b><?=e($j['genre'])?></b>, <?=$j['durasi']?> menit</p><p><?=e($j['bioskop'])?><br><?=date('d/m/Y, H:i',strtotime($j['waktu']))?></p>
<p class="harga"><?=rp($j['harga'])?></p><a class="btn" href="pesan.php?id=<?=$j['id']?>">Pilih kursi</a></div></article><?php endforeach ?></div>
<?php foot();
