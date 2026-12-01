
<?php

$link = mysqli_connect("localhost", "root", "", "ujian_kenzies");

if (!$link) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$sql = "SELECT * FROM nama_kelas";

if ($result = mysqli_query($link, $sql)) {

    if (mysqli_num_rows($result) > 0) {

        echo "<table border='1'>";

        echo "<tr>";
        echo "<th>no</th>";
        echo "<th>kode</th>";
        echo "<th>kompetensi</th>";
        echo "<th>nis</th>";
        echo "<th>nama</th>";
        echo "<th>tahun_angkatan</th>";
        echo "<th>file_foto</th>";
        echo "</tr>";

        while ($row = mysqli_fetch_array($result)) {

            echo "<tr>";

            echo "<td>" . htmlspecialchars($row['No']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Kode']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Kompetensi']) . "</td>";
            echo "<td>" . htmlspecialchars($row['NIS']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Nama']) . "</td>";
            echo "<td>" . htmlspecialchars($row['tahun_angkatan']) . "</td>";

            echo "<td>";

            $nama_file = basename($row['file_foto'] ?? '');
            $lokasi_file = __DIR__ . "/uploads/" . $nama_file;

            if (!empty($nama_file) && file_exists($lokasi_file)) {

                echo htmlspecialchars($nama_file);
                echo "<br>";
               echo "<td><img src='uploads/" . $row['file_foto'] . "' width='100' height='100'></td>";

            } else {

                echo "Gambar tidak ditemukan";

            }

            echo "</td>";

            echo "</tr>";
        }

        echo "</table>";

    } else {

        echo "Data tidak ditemukan.";

    }

} else {

    echo "Query gagal: " . mysqli_error($link);

}

mysqli_close($link);

?>
