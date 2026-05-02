<?php
session_start();
include "koneksi.php"; 


if(isset($_POST['simpan'])){
    $nis   = $_POST['nis'];
    $nama  = $_POST['nama'];
    $tugas = $_POST['tugas'];
    $uts   = $_POST['uts'];
    $uas   = $_POST['uas'];

    
    $query = "INSERT INTO siswa (nis, nama, nilai_tugas, nilai_uts, nilai_uas) 
              VALUES ('$nis', '$nama', '$tugas', '$uts', '$uas')";
    
    if(mysqli_query($koneksi, $query)){
        header("Location: index.php"); 
    } else {
        echo "Gagal menyimpan data.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Siswa</title>
   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Tambah Data Nilai Siswa</h4>
                </div>
                <div class="card-body">
                    <form method="post" action="">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">NIS</label>
                                <input type="text" name="nis" class="form-control" placeholder="Nomor Induk" required>
                            </div>
                            <div class="col-md-8 mb-3">
                                <label class="form-label">Nama Siswa</label>
                                <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required>
                            </div>
                        </div>
                        
                        <hr>
                        <h5 class="text-secondary mb-3">Input Nilai</h5>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Tugas</label>
                                <input type="number" name="tugas" class="form-control" placeholder="0-100" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">UTS</label>
                                <input type="number" name="uts" class="form-control" placeholder="0-100" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">UAS</label>
                                <input type="number" name="uas" class="form-control" placeholder="0-100" required>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" name="simpan" class="btn btn-success">Simpan Data</button>
                            <a href="index.php" class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>