<?php

$conn = mysqli_connect("localhost", "root", "", "ujian_kenzies");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Akses tidak valid. Silakan isi data melalui form terlebih dahulu.");
}

$kode = $_POST['kode'] ?? '';
$kompetensi = $_POST['kompetensi'] ?? '';
$nis = $_POST['nis'] ?? '';
$nama = $_POST['nama'] ?? '';
$tahun_angkatan = $_POST['tahun_angkatan'] ?? '';

if (!isset($_FILES["fileToUpload"]) || $_FILES["fileToUpload"]["error"] !== UPLOAD_ERR_OK) {
    die("File foto belum dipilih atau terjadi error saat upload.");
}

$uploads_dir = "uploads";

// Membuat folder jika belum ada
if (!is_dir($uploads_dir)) {
    mkdir($uploads_dir, 0777, true);
}

$tmp_name = $_FILES["fileToUpload"]["tmp_name"];
$nm = basename($_FILES["fileToUpload"]["name"]);

$file = uniqid() . "_" . $nm;

$hasil = move_uploaded_file(
    $tmp_name,
    $uploads_dir . "/" . $file
);

if (!$hasil) {
    die("Foto gagal diupload!");
}

$sql = "INSERT INTO nama_kelas
(kode, kompetensi, nis, nama, tahun_angkatan, file_foto)
VALUES (?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Query gagal: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt,
    "ssssss",
    $kode,
    $kompetensi,
    $nis,
    $nama,
    $tahun_angkatan,
    $file
);

if (mysqli_stmt_execute($stmt)) {
    echo "Data berhasil disimpan!";
} else {
    echo "Data gagal disimpan: " . mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

?>
