<?php
session_start();
require_once 'config/koneksi.php';

if (!isset($_SESSION['idpas'])) {
    header("Location: login.php");
    exit();
}

$idPas = $_SESSION['idpas'];

// Ambil daftar dokter
$dokterResult = $conn->query("SELECT IdDok, NamaDok FROM dokter");

// Proses form submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $idDok    = $_POST['dokter'];
    $penyakit = $_POST['penyakit'];
    $tgl      = $_POST['tanggal'];
    $idDaf    = uniqid("DAF");
    $idKons   = uniqid("KNS");

    // Insert ke tabel pendaftaran
    $sql1 = "INSERT INTO pendaftaran (IdDaf, TglDaf, IdPas, IdDok) VALUES (?, ?, ?, ?)";
    $stmt1 = $conn->prepare($sql1);
    $stmt1->bind_param("ssss", $idDaf, $tgl, $idPas, $idDok);
    $stmt1->execute();

    // Insert ke tabel konsultasi
    $sql2 = "INSERT INTO konsultasi (IdKons, TglKons, Penyakit, IdDaf) VALUES (?, ?, ?, ?)";
    $stmt2 = $conn->prepare($sql2);
    $stmt2->bind_param("ssss", $idKons, $tgl, $penyakit, $idDaf);

    if ($stmt2->execute()) {
        echo "<div class='bg-green-100 text-green-800 px-4 py-2 rounded shadow mb-4 max-w-lg mx-auto mt-6'>
                ✅ Konsultasi berhasil ditambahkan. <a href='dashboard.php' class='text-blue-600 underline'>Kembali ke Dashboard</a>
              </div>";
    } else {
        echo "<div class='bg-red-100 text-red-800 px-4 py-2 rounded shadow mb-4 max-w-lg mx-auto mt-6'>
                ❌ Gagal tambah konsultasi: " . $conn->error . "
              </div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Janji Temu</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-300 min-h-screen">
    <header class="flex justify-between items-center bg-white shadow px-6 py-1">
    <div class="flex items-center mb">
      <img class="h-20 mr-3" src="./image/output-onlinepngtools.png" alt="Logo HealthCare">
      <span class="text-xl font-bold text-blue-800">HealthCare</span>
    </div>
  </header>

<div class="max-w-2xl mx-auto mt-10 bg-gray-100 p-8 shadow-xl rounded-xl">
    <h2 class="text-2xl font-bold text-blue-600 mb-6">📅 Konsultasi</h2>

    <form method="POST" class="space-y-5">

        <div>
            <label class="block font-medium text-gray-700">Tanggal Konsultasi:</label>
            <input type="date" name="tanggal" class="w-full px-4 py-2 border rounded" required>
        </div>

        <div>
            <label class="block font-medium text-gray-700">Pilih Dokter:</label>
            <select name="dokter" class="w-full px-4 py-2 border rounded" required>
                <option value="">-- Pilih Dokter --</option>
                <?php while ($dok = $dokterResult->fetch_assoc()): ?>
                    <option value="<?= $dok['IdDok']; ?>"><?= $dok['NamaDok']; ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div>
            <label class="block font-medium text-gray-700">Keluhan / Penyakit:</label>
            <textarea name="penyakit" rows="4" class="w-full px-4 py-2 border rounded" placeholder="Masukkan keluhan Anda..." required></textarea>
        </div>

        <div class="flex justify-between">
            <a href="dashboard.php" class="text-blue-600 hover:underline">Kembali ke Dashboard</a>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Simpan</button>
        </div>
    </form>
</div>

</body>
</html>
