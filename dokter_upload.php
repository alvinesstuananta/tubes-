<?php
session_start();
require_once 'config/koneksi.php';

if (!isset($_SESSION['iddok'])) {
    header("Location: dokter_login.php");
    exit();
}

$idDok = $_SESSION['iddok'];

$sql = "SELECT d.*, s.NamaSpl 
        FROM Dokter d
        JOIN SpesialisDokter s ON d.IdSpl = s.IdSpl
        WHERE d.IdDok = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $idDok);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Profil Dokter</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

<div class="flex min-h-screen">
  <?php include 'include/sidebar_dokter.php'; ?>

  <main class="flex-1 p-10 bg-gray-50">
    <h1 class="text-3xl font-bold text-blue-700 mb-8 flex items-center gap-2">
      👨‍⚕ Profil Dokter
    </h1>

    <div class="bg-white rounded-xl shadow p-8 flex flex-col md:flex-row gap-8 items-center md:items-start">

      <!-- FOTO -->
      <div class="text-center">
        <?php $foto = $data['Foto'] ? $data['Foto'] : 'https://via.placeholder.com/150'; ?>
        <img src="<?= $foto ?>" class="w-36 h-36 rounded-full object-cover shadow mb-4 mx-auto border-4 border-blue-200">
        
        <form method="post" action="dokter_upload.php" enctype="multipart/form-data" class="space-y-2">
          <input type="file" name="foto" accept="image/*" required class="text-sm w-full">
          <button class="bg-blue-600 text-white px-4 py-1 rounded hover:bg-blue-700 text-sm">
            Ganti Foto
          </button>
        </form>
      </div>

      <!-- INFO -->
      <div class="text-gray-800 w-full text-sm space-y-2">
        <p><span class="font-semibold">ID Dokter:</span> <?= $data['IdDok']; ?></p>
        <p><span class="font-semibold">Nama:</span> <?= $data['NamaDok']; ?></p>
        <p><span class="font-semibold">Email:</span> <?= $data['EmailDok']; ?></p>
        <p><span class="font-semibold">Jenis Kelamin:</span> <?= $data['JkDok']; ?></p>
        <p><span class="font-semibold">Tanggal Lahir:</span> <?= $data['TglLahirDok']; ?></p>
        <p><span class="font-semibold">Alamat:</span> <?= $data['Jalan'] . ', ' . $data['Kota']; ?></p>
        <p><span class="font-semibold">Spesialisasi:</span> <?= $data['NamaSpl']; ?></p>
        <p><span class="font-semibold">Username:</span> <?= $data['UserDok']; ?></p>
      </div>
    </div>
  </main>
</div>

</body>
</html>