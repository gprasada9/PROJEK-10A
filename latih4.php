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
    $a = 7;
    $b = 2;
    echo "\$a=$a<br>";
    echo "\$b=$b<br>";

    $c = $a + $b;
    echo "Hasil dari $a + $b = $c<br>";

    $c = $a / $b;
    echo "Hasil dari $a / $b = $c<br>";
?>
</body>
</html>