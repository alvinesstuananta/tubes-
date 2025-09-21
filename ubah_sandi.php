<?php
session_start();
require_once 'config/koneksi.php';

if (!isset($_SESSION['idpas'])) {
    header("Location: login.php");
    exit();
}

$idPas = $_SESSION['idpas'];

// Ambil password lama dari DB
$stmt = $conn->prepare("SELECT PassPas FROM Pasien WHERE IdPas = ?");
$stmt->bind_param("s", $idPas);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();
$password_lama_db = $result['PassPas'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pass_lama = $_POST['pass_lama'];
    $pass_baru = $_POST['pass_baru'];
    $konfirmasi = $_POST['konfirmasi'];

    // Validasi
    if ($pass_lama !== $password_lama_db) {
        $error = "❌ Password lama tidak cocok.";
    } elseif ($pass_baru !== $konfirmasi) {
        $error = "❌ Konfirmasi password tidak sesuai.";
    } else {
        // Update password
        $stmt = $conn->prepare("UPDATE Pasien SET PassPas = ? WHERE IdPas = ?");
        $stmt->bind_param("ss", $pass_baru, $idPas);
        if ($stmt->execute()) {
            $success = "✅ Password berhasil diubah.";
        } else {
            $error = "❌ Gagal mengubah password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Ubah Kata Sandi</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-300 flex justify-center items-center min-h-screen">

<div class="w-full max-w-md bg-white p-6 rounded-xl shadow-xl">
    <h2 class="text-xl font-bold mb-6 text-center text-blue-700">Ubah Kata Sandi</h2>

    <?php if (isset($success)) : ?>
        <p class="text-green-600 mb-4 text-center"><?= $success; ?> <a href="profil.php" class="text-blue-600 underline">← Kembali</a></p>
    <?php elseif (isset($error)) : ?>
        <p class="text-red-600 mb-4 text-center"><?= $error; ?></p>
    <?php endif; ?>

    <form method="post" class="space-y-4">
    <div>
        <label class="block mb-1 font-medium">Password Lama</label>
        <input type="password" name="pass_lama" id="pass_lama" class="w-full border p-2 rounded" required>
    </div>
    <div>
        <label class="block mb-1 font-medium">Password Baru</label>
        <input type="password" name="pass_baru" id="pass_baru" class="w-full border p-2 rounded" required>
    </div>
    <div>
        <label class="block mb-1 font-medium">Konfirmasi Password Baru</label>
        <input type="password" name="konfirmasi" id="konfirmasi" class="w-full border p-2 rounded" required>
    </div>

    <!-- Checkbox toggle -->
    <div class="flex items-center space-x-2">
        <input type="checkbox" id="toggleSandi" class="accent-blue-600">
        <label for="toggleSandi" class="text-sm text-gray-700">Tampilkan Sandi</label>
    </div>

    <button type="submit" class="bg-blue-600 text-white w-full py-2 rounded hover:bg-blue-700">Simpan</button>
</form>

</div>
    <script>
  const toggle = document.getElementById('toggleSandi');
  toggle.addEventListener('change', () => {
    ['pass_lama', 'pass_baru', 'konfirmasi'].forEach(id => {
      const input = document.getElementById(id);
      input.type = toggle.checked ? 'text' : 'password';
    });
    });
    </script>

</body>
</html>
