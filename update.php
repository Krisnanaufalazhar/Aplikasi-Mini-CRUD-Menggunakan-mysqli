<?php

include 'koneksi.php';

$id = $_POST['id'];
$nim = $_POST['nim'];
$nama = $_POST['nama'];
$jurusan = $_POST['jurusan'];

$stmt = $conn->prepare(
    "UPDATE mahasiswa
     SET nim=?, nama=?, jurusan=?
     WHERE id=?"
);

$stmt->bind_param(
    "sssi",
    $nim,
    $nama,
    $jurusan,
    $id
);

if($stmt->execute()){
    header("Location: index.php");
}else{
    echo "Gagal update data";
}

?>