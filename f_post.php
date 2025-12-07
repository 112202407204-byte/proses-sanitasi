<!DOCTYPE html>
<html>
<head>
    <title>Form POST</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Form Input Data Mahasiswa</h2>

<form action="proses_post_sanitasi.php" method="POST">

    <label>NIM :</label>
    <input type="text" name="nim">

    <label>Nama :</label>
    <input type="text" name="nama">

    <label>Umur :</label>
    <input type="text" name="umur">

    <label>No HP :</label>
    <input type="text" name="hp">

    <label>Tempat Lahir :</label>
    <input type="text" name="tempat">

    <label>Tanggal Lahir :</label>
    <input type="date" name="tanggal">

    <label>Alamat :</label>
    <textarea name="alamat"></textarea>

    <label>Kota :</label>
    <select name="kota">
        <option>Semarang</option>
        <option>Solo</option>
        <option>Salatiga</option>
        <option>Kudus</option>
        <option>Pekalongan</option>
    </select>

    <br>

    <label>Hobi :</label>
    <div class="checkbox-group">

        <label class="checkbox-label">
            <input type="checkbox" name="hobi[]" value="Membaca"> Membaca
        </label>

        <label class="checkbox-label">
            <input type="checkbox" name="hobi[]" value="Olahraga"> Olahraga
        </label>

        <label class="checkbox-label">
            <input type="checkbox" name="hobi[]" value="Musik"> Musik
        </label>

        <label class="checkbox-label">
            <input type="checkbox" name="hobi[]" value="Traveling"> Traveling
        </label>

    </div>

    <br>

    <label>Jenis Kelamin :</label>
    <input type="radio" name="jk" value="Laki-laki"> Laki-laki
    <input type="radio" name="jk" value="Perempuan"> Perempuan

    <br><br>

    <label>Email :</label>
    <input type="email" name="email">

    <br><br>
    <button class="btn-submit" type="submit">Kirim</button>
    <button class="btn-reset" type="reset">Reset</button>

</form>

</div>

</body>
</html>
