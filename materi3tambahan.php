<?php
// Fungsi tanpa parameter
function hello() { 
    echo "Selamat datang di kelas TIA1<br>";
}
hello();

// Fungsi Penjumlahan
function tambah(int $a, int $b) { 
    $hasil = $a + $b;
    return $hasil;
}

// Menampilkan hasil statis (contoh)
echo "Hasil dari 10 + 4 adalah " . tambah(10, 4) . "<br>";

// Fungsi Perkalian
function kali(int $a, int $b) { 
    $hasil = $a * $b;
    return $hasil;
}

echo "Hasil dari 20 * 4 adalah " . kali(20, 4) . "<br><br>";
?>

<form method="POST">
    Masukkan angka 1: <input type="number" name="angka1" required> <br>
    Masukkan angka 2: <input type="number" name="angka2" required> <br>
    <input type="submit" name="kirim" value="Hitung">
</form>

<?php
// Logika saat tombol kirim ditekan
if (isset($_POST["kirim"])) { 
    // Mengambil data dari name="angka1" dan name="angka2"
    $n1 = $_POST["angka1"];
    $n2 = $_POST["angka2"];
    
    // Menampilkan hasil menggunakan fungsi yang sudah dibuat
    echo "<h3>Hasil Perhitungan:</h3>";
    echo "Hasil dari " . $n1 . " + " . $n2 . " adalah " . tambah($n1, $n2) . "<br>";
    echo "Hasil dari " . $n1 . " * " . $n2 . " adalah " . kali($n1, $n2);
}
?>




