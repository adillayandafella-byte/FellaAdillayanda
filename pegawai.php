<?php
session_start();
include 'koneksi.php';
/* ================== AMBIL ID LOGIN ================== */
if(!isset($_SESSION['nip'])){
    header("location:login.php");
    exit;
}

$id_login = $_SESSION['nip'];

/* ================== SIMPAN DATA ================== */

if (isset($_POST['simpan'])) {

    mysqli_query($koneksi, "INSERT INTO pegawai VALUES(
        '',
        '$_POST[nama]',
        '$_POST[nip]',
        '$_POST[jabatan]',
        '$_POST[golongan_pegawai]',
        '$_POST[divisi]',
        '$_POST[no_hp]',
        '$_POST[email]',
        '$_POST[alamat]'
    )");

    header("location:pegawai.php");

}

/* ================== UPDATE DATA ================== */

if (isset($_POST['update'])) {

    mysqli_query($koneksi, "UPDATE pegawai SET
        nama='$_POST[nama]',
        jabatan='$_POST[jabatan]',
        golongan_pegawai='$_POST[golongan_pegawai]',
        divisi='$_POST[divisi]',
        no_hp='$_POST[no_hp]',
        email='$_POST[email]',
        alamat='$_POST[alamat]'
        WHERE nip='$_POST[nip]'
    ");

    header("location:pegawai.php");

}

/* ================== HAPUS DATA ================== */

if (isset($_GET['hapus'])) {

    mysqli_query($koneksi, "
        DELETE FROM pegawai
        WHERE nip='$_GET[hapus]'
        AND nip='$id_login'
    ");

    header("location:pegawai.php");

}

/* ================== EDIT ================== */

$edit = false;

if (isset($_GET['edit'])) {

    $edit = true;

    $data = mysqli_query($koneksi, "
        SELECT * FROM pegawai
        WHERE nip='$_GET[edit]'
        AND nip='$id_login'
    ");

    $d = mysqli_fetch_array($data);

}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Pegawai</title>

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<style>

/* ================= BODY ================= */

body{
    margin:0;
    padding:0;
    background:#f4f6f9;
    font-family:'Segoe UI', sans-serif;
}

/* ================= CONTAINER ================= */

.container{
    width:95%;
    margin:30px auto;
}

/* ================= HEADER ================= */

.header{
    background:linear-gradient(135deg,#006b2d,#00a63e);
    color:white;
    padding:25px 35px;
    border-radius:20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    margin-bottom:25px;
}

.header h2{
    margin:0;
    font-size:32px;
    font-weight:bold;
}

.header p{
    margin-top:5px;
    opacity:0.9;
}

/* ================= BUTTON ================= */

.btn{
    padding:10px 18px;
    border:none;
    border-radius:10px;
    text-decoration:none;
    font-size:14px;
    cursor:pointer;
    transition:0.3s;
    font-weight:600;
}

.btn-green{
    background:white;
    color:#008037;
}

.btn-green:hover{
    background:#e8fff1;
    color:#006b2d;
}

.btn-edit{
    background:#198754;
    color:white;
    border:none;
}

.btn-edit:hover{
    background:#146c43;
    color:white;
}

.btn-hapus{
    background:#dc3545;
    color:white;
    border:none;
}

.btn-hapus:hover{
    background:#bb2d3b;
    color:white;
}

/* ================= CARD ================= */

.card{
    border:none;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 4px 15px rgba(0,0,0,0.08);
}

.card-header{
    padding:18px 25px;
    font-size:18px;
    font-weight:bold;
}

/* ================= FORM ================= */

.form-control{
    border-radius:10px;
    padding:12px;
    border:1px solid #ddd;
}

.form-control:focus{
    border-color:#198754;
    box-shadow:0 0 0 0.15rem rgba(25,135,84,0.25);
}

/* ================= TABLE ================= */

.table{
    background:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 4px 15px rgba(0,0,0,0.08);
}

table thead{
    background:linear-gradient(90deg,#006b2d,#00a63e);
    color:white;
}

table th{
    text-align:center;
    padding:16px;
    font-size:15px;
}

table td{
    vertical-align:middle;
    padding:14px;
    font-size:14px;
}

tbody tr:hover{
    background:#f1fff5;
}

/* ================= RESPONSIVE ================= */

@media(max-width:768px){

    .header{
        flex-direction:column;
        align-items:flex-start;
        gap:15px;
    }

    .header h2{
        font-size:24px;
    }

    table th,
    table td{
        font-size:13px;
    }

}

</style>

</head>

<body>

<div class="container">

    <!-- ================= HEADER ================= -->

    <div class="header">

        <div>
            <h2>Data Pegawai</h2>
            <p>Data pegawai yang sedang login</p>
        </div>

        <a href="pegawai/index.php" class="btn btn-green">
            ← Kembali ke Dashboard
        </a>

    </div>

    <!-- ================= FORM ================= -->

    <div class="card mb-4">

        <div class="card-header bg-success text-white">
            <?= $edit ? 'Edit Pegawai' : 'Data Pegawai'; ?>
        </div>

        <div class="card-body">

            <form method="POST">

                <input type="hidden"
                       name="nip"
                       value="<?= $edit ? $d['nip'] : '' ?>">

                <input type="text"
                       name="nama"
                       placeholder="Nama"
                       value="<?= $edit ? $d['nama'] : '' ?>"
                       class="form-control mb-3"
                       required>

                <input type="text"
                       name="nip"
                       placeholder="NIP"
                       value="<?= $edit ? $d['nip'] : '' ?>"
                       class="form-control mb-3"
                       required>

                <input type="text"
                       name="jabatan"
                       placeholder="Jabatan"
                       value="<?= $edit ? $d['jabatan'] : '' ?>"
                       class="form-control mb-3">

                <input type="text"
                       name="golongan_pegawai"
                       placeholder="Golongan Pegawai"
                       value="<?= $edit ? $d['golongan_pegawai'] : '' ?>"
                       class="form-control mb-3">

                <input type="text"
                       name="divisi"
                       placeholder="Divisi"
                       value="<?= $edit ? $d['divisi'] : '' ?>"
                       class="form-control mb-3">

                <input type="text"
                       name="no_hp"
                       placeholder="No HP"
                       value="<?= $edit ? $d['no_hp'] : '' ?>"
                       class="form-control mb-3">

                <input type="email"
                       name="email"
                       placeholder="Email"
                       value="<?= $edit ? $d['email'] : '' ?>"
                       class="form-control mb-3">

                <input type="text"
                       name="alamat"
                       placeholder="Alamat"
                       value="<?= $edit ? $d['alamat'] : '' ?>"
                       class="form-control mb-3">

                <?php if ($edit) { ?>

                    <button type="submit"
                            name="update"
                            class="btn btn-warning">

                        Update

                    </button>

                    <a href="pegawai.php"
                       class="btn btn-secondary">

                        Batal

                    </a>

                <?php } ?>

            </form>

        </div>

    </div>

    <!-- ================= TABEL ================= -->

    <table class="table table-bordered">

        <thead>

            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIP</th>
                <th>Jabatan</th>
                <th>Golongan</th>
                <th>Divisi</th>
                <th>No HP</th>
                <th>Email</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>

        </thead>

        <tbody>

        <?php

        $no = 1;

        /* ================= HANYA DATA LOGIN ================= */

        $data = mysqli_query($koneksi, "
            SELECT * FROM pegawai
            WHERE nip='$id_login'
        ");

        while ($row = mysqli_fetch_array($data)) {

        ?>

        <tr>

            <td><?= $no++; ?></td>
            <td><?= $row['nama']; ?></td>
            <td><?= $row['nip']; ?></td>
            <td><?= $row['jabatan']; ?></td>
            <td><?= $row['golongan_pegawai']; ?></td>
            <td><?= $row['divisi']; ?></td>
            <td><?= $row['no_hp']; ?></td>
            <td><?= $row['email']; ?></td>
            <td><?= $row['alamat']; ?></td>

            <td>

                <a href="?edit=<?= $row['nip']; ?>"
                   class="btn btn-edit btn-sm">

                   Edit

                </a>

                <a href="?hapus=<?= $row['nip']; ?>"
                   onclick="return confirm('Yakin hapus data?')"
                   class="btn btn-hapus btn-sm">

                   Hapus

                </a>

            </td>

        </tr>

        <?php } ?>

        </tbody>

    </table>

</div>

</body>
</html>