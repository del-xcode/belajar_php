<form method= "POST">
    masukkan angka : <input type="number" nama="angka">
    <input type="submit" nama="kirim" value="kirim">
</form>

<?php
if(isset($_POST["angka"])){
    $newAngka = $_post["angka"];
    for($i=1; $i<=$newAngka; $i++){
        if($i=1 % 2 != 0){
        echo "ini ganjil  $i <br>";
       }   else {
        echo "ini genap $i  <br> ";
    }
}
}

?>
