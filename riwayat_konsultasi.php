<?php
session_start();
require_once 'config/koneksi.php';

if (!isset($_SESSION['idpas'])) {
    header("Location: login.php");
    exit();
}

$idPas = $_SESSION['idpas'];
$stmtPasien = $conn->prepare("SELECT NmPas FROM Pasien WHERE IdPas = ?");
$stmtPasien->bind_param("s", $idPas);
$stmtPasien->execute();
$dataPasien = $stmtPasien->get_result()->fetch_assoc();

// Ambil riwayat konsultasi
$sql = "SELECT k.IdKons, k.TglKons, k.Penyakit, d.NamaDok 
        FROM konsultasi k
        JOIN pendaftaran p ON k.IdDaf = p.IdDaf
        JOIN dokter d ON p.IdDok = d.IdDok
        WHERE p.IdPas = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $idPas);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Riwayat Konsultasi</title>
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
      <a href="dashboard.php" class="block px-2 py-1 rounded hover:bg-blue-100">🏠 Dashboard</a>
      <a href="konsultasi_tambah.php" class="block px-2 py-1 rounded hover:bg-blue-100">📅 Konsultasi</a>
      <a href="riwayat_konsultasi.php" class="block px-2 py-1 rounded bg-blue-100 text-blue-700 font-semibold">📄 Riwayat Konsultasi</a>
      <a href="profil.php" class="block px-2 py-1 rounded hover:bg-blue-100">👤 Profil</a>
      <a href="logout.php" class="block px-2 py-1 text-red-600 hover:text-white hover:bg-red-500 rounded">🚪 Logout</a>
    </nav>
  </aside>

  <!-- Main content -->
  <div class="flex-1 flex flex-col">
    <header class="bg-white shadow-lg px-6 py-4">
      <h1 class="text-lg font-bold">📄 Riwayat Konsultasi – <?= $dataPasien['NmPas']; ?></h1>
    </header>

    <main class="p-6">
      <div class="bg-white p-4 rounded shadow">
        <div class="overflow-x-auto">
          <table class="min-w-full text-sm text-left border border-gray-300">
            <thead class="bg-blue-300 text-gray-700">
              <tr>
                <th class="p-2 border">ID Konsultasi</th>
                <th class="p-2 border">Tanggal</th>
                <th class="p-2 border">Penyakit</th>
                <th class="p-2 border">Dokter</th>
                <th class="p-2 border">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = $result->fetch_assoc()) : ?>
              <tr class="border-t hover:bg-gray-50">
                <td class="p-2 border"><?= $row['IdKons']; ?></td>
                <td class="p-2 border"><?= $row['TglKons']; ?></td>
                <td class="p-2 border"><?= $row['Penyakit']; ?></td>
                <td class="p-2 border"><?= $row['NamaDok']; ?></td>
                <td class="p-2 border">
                  <a href="konsultasi_edit.php?id=<?= $row['IdKons']; ?>" class="text-yellow-600 hover:underline">Edit</a> |
                  <a href="konsultasi_hapus.php?id=<?= $row['IdKons']; ?>" onclick="return confirm('Hapus data ini?')" class="text-red-600 hover:underline">Hapus</a>
                </td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </main>
  </div>
</div>

</body>
</html>
