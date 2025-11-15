<?php
include 'includes/db.php';
include "includes/header.php"; 
include 'includes/nav.php';

if (!isset($_SESSION["user_role"]) || !in_array($_SESSION["user_role"], ['storage', 'production', 'dba'])) {
    echo "<article><h2>Доступ запрещён</h2></article>";
    exit;
  }


// Добавление нового поставщика
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_supplier'])) {
    $name = $_POST['spl_name'];
    $email = $_POST['spl_email'];
    $bank = $_POST['spl_bank_num'];

    $stmt = $conn->prepare("INSERT INTO suppliers (spl_name, spl_email, spl_bank_num) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $bank);
    $stmt->execute();
    $stmt->close();
}

// Удаление поставщика
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM suppliers WHERE spl_id = $id");
}
?>
<head>
    <title>Поставщики</title>
</head>

<article>
    <h2>Поставщики</h2>

    <form method="POST" style="margin-bottom: 20px;">
        <label>Название компании: <input type="text" name="spl_name" required></label><br>
        <label>Email: <input type="email" name="spl_email"></label><br>
        <label>Номер счета: <input type="text" name="spl_bank_num"></label><br>
        <input type="submit" name="add_supplier" value="Добавить поставщика">
    </form>

    <table id="table" border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Название</th>
            <th>Email</th>
            <th>Счет</th>
            <th>Удалить</th>
        </tr>
        <?php
        $result = $conn->query("SELECT * FROM suppliers");
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['spl_name']}</td>
                    <td>{$row['spl_email']}</td>
                    <td>{$row['spl_bank_num']}</td>
                    <td><a href='?delete={$row['spl_id']}' onclick='return confirm(\"Удалить поставщика?\")'>Удалить</a></td>
                </tr>";
        }
        ?>
    </table>
</article>
<?php include "includes/footer.php"; ?>