<?php
session_start();
require_once 'config/koneksi.php';

if (!isset($_SESSION['idpas'])) {
    header("Location: login.php");
    exit();
}

$idPas = $_SESSION['idpas'];
$stmt = $conn->prepare("SELECT NmPas, Foto FROM Pasien WHERE IdPas = ?");
$stmt->bind_param("s", $idPas);
$stmt->execute();
$dataPasien = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="flex h-screen">

  <!-- Sidebar -->
  <aside class="w-64 bg-white shadow-md p-5">
   <div class="flex items-center mb-10">
      <img class="h-20 mr-3" src="./image/output-onlinepngtools.png" alt="Logo HealthCare">
      <span class="text-xl font-bold text-blue-800">HealthCare</span>
    </div>
    <nav class="space-y-4 text-gray-700 text-sm">
      <a href="dashboard.php" class="block px-2 py-1 rounded bg-blue-100 text-blue-700 font-semibold">🏠 Dashboard</a>
      <a href="konsultasi_tambah.php" class="block px-2 py-1 rounded hover:bg-blue-100">📅 Konsultasi</a>
      <a href="riwayat_konsultasi.php" class="block px-2 py-1 rounded hover:bg-blue-100">📄 Riwayat Konsultasi</a>
      <a href="profil.php" class="block px-2 py-1 rounded hover:bg-blue-100">👤 Profil</a>
      <a href="logout.php" class="block px-2 py-1 text-red-600 hover:text-white hover:bg-red-500 rounded">🚪 Logout</a>
    </nav>
  </aside>

  <!-- Main content -->
  <div class="flex-1 flex flex-col">
    
    <!-- Header -->
    <header class="flex justify-between items-center bg-white shadow px-6 py-4">
      <div class="flex items-center space-x-4">
        <img src="uploads/<?= $dataPasien['Foto'] ?? 'default.png'; ?>" class="w-10 h-10 rounded-full object-cover border" alt="Foto">
        <h1 class="text-lg font-bold">Selamat Datang, <?= $dataPasien['NmPas']; ?></h1>
      </div>
    </header>

    <section class="bg-gradient-to-r from-blue-600 to-blue-400 text-white py-16 px-8 rounded-lg shadow-lg mb-6 w-full">
      <div class="text-center">
        <h2 class="text-4xl font-bold mb-4">Konsultasi Kesehatan Seksual & Reproduksi</h2>
        <p class="text-lg mb-6">Dapatkan informasi, dukungan, dan layanan konsultasi dari para ahli terpercaya.</p>
        <a href="konsultasi_tambah.php" class="bg-blue-600 hover:bg-blue-700 text-white py-3 px-6 rounded-md font-semibold transition-colors">Jadwalkan Konsultasi Sekarang</a>
      </div>
    </section>

    <!-- Artikel -->
    <main class="p-6 space-y-6">
      <h2 class="text-xl font-bold text-blue-700 mb-4">📚 Artikel Kesehatan</h2>

      <div class="grid gap-4 md:grid-cols-2">
        <div class="bg-white p-4 rounded shadow hover:shadow-md transition">
          <h3 class="font-semibold text-lg mb-2">Pentingnya Pemeriksaan Rutin</h3>
          <p class="text-sm text-gray-600">Pemeriksaan kesehatan seksual dan reproduksi secara berkala penting untuk mencegah penyakit dan menjaga kualitas hidup...</p>
          <a href="#" class="text-blue-600 text-sm hover:underline">Baca selengkapnya</a>
        </div>

        <div class="bg-white p-4 rounded shadow hover:shadow-md transition">
          <h3 class="font-semibold text-lg mb-2">Menjaga Kesehatan Reproduksi</h3>
          <p class="text-sm text-gray-600">Gaya hidup sehat, gizi seimbang, dan kebersihan organ intim merupakan kunci utama menjaga kesehatan reproduksi...</p>
          <a href="#" class="text-blue-600 text-sm hover:underline">Baca selengkapnya</a>
        </div>
      </div>
    </main>

  </div>
</div>

</body>
</html>
