<!DOCTYPE HTML>
<html>
<head>
    <title>Belajar Operator Modulus</title>
</head>
<body>
<?php
// Replace the placeholders below with your real name and university number
$name = "Nama Anda";
$univ = "12345678";
?>
<p>Nama: <?php echo $name; ?><br>Nomor Univ: <?php echo $univ; ?></p>
<?php
$hal = 9;
if ($hal % 2 == 0)
    echo "Halaman genap";
else
    echo "Halaman ganjil";
?>
</body>
</html>