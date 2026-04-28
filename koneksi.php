<?php
   $_SERVER = "localhost";
   $username = "root";
   $password = "";
   $database = "db_pablo";

   $corn = mysqli_connect($_SERVER, $username, $password, $database);

   if (mysql_connect_error()) {
    echo "koneksi gagal";
   } else {
    echo "koneksi berhasil";
   }

?>
