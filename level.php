<?php
include 'koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

/* TAMBAH DATA */
if(isset($_POST['tambah'])){
    $nama = $_POST['nama'];

    mysqli_query($conn, "INSERT INTO level (nama) VALUES ('$nama')");
    header("Location: level.php");
}

/* HAPUS DATA */
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];

    mysqli_query($conn, "DELETE FROM level WHERE id='$id'");
    header("Location: level.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Level</title>

    <link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.3/dist/lux/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h2>Data Level Pendidikan</h2>

    <a href="index.php" class="btn btn-secondary mb-3">Kembali</a>

    <!-- FORM TAMBAH -->
    <div class="card p-3 mb-4">
        <form method="POST">

            <div class="mb-3">
                <label>Nama Level</label>
                <input type="text" name="nama" class="form-control" placeholder="Contoh: SD / SMP / SMA" required>
            </div>

            <button type="submit" name="tambah" class="btn btn-primary">
                Tambah
            </button>

        </form>
    </div>

    <!-- TABEL -->
    <table class="table table-bordered">
        <tr>
            <th>No</th>
            <th>Nama Level</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        $query = mysqli_query($conn, "SELECT * FROM level");

        while($data = mysqli_fetch_assoc($query)){
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $data['nama']; ?></td>
            <td>
                <a href="level.php?hapus=<?php echo $data['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">
                    Hapus
                </a>
            </td>
        </tr>
        <?php } ?>

    </table>

</div>

</body>
</html>