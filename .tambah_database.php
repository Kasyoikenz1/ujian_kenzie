<form action="proses_simpan.php" method="POST" enctype="multipart/form-data">

    Masukkan Kode:
    <input type="text" name="kode" required>

    <br><br>

    Kompetensi:
    <select name="kompetensi" id="kompetensi" required>
        <option value="">-- Pilih Jurusan --</option>
        <?php
        $daftar_jurusan = [
            "SIJA",
            "RPL",
            "TKJ",
            "TP",
            "TFLM",
            "TOI",
            "DPIB",
            "DKV",
            "TKR",
        ];

        $selected_kompetensi = isset($kompetensi) ? $kompetensi : "";

        foreach ($daftar_jurusan as $item_kompetensi) {
            $selected = ($selected_kompetensi === $item_kompetensi) ? "selected" : "";
            echo "<option value=\"" . htmlspecialchars($item_kompetensi) . "\" $selected>" . htmlspecialchars($item_kompetensi) . "</option>";
        }
        ?>
    </select>

    <br><br>

    Masukkan NIS:
    <input type="text" name="nis" required>

    <br><br>

    Masukkan Nama:
    <input type="text" name="nama" required>

    <br><br>

    Tahun Angkatan:
    <input type="number" name="tahun_angkatan" required>

    <br><br>

    Pilih Foto:
    <input type="file" name="fileToUpload" accept="image/*" required>

    <br><br>

    <input type="submit" name="submit" value="Simpan">

</form>