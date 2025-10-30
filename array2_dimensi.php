<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
</head>
<body>

<?php

$mahasiswa = [
    ["Jaka", "22001", "Informatika"],
    ["Sinta", "22002", "Sistem Informasi"],
    ["Budi", "22003", "Teknik Komputer"]
];


echo "<h3>Data Mahasiswa</h3>";

echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr>
        <th>No</th>
        <th>Nama</th>
        <th>NIM</th>
        <th>Jurusan</th>
      </tr>";

$no = 1;

foreach ($mahasiswa as $data) {
    echo "<tr>";
    echo "<td>" . $no++ . "</td>";
    echo "<td>" . $data[0] . "</td>";
    echo "<td>" . $data[1] . "</td>";
    echo "<td>" . $data[2] . "</td>";
    echo "</tr>";
}

echo "</table>";
?>

</body>
</html>