<?php
include '../koneksi.php';

$id = $_GET['id'];
$table = $_GET['table'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    if ($table == 'mahasiswa') {
        $umur = $_POST['umur'];
        $jurusan_id = $_POST['jurusan_id'];
        mysqli_query($conn, "UPDATE mahasiswa SET nama='$nama', umur='$umur', jurusan_id='$jurusan_id', updated_at=NOW() WHERE id='$id'");
        header("Location: ../mahasiswa.php?success=3");
    } else {
        mysqli_query($conn, "UPDATE jurusan SET nama='$nama', updated_at=NOW() WHERE id='$id'");
        header("Location: ../jurusan.php?success=3");
    }
    exit();
}

if ($table == 'mahasiswa') {
    $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id='$id'"));
    $jurusan = mysqli_query($conn, "SELECT * FROM jurusan");
} else {
    $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM jurusan WHERE id='$id'"));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<h1>Edit Data <?= ucfirst($table) ?></h1>
<form method="POST">
    <div class="form-container">
        <div class="form-group">
            <label>Nama:</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required>
        </div>
        <?php if ($table == 'mahasiswa') { ?>
        <div class="form-group">
            <label>Umur:</label>
            <input type="text" name="umur" value="<?= htmlspecialchars($data['umur']) ?>" required>
        </div>
        <div class="form-group">
            <label>Jurusan:</label>
            <select name="jurusan_id">
                <?php while($j = mysqli_fetch_assoc($jurusan)) { ?>
                    <option value="<?= $j['id'] ?>" <?= $data['jurusan_id']==$j['id']?'selected':'' ?>>
                        <?= htmlspecialchars($j['nama']) ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <?php } ?>
        <div class="form-submit-container">
            <input type="submit" value="Simpan Perubahan">
        </div>
    </div>
</form>
</body>
</html>
