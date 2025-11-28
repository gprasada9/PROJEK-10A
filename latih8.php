<!DOCTYPE HTML>
<html>
<head>
    <title>Belajar Operator</title>
</head>
<body>
<?php
    $name = "Galang Prasada A";
    $univ = "A12.2024.07235";
?>
<p>Nama: <?php echo $name; ?><br>Nomor Univ: <?php echo $univ; ?></p>
<?php
// Menghitung penjualan bersih
$jual = 100000;
$potongan = 0.1;

$net = $jual - ($jual * $potongan);
echo "Penjualan bersih = Rp $net,00";
?>
</body>
</html>