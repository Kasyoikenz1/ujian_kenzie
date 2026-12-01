<?php
$host = "localhost";
$user = "root";
$pass = "";
$database = "ujian_kenzies";

$link = mysqli_connect($host, $user, $pass, $database);

if ($link->connect_error) {
    die("Connection failed: " . $link->connect_error);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Sekolah</title>
    <style>
        .bingkai {
            width: 850px;
            border: 1px solid black;
            margin: 30px auto;
        }
        .banner {
            text-align: center;
            border-bottom: 1px solid black;
            padding: 12px;
            font-weight: bold;
        }
        .isi {
            display: flex;
        }
        .menu-kiri {
            width: 180px;
            padding: 15px;
            border-right: 1px solid black;
            text-align: center;
        }
        .konten {
            padding: 15px;
            flex-grow: 1;
            overflow: hidden;
        }
    </style>
</head>
<body>

<div class="bingkai">

    <div class="banner">
        BANNER GAMBAR
    </div>

    <div class="isi">

        <div class="menu-kiri">
            <?php include "Kel_Kompetensi.php"; ?>
        </div>

        <div class="konten">
            <?php include "tampil_nama.php"; ?>
        </div>

    </div>

</div>

</body>
</html>