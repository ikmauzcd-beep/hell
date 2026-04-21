<?php
include('inc_header.php');
semak_tahap('admin');

$idpengguna = $katalaluan = $nama = $tahap = "";
$edit_mode = false;
$idedit = "";

/* ===== LOAD DATA UNTUK EDIT ===== */
if (isset($_GET['idpengguna']) && $_GET['idpengguna'] !== "") {
    $idedit = $_GET['idpengguna'];

    $stmt = mysqli_prepare($db, "SELECT idpengguna, nama, tahap FROM pengguna WHERE idpengguna = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $idedit);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        $edit_mode = true;

        $idpengguna = $row['idpengguna'];
        $nama = $row['nama'];
        $tahap = $row['tahap'];
        // katalaluan tak dipaparkan (lebih selamat)
    } else {
        echo "<script>alert('ID tidak diketemui.');</script>";
    }

    mysqli_stmt_close($stmt);
}

/* ===== SIMPAN (INSERT / UPDATE) ===== */
if (isset($_POST['idpengguna'])) {
    $idpengguna = trim($_POST['idpengguna']);
    $katalaluan = trim($_POST['katalaluan']);
    $nama = $_POST['nama'];
    $tahap = $_POST['tahap'];
    $idedit = $_POST['idedit'];

    // (optional) hash password
    // kalau kau dah simpan plain text sebelum ni, kau boleh guna terus $katalaluan,
    // tapi BEST PRACTICE: password_hash.
    $hash = password_hash($katalaluan, PASSWORD_DEFAULT);

    if ($idedit !== "") {
        // UPDATE
        $stmt = mysqli_prepare($db, "
            UPDATE pengguna
            SET idpengguna = ?, katalaluan = ?, nama = ?, tahap = ?
            WHERE idpengguna = ?
        ");
        mysqli_stmt_bind_param($stmt, "sssss", $idpengguna, $hash, $nama, $tahap, $idedit);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    } else {
        // INSERT
        $stmt = mysqli_prepare($db, "
            INSERT INTO pengguna (idpengguna, katalaluan, nama, tahap)
            VALUES (?, ?, ?, ?)
        ");
        mysqli_stmt_bind_param($stmt, "ssss", $idpengguna, $hash, $nama, $tahap);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    echo "<script>
        alert('Berjaya disimpan.');
        window.location.replace('admin_pengguna_senarai.php');
    </script>";
    exit();
}
?>

<form method="POST" action="">
    <input type="hidden" name="idedit" value="<?=$idpengguna?>">

    <p>
        <label>ID Pengguna</label><br>
        <input type="text" name="idpengguna"
               value='<?=$idpengguna;?>' required>
    </p>

    <p>
        <label>Katalaluan</label><br>
        <input type="password" name="katalaluan" value="" required>
        <small>(Untuk mode edit: aku sengaja tak auto-fill password.)</small>
    </p>

    <p>
        <label>Nama</label><br>
        <input type="text" name="nama"
               value='<?php echo $nama; ?>' required>
    </p>

    <p>
        <label>Tahap</label><br>
        <select name="tahap" required>
            <option value="pengguna" <?= ($tahap === 'pengguna') ? 'selected' : '' ?>>Pengguna</option>
            <option value="admin" <?= ($tahap === 'admin') ? 'selected' : '' ?>>Admin</option>
        </select>
    </p>

    <p>
        <button class="btn btn-success btn-sm" type="submit">Simpan</button>
    </p>
</form>

<?php include('inc_footer.php'); ?>