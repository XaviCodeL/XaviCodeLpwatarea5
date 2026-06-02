if ($_SESSION['role_id'] != 1) { // Cambiar según la página
    header("Location: login.php");
    exit();
}
