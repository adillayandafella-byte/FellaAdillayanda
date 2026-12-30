<?php
session_start();
if (!isset($_SESSION['nip'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

$id_login = $_SESSION['nip'];

// ================== SIMPAN ==================
$data_perjalanan = mysqli_query($koneksi, "
    SELECT 
        perjalanan_dinas.*,
        pegawai.nama
    FROM perjalanan_dinas
    INNER JOIN pegawai 
        ON perjalanan_dinas.nip = pegawai.nip
    WHERE perjalanan_dinas.nip = '$id_login'
    AND perjalanan_dinas.status = 'Disetujui'
    ORDER BY perjalanan_dinas.id_perjalanan DESC
");
$dinas = mysqli_fetch_assoc($data_perjalanan);

   if(isset($_POST['ajukan'])){

    $id_perjalanan = $dinas['id_perjalanan'];
    $penginapan = $_POST['penginapan'];

    $nama_file="";

    if($_FILES['file_pdf']['name'] != ""){

        $nama_file = time().'_'.$_FILES['file_pdf']['name'];

        move_uploaded_file(
            $_FILES['file_pdf']['tmp_name'],
            'upload/'.$nama_file
        );

        mysqli_query($koneksi,"
            UPDATE perjalanan_dinas
            SET
                penginapan='$penginapan',
                file_pdf='$nama_file'
            WHERE id_perjalanan='$id_perjalanan'
        ");

    }else{

        mysqli_query($koneksi,"
            UPDATE perjalanan_dinas
            SET penginapan='$penginapan'
            WHERE id_perjalanan='$id_perjalanan'
        ");
    }

    echo "<script>
            alert('Data berhasil disimpan');
            location='perjalanan.php';
          </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ajukan Perjalanan Dinas</title>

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

    .btn{
        padding:12px 20px;
        border:none;
        border-radius:10px;
        text-decoration:none;
        font-size:15px;
        cursor:pointer;
        transition:0.3s;
        display:inline-block;
        font-weight:600;
    }

    .btn-green{
        background:white;
        color:#008037;
    }

    .btn-green:hover{
        background:#e8fff1;
    }

    .btn-simpan{
        background:#008037;
        color:white;
    }

    .btn-simpan:hover{
        background:#006b2d;
    }

    .btn-reset{
        background:#dc3545;
        color:white;
    }

    .btn-reset:hover{
        background:#bb2d3b;
    }

    /* ================= CARD ================= */

    .card{
        background:white;
        border-radius:20px;
        overflow:hidden;
        box-shadow:0 4px 15px rgba(0,0,0,0.08);
        border:none;
    }

    /* ================= CARD HEADER ================= */

    .card-header{
        background:linear-gradient(90deg,#006b2d,#00a63e);
        color:white;
        padding:20px 25px;
        font-size:22px;
        font-weight:bold;
    }

    /* ================= CARD BODY ================= */

    .card-body{
        padding:30px;
    }

    /* ================= FORM ================= */

    label{
        display:block;
        margin-bottom:8px;
        font-weight:600;
        color:#333;
    }

    .form-control{
        width:100%;
        padding:14px;
        border:1px solid #ddd;
        border-radius:12px;
        outline:none;
        font-size:15px;
        transition:0.3s;
        box-sizing:border-box;
        margin-bottom:20px;
    }

    .form-control:focus{
        border-color:#00a63e;
        box-shadow:0 0 8px rgba(0,166,62,0.2);
    }

    /* ================= TEXTAREA ================= */

    textarea.form-control{
        min-height:120px;
        resize:none;
    }

    /* ================= BUTTON AREA ================= */

    .button-group{
        margin-top:25px;
        display:flex;
        gap:15px;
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

        .button-group{
            flex-direction:column;
        }

        .btn{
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
            <h2>📌  Perjalanan Dinas</h2>
            <p>
                Sistem Informasi Perjalanan Dinas
                Kementerian Agama Provinsi Sumatera Barat
            </p>
        </div>

        <div>
            <a href="pegawai/index.php" class="btn btn-green">
                ← Kembali ke Dashboard
            </a>
        </div>

    </div>

    <!-- ================= CARD ================= -->

    <div class="card">

        <div class="card-header">
            Form  Perjalanan Dinas
        </div>

        <div class="card-body">

            <form method="POST" enctype="multipart/form-data">

                <label>Pegawai</label>

                <input type="text"
       class="form-control"
       value="<?php echo $id_login; ?>"
       readonly>

<input type="hidden"
       name="nip"
       value="<?php echo $id_login; ?>">

                <label>Kota Tujuan</label>

               <input type="text"
       name="kota_tujuan"
       class="form-control"
       value="<?php echo $dinas['kota_tujuan']; ?>"
       readonly>

                <label>Tanggal Berangkat</label>

                <input type="date"
       name="tanggal_berangkat"
       class="form-control"
       value="<?php echo $dinas['tanggal_berangkat']; ?>"
       readonly>

                <label>Tanggal Kembali</label>

                <input type="date"
                       name="tanggal_kembali"
                       class="form-control"
                       value="<?php echo $dinas['tanggal_kembali']; ?>"
                       readonly>

                <label>Keterangan</label>

                <textarea name="keterangan"
                          class="form-control"
                          readonly><?php echo $dinas['keterangan']; ?></textarea>

                <label>Transportasi</label>

                <input type="text"
                       name="transportasi"
                       class="form-control"
                       value="<?php echo $dinas['transportasi']; ?>"
                       readonly>

                    <input type="hidden"
       name="id_perjalanan"
       value="<?= $dinas['id_perjalanan']; ?>">   

                <label>Penginapan</label>

                <input type="text"
                       name="penginapan"
                       class="form-control"
                       required>

                <label>Upload PDF</label>

                <input type="file"
                       name="file_pdf"
                       class="form-control"
                       accept="application/pdf"
                       required>

                <!-- ================= BUTTON ================= -->

                <div class="button-group">

                    <button type="submit"
                            name="ajukan"
                            class="btn btn-simpan">

                        Simpan Pengajuan

                    </button>

                    <button type="reset"
                            class="btn btn-reset">

                        Reset

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>