<?php
include 'koneksi.php';

header('Content-Type: application/json');

// Ambil semua data pertanian diurutkan dari yang paling baru
$query = "SELECT * FROM data_pertanian ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

$semuaData = [];

while ($row = mysqli_fetch_assoc($result)) {
    // Ambil lampiran dokumen & foto jika ada
    $data_id = $row['id'];
    $qFoto = mysqli_query($conn, "SELECT nama_file, file_path FROM lampiran_data WHERE data_id='$data_id' AND tipe_file='foto'");
    $photos = [];
    while ($f = mysqli_fetch_assoc($qFoto)) {
        $photos[] = [
            'name' => $f['nama_file'],
            'data' => $f['file_path']
        ];
    }

    $qDok = mysqli_query($conn, "SELECT nama_file, file_path FROM lampiran_data WHERE data_id='$data_id' AND tipe_file='dokumen'");
    $documents = [];
    while ($d = mysqli_fetch_assoc($qDok)) {
        $documents[] = [
            'name' => $d['nama_file'],
            'data' => $d['file_path']
        ];
    }

    // Detail tambahan JSON
    $detail = json_decode($row['detail_tambahan'], true) ?? [];
    $detail['nama'] = $row['nama_data'];
    $detail['namaAlat'] = $row['nama_data'];
    $detail['subkategori'] = $row['subkategori'];
    $detail['jenis'] = $row['jenis'];
    $detail['tahun'] = $row['tahun'];
    $detail['kabupaten'] = $row['kabupaten'];
    $detail['kecamatan'] = $row['kecamatan'];
    $detail['desa'] = $row['desa'];
    $detail['luasLahan'] = $row['luas_lahan'];
    $detail['kondisi'] = $row['kondisi'];
    $detail['status'] = $row['status'];

    $semuaData[] = [
        'id'          => $row['id'],
        'category'    => $row['category'],
        'keterangan'  => $row['keterangan'],
        'detail'      => $detail,
        'photos'      => $photos,
        'documents'   => $documents,
        'createdAt'   => $row['created_at'],
        'updatedAt'   => $row['updated_at']
    ];
}

echo json_encode($semuaData);
?>