<?php

// ===================== KONEKSI =====================
$host = "localhost";
$user = "root";
$pass = "";
$database = "ujian_kenzies";

$conn = mysqli_connect("localhost", "root", "", "ujian_kenzies");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");

// ===================== HELPER =====================
function e($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function ambil_kompetensi($conn) {
    $list = [];
    $res = mysqli_query($conn, "SELECT kompetensi FROM kategori_kelompok");
    if ($res) {
        while ($r = mysqli_fetch_assoc($res)) {
            $r = array_change_key_case($r, CASE_LOWER);
            $k = trim($r['kompetensi']);
            if ($k !== "") {
                $list[] = $k;
            }
        }
        mysqli_free_result($res);
    }
    return $list;
}

// ===================== ROUTING =====================
$page = $_GET['page'] ?? 'home';
if (!in_array($page, ['home', 'tambah', 'admin', 'kategori'], true)) {
    $page = 'home';
}

$pesan = "";
$pesan_error = false;
$uploads_dir = "uploads";

// ===================== AKSI: SIMPAN SISWA =====================
if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST['aksi'] ?? '') === 'simpan_siswa') {
    $page = 'tambah';

    $kode           = trim($_POST['kode'] ?? '');
    $kompetensi     = trim($_POST['kompetensi'] ?? '');
    $nis            = trim($_POST['nis'] ?? '');
    $nama           = trim($_POST['nama'] ?? '');
    $tahun_angkatan = trim($_POST['tahun_angkatan'] ?? '');

    if ($kode === '' || $kompetensi === '' || $nis === '' || $nama === '' || $tahun_angkatan === '') {
        $pesan = "Semua kolom wajib diisi.";
        $pesan_error = true;
    } elseif (!isset($_FILES["fileToUpload"]) || $_FILES["fileToUpload"]["error"] !== UPLOAD_ERR_OK) {
        $pesan = "File foto belum dipilih atau terjadi error saat upload.";
        $pesan_error = true;
    } else {
        $ext = strtolower(pathinfo($_FILES["fileToUpload"]["name"], PATHINFO_EXTENSION));
        $ext_ok = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (!in_array($ext, $ext_ok, true) || @getimagesize($_FILES["fileToUpload"]["tmp_name"]) === false) {
            $pesan = "File harus berupa gambar (jpg, jpeg, png, gif, webp).";
            $pesan_error = true;
        } else {
            if (!is_dir($uploads_dir)) {
                mkdir($uploads_dir, 0777, true);
            }

            $nm   = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($_FILES["fileToUpload"]["name"]));
            $file = uniqid() . "_" . $nm;

            if (!move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $uploads_dir . "/" . $file)) {
                $pesan = "Foto gagal diupload!";
                $pesan_error = true;
            } else {
                $sql  = "INSERT INTO nama_kelas (kode, kompetensi, nis, nama, tahun_angkatan, file_foto)
                         VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = mysqli_prepare($conn, $sql);

                if (!$stmt) {
                    $pesan = "Query gagal: " . mysqli_error($conn);
                    $pesan_error = true;
                } else {
                    mysqli_stmt_bind_param($stmt, "ssssss", $kode, $kompetensi, $nis, $nama, $tahun_angkatan, $file);
                    if (mysqli_stmt_execute($stmt)) {
                        $pesan = "Data berhasil disimpan!";
                    } else {
                        $pesan = "Data gagal disimpan: " . mysqli_stmt_error($stmt);
                        $pesan_error = true;
                    }
                    mysqli_stmt_close($stmt);
                }
            }
        }
    }
}

// ===================== AKSI: SIMPAN KOMPETENSI =====================
$kode_k = $kompetensi_k = "";
if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST['aksi'] ?? '') === 'simpan_kategori') {
    $page = 'kategori';

    $kode_k       = trim($_POST['kode'] ?? '');
    $kompetensi_k = trim($_POST['kompetensi'] ?? '');

    if ($kode_k === '' || $kompetensi_k === '') {
        $pesan = "Kode dan kompetensi belum diisi lengkap.";
        $pesan_error = true;
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO kategori_kelompok (kode, kompetensi) VALUES (?, ?)");
        if (!$stmt) {
            $pesan = "Query gagal: " . mysqli_error($conn);
            $pesan_error = true;
        } else {
            mysqli_stmt_bind_param($stmt, "ss", $kode_k, $kompetensi_k);
            if (mysqli_stmt_execute($stmt)) {
                $pesan = "Kompetensi berhasil disimpan!";
                $kode_k = $kompetensi_k = "";
            } else {
                $pesan = "Data gagal disimpan: " . mysqli_stmt_error($stmt);
                $pesan_error = true;
            }
            mysqli_stmt_close($stmt);
        }
    }
}

