<!DOCTYPE HTML>
<html>
<head>
    <title>Belajar Struktur Keputusan IF ELSE IF ELSE</title>
</head>
<body>
<?php
    $name = "Galang Prasada A";
    $univ = "A12.2024.07235";
?>
<p>Nama: <?php echo $name; ?><br>Nomor Univ: <?php echo $univ; ?></p>
<?php
$teman = "andi";

if ($teman == "Budi") {
    echo "Budi adalah teman saya";
} elseif ($teman == "andi") {
    echo "Andi adalah teman saya";
} elseif ($teman == "bejo") {
    echo "Saya tidak punya teman";
} else {
    echo "Saya Juga";
}
?>
</body>
</html>