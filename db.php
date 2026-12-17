<?php
session_start();
$db = new mysqli('localhost', 'root', '', 'warung');
$db->set_charset('utf8mb4');
function cek_login() { if (empty($_SESSION['admin'])) { header('Location: login.php'); exit; } }
function rp($n) { return 'Rp ' . number_format($n, 0, ',', '.'); }
function h($s) { return htmlspecialchars($s ?? ''); }
