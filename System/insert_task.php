<?php
session_start();

// Получение данных из формы
$task_name  = $_POST['task_name'] ?? '';
$deadline   = $_POST['deadline'] ?? '';
$status = "Не начато";
$department = $_POST['department'] ?? '';

// Здесь можно будет подключиться к Oracle и выполнить вставку
/*
$conn = oci_connect('имя_пользователя', 'пароль', 'хост/сервис');
if (!$conn) {
    $e = oci_error();
    die("Ошибка подключения: " . $e['message']);
}

$sql = 'INSERT INTO tasks (task_name, deadline, status, department)
        VALUES (:task_name, TO_DATE(:deadline, \'YYYY-MM-DD\'), :status, :department)';

$stid = oci_parse($conn, $sql);
oci_bind_by_name($stid, ':task_name', $task_name);
oci_bind_by_name($stid, ':deadline', $deadline);
oci_bind_by_name($stid, ':status', $status);
oci_bind_by_name($stid, ':department', $department);

oci_execute($stid);
oci_close($conn);

// После вставки перенаправим пользователя на список задач:
header("Location: tasks.php");
exit;
*/

// Временный отладочный вывод
include 'includes/header.php';
?>

<section>
    <nav>
        <ul>
            <li><a href="orders.php">Заказы</a></li>
            <li><a href="products.php">Изделия</a></li>
            <li><a href="process.php">Техпроцесс</a></li>
        </ul>
    </nav>

    <article>
        <h2>Задача добавлена (временно):</h2>
        <p><strong>Задача:</strong> <?php echo htmlspecialchars($task_name); ?></p>
        <p><strong>Дедлайн:</strong> <?php echo htmlspecialchars($deadline); ?></p>
        <p><strong>Статус:</strong> <?php echo htmlspecialchars($status); ?></p>
        <p><strong>Отдел:</strong> <?php echo htmlspecialchars($department); ?></p>

        <p><a href="tasks.php">← Вернуться к списку задач</a></p>
    </article>
</section>

<?php include 'includes/footer.php'; ?>
