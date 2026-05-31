<?php

include 'koneksi.php';

$nim = $_POST['nim'];
$nama = $_POST['nama'];
$jurusan = $_POST['jurusan'];

$stmt = $conn->prepare(
    "INSERT INTO mahasiswa (nim, nama, jurusan)
     VALUES (?, ?, ?)"
);

$stmt->bind_param(
    "sss",
    $nim,
    $nama,
    $jurusan
);

if($stmt->execute()){
    header("Location: index.php");
}else{
    echo "Gagal menyimpan data";
}

?>