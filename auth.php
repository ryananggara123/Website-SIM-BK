<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header('Location: ../index.php');
    exit;
}

$allowed_roles = ['siswa', 'guru', 'admin'];
if (!in_array($_SESSION['role'], $allowed_roles, true)) {
    header('Location: ../index.php');
    exit;
}
?>