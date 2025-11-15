<?php
session_start();

// Проверка авторизации и роли (позже сделаем строже)
if (!isset($_SESSION['username'])) {
    die("Доступ запрещён");
}

// Получаем ID заказа из формы
if (isset($_POST['order_id'])) {
    $order_id = (int) $_POST['order_id'];

    // Заглушка для будущего подключения к Oracle
    /*
    include 'db_connect.php'; // Подключение к Oracle

    $query = "UPDATE orders SET status = 'Закрыт' WHERE id = :id";
    $stmt = oci_parse($conn, $query);
    oci_bind_by_name($stmt, ":id", $order_id);
    oci_execute($stmt);
    oci_close($conn);
    */

    $_SESSION['message'] = "Заказ #$order_id успешно закрыт (заглушка).";
} else {
    $_SESSION['message'] = "Ошибка: не указан заказ.";
}

header("Location: orders.php");
exit;
