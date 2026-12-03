<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category   = mysqli_real_escape_string($conn, $_POST['category'] ?? '');
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan'] ?? '');
    $id         = 'DT-' . time() . '-' . rand(100, 999);

    $nama_data   = '';
    $subkategori = '';
    $jenis       = '';
    $tahun       = '';
    $kabupaten   = '';
    $kecamatan   = '';
    $desa        = '';
    $luas_lahan  = 0;
    $kondisi     = '';
    $status      = 'Aktif';
    $detail      = [];

    // 1. Ambil data sesuai kategori yang dipilih
    if ($category === 'alsintan') {
        $nama_data   = $_POST['aNama'] ?? '';
        $subkategori = $_POST['aSub'] ?? '';
        $jenis       = $_POST['aJenis'] ?? '';
        $tahun       = $_POST['aTahun'] ?? '';
        $kecamatan   = $_POST['aLokasi'] ?? '';
        $desa        = $_POST['aDesa'] ?? '';
        $kondisi     = $_POST['aKondisi'] ?? '';
        $detail = [
            'merk'         => $_POST['aMerk'] ?? '',
            'jumlah'       => $_POST['aJumlah'] ?? 0,
            'kelompokTani' => $_POST['aKelompok'] ?? ''
        ];
    } elseif ($category === 'pembiayaan') {
        $nama_data   = $_POST['pNama'] ?? '';
        $jenis       = $_POST['pJenis'] ?? '';
        $subkategori = $_POST['pJenis'] ?? '';
        $tahun       = $_POST['pTahun'] ?? '';
        $kabupaten   = $_POST['pKab'] ?? '';
        $kecamatan   = $_POST['pKec'] ?? '';
        $desa        = $_POST['pDesa'] ?? '';
        $luas_lahan  = !empty($_POST['pLuas']) ? floatval($_POST['pLuas']) : 0;
        $detail = [
            'jumlahPenerima'  => $_POST['pPenerima'] ?? 0,
            'nilaiPembiayaan' => $_POST['pNilai'] ?? 0
        ];
    } elseif ($category === 'sumber-air') {
        $nama_data   = $_POST['sNama'] ?? '';
        $jenis       = $_POST['sJenis'] ?? '';
        $subkategori = $_POST['sJenis'] ?? '';
        $tahun       = $_POST['sTahun'] ?? '';
        $kabupaten   = $_POST['sKab'] ?? '';
        $kecamatan   = $_POST['sKec'] ?? '';
        $desa        = $_POST['sDesa'] ?? '';
        $luas_lahan  = !empty($_POST['sLuas']) ? floatval($_POST['sLuas']) : 0;
        $kondisi     = $_POST['sKondisi'] ?? '';
        $detail = [
            'namaKelompok' => $_POST['sKelompok'] ?? '',
            'namaKetua'    => $_POST['sKetua'] ?? '',
            'sumberDana'   => $_POST['sDana'] ?? ''
        ];
    } elseif ($category === 'lahan') {
        $nama_data   = $_POST['lNama'] ?? '';
        $jenis       = $_POST['lJenis'] ?? '';
        $subkategori = $_POST['lJenis'] ?? '';
        $tahun       = $_POST['lTahun'] ?? '';
        $kabupaten   = $_POST['lKab'] ?? '';
        $kecamatan   = $_POST['lKec'] ?? '';
        $desa        = $_POST['lDesa'] ?? '';
        $luas_lahan  = !empty($_POST['lLuas']) ? floatval($_POST['lLuas']) : 0;
        $status      = $_POST['lStatus'] ?? 'Aktif';
    }

    $detail_json = mysqli_real_escape_string($conn, json_encode($detail));

    // 2. Simpan record data utama ke MySQL
    $sql = "INSERT INTO data_pertanian 
            (id, category, nama_data, subkategori, jenis, tahun, kabupaten, kecamatan, desa, luas_lahan, kondisi, status, keterangan, detail_tambahan)
            VALUES 
            ('$id', '$category', '$nama_data', '$subkategori', '$jenis', '$tahun', '$kabupaten', '$kecamatan', '$desa', '$luas_lahan', '$kondisi', '$status', '$keterangan', '$detail_json')";

    if (mysqli_query($conn, $sql)) {
        // 3. Proses upload foto (jika ada yang diunggah)
        if (!empty($_FILES['photos']['name'][0])) {
            foreach ($_FILES['photos']['name'] as $i => $filename) {
                if ($_FILES['photos']['error'][$i] === 0) {
                    $ext = pathinfo($filename, PATHINFO_EXTENSION);
                    $new_name = 'FOTO_' . time() . '_' . rand(100, 999) . '.' . $ext;
                    $target = 'uploads/photos/' . $new_name;

                    if (move_uploaded_file($_FILES['photos']['tmp_name'][$i], $target)) {
                        mysqli_query($conn, "INSERT INTO lampiran_data (data_id, tipe_file, nama_file, file_path) 
                                             VALUES ('$id', 'foto', '$filename', '$target')");
                    }
                }
            }
        }

        // 4. Proses upload dokumen/lampiran (jika ada yang diunggah)
        if (!empty($_FILES['docs']['name'][0])) {
            foreach ($_FILES['docs']['name'] as $i => $filename) {
                if ($_FILES['docs']['error'][$i] === 0) {
                    $ext = pathinfo($filename, PATHINFO_EXTENSION);
                    $new_name = 'DOC_' . time() . '_' . rand(100, 999) . '.' . $ext;
                    $target = 'uploads/docs/' . $new_name;

                    if (move_uploaded_file($_FILES['docs']['tmp_name'][$i], $target)) {
                        mysqli_query($conn, "INSERT INTO lampiran_data (data_id, tipe_file, nama_file, file_path) 
                                             VALUES ('$id', 'dokumen', '$filename', '$target')");
                    }
                }
            }
        }

        echo "<script>
                alert('Data berhasil disimpan ke database!');
                window.location.href = 'semua-data.html';
              </script>";
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($conn);
    }
}
?>