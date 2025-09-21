<?php
session_start();
require_once 'config/koneksi.php';

if (!isset($_SESSION['iddok'])) {
    header("Location: dokter_login.php");
    exit();
}

$idKons = $_GET['id'] ?? '';

if (!$idKons) {
    echo "ID konsultasi tidak ditemukan.";
    exit();
}

// Ambil data konsultasi
$stmt = $conn->prepare("SELECT k.TglKons, k.Penyakit, p.NmPas
                        FROM konsultasi k
                        JOIN pendaftaran pd ON k.IdDaf = pd.IdDaf
                        JOIN pasien p ON pd.IdPas = p.IdPas
                        WHERE k.IdKons = ?");
$stmt->bind_param("s", $idKons);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    echo "Data konsultasi tidak ditemukan.";
    exit();
}

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $penyakit = $_POST['penyakit'];
    $terapi = $_POST['terapi'];

    // Simpan diagnosa (update penyakit & simpan terapi)
    $update = $conn->prepare("UPDATE konsultasi SET Penyakit = ? WHERE IdKons = ?");
    $update->bind_param("ss", $penyakit, $idKons);
    $update->execute();

    // Tambah resep jika terapi tidak kosong
if (!empty($terapi)) {
    $idObt = "RO" . substr(uniqid(), -6);
    $tgl = date('Y-m-d');

    $insertResep = $conn->prepare("INSERT INTO ResepObat (IdObt, TglObt, IdKons) VALUES (?, ?, ?)");
    $insertResep->bind_param("sss", $idObt, $tgl, $idKons);
    $insertResep->execute();

    // Tambah dummy nama obat ke tabel NamaObat (opsional)
    $insertNama = $conn->prepare("INSERT INTO NamaObat (NoObt, IdObt) VALUES (?, ?)");
    $noObt = "OBT" . substr(uniqid(), -6);
    $insertNama->bind_param("ss", $noObt, $idObt);
    $insertNama->execute();
}


    // Terapinya disimpan di tabel resepobat dan namaobat jika ingin dikembangkan,
    // sementara disimpan dummy atau ditampilkan langsung.

    $sukses = "✅ Diagnosa berhasil disimpan.";
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Input Diagnosa</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-300 flex justify-center items-center min-h-screen">

<div class="w-full max-w-lg bg-gray-100 p-6 rounded-2xl shadow-xl">
  <h2 class="text-xl font-bold mb-4 text-blue-700">🩺 Diagnosa Pasien</h2>

  <div class="text-sm text-gray-700 mb-4">
    <p><strong>👤 Pasien:</strong> <?= $data['NmPas']; ?></p>
    <p><strong>📅 Tanggal Konsultasi:</strong> <?= $data['TglKons']; ?></p>
  </div>

  <?php if (isset($sukses)) : ?>
    <p class="text-green-600 mb-4"><?= $sukses; ?> <a href="dokter_konsultasi.php" class="text-blue-600 underline">Kembali</a></p>
  <?php endif; ?>

  <form method="post" class="space-y-4">
    <div>
      <label class="block text-gray-700 font-semibold mb-2 text-sm">Diagnosa / Penyakit:</label>
      <textarea name="penyakit" class="w-full px-5 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200" placeholder="Diagnosa" required><?= $data['Penyakit']; ?></textarea>
    </div>

    <div>
      <label class="block text-gray-700 font-semibold mb-2 text-sm">Terapi Obat (opsional):</label>
      <input type="text" name="terapi" class="w-full px-5 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200" placeholder="Obat" placeholder="-">
    </div>

    <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">Simpan</button>
  </form>
</div>

</body>
</html>
