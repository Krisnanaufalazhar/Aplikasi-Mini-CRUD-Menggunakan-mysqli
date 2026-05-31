<?php

include 'koneksi.php';

$id = $_GET['id'];

$data = $conn->query("SELECT * FROM mahasiswa WHERE id=$id");

$row = $data->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-warning">
            <h4>Edit Data Mahasiswa</h4>
        </div>

        <div class="card-body">

            <form action="update.php" method="POST">

                <input type="hidden"
                       name="id"
                       value="<?= $row['id']; ?>">

                <div class="mb-3">
                    <label class="form-label">NIM</label>
                    <input type="text"
                           name="nim"
                           class="form-control"
                           value="<?= $row['nim']; ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text"
                           name="nama"
                           class="form-control"
                           value="<?= $row['nama']; ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jurusan</label>
                    <input type="text"
                           name="jurusan"
                           class="form-control"
                           value="<?= $row['jurusan']; ?>"
                           required>
                </div>

                <button type="submit" class="btn btn-warning">
                    Update
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>