<?php
include "includes/header.php";
include "includes/db.php";
include "includes/nav.php";

if (!isset($_SESSION["user_role"]) || !in_array($_SESSION["user_role"], ['marketing', 'dba'])) {
    echo "<article><h2>Доступ запрещён</h2></article>";
    exit;
  }

// Добавление фрилансера
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_freelancer'])) {
    $name = $_POST['frl_name'];
    $profession = $_POST['frl_profession'];
    $task_id = !empty($_POST['frl_task_id']) ? (int)$_POST['frl_task_id'] : "NULL";
    $salary = !empty($_POST['frl_salary']) ? (int)$_POST['frl_salary'] : "NULL";
    $email = $_POST['frl_email'];
    $phone = $_POST['frl_phone'];

    $conn->query("INSERT INTO freelancers (frl_name, frl_profession, frl_task_id, frl_salary, frl_email, frl_phone)
                  VALUES ('$name', '$profession', $task_id, $salary, '$email', '$phone')");
}

// Удаление фрилансера
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM freelancers WHERE frl_id = $id");
    header("Location: outsource.php");
    exit;
}

// Редактирование фрилансера
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['edit_freelancer'])) {
    $id = (int)$_POST['frl_id'];
    $profession = $_POST['frl_profession'];
    $task_id = !empty($_POST['frl_task_id']) ? (int)$_POST['frl_task_id'] : "NULL";
    $salary = !empty($_POST['frl_salary']) ? (int)$_POST['frl_salary'] : "NULL";
    $email = $_POST['frl_email'];
    $phone = $_POST['frl_phone'];

    $conn->query("UPDATE freelancers SET 
        frl_profession='$profession', frl_task_id=$task_id, frl_salary=$salary, 
        frl_email='$email', frl_phone='$phone'
        WHERE frl_id = $id
    ");
    header("Location: outsource.php");
    exit;
}
?>
<head>
    <title>Аутсорс</title>
</head>
<article>
    <h2>Добавить фрилансера</h2>
    <form method="POST">
        <label>Имя: <input type="text" name="frl_name" required></label><br>
        <label>Профессия: <input type="text" name="frl_profession"></label><br>
        <label>Задача:
            <select name="frl_task_id">
                <?php
                $tasks = $conn->query("SELECT tsk_id, tsk_content FROM tasks WHERE tsk_to_id = {$_SESSION['user_id']}
                                                AND tsk_status_id != (SELECT tst_id FROM task_status WHERE tst_name = 'done')");
                while ($row = $tasks->fetch_assoc()) {
                    echo "<option value='{$row['tsk_id']}'>#{$row['tsk_id']} — {$row['tsk_content']}</option>";
                }
                ?>
            </select>
        </label><br>
        <label>Зарплата: <input type="number" name="frl_salary"></label><br>
        <label>Email: <input type="email" name="frl_email"></label><br>
        <label>Телефон: <input type="text" name="frl_phone"></label><br>
        <input type="submit" name="add_freelancer" value="Добавить">
    </form>

    <h2>Список фрилансеров</h2>
    <table id="table" border="1">
        <tr>
            <th>ID</th><th>Имя</th><th>Профессия</th><th>Задача</th><th>Зарплата</th><th>Email</th><th>Телефон</th><th>Действия</th>
        </tr>
        <?php
        $query = "
        SELECT f.*, t.tsk_content
        FROM freelancers f
        LEFT JOIN tasks t ON f.frl_task_id = t.tsk_id
        ";
        $res = $conn->query($query);
        while ($row = $res->fetch_assoc()):
        ?>
            <tr>
                <td><?= $row['frl_id'] ?></td>
                <td><?= htmlspecialchars($row['frl_name']) ?></td>
                <td>
                    <form method="POST" style="margin:0;">
                        <input type="hidden" name="frl_id" value="<?= $row['frl_id'] ?>">
                        <input type="text" name="frl_profession" value="<?= htmlspecialchars($row['frl_profession']) ?>" required>
                </td>
                <td>
                    <select name="frl_task_id">
                        <option value="">-</option>
                        <?php
                        $tasks = $conn->query("SELECT tsk_id, tsk_content FROM tasks");
                        while ($task = $tasks->fetch_assoc()) {
                            $selected = ($task['tsk_id'] == $row['frl_task_id']) ? "selected" : "";
                            echo "<option value='{$task['tsk_id']}' $selected>#{$task['tsk_id']} — {$task['tsk_content']}</option>";
                        }
                        ?>
                    </select>
                </td>
                <td><input type="number" name="frl_salary" value="<?= $row['frl_salary'] ?>"></td>
                <td><input type="email" name="frl_email" value="<?= htmlspecialchars($row['frl_email']) ?>"></td>
                <td><input type="text" name="frl_phone" value="<?= htmlspecialchars($row['frl_phone']) ?>"></td>
                <td>
                    <input type="submit" name="edit_freelancer" value="Сохранить">
                    <a href="outsource.php?delete=<?= $row['frl_id'] ?>" onclick="return confirm('Удалить фрилансера?');">Удалить</a>
                </td>
                </form>
            </tr>
        <?php endwhile; ?>
    </table>
</article>

<?php include "includes/footer.php"; ?>