// ===================== AKSI: HAPUS SISWA =====================
if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST['aksi'] ?? '') === 'hapus') {
    $page = 'admin';
    $no = (int)($_POST['pilno'] ?? 0);

    // ambil nama file foto dulu supaya bisa ikut dihapus
    $foto_lama = "";
    $stmt = mysqli_prepare($conn, "SELECT file_foto FROM nama_kelas WHERE no = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $no);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $foto_lama);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
    }

    $stmt = mysqli_prepare($conn, "DELETE FROM nama_kelas WHERE no = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $no);
        if (mysqli_stmt_execute($stmt)) {
            $pesan = "Data berhasil dihapus!";
            if (!empty($foto_lama)) {
                $path = __DIR__ . "/" . $uploads_dir . "/" . basename($foto_lama);
                if (is_file($path)) {
                    @unlink($path);
                }
            }
        } else {
            $pesan = "Data gagal dihapus: " . mysqli_stmt_error($stmt);
            $pesan_error = true;
        }
        mysqli_stmt_close($stmt);
    } else {
        $pesan = "Query gagal: " . mysqli_error($conn);
        $pesan_error = true;
    }
}

// ===================== DATA UNTUK MENU =====================
$daftar_kompetensi = ambil_kompetensi($conn);
$filter = trim($_GET['kompetensi'] ?? '');

// ===================== FUNGSI TAMPILAN =====================
function render_foto($file_foto, $ukuran) {
    $nama_file = basename($file_foto ?? '');
    if ($nama_file !== '' && file_exists(__DIR__ . "/uploads/" . $nama_file)) {
        return "<img src='uploads/" . rawurlencode($nama_file) . "' width='$ukuran' alt='Foto'>";
    }
    return "Gambar tidak ditemukan";
}

