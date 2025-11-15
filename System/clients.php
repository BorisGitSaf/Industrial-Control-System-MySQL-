<?php
include 'includes/db.php';
include 'includes/header.php'; 
include 'includes/nav.php';
if (!isset($_SESSION["user_role"]) || !in_array($_SESSION["user_role"], ['boss', 'dba'])) {
    echo "<article><h2>Доступ запрещён</h2></article>";
    exit;
  }


// Обработка добавления нового клиента
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_client'])) {
    $name = $_POST['cli_name'];
    $represent = $_POST['cli_represent'];
    $email = $_POST['cli_email'];
    $phone = $_POST['cli_phone'];
    $bank = $_POST['cli_bank_number'];

    $stmt = $conn->prepare("INSERT INTO clients (cli_name, cli_represent, cli_email, cli_phone, cli_bank_number) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $represent, $email, $phone, $bank);
    $stmt->execute();
    $stmt->close();
    header("Location: clients.php");
    exit;
}

// Удаление клиента
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM clients WHERE cli_id = $id");
    header("Location: clients.php");
    exit;
}

?>

<head>
    <title>Клиенты</title>
</head>

<article>
    <h2>Добавить нового клиента</h2>
    <form method="post">
        <p><label>Название компании: <input type="text" name="cli_name" required></label></p>
        <p><label>Имя представителя: <input type="text" name="cli_represent" required></label></p>
        <p><label>Email: <input type="email" name="cli_email" required></label></p>
        <p><label>Телефон: <input type="text" name="cli_phone" required></label></p>
        <p><label>Номер счёта: <input type="text" name="cli_bank_number" required></label></p>
        <p><button type="submit" name="add_client">Добавить</button></p>
    </form>

    <h2>Список клиентов</h2>
    <table id="table" border="1" cellpadding="5" cellspacing="0">
        <thead>
            <th>Компания</th>
            <th>Представитель</th>
            <th>Email</th>
            <th>Телефон</th>
            <th>Счёт</th>
            <th>Удалить</th>
        </thead>
        <tbody>
        <?php
        $result = $conn->query("SELECT * FROM clients ORDER BY cli_id DESC");
        while ($row = $result->fetch_assoc()):
        ?>
        <tr>
            <td><?= htmlspecialchars($row['cli_name']) ?></td>
            <td><?= htmlspecialchars($row['cli_represent']) ?></td>
            <td><?= htmlspecialchars($row['cli_email']) ?></td>
            <td><?= htmlspecialchars($row['cli_phone']) ?></td>
            <td><?= htmlspecialchars($row['cli_bank_number']) ?></td>
            <td><a href="?delete=<?= $row['cli_id'] ?>" onclick="return confirm('Удалить клиента?');">Удалить</a></td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</article>

<?php include 'includes/footer.php'; ?>
