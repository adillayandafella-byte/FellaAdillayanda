<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['nip'])){
    header("location:login.php");
    exit;
}

$id_login = $_SESSION['nip'];


/* ================= DATA ================= */

$data = mysqli_query($koneksi, "
    SELECT perjalanan_dinas.*, pegawai.nama
    FROM perjalanan_dinas
    JOIN pegawai ON perjalanan_dinas.nip = pegawai.nip
    WHERE perjalanan_dinas.nip = '$id_login'
    AND perjalanan_dinas.status IN ('Disetujui','Menunggu','Ditolak','Selesai')
    ORDER BY perjalanan_dinas.id_perjalanan DESC
");

if(!$data){
    die("Error : " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Status Perjalanan Dinas</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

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
    font-size:15px;
}

/* ================= BUTTON ================= */

.btn-back{
    background:white;
    color:#008037;
    padding:12px 20px;
    border-radius:10px;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
    display:inline-block;
}

.btn-back:hover{
    background:#e8fff1;
    color:#006b2d;
}

/* ================= CARD ================= */

.card{
    background:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 4px 15px rgba(0,0,0,0.08);
}

/* ================= CARD HEADER ================= */

.card-header{
    background:linear-gradient(90deg,#006b2d,#00a63e);
    color:white;
    padding:20px 25px;
    font-size:22px;
    font-weight:bold;
}

/* ================= TABLE ================= */

.table-responsive{
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
}

table thead{
    background:#f1fff5;
}

table th{
    padding:18px;
    text-align:center;
    color:#006b2d;
    font-size:15px;
    font-weight:bold;
}

table td{
    padding:16px;
    text-align:center;
    border-bottom:1px solid #eee;
    font-size:14px;
    vertical-align:middle;
}

table tbody tr:hover{
    background:#f7fff9;
}

/* ================= STATUS ================= */

.badge{
    padding:8px 14px;
    border-radius:20px;
    font-size:13px;
    font-weight:600;
}

/* DIAJUKAN */

.badge-warning{
    background:#fff3cd;
    color:#d97706;
}

/* DISETUJUI */

.badge-success{
    background:#dcfce7;
    color:#15803d;
}

/* DITOLAK */

.badge-danger{
    background:#fee2e2;
    color:#dc2626;
}
.badge-info{
    background:#dbeafe;
    color:#1d4ed8;
}

/* ================= EMPTY DATA ================= */

.empty{
    padding:30px;
    text-align:center;
    color:#777;
    font-size:16px;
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
        padding:12px;
    }

    .btn-back{
        width:100%;
        text-align:center;
    }

}

</style>

</head>

<body>

<div class="container">

    <!-- ================= HEADER ================= -->

    <div class="header">

        <div>
            <h2>Status Perjalanan Dinas</h2>
            <p>Sistem Informasi Perjalanan Dinas Pegawai</p>
        </div>

        <a href="pegawai/index.php" class="btn-back">
            ← Kembali ke Dashboard
        </a>

    </div>

    <!-- ================= CARD ================= -->

    <div class="card">

        <div class="card-header">
            Data Status Perjalanan Dinas
        </div>

        <div class="table-responsive">

            <table>

                <thead>

                    <tr>

                        <th>No</th>
                        <th>Nama</th>
                        <th>Kota Tujuan</th>
                        <th>Tanggal Berangkat</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>

                    </tr>

                </thead>

                <tbody>

                <?php
                $no = 1;

                if(mysqli_num_rows($data) > 0){

                    while($d = mysqli_fetch_array($data)){
                ?>

                <tr>

                    <td><?= $no++; ?></td>

                    <td><?= $d['nama']; ?></td>

                    <td><?= $d['kota_tujuan']; ?></td>

                    <td><?= $d['tanggal_berangkat']; ?></td>

                    <td><?= $d['tanggal_kembali']; ?></td>

                    <td>

                        <?php

                       if($d['status'] == 'Disetujui'){

    echo "<span class='badge badge-success'>Disetujui</span>";

}elseif($d['status'] == 'Menunggu'){

    echo "<span class='badge badge-warning'>Menunggu</span>";

}elseif($d['status'] == 'Ditolak'){

    echo "<span class='badge badge-danger'>Ditolak</span>";

}elseif($d['status'] == 'Selesai'){

    echo "<span class='badge badge-info'>Selesai</span>";

}else{
    echo $d['status'];
}
?>

                    </td>

                </tr>

                <?php 
                    }

                }else{
                ?>

                <tr>
                    <td colspan="6" class="empty">
                        Data perjalanan dinas belum tersedia
                    </td>
                </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>