<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pendaftaran DPR Malang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
<?php

//fungsi untuk menentukan kategori umur
function kategoriUmur($umur) {
    return ($umur < 18) ? "Remaja" : "Dewasa";
}

$nama = $_POST['nama'] ?? '';
$nilai = $_POST['nilai'] ?? '';
$umur = $_POST['umur'] ?? '';
$gender = $_POST['gender'] ?? '';
$jurusan = $_POST['jurusan'] ?? '';
$error = [];
$genderOptions = ['Pria', 'Wanita'];

// Validasi nama
if (empty($nama)) {
    $error[] = "Nama tidak boleh kosong";
}

// Validasi nilai
if (empty($nilai)) {
    $error[] = "Nilai tidak boleh kosong";
} elseif (!is_numeric($nilai)) {
    $error[] = "Nilai harus berupa angka";
}

// Validasi umur
if (empty($umur)) {
    $error[] = "Umur tidak boleh kosong";
} elseif (!is_numeric($umur)) {
    $error[] = "Umur harus berupa angka";
}

// Validasi gender
if (empty($gender)) {
    $error[] = "Jenis kelamin harus dipilih";
} elseif (!in_array($gender, $genderOptions)) {
    $error[] = "Pilihan jenis kelamin tidak valid";
}

// Validasi jurusan
if (empty($jurusan)) {
    $error[] = "Jurusan tidak boleh kosong";
}

// Logika penentuan hasil
$hasil = "";
$badge = "";
$status = empty($error) ? "BERHASIL" : "GAGAL";
$statusBadge = empty($error) ? "success" : "danger";

if (empty($error) && !empty($nilai)) {
    if ($nilai >= 75) {
        $hasil = "Lulus";
        $badge = "success";
    } else {
        $hasil = "Tidak Lulus";
        $badge = "danger";
    }
}
//output
echo "<div class='card shadow registration-result-card'>";
echo "<div class='card-header text-center bg-primary text-white'><h5>Hasil Pendaftaran DPR Malang</h5></div>";
echo "<div class='card-body'>";

echo "<div class='mb-3 text-center'>";
echo "<strong>Status:</strong> <span class='badge bg-$statusBadge fs-6'>$status</span>";
echo "</div>";

if (!empty($error)) {
    echo "<div class='alert alert-danger' role='alert'>";
    echo "<strong>Error messages:</strong>";
    echo "<ul class='mb-0 mt-2 ps-3'>";
    foreach ($error as $err) {
        echo "<li>$err</li>";
    }
    echo "</ul></div>";
} else {
    $kategori = kategoriUmur($umur);

    echo "<div class='alert alert-info p-2'>Data berhasil diproses</div>";
    echo "<div class='alert alert-success p-2 mb-3'><strong>✓ Registrasi Berhasil</strong></div>";

    echo "<table class='table table-striped table-hover'>";
    echo "<tr><th>Nama</th><td>$nama</td></tr>";
    echo "<tr><th>Nilai</th><td>$nilai</td></tr>";
    echo "<tr><th>Umur</th><td>$umur</td></tr>";
    echo "<tr><th>Jenis Kelamin</th><td>$gender</td></tr>";
    echo "<tr><th>Jurusan</th><td>$jurusan</td></tr>";
    echo "<tr><th>Kategori Umur</th><td>$kategori</td></tr>";
    echo "<tr><th>Hasil</th><td><span class='badge bg-$badge'>$hasil</span></td></tr>";
    echo "</table>";
}

echo "<div class='d-grid mt-4'>";
echo "<a href='index.php' class='btn btn-secondary'>Registrasi Lagi</a>";
echo "</div>";

echo "</div></div>";
echo "</div></div>";
?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>