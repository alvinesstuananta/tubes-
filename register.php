<?php
session_start();
require_once 'config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $idPas     = $_POST['idpas'];
    $nama      = $_POST['nama'];
    $jalan     = $_POST['jalan'];
    $kota      = $_POST['kota'];
    $email     = $_POST['email'];
    $jk        = $_POST['jk'];
    $tglLahir  = $_POST['tgllahir'];
    $username  = $_POST['username'];
    $password  = $_POST['password']; // Teks biasa
    $tglReg    = date('Y-m-d');

    // Simpan ke database
    $sql = "INSERT INTO Pasien (IdPas, NmPas, Jalan, Kota, Email, JkPas, TglLahir, UserPas, TglRegPas, PassPas)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssss", $idPas, $nama, $jalan, $kota, $email, $jk, $tglLahir, $username, $tglReg, $password);

    if ($stmt->execute()) {
        $success = "✅ Registrasi berhasil.";
    } else {
        $error = "❌ Gagal registrasi: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi Pasien</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-300 flex items-center justify-center min-h-screen">

<div class="w-full max-w-xl p-8 bg-gray-100 shadow-xl rounded-xl">
    <h2 class="text-2xl font-bold text-blue-700 mb-6 text-center">Registrasi Pasien</h2>

    <?php if (isset($success)) : ?>
        <p class="text-green-600 text-center mb-4"><?= $success; ?> <a href="login.php" class="text-blue-500 underline">Login di sini</a></p>
    <?php elseif (isset($error)) : ?>
        <p class="text-red-600 text-center mb-4"><?= $error; ?></p>
    <?php endif; ?>

    <form method="post" class="space-y-4">

        <input type="text" name="idpas" placeholder="ID Pasien" required class="w-full px-5 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200">
        <input type="text" name="nama" placeholder="Nama Lengkap" required class="w-full px-5 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200">
        <input type="text" name="jalan" placeholder="Alamat Jalan" class="w-full px-5 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200">
        <input type="text" name="kota" placeholder="Kota" class="w-full px-5 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200">
        <input type="email" name="email" placeholder="Email" class="w-full px-5 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200">

        <select name="jk" required class="w-full px-5 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200">
            <option value="">Pilih Jenis Kelamin</option>
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
        </select>

        <input type="date" name="tgllahir" required class="w-full px-5 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200">
        <input type="text" name="username" placeholder="Username" required class="w-full px-5 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200">
        <input type="password" name="password" placeholder="Password" required class="w-full px-5 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200">

        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">Daftar</button>
    </form>

    <p class="text-sm text-center mt-4">
        Sudah punya akun? <a href="login.php" class="text-blue-500 hover:underline">Login di sini</a>
    </p>
</div>

</body>
</html>
