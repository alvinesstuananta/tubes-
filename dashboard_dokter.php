<?php
session_start();
require_once 'config/koneksi.php';

// Proteksi: hanya untuk dokter
if (!isset($_SESSION['iddok'])) {
    header("Location: dokter_login.php");
    exit();
}

$idDok = $_SESSION['iddok'];

// Ambil data dokter
$stmt = $conn->prepare("SELECT NamaDok, EmailDok FROM Dokter WHERE IdDok = ?");
$stmt->bind_param("s", $idDok);
$stmt->execute();
$dokter = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Dokter</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<div class="flex h-screen">

  <!-- Sidebar -->
  <aside class="w-64 bg-white shadow-md p-5">
    <div class="flex items-center mb-10">
      <img class="h-20 mr-3" src="./image/output-onlinepngtools.png" alt="Logo HealthCare">
      <span class="text-xl font-bold text-blue-800">HealthCare</span>
    </div>
    <nav class="space-y-4 text-sm text-gray-700">
      <a href="dashboard_dokter.php" class="block px-2 py-1 rounded bg-blue-100 text-blue-700 font-semibold">🏥 Dashboard</a>
      <a href="dokter_konsultasi.php" class="block px-2 py-1 rounded hover:bg-blue-100">📄 Konsultasi Pasien</a>
      <a href="logout_dokter.php" class="block px-2 py-1 text-red-600 hover:text-white hover:bg-red-500 rounded">🚪 Logout</a>
    </nav>
  </aside>

  <!-- Main content -->
  <div class="flex-1 p-8">
    <h1 class="text-2xl font-bold mb-4 text-blue-700">Selamat datang, <?= $dokter['NamaDok']; ?></h1>

    <section class="bg-gradient-to-r from-blue-600 to-blue-400 text-white py-16 px-8 rounded-lg shadow-lg mb-6 w-full">
      <div class="text-center">
        <h2 class="text-4xl font-bold mb-4">Konsultasi Kesehatan Seksual & Reproduksi</h2>
        <p class="text-lg mb-6">Dapatkan informasi, dukungan, dan layanan konsultasi dari para ahli terpercaya.</p><br>
        <a href="dokter_konsultasi.php" class="bg-blue-600 hover:bg-blue-700 text-white py-3 px-6 rounded-md font-semibold transition-colors">Daftar Konsultasi Pasien</a>
      </div>
    </section>

    <div class="bg-gradient-to-r from-blue-600 to-blue-400 text-white py-16 px-8 rounded-lg shadow-lg mb-6 w-full">
      <p><strong>ID Dokter:</strong> <?= $idDok; ?></p>
      <p><strong>Email:</strong> <?= $dokter['EmailDok']; ?></p>
      <p class="mt-4 text-white">Gunakan menu di sebelah kiri untuk melihat konsultasi dari pasien atau mengubah data profil Anda.</p>
    </div>
  </div>

</div>

</body>
</html>
