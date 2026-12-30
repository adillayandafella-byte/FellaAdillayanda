<?php
session_start();
include "koneksi.php";

if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $query = $koneksi->prepare("
        SELECT users.id_user,
               users.nip,
               users.username,
               users.password,
               users.role,
               pegawai.nama
        FROM users
        LEFT JOIN pegawai
        ON users.nip = pegawai.nip
        WHERE users.username = ?
    ");

    $query->bind_param("s", $username);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows > 0) {

        $data = $result->fetch_assoc();

        if ($data['password'] == md5($password)) {

            $_SESSION['id_user']  = $data['id_user'];
            $_SESSION['nip']      = $data['nip'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['role']     = $data['role'];
            $_SESSION['nama']     = $data['nama'];

            if ($data['role'] == 'admin') {

                header("Location: admin/index.php");
                exit;

            } elseif ($data['role'] == 'pegawai') {

                header("Location: pegawai/index.php");
                exit;

            } elseif ($data['role'] == 'kabag_tu') {

                header("Location: kabagtu/index.php");
                exit;

            } else {

                echo "<script>
                        alert('Role tidak dikenali!');
                        window.location='login.php';
                      </script>";
            }

        } else {

            echo "<script>
                    alert('Password salah!');
                    window.location='login.php';
                  </script>";
        }

    } else {

        echo "<script>
                alert('Username tidak ditemukan!');
                window.location='login.php';
              </script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login Sistem Perjalanan Dinas</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }

        body{
            height:100vh;
            background:url('fotokemenag.png') no-repeat center center/cover;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .wrapper{
            width:350px;
            background:rgba(255,255,255,0.9);
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 15px rgba(0,0,0,0.3);
            text-align:center;
        }

        h2{
            margin-bottom:20px;
        }

        input{
            width:100%;
            padding:10px;
            margin:8px 0;
            border:1px solid #ccc;
            border-radius:5px;
        }

        button{
            width:100%;
            padding:10px;
            background:green;
            color:white;
            border:none;
            border-radius:5px;
            cursor:pointer;
        }

        button:hover{
            background:darkgreen;
        }

        p{
            margin-top:15px;
        }

        a{
            color:blue;
            text-decoration:none;
        }

        a:hover{
            text-decoration:underline;
        }

    </style>

</head>
<body>

<div class="wrapper">

    <h2>Login Sistem</h2>

    <form method="POST">

        <input type="text"
               name="username"
               placeholder="Username"
               required>

        <input type="password"
               name="password"
               placeholder="Password"
               required>

        <button type="submit" name="login">
            Login
        </button>

        <p>
            Belum punya akun?
            <a href="register.php">Register</a>
        </p>

    </form>

</div>

</body>
</html>