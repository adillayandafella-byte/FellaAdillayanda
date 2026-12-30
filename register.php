<?php
include 'koneksi.php';

if (isset($_POST['register'])) {

    $nip = $_POST['nip'];
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $role = $_POST['role'];
    $jabatan = $_POST['jabatan'];
    
    if (!mysqli_query($koneksi, "
        INSERT INTO pegawai (nip, jabatan) 
        VALUES ('$nip', '$jabatan')
    ")) {
        die("Error: " . mysqli_error($koneksi));
    }

    $id_pegawai = mysqli_insert_id($koneksi);

    if (!mysqli_query($koneksi, "
        INSERT INTO users (NIP, username, password, role) 
        VALUES ('$nip', '$username', '$password', '$role')
    ")) {
        die("Error: " . mysqli_error($koneksi));
    }

    echo "<script>alert('Registrasi berhasil!'); window.location='login.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Kemenag Sumbar</title>

    <style>
    /* ================= GLOBAL ================= */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Times New Roman', serif;
    }

    body {
        background: url('fotokemenag.png') no-repeat center center fixed;
        background-size: cover;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        position: relative;
    }

    /* ================= OVERLAY ================= */
    body::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 80, 40, 0.65);
        z-index: 0;
    }

    /* ================= CONTAINER ================= */
    .container {
        position: relative;
        z-index: 1;
        width: 400px;
        background: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    }

    /* ================= TITLE ================= */
    h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #0b5d2a;
        font-size: 22px;
    }

    /* ================= LABEL ================= */
    label {
        font-size: 14px;
        color: #333;
    }

    /* ================= INPUT ================= */
    input, select {
        width: 100%;
        padding: 10px;
        margin: 6px 0 12px;
        border-radius: 6px;
        border: 1px solid #ccc;
        outline: none;
        transition: 0.3s;
    }

    input:focus, select:focus {
        border-color: #0b5d2a;
        box-shadow: 0 0 5px rgba(11, 93, 42, 0.4);
    }

    /* ================= BUTTON ================= */
    button {
        width: 100%;
        padding: 10px;
        background: #0b5d2a;
        color: white;
        border: none;
        border-radius: 6px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    button:hover {
        background: #087a38;
    }

    /* ================= LINK ================= */
    .link {
        text-align: center;
        margin-top: 15px;
        font-size: 13px;
    }

    .link a {
        color: #0b5d2a;
        text-decoration: none;
    }

    .link a:hover {
        text-decoration: underline;
    }

    </style>

</head>
<body>

<div class="container">

<h2>Registrasi Pegawai<br>Kemenag Sumbar</h2>

<form method="POST">

    <label>NIP</label>
    <input type="text" name="nip" required>

    <label>Username</label>
    <input type="text" name="username" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <label>Role</label>
    <select name="role" required>
        <option value="">-- Pilih Role --</option>
        <option value="kabag_tu">Kabag TU</option>
        <option value="admin">Admin</option>
        <option value="pegawai">Pegawai</option>
    </select>

    <label>Jabatan</label>
    <select name="jabatan" required>
        <option value="">-- Pilih Jabatan --</option>
        <option value="Ketua">Ketua</option>
        <option value="Anggota">Anggota</option>
    </select>

    <button type="submit" name="register">Daftar</button>

    <div class="link">
        Sudah punya akun? <a href="login.php">Login</a>
    </div>

</form>

</div>

</body>
</html>