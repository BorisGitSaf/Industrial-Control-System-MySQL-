<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function check_role(array $allowed_roles) {
    if (!isset($_SESSION['username']) || !isset($_SESSION['role'])) {
        header('Location: login.php');
        exit;
    }

    if (!in_array($_SESSION['role'], $allowed_roles)) {
        echo "<h2 style='color:red; text-align:center;'>Доступ запрещен</h2>";
        exit;
    }
}
?>
