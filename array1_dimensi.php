<?php

$buah = array("Apel", "Jeruk", "Mangga", "Pisang", "Anggur");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar Buah</title>
</head>
<body>
    <p>Daftar Buah :</p>
    <ol>
    <?php
    for ($i = 0; $i < count($buah); $i++) {
        echo "<li>" . htmlspecialchars($buah[$i]) . "</li>";
    }
    ?>
    </ol>
</body>
</html>

