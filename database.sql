CREATE DATABASE db_nontonyuk; USE db_nontonyuk;
CREATE TABLE users(id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) NOT NULL, username VARCHAR(50) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL, role ENUM('user','admin') NOT NULL DEFAULT 'user');
CREATE TABLE film(id INT AUTO_INCREMENT PRIMARY KEY, judul VARCHAR(100) NOT NULL, genre VARCHAR(50) NOT NULL, durasi INT NOT NULL);
CREATE TABLE bioskop(id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) NOT NULL);
CREATE TABLE jadwal(id INT AUTO_INCREMENT PRIMARY KEY, film_id INT NOT NULL, bioskop_id INT NOT NULL, waktu DATETIME NOT NULL, harga INT NOT NULL,
 FOREIGN KEY(film_id) REFERENCES film(id) ON DELETE CASCADE, FOREIGN KEY(bioskop_id) REFERENCES bioskop(id));
CREATE TABLE pemesanan(id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, jadwal_id INT NOT NULL, total INT NOT NULL,
 FOREIGN KEY(user_id) REFERENCES users(id), FOREIGN KEY(jadwal_id) REFERENCES jadwal(id) ON DELETE CASCADE);
CREATE TABLE kursi(pemesanan_id INT NOT NULL, jadwal_id INT NOT NULL, nomor VARCHAR(4) NOT NULL, PRIMARY KEY(jadwal_id,nomor),
 FOREIGN KEY(pemesanan_id) REFERENCES pemesanan(id) ON DELETE CASCADE);
INSERT INTO film(judul,genre,durasi) VALUES('Kekaisaran Rezamachi','Drama',110),('Sinyal Terakhir','Thriller',98),('Kamu yg gila','Komedi',95);
INSERT INTO bioskop(nama) VALUES('NontonYuk Depok'),('NontonYuk Bekasi');
INSERT INTO jadwal(film_id,bioskop_id,waktu,harga) VALUES(1,1,'2027-01-10 13:00',35000),(2,1,'2027-01-10 16:00',40000),(3,2,'2027-01-10 19:00',35000);
