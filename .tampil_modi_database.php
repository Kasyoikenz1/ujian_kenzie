<?php
$host = "localhost";
$user = "root";
$pass = "";
$database = "ujian_kenzies";

$link = mysqli_connect($host, $user, $pass, $database);

if (!$link) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$sql = "SELECT * FROM nama_kelas";

$result = mysqli_query($link, $sql);

if ($result) {

    if (mysqli_num_rows($result) > 0) {

        echo "<table border='1'>";
        echo "<tr>";
        echo "<th>No</th>";
        echo "<th>Kode</th>";
        echo "<th>Kompetensi</th>";
        echo "<th>NIS</th>";
        echo "<th>Nama</th>";
        echo "<th>tahun_angkatan</th>";
        echo "<th>file</th>";
        echo "<th>aksi</th>";
        echo "</tr>";

        while ($row = mysqli_fetch_array($result)) {

            echo "<tr>";
            echo "<td>" . $row['No'] . "</td>";
            echo "<td>" . $row['Kode'] . "</td>";
            echo "<td>" . $row['Kompetensi'] . "</td>";
            echo "<td>" . $row['NIS'] . "</td>";
            echo "<td>" . $row['Nama'] . "</td>";
            echo "<td>" . $row['tahun_angkatan'] . "</td>";

            $foto = $row['file_foto'];

           $foto = $row['file_foto'] ?? '';

echo "<td>";
if (!empty($foto)) {
    echo "<img src='uploads/" . rawurlencode($foto) . "' width='200' alt='Foto'>";
} else {
    echo "Tidak ada foto";
}

      echo "</td>";
            echo "<td><a href='delete.php?pilno=" . $row['No'] . "'>Delete</a></td>";

            echo "</tr>";
        }

        echo "</table>";

    } else {
        echo "Data tidak ditemukan.";
    }

} else {
    echo "Error: " . mysqli_error($link);
}

mysqli_close($link);
?>

