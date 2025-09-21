<?php
session_start();
require_once 'config/koneksi.php';

if (!isset($_SESSION['iddok'])) {
    header("Location: dokter_login.php");
    exit();
}

$idDok = $_SESSION['iddok'];

// Ambil daftar konsultasi dari pasien yang daftar ke dokter ini
$sql = "SELECT k.IdKons, k.TglKons, k.Penyakit, p2.NmPas
        FROM konsultasi k
        JOIN pendaftaran p ON k.IdDaf = p.IdDaf
        JOIN pasien p2 ON p.IdPas = p2.IdPas
        WHERE p.IdDok = ?
        ORDER BY k.TglKons DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $idDok);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Konsultasi Pasien</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-300">

  <header class="flex justify-between items-center bg-white shadow px-6 py-1">
    <div class="flex items-center mb">
      <img class="h-20 mr-3" src="./image/output-onlinepngtools.png" alt="Logo HealthCare">
      <span class="text-xl font-bold text-blue-800">HealthCare</span>
    </div>
  </header>

<div class="max-w-4xl mx-auto mt-10 p-6 bg-white rounded shadow">
  <h2 class="text-xl font-bold text-blue-700 mb-4">📄 Daftar Konsultasi Pasien</h2>

  <?php if ($result->num_rows > 0): ?>
    <table class="w-full text-sm border border-gray-300">
      <thead class="bg-blue-400">
        <tr>
          <th class="p-2 border">Nama Pasien</th>
          <th class="p-2 border">Tanggal</th>
          <th class="p-2 border">Keluhan</th>
          <th class="p-2 border">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()) : ?>
        <tr class="border-t hover:bg-gray-50">
          <td class="p-2 border"><?= $row['NmPas']; ?></td>
          <td class="p-2 border"><?= $row['TglKons']; ?></td>
          <td class="p-2 border"><?= $row['Penyakit']; ?></td>
          <td class="p-2 border">
            <a href="dokter_input_diagnosa.php?id=<?= $row['IdKons']; ?>" class="text-blue-600 hover:underline">Isi Diagnosa</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p class="text-gray-600">Belum ada konsultasi pasien.</p>
  <?php endif; ?>

  <br>
  <div class="mt-6">
    <a href="dashboard_dokter.php" class="bg-blue-600 hover:bg-blue-700 text-white py-3 px-6 rounded-md font-semibold transition-colors"> Kembali ke Dashboard</a>
  </div>
</div>

</body>
</html>
