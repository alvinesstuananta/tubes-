<?php
session_start();
require_once 'config/koneksi.php';

if (!isset($_SESSION['iddok'])) {
    header("Location: dokter_login.php");
    exit();
}

$idDok = $_SESSION['iddok'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lama = $_POST['lama'];
    $baru = $_POST['baru'];

    $stmt = $conn->prepare("SELECT PassDok FROM Dokter WHERE IdDok = ?");
    $stmt->bind_param("s", $idDok);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    if ($lama === $result['PassDok']) {
        $stmt2 = $conn->prepare("UPDATE Dokter SET PassDok = ? WHERE IdDok = ?");
        $stmt2->bind_param("ss", $baru, $idDok);
        $stmt2->execute();
        $pesan = "✅ Password berhasil diubah.";
    } else {
        $pesan = "❌ Password lama salah.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Ubah Password</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
<div class="bg-white shadow rounded p-6 w-full max-w-md">
  <h2 class="text-xl font-bold text-blue-700 mb-4">🔐 Ubah Password Dokter</h2>

  <?php if (isset($pesan)) : ?>
    <p class="mb-4 text-sm text-center <?= str_starts_with($pesan, '✅') ? 'text-green-600' : 'text-red-600' ?>">
      <?= $pesan ?>
    </p>
  <?php endif; ?>

  <form method="post" class="space-y-4">
    <input type="password" name="lama" placeholder="Password Lama" required class="w-full border p-2 rounded">
    <input type="password" name="baru" placeholder="Password Baru" required class="w-full border p-2 rounded">
    <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
      Simpan Perubahan
    </button>
  </form>

  <div class="text-center mt-4">
    <a href="dashboard_dokter.php" class="text-blue-500 hover:underline">← Kembali ke Dashboard</a>
  </div>
</div>
</body>
</html>
