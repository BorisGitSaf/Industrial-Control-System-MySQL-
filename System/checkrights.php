<?php
function require_role(array $allowed_roles) {
    if (!isset($_SESSION["user_role"]) || !in_array($_SESSION["user_role"], $allowed_roles)) {
        echo "<h2>Доступ запрещён</h2>";
        exit;
    }
}
?>
