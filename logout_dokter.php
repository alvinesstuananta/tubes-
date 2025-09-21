<?php
session_start();

// Hapus semua data sesi
session_unset();
session_destroy();

// Redirect ke halaman login dokter
header("Location: dokter_login.php");
exit();
