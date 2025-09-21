<?php
session_start();
require_once 'config/koneksi.php';

if (!isset($_SESSION['idpas'])) {
    header("Location: login.php");
    exit();
}

$idKons = $_GET['id'] ?? null;
if (!$idKons) {
    echo "❌ ID konsultasi tidak ditemukan.";
    exit();
}

// Ambil data konsultasi berdasarkan ID
$sql = "SELECT k.IdKons, k.TglKons, k.Penyakit, p.IdDaf, d.IdDok 
        FROM konsultasi k
        JOIN pendaftaran p ON k.IdDaf = p.IdDaf
        JOIN dokter d ON p.IdDok = d.IdDok
        WHERE k.IdKons = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $idKons);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    echo "❌ Konsultasi tidak ditemukan.";
    exit();
}

$data = $result->fetch_assoc();
$idDaf = $data['IdDaf'];
$selectedDokter = $data['IdDok'];

// Ambil semua dokter untuk dropdown
$dokterList = $conn->query("SELECT IdDok, NamaDok FROM dokter");

// Saat form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tanggal  = $_POST['tanggal'];
    $penyakit = $_POST['penyakit'];
    $dokter   = $_POST['dokter'];

    // Update pendaftaran
    $stmt1 = $conn->prepare("UPDATE pendaftaran SET TglDaf = ?, IdDok = ? WHERE IdDaf = ?");
    $stmt1->bind_param("sss", $tanggal, $dokter, $idDaf);
    $stmt1->execute();

    // Update konsultasi
    $stmt2 = $conn->prepare("UPDATE konsultasi SET TglKons = ?, Penyakit = ? WHERE IdKons = ?");
    $stmt2->bind_param("sss", $tanggal, $penyakit, $idKons);

    if ($stmt2->execute()) {
        $success = "✅ Konsultasi berhasil diperbarui.";
    } else {
        $error = "❌ Gagal memperbarui konsultasi.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Konsultasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-300">
    <header class="flex justify-between items-center bg-white shadow px-6 py-1">
        <div class="flex items-center mb">
            <img class="h-20 mr-3" src="./image/output-onlinepngtools.png" alt="Logo HealthCare">
            <span class="text-xl font-bold text-blue-800">HealthCare</span>
        </div>
  </header>

<div class="max-w-2xl mx-auto mt-10 bg-gray-100 p-6 rounded-xl shadow-xl">

    <h2 class="text-2xl font-bold text-blue-700 mb-6">Edit Konsultasi</h2>

    <?php if (isset($success)) : ?>
        <p class="text-green-600 mb-4"><?= $success; ?> <a href="dashboard.php" class="text-blue-600 underline">Lihat Dashboard</a></p>
    <?php elseif (isset($error)) : ?>
        <p class="text-red-600 mb-4"><?= $error; ?></p>
    <?php endif; ?>

    <form method="post" class="space-y-4">
        <div>
            <label class="block mb-1 font-medium">Tanggal Konsultasi</label>
            <input type="date" name="tanggal" value="<?= $data['TglKons']; ?>" class="w-full border border-gray-300 p-2 rounded" required>
        </div>

        <div>
            <label class="block mb-1 font-medium">Pilih Dokter</label>
            <select name="dokter" class="w-full border border-gray-300 p-2 rounded" required>
                <?php while ($dok = $dokterList->fetch_assoc()) : ?>
                    <option value="<?= $dok['IdDok']; ?>" <?= ($dok['IdDok'] == $selectedDokter) ? 'selected' : '' ?>>
                        <?= $dok['NamaDok']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div>
            <label class="block mb-1 font-medium">Keluhan / Penyakit</label>
            <textarea name="penyakit" rows="4" class="w-full border border-gray-300 p-2 rounded" required><?= $data['Penyakit']; ?></textarea>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan Perubahan</button>
        <a href="dashboard.php" class="ml-4 text-blue-500 hover:underline">← Batal</a>
    </form>

</div>

</body>
</html>
