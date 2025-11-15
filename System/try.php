<?php
$connection = new mysqli("localhost", "root", "", "pivco_database");
if ($connection->connect_error) {
    die("Ошибка подключения: " . $connection->connect_error);
}
echo "Успешное подключение!";

?>