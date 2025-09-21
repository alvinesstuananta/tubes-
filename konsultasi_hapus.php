<?php
session_start();
require_once 'config/koneksi.php';

// Cek apakah sudah login
if (!isset($_SESSION['idpas'])) {
    header("Location: login.php");
    exit();
}

// Ambil ID konsultasi dari URL
$idKons = $_GET['id'] ?? null;
if (!$idKons) {
    echo "❌ ID tidak ditemukan.";
    exit();
}

// Cari IdDaf (karena kita juga perlu hapus dari pendaftaran)
$sql = "SELECT IdDaf FROM konsultasi WHERE IdKons = ?";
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

// Hapus dari tabel konsultasi
$stmt1 = $conn->prepare("DELETE FROM konsultasi WHERE IdKons = ?");
$stmt1->bind_param("s", $idKons);
$stmt1->execute();

// Hapus dari tabel pendaftaran
$stmt2 = $conn->prepare("DELETE FROM pendaftaran WHERE IdDaf = ?");
$stmt2->bind_param("s", $idDaf);
$stmt2->execute();

echo "✅ Konsultasi berhasil dihapus. <a href='dashboard.php'>Kembali ke Dashboard</a>";
?>
