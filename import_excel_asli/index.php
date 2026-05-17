<?php

$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "latihan"
);

if (!$koneksi) {
    die("Koneksi database gagal");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CRUD Data Siswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

  <div class="row">
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <!-- membuat form input file -->
                                <form method="post" enctype="multipart/form-data" action="proses_upload.php">
                                    Pilih File:
                                    <input class="form-control" name="fileexcel" type="file" required="required">
                                    <br>
                                    <button class="btn btn-sm btn-info" type="submit">Submit</button>
                                </form>
                            </div>
                        </div>
                    </div>

<div class="container mt-5">

    <h2 class="alert alert-primary text-center">
        CRUD Data Siswa SMK BHJ
    </h2>

    <a href="tambah.php" class="btn btn-primary mb-3">
        Tambah Data
    </a>

    <table class="table table-bordered table-striped">

        <thead class="table-dark">

            <tr>

                <th>No</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Tempat Lahir</th>
                <th>Tanggal Lahir</th>
                <th>Jenis Kelamin</th>
                <th>Alamat</th>
                <th>Aksi</th>

            </tr>

        </thead>

        <tbody>

        <?php

        $no = 1;

        $select = mysqli_query(
            $koneksi,
            "SELECT * FROM siswa"
        );

        while($data = mysqli_fetch_array($select)){

        ?>

            <tr>

                <td><?php echo $no++; ?></td>

                <td><?php echo $data['nis']; ?></td>

                <td><?php echo $data['nama_siswa']; ?></td>

                <td><?php echo $data['tempat_lahir']; ?></td>

                <td><?php echo $data['tanggal_lahir']; ?></td>

                <td><?php echo $data['jenis_kelamin']; ?></td>

                <td><?php echo $data['alamat']; ?></td>

                <td>

                    <a href="edit.php?id=<?php echo $data['id_siswa']; ?>"
                       class="btn btn-warning btn-sm">

                        Edit

                    </a>

                    <a href="hapus.php?id=<?php echo $data['id_siswa']; ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Yakin ingin hapus data?')">

                        Hapus

                    </a>

                </td>

            </tr>

        <?php } ?>

        </tbody>

    </table>

</div>

</body>
</html>