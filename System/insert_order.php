<?php
session_start();

// Подключение к базе (позже, пока закомментировано)
// require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer = $_POST['customer'] ?? '';
    $item = $_POST['item'] ?? '';
    $quantity = intval($_POST['quantity'] ?? 0);
    $deadline = $_POST['deadline'] ?? '';

    // Заглушка: цены изделий
    $price_list = [
        'item1' => 500,
        'item2' => 1200,
        'item3' => 800,
        // Примеры, позже заменить на SELECT из БД
    ];

    // Определим цену по изделию
    $unit_price = isset($price_list[$item]) ? $price_list[$item] : 0;
    $total_price = $unit_price * $quantity;

    // Будущая вставка в БД (сделаем после подключения Oracle)
    /*
    $query = "INSERT INTO orders (customer_id, item_id, quantity, deadline, price) VALUES (:customer, :item, :quantity, TO_DATE(:deadline, 'YYYY-MM-DD'), :price)";
    $stmt = oci_parse($conn, $query);
    oci_bind_by_name($stmt, ':customer', $customer);
    oci_bind_by_name($stmt, ':item', $item);
    oci_bind_by_name($stmt, ':quantity', $quantity);
    oci_bind_by_name($stmt, ':deadline', $deadline);
    oci_bind_by_name($stmt, ':price', $total_price);
    oci_execute($stmt);
    */

    $_SESSION['message'] = "Заказ добавлен. Итоговая цена: {$total_price} ₽";
    header('Location: orders.php');
    exit;
} else {
    header('Location: orders.php');
    exit;
}
