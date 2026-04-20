<form method= "POST">
    masukkan angka : <input type="number" nama="angka">
    <input type="submit" nama="kirim" value="kirim">
</form>

<?php
if(isset($_POST["angka"])){
    $newAngka = $_post["angka"];
    for($i=1; $i<=$newAngka; $i++){
        echo "ini angka $i; <br>";
    }
 }
?>