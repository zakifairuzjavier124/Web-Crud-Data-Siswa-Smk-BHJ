<?php

$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "latihan"
);

if(isset($_POST['simpan'])){

    $nis = $_POST['nis'];
    $nama = $_POST['nama_siswa'];
    $tempat = $_POST['tempat_lahir'];
    $tanggal = $_POST['tanggal_lahir'];
    $jk = $_POST['jenis_kelamin'];
    $alamat = $_POST['alamat'];

    mysqli_query($koneksi,
    "INSERT INTO siswa VALUES(

    '',
    '$nis',
    '$nama',
    '$tempat',
    '$tanggal',
    '$jk',
    '$alamat'

    )");

    header("Location:index.php");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <title>Tambah Data</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

    <h2>Tambah Data Siswa</h2>

    <form method="POST">

        <div class="mb-3">

            <label>NIS</label>

            <input type="text"
                   name="nis"
                   class="form-control"
                   required>

        </div>

        <div class="mb-3">

            <label>Nama Siswa</label>

            <input type="text"
                   name="nama_siswa"
                   class="form-control"
                   required>

        </div>

        <div class="mb-3">

            <label>Tempat Lahir</label>

            <input type="text"
                   name="tempat_lahir"
                   class="form-control"
                   required>

        </div>

        <div class="mb-3">

            <label>Tanggal Lahir</label>

            <input type="date"
                   name="tanggal_lahir"
                   class="form-control"
                   required>

        </div>

        <div class="mb-3">

            <label>Jenis Kelamin</label>

            <select name="jenis_kelamin"
                    class="form-control">

                <option value="Laki-laki">
                    Laki-laki
                </option>

                <option value="Perempuan">
                    Perempuan
                </option>

            </select>

        </div>

        <div class="mb-3">

            <label>Alamat</label>

            <textarea name="alamat"
                      class="form-control"
                      required></textarea>

        </div>

        <button type="submit"
                name="simpan"
                class="btn btn-primary">

            Simpan
        </button>

        <a href="index.php"
           class="btn btn-secondary">

            Kembali
        </a>

    </form>

</div>

</body>
</html>