<?php
include "includes/db.php";



include "includes/header.php";
include "includes/nav.php";

if (!isset($_SESSION["user_role"]) || !in_array($_SESSION["user_role"], ['marketing', 'storage', 'production', 'development', 'connect', 'boss', 'dba'])) {
  echo "<article><h2>Доступ запрещён</h2></article>";
  exit;
}


// Добавление задачи
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_task'])) {
    $from = $_SESSION['user_id'];
    $to = $_POST['tsk_to_id'];
    $content = $_POST['tsk_content'];
    $deadline = $_POST['tsk_deadline'];
    $status_rows = $conn->query("SELECT tst_id FROM task_status WHERE tst_name = 'not started'");
    $status_row = $status_rows->fetch_assoc();
    $status = $status_row['tst_id'];

    $stmt = $conn->prepare("INSERT INTO tasks (tsk_from_id, tsk_to_id, tsk_content, tsk_deadline, tsk_status_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iissi", $from, $to, $content, $deadline, $status);
    $stmt->execute();
}

// Изменение статуса задачи
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $tsk_id = $_POST['tsk_id'];
    $new_status = $_POST['tsk_status_id'];
    $conn->query("UPDATE tasks SET tsk_status_id = $new_status WHERE tsk_id = $tsk_id");
}

// Получаем сотрудников и статусы
$employees = $conn->query("SELECT emp_id, CONCAT(emp_surname, ' ', emp_firstname) AS full_name FROM employees");
$availible = $conn->query("SELECT emp_id, CONCAT(emp_surname, ' ', emp_firstname) AS full_name FROM employees 
                                WHERE emp_dep_id = {$_SESSION['user_department']} 
                                  OR emp_manager_id = {$_SESSION['user_id']} ");
$statuses = $conn->query("SELECT * FROM task_status");
?>
<head>
    <title>Задачи</title>
</head>
<article>
    <h2>Добавить задачу</h2>
    <form method="POST">
        <label>Кому:
            <select name="tsk_to_id"required>
                <?php while ($row = $availible->fetch_assoc()): ?>
                    <option value="<?= $row['emp_id'] ?>"><?= htmlspecialchars($row['full_name']) ?></option>
                <?php endwhile; ?>
            </select>
        </label><br>
        <label>Содержание: <input type="text" name="tsk_content" required></label>
        <label>Срок: <input type="date" name="tsk_deadline" required></label>
        
        <input type="submit" name="add_task" value="Добавить">
    </form>

    <h2>Список задач</h2>
    <table id="table">
        <tr>
            <th>От</th>
            <th>Кому</th>
            <th>Содержание</th>
            <th>Срок</th>
            <th>Статус</th>
            <th>Изменить статус</th>
        </tr>
        <?php
        $result = $conn->query("
            SELECT t.*, to_.emp_id AS to_id,
                   f.emp_firstname AS from_name, f.emp_surname AS from_surname,
                   to_.emp_firstname AS to_name, to_.emp_surname AS to_surname,
                   s.tst_name AS status_name
            FROM tasks t
            JOIN employees f ON t.tsk_from_id = f.emp_id
            JOIN employees to_ ON t.tsk_to_id = to_.emp_id
            JOIN task_status s ON t.tsk_status_id = s.tst_id
            WHERE (f.emp_id = {$_SESSION['user_id']} OR to_.emp_id = {$_SESSION['user_id']})
              AND s.tst_name != 'done'
        ");

        $status_options = $conn->query("SELECT * FROM task_status");
        $statuses = [];
        while ($row = $status_options->fetch_assoc()) {
            $statuses[$row['tst_id']] = $row['tst_name'];
        }

        while ($row = $result->fetch_assoc()):
        ?>
            <tr>
                <td><?= htmlspecialchars($row['from_surname'] . ' ' . $row['from_name']) ?></td>
                <td>
                <?php if ($row['to_id'] == $_SESSION['user_id']): ?>
                      Мне
                    <?php else: ?>
                      <?= htmlspecialchars($row['to_surname'] . ' ' . $row['to_name']) ?>
                    <?php endif; ?>  
                </td>
                <td><?= htmlspecialchars($row['tsk_content']) ?></td>
                <td><?= htmlspecialchars($row['tsk_deadline']) ?></td>
                <td><?= htmlspecialchars($row['status_name']) ?></td>
                <td>
                    <?php if ($row['to_id'] == $_SESSION['user_id']): ?>
                    <form method="POST" style="margin:0">
                        <input type="hidden" name="tsk_id" value="<?= $row['tsk_id'] ?>">
                        <select name="tsk_status_id">
                            <?php foreach ($statuses as $id => $name): ?>
                                <option value="<?= $id ?>" <?= $id == $row['tsk_status_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($name) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <input type="submit" name="update_status" value="OK">
                    </form>
                    <?php else: ?>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</article>

<?php include "includes/footer.php"; ?>