function render_tabel($conn, $filter, $admin) {
    if ($filter !== '') {
        $stmt = mysqli_prepare($conn, "SELECT * FROM nama_kelas WHERE kompetensi = ?");
        mysqli_stmt_bind_param($stmt, "s", $filter);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
    } else {
        $result = mysqli_query($conn, "SELECT * FROM nama_kelas");
    }

    if (!$result) {
        echo "Query gagal: " . e(mysqli_error($conn));
        return;
    }
    if (mysqli_num_rows($result) === 0) {
        echo "Data tidak ditemukan.";
        return;
    }

    echo "<table border='1' cellpadding='4' cellspacing='0'>";
    echo "<tr><th>No</th><th>Kode</th><th>Kompetensi</th><th>NIS</th><th>Nama</th><th>Tahun Angkatan</th><th>Foto</th>";
    if ($admin) {
        echo "<th>Aksi</th>";
    }
    echo "</tr>";

    while ($row = mysqli_fetch_assoc($result)) {
        $row = array_change_key_case($row, CASE_LOWER); // aman walau nama kolom huruf besar/kecil

        echo "<tr>";
        echo "<td>" . e($row['no']) . "</td>";
        echo "<td>" . e($row['kode']) . "</td>";
        echo "<td>" . e($row['kompetensi']) . "</td>";
        echo "<td>" . e($row['nis']) . "</td>";
        echo "<td>" . e($row['nama']) . "</td>";
        echo "<td>" . e($row['tahun_angkatan']) . "</td>";
        echo "<td>" . render_foto($row['file_foto'] ?? '', $admin ? 150 : 100) . "</td>";
        if ($admin) {
            echo "<td>
                    <form method='POST' action='?page=admin' onsubmit=\"return confirm('Yakin hapus data ini?');\">
                        <input type='hidden' name='aksi' value='hapus'>
                        <input type='hidden' name='pilno' value='" . e($row['no']) . "'>
                        <button type='submit'>Delete</button>
                    </form>
                  </td>";
        }
        echo "</tr>";
    }
    echo "</table>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Sekolah</title>
    <style>
        .bingkai { width: 850px; border: 1px solid black; margin: 30px auto; }
        .banner { text-align: center; border-bottom: 1px solid black; padding: 12px; font-weight: bold; }
        .isi { display: flex; }
        .menu-kiri { width: 180px; padding: 15px; border-right: 1px solid black; text-align: center; }
        .menu-kiri hr { margin: 12px 0; }
        .konten { padding: 15px; flex-grow: 1; overflow: auto; }
        .pesan { padding: 8px; margin-bottom: 12px; border: 1px solid green; color: green; }
        .pesan.error { border-color: red; color: red; }
    </style>
</head>
<body>

<div class="bingkai">

    <div class="banner">BANNER GAMBAR</div>

    <div class="isi">

        <!-- MENU KIRI (dulu: Kel_Kompetensi.php) -->
        <div class="menu-kiri">
            <a href="?page=home">Semua</a><br>
            <?php foreach ($daftar_kompetensi as $k): ?>
                <a href="?page=home&kompetensi=<?php echo urlencode($k); ?>"><?php echo e($k); ?></a><br>
            <?php endforeach; ?>

            <hr>
            <a href="?page=tambah">Tambah Siswa</a><br>
            <a href="?page=admin">Kelola Data</a><br>
            <a href="?page=kategori">Tambah Kompetensi</a>
        </div>

        <!-- KONTEN -->
        <div class="konten">

            <?php if ($pesan !== ""): ?>
                <div class="pesan <?php echo $pesan_error ? 'error' : ''; ?>"><?php echo e($pesan); ?></div>
            <?php endif; ?>

            <?php if ($page === 'home'): ?>

                <h3>Data Siswa<?php echo $filter !== '' ? " - " . e($filter) : ""; ?></h3>
                <?php render_tabel($conn, $filter, false); ?>

            <?php elseif ($page === 'admin'): ?>

                <h3>Kelola Data Siswa</h3>
                <?php render_tabel($conn, '', true); ?>

            <?php elseif ($page === 'tambah'): ?>

                <h3>Tambah Data Siswa</h3>

                <?php
                // dropdown: ambil dari tabel kategori_kelompok, kalau kosong pakai daftar bawaan
                $daftar_jurusan = $daftar_kompetensi ?: ["SIJA", "RPL", "TKJ", "TP", "TFLM", "TOI", "DPIB", "DKV", "TKR"];
                $pilih = $_POST['kompetensi'] ?? '';
                ?>

                <form action="?page=tambah" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="aksi" value="simpan_siswa">

                    Masukkan Kode:
                    <input type="text" name="kode" value="<?php echo e($_POST['kode'] ?? ''); ?>" required>
                    <br><br>

                    Kompetensi:
                    <select name="kompetensi" required>
                        <option value="">-- Pilih Jurusan --</option>
                        <?php foreach ($daftar_jurusan as $item): ?>
                            <option value="<?php echo e($item); ?>" <?php echo ($pilih === $item) ? 'selected' : ''; ?>>
                                <?php echo e($item); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <br><br>

                    Masukkan NIS:
                    <input type="text" name="nis" value="<?php echo e($_POST['nis'] ?? ''); ?>" required>
                    <br><br>

                    Masukkan Nama:
                    <input type="text" name="nama" value="<?php echo e($_POST['nama'] ?? ''); ?>" required>
                    <br><br>

                    Tahun Angkatan:
                    <input type="number" name="tahun_angkatan" value="<?php echo e($_POST['tahun_angkatan'] ?? ''); ?>" required>
                    <br><br>

                    Pilih Foto:
                    <input type="file" name="fileToUpload" accept="image/*" required>
                    <br><br>

                    <input type="submit" value="Simpan">
                </form>

            <?php elseif ($page === 'kategori'): ?>

                <h3>Tambah Kompetensi</h3>

                <form method="POST" action="?page=kategori">
                    <input type="hidden" name="aksi" value="simpan_kategori">

                    Kode:
                    <input type="text" name="kode" value="<?php echo e($kode_k); ?>" required>
                    <br><br>

                    Kompetensi:
                    <input type="text" name="kompetensi" value="<?php echo e($kompetensi_k); ?>" required>
                    <br><br>

                    <input type="submit" value="Simpan">
                </form>

            <?php endif; ?>

        </div>
    </div>
</div>

</body>
</html>
<?php mysqli_close($conn); ?>
