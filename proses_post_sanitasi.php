<!DOCTYPE html>
<html>
<head>
    <title>Hasil Input</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Hasil Input Data Anda</h2>

<div class="result-box">
<?php

echo "NIM : " . htmlspecialchars($_POST['nim'] ?? '-') . "<br>";
echo "Nama : " . htmlspecialchars($_POST['nama'] ?? '-') . "<br>";
echo "Umur : " . htmlspecialchars($_POST['umur'] ?? '-') . "<br>";
echo "No HP : " . htmlspecialchars($_POST['hp'] ?? '-') . "<br>";
echo "Tempat Lahir : " . htmlspecialchars($_POST['tempat'] ?? '-') . "<br>";
echo "Tanggal Lahir : " . htmlspecialchars($_POST['tanggal'] ?? '-') . "<br>";
echo "Alamat : " . htmlspecialchars($_POST['alamat'] ?? '-') . "<br>";
echo "Kota : " . htmlspecialchars($_POST['kota'] ?? '-') . "<br>";

echo "<br><strong>Hobi : </strong>";

if (!empty($_POST['hobi'])) {
    foreach ($_POST['hobi'] as $hobi) {
        echo htmlspecialchars($hobi) . ", ";
    }
} else {
    echo "-";
}

echo "<br><br>";

echo "Jenis Kelamin : " . htmlspecialchars($_POST['jk'] ?? '-') . "<br>";
echo "Email : " . htmlspecialchars($_POST['email'] ?? '-') . "<br>";

?>
</div>

<div class="back-button">
    <a href="f_post.php">Kembali</a>
</div>

</div>

</body>
</html>
