<?php
session_start();
require_once 'config/koneksi.php';

if (!isset($_SESSION['idpas'])) {
    header("Location: login.php");
    exit();
}

$idPas = $_SESSION['idpas'];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["foto"])) {
    $namaFile = $_FILES["foto"]["name"];
    $tmpFile = $_FILES["foto"]["tmp_name"];
    $folderTujuan = "uploads/";

    // Ekstensi dan nama baru
    $ekstensi = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
    $namaBaru = "foto_" . uniqid() . "." . $ekstensi;
    $pathSimpan = $folderTujuan . $namaBaru;

    // Cek ekstensi (optional)
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array($ekstensi, $allowed)) {
        $error = "❌ Hanya file gambar (JPG, PNG, GIF) yang diperbolehkan.";
    } elseif (move_uploaded_file($tmpFile, $pathSimpan)) {
        // Simpan ke DB
        $sql = "UPDATE Pasien SET Foto = ? WHERE IdPas = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $namaBaru, $idPas);
        $stmt->execute();
        $success = "✅ Foto berhasil diunggah.";
    } else {
        $error = "❌ Gagal mengunggah file.";
    }
}

// Ambil data pasien untuk preview
$sql = "SELECT Foto FROM Pasien WHERE IdPas = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $idPas);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Upload Foto</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-300">
    <header class="flex justify-between items-center bg-white shadow-lg px-6 py-1">
        <div class="flex items-center mb">
            <img class="h-20 mr-3" src="./image/output-onlinepngtools.png" alt="Logo HealthCare">
            <span class="text-xl font-bold text-blue-800">HealthCare</span>
        </div>
        <a href="profil.php" class="block px-2 py-1 rounded-lg hover:bg-blue-300">← Kembali ke Profil</a>
  </header>

<div class="max-w-xl mx-auto mt-10 bg-white p-6 rounded-xl shadow-xl text-center">

    <h2 class="text-xl font-bold mb-4 text-blue-700">Upload / Ganti Foto Profil</h2>

    <?php if (isset($success)) : ?>
        <p class="text-green-600 mb-4"><?= $success; ?></p>
    <?php elseif (isset($error)) : ?>
        <p class="text-red-600 mb-4"><?= $error; ?></p>
    <?php endif; ?>

    <!-- Preview foto yang sudah diupload -->
    <?php if (!empty($data['Foto'])): ?>
        <img src="uploads/<?= $data['Foto']; ?>" alt="Foto Profil" class="mx-auto mb-4 rounded-full object-cover border border-gray-300" style="width: 150px; height: 150px;">
    <?php else: ?>
        <p class="text-gray-500 mb-4">Belum ada foto profil.</p>
    <?php endif; ?>

    <!-- Form Upload -->
    <form method="post" enctype="multipart/form-data" class="space-y-4">
        <input type="file" name="foto" accept="image/*" required class="block mx-auto">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Upload</button>
    </form>
</div>

</body>
</html>
