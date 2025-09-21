<?php
session_start();
require_once 'config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Ambil user berdasarkan username
    $sql = "SELECT * FROM Pasien WHERE UserPas = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $data = $result->fetch_assoc();

        // Cek password (plain text)
        if ($password === $data['PassPas']) {
            $_SESSION['idpas'] = $data['IdPas'];
            $_SESSION['username'] = $data['UserPas'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "❌ Password salah.";
        }
    } else {
        $error = "❌ Username tidak ditemukan.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Pasien</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-300 flex items-center justify-center h-screen">

<div class="w-full max-w-md p-8 bg-gray-100 shadow-md rounded-2xl shadow-xl">
    <div class="flex justify-center mb">
        <img class="h-32" src="./image/output-onlinepngtools.png" alt="Healthcare Logo">
    </div>
    <h2 class="text-2xl font-bold text-center text-blue-700 mb-6">Login Pasien</h2>

    <?php if (isset($error)) : ?>
        <p class="text-red-600 text-sm text-center mb-4"><?= $error; ?></p>
    <?php endif; ?>

    <form method="post" class="space-y-4">
        <div>
        <label for="username" class="block text-gray-700 font-semibold mb-2 text-sm">Username</label>
        <input type="text" id="username" name="username" class="w-full px-5 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200" placeholder="Masukkan Username Anda" required>
      </div>

        <div>
        <label for="password" class="block text-gray-700 font-semibold mb-2 text-sm">Password</label>
        <input type="password" id="password" name="password" class="w-full px-5 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200" placeholder="Masukkan password Anda" required>
      </div>

        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">Login</button>
    </form>

    <p class="text-sm text-center mt-4">
        Belum punya akun? <a href="register.php" class="text-blue-500 hover:underline">Daftar di sini</a>
    </p>
</div>

</body>
</html>
