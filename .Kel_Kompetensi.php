<?php
$connect = mysqli_connect("localhost", "root", "", "ujian_kenzies");

if (!$connect) {
    die("Connection failed: " . mysqli_connect_error());
}

$target_main = "main.php";

$sql = "SELECT kompetensi FROM kategori_kelompok";

if ($result = mysqli_query($connect, $sql)) {
    while ($row = mysqli_fetch_array($result)) {
        $kompetensi = trim($row['kompetensi']);
        if ($kompetensi !== "") {
            $link_tujuan = $target_main . "?kompetensi=" . urlencode($kompetensi);
            echo "<a href='" . htmlspecialchars($link_tujuan, ENT_QUOTES, 'UTF-8') . "'>"
                 . htmlspecialchars($kompetensi, ENT_QUOTES, 'UTF-8')
                 . "</a><br>";
        }
    }
    mysqli_free_result($result);
}

mysqli_close($connect);
?>