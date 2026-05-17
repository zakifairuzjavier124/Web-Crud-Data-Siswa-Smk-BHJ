<?php

$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "latihan"
);

$id_siswa = $_GET['id'];

$query = mysqli_query(
    $koneksi,
    "SELECT * FROM siswa WHERE id_siswa='$id_siswa'"
);

$data = mysqli_fetch_array($query);

if(isset($_POST['update'])){

    $nis = $_POST['nis'];
    $nama = $_POST['nama_siswa'];
    $tempat = $_POST['tempat_lahir'];
    $tanggal = $_POST['tanggal_lahir'];
    $jk = $_POST['jenis_kelamin'];
    $alamat = $_POST['alamat'];

    mysqli_query($koneksi,

    "UPDATE siswa SET

    nis='$nis',
    nama_siswa='$nama',
    tempat_lahir='$tempat',
    tanggal_lahir='$tanggal',
    jenis_kelamin='$jk',
    alamat='$alamat'

    WHERE id_siswa='$id_siswa'

    ");

    header("Location:index.php");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <title>Edit Data</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

    <h2>Edit Data Siswa</h2>

    <form method="POST">

        <div class="mb-3">

            <label>NIS</label>

            <input type="text"
                   name="nis"
                   value="<?php echo $data['nis']; ?>"
                   class="form-control">

        </div>

        <div class="mb-3">

            <label>Nama Siswa</label>

            <input type="text"
                   name="nama_siswa"
                   value="<?php echo $data['nama_siswa']; ?>"
                   class="form-control">

        </div>

        <div class="mb-3">

            <label>Tempat Lahir</label>

            <input type="text"
                   name="tempat_lahir"
                   value="<?php echo $data['tempat_lahir']; ?>"
                   class="form-control">

        </div>

        <div class="mb-3">

            <label>Tanggal Lahir</label>

            <input type="date"
                   name="tanggal_lahir"
                   value="<?php echo $data['tanggal_lahir']; ?>"
                   class="form-control">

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
                      class="form-control"><?php echo $data['alamat']; ?></textarea>

        </div>

        <button type="submit"
                name="update"
                class="btn btn-success">

            Update
        </button>

        <a href="index.php"
           class="btn btn-secondary">

            Kembali
        </a>

    </form>

</div>

</body>
</html>