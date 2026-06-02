<?php
session_start();
require_once '../config/conexion.php';

$accion = $_GET['accion'];
$user_id = $_SESSION['user_id'];

switch ($accion) {
    case 'prestar': // Solo Lector
        $stmt = $pdo->prepare("INSERT INTO transactions (user_id, book_id, date_of_issue) VALUES (?, ?, NOW())");
        $stmt->execute([$user_id, $_GET['book_id']]);
        // Bajar stock
        $pdo->prepare("UPDATE books SET quantity = quantity - 1 WHERE id = ?")->execute([$_GET['book_id']]);
        break;

    case 'borrar_usuario': // Solo Admin
        if ($_SESSION['role_id'] == 1) {
            $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$_GET['id']]);
        }
        break;
}
header("Location: ../vistas/lector.php");