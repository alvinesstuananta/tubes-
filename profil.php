<?php
session_start();
require_once 'config/koneksi.php';

if (!isset($_SESSION['idpas'])) {
    header("Location: login.php");
    exit();
}

$idPas = $_SESSION['idpas'];
$stmt = $conn->prepare("SELECT * FROM Pasien WHERE IdPas = ?");
$stmt->bind_param("s", $idPas);
$stmt->execute();
$pasien = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Pasien</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-300">
    <header class="flex justify-between items-center bg-white shadow-lg px-6 py-1">
    <div class="flex items-center mb">
      <img class="h-20 mr-3" src="./image/output-onlinepngtools.png" alt="Logo HealthCare">
      <span class="text-xl font-bold text-blue-800">HealthCare</span>
    </div>
     <a href="dashboard.php" class="block px-2 py-1 rounded-lg hover:bg-blue-300">Kembali</a>
  </header>

<!-- Container -->
<div class="max-w-lg mx-auto mt-10 bg-white rounded-xl shadow-xl overflow-hidden">

    <!-- Header / Foto -->
    <div class="bg-gradient-to-r from-blue-500 to-purple-600 p-6 text-center text-white relative">
        <div class="absolute top-4 right-4">
           
        </div>
        <img src="uploads/<?= $pasien['Foto'] ?? 'default.png'; ?>" class="w-24 h-24 mx-auto rounded-full border-4 border-white object-cover" alt="Foto Profil">
        <h2 class="mt-4 text-xl font-bold"><?= $pasien['NmPas']; ?></h2>
        <p class="text-sm">ID: <?= $pasien['IdPas']; ?></p>
        <p class="text-sm"><?= $pasien['Email']; ?></p>
    </div>

    <!-- Menu Fitur -->
    <div class="divide-y divide-gray-200">
        <a href="ubah_sandi.php" class="flex items-center p-4 hover:bg-blue-100">
            <span class="text-blue-500 mr-3 text-xl">🔒</span> Ubah Kata Sandi
        </a>
        <a href="privasi.php" class="flex items-center p-4 hover:bg-blue-100">
            <span class="text-blue-500 mr-3 text-xl">🛡️</span> Keamanan dan Privasi
        </a>
        <a href="upload.php" class="flex items-center p-4 hover:bg-blue-100">
            <span class="text-blue-500 mr-3 text-xl">🖼️</span> Ganti Foto Profil
        </a>
        <a href="logout.php" class="flex items-center p-4 text-red-600 hover:bg-red-50">
            <span class="text-red-500 mr-3 text-xl">🚪</span> Logout
        </a>
    </div>
</div>

</body>
</html>
