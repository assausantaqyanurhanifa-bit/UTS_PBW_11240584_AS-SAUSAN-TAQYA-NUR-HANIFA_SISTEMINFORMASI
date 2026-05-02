<?php
include "koneksi.php"; 

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM siswa WHERE id='$id'");
$d = mysqli_fetch_array($query);

if(isset($_POST['update'])){
    
    $nama  = $_POST['nama'];
    $tugas = $_POST['tugas'];
    $uts   = $_POST['uts'];
    $uas   = $_POST['uas'];

    
    $sql = "UPDATE siswa SET 
            nama='$nama', 
            nilai_tugas='$tugas', 
            nilai_uts='$uts', 
            nilai_uas='$uas' 
            WHERE id='$id'";
            
    $exec = mysqli_query($koneksi, $sql);

    if($exec){
        header("Location: index.php"); 
    } else {
        echo "Gagal update data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Siswa</title>
  
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">Edit Data Nilai Siswa</h4>
                </div>
                <div class="card-body">
                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Nama Siswa</label>
                            <input type="text" name="nama" class="form-control" value="<?php echo $d['nama']; ?>" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Nilai Tugas</label>
                                <input type="number" name="tugas" class="form-control" value="<?php echo $d['nilai_tugas']; ?>" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Nilai UTS</label>
                                <input type="number" name="uts" class="form-control" value="<?php echo $d['nilai_uts']; ?>" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Nilai UAS</label>
                                <input type="number" name="uas" class="form-control" value="<?php echo $d['nilai_uas']; ?>" required>
                            </div>
                        </div>

                        <div class="mt-3">
                            <button type="submit" name="update" class="btn btn-primary">Update Data</button>
                            <a href="index.php" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>