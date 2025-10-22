<?php
/*$db_host - variabel ini digunakan untuk menyimpan nama host kita, yaitu localhost.
$db_user - variabel ini digunakan untuk menyimpan username dari MySQL kita, jika kita menggunakan XAMPP maka default isinya adalah root.
$db_pass - variabel ini digunakan untuk menympan password dari MySQL kita, secara default adalah kosong, maka kita tidak perlu mengisi variabel ini.
$db_name - variabel ini digunakan untuk menyimpan nama database yang sudah kita buat sebelumnya. */

//deklasrasi variabel
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "db_sekolah_php";

$connection = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if($connection) {
  echo "Koneksi Berhasil!";
} else {
  echo "Koneksi Gagal! : ". mysqli_connect_error();
}
/*Dari kode diatas, kita membuat sebuah kondisi atau pengecekan apakah variabel $connection itu bernilai TRUE atau FALSE atau terpenuhi atau tidak.

Maka jika kondisi dari variabel $connection itu terpenuhi maka jika kita akses koneksi kita di web browser dengan cara mengetikkan http://localhost/sekolah/koneksi.php,
maka akan keluar pesan : Koneksi Berhasil! */
?>