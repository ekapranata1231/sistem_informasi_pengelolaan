<?php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=sistem_informasi_mahasiswa", "root", "");
    echo "Connection successful";
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
