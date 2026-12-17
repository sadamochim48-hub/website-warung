<?php require 'db.php'; header('Location: ' . (empty($_SESSION['admin']) ? 'login.php' : 'barang.php'));
