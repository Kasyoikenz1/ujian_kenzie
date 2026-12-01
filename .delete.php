<?php

$conn = mysqli_connect("localhost", "root", "", "ujian_kenzies");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$no = $_GET['pilno'];

$hapus = "DELETE FROM nama_kelas WHERE no='$no'";

if (mysqli_query($conn, $hapus)) {

    echo "Data berhasil dihapus!";

    echo "<br><a href='tampil_modi_database.php'>Kembali</a>";

} else {

    echo "Data gagal dihapus: " . mysqli_error($conn);

}

mysqli_close($conn);

?>