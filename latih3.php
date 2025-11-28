<!DOCTYPE html>
<html>
<head>
    <title>Test Penyisipan PHP Pada HTML</title>
</head>
<body>
    Kapal Asing, Silakan identifikasikan diri Anda! <br>

    <?php
    // Berikut ini adalah inisiasi beberapa variabel
    $namad = "Bejo";
    $namat = "Noto";
    $namab = "Negoro";
    ?>

    <?php
        $name = "Galang Prasada A";
        $univ = "A12.2024.07235";
    ?>
    <p>Nama: <?php echo $name; ?><br>Nomor Univ: <?php echo $univ; ?></p>

    <b>Ini adalah kapal Federasi Planet USS Enterprise.</b><br>

    <?php
        print("Saya $namad, $namat, $namab, kapten kapal.<br>");
        print "$namad, $namat, $namab";
        echo "<br>";
        echo "saya", $namad, $namat, $namab;
    ?>
</body>
</html>