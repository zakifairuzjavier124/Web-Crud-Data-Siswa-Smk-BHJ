<?php 
// menghubungkan dengan koneksi
$koneksi = mysqli_connect("localhost", "root", "", "latihan");

// menghubungkan dengan library excel reader
include "excel_reader.php";

// upload file xls
$target = basename($_FILES['fileexcel']['name']);
move_uploaded_file($_FILES['fileexcel']['tmp_name'], $target);

// beri permisi agar file xls dapat dibaca menggunakan variabel $target
chmod($target, 0777);

// mengambil isi file xls menggunakan variabel $target
$data = new Spreadsheet_Excel_Reader($target, false);

// menghitung jumlah baris data yang ada
$jumlah_baris = $data->rowcount($sheet_index = 0);

for ($i = 2; $i <= $jumlah_baris; $i++) {
    
    // menangkap data dan memasukkan ke variabel sesuai dengan kolomnya masing-masing
    $nis           = $data->val($i, 1);
    $nama_siswa    = $data->val($i, 2);
    $tempat_lahir  = $data->val($i, 3);
    $tanggal_lahir = $data->val($i, 4);
    $jenis_kelamin = $data->val($i, 5);
    $alamat        = $data->val($i, 6);

    // MEMPERBAIKI KONDISI IF: Menyesuaikan nama variabel yang dicek agar tidak kosong
    if ($nis != "" && $nama_siswa != "" && $tempat_lahir != "" && $tanggal_lahir != "" && $jenis_kelamin != "" && $alamat != "") {
        
        // QUERY YANG BENAR (Cukup jalankan 1 query saja yang spesifik menyebutkan nama kolomnya)
        $query = "INSERT INTO siswa (nis, nama_siswa, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat) 
                  VALUES ('$nis', '$nama_siswa', '$tempat_lahir', '$tanggal_lahir', '$jenis_kelamin', '$alamat')";

        mysqli_query($koneksi, $query);
    }
}

// hapus kembali file .xls yang diupload tadi menggunakan variabel $target
unlink($target);

// alihkan halaman ke index.php
header("location:index.php");
?>