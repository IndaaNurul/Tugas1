<?php
include 'koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

/* TAMBAH DATA */
if(isset($_POST['tambah'])){
    $nama = $_POST['nama'];
    $idlevel = $_POST['idlevel'];
    $keterangan = $_POST['keterangan'];
    $tahun_lulus = $_POST['tahun_lulus'];

    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    if($foto != ""){
        move_uploaded_file($tmp, "upload/".$foto);
    }

    mysqli_query($conn, "INSERT INTO studies (nama,idlevel,keterangan,tahun_lulus,foto_sekolah)
    VALUES ('$nama','$idlevel','$keterangan','$tahun_lulus','$foto')");

    header("Location: studies.php");
}

/* HAPUS DATA */
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];

    mysqli_query($conn, "DELETE FROM studies WHERE id='$id'");
    header("Location: studies.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Studies</title>

    <link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.3/dist/lux/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h2>Data Riwayat Pendidikan</h2>

    <a href="index.php" class="btn btn-secondary mb-3">Kembali</a>

    <!-- FORM TAMBAH -->
    <div class="card p-4 mb-4">
        <form method="POST" enctype="multipart/form-data">

            <div class="mb-3">
                <label>Nama Sekolah</label>
                <input type="text" name="nama" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Level</label>
                <select name="idlevel" class="form-control" required>
                    <option value="">-- Pilih Level --</option>

                    <?php
                    $level = mysqli_query($conn, "SELECT * FROM level");
                    while($l = mysqli_fetch_assoc($level)){
                    ?>
                        <option value="<?php echo $l['id']; ?>">
                            <?php echo $l['nama']; ?>
                        </option>
                    <?php } ?>

                </select>
            </div>

            <div class="mb-3">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control"></textarea>
            </div>

            <div class="mb-3">
                <label>Tahun Lulus</label>
                <input type="text" name="tahun_lulus" class="form-control" placeholder="Contoh: 2024">
            </div>

            <div class="mb-3">
                <label>Foto Sekolah</label>
                <input type="file" name="foto" class="form-control">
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
            <th>Nama Sekolah</th>
            <th>Level</th>
            <th>Keterangan</th>
            <th>Tahun Lulus</th>
            <th>Foto</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;

        $query = mysqli_query($conn, "
            SELECT studies.*, level.nama AS level_nama
            FROM studies
            JOIN level ON studies.idlevel = level.id
        ");

        while($data = mysqli_fetch_assoc($query)){
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $data['nama']; ?></td>
            <td><?php echo $data['level_nama']; ?></td>
            <td><?php echo $data['keterangan']; ?></td>
            <td><?php echo $data['tahun_lulus']; ?></td>
            <td>
                <?php if($data['foto_sekolah'] != ""){ ?>
                    <img src="upload/<?php echo $data['foto_sekolah']; ?>" width="80">
                <?php } ?>
            </td>
            <td>
                <a href="studies.php?hapus=<?php echo $data['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">
                    Hapus
                </a>
            </td>
        </tr>
        <?php } ?>

    </table>

</div>

</body>
</html>