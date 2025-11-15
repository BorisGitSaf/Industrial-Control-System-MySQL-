<?php
include "includes/header.php";
include "includes/db.php";
include "includes/nav.php";

if (!isset($_SESSION["user_role"]) || !in_array($_SESSION["user_role"], ['storage', 'production', 'dba'])) {
    echo "<article><h2>Доступ запрещён</h2></article>";
    exit;
  }

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_item'])) {
    $name = $_POST['name'];
    $quantity = (int)$_POST['quantity'];
    $price = (int)$_POST['price'] * $quantity;
    $supplier_id = $_POST['supplier_id'] !== "" ? (int)$_POST['supplier_id'] : "NULL";
    $status_id = (int)$_POST['status_id'];

    $conn->query("INSERT INTO items (itm_name, itm_price, itm_quantity, itm_supplier_id, itm_status_id)
                  VALUES ('$name', $price, $quantity, $supplier_id, $status_id)");
}


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    $item_id = (int)$_POST['item_id'];
    $new_status = (int)$_POST['status_id'];
    $conn->query("UPDATE items SET itm_status_id = $new_status WHERE itm_id = $item_id");
}
?>

<article>
    <h2>Добавить товар на склад</h2>
    <form method="POST">
        <label>Название: <input type="text" name="name" required></label><br>
        <label>Цена: <input type="number" name="price" min="0" required></label><br>
        <label>Количество: <input type="number" name="quantity" min = 0 required></label><br>
        <label>Поставщик:
            <select name="supplier_id">
                <?php
                $res = $conn->query("SELECT * FROM suppliers");
                while ($row = $res->fetch_assoc()) {
                    echo "<option value='{$row['spl_id']}'>{$row['spl_name']}</option>";
                }
                ?>
            </select>
        </label><br>
        <label>Статус:
            <select name="status_id">
                <?php
                $res = $conn->query("SELECT * FROM item_status");
                while ($row = $res->fetch_assoc()) {
                    echo "<option value='{$row['ist_id']}'>{$row['ist_name']}</option>";
                }
                ?>
            </select>
        </label><br>
        <input type="submit" name="add_item" value="Добавить">
    </form>

    <h2>Список товаров на складе</h2>
    <table id="table" border="1">
        <tr>
            <th>Название</th><th>Цена</th><th>Кол-во</th><th>Поставщик</th><th>Статус</th><th>Изменить статус</th>
        </tr>
        <?php
        $query = "
        SELECT items.*, suppliers.spl_name, item_status.ist_name
        FROM items
        LEFT JOIN suppliers ON items.itm_supplier_id = suppliers.spl_id
        JOIN item_status ON items.itm_status_id = item_status.ist_id
        WHERE item_status.ist_name != 'wasted'
        ";
        $res = $conn->query($query);
        while ($row = $res->fetch_assoc()) {
            echo "<tr>";
            echo "<td>{$row['itm_name']}</td>";
            echo "<td>{$row['itm_price']}</td>";
            echo "<td>{$row['itm_quantity']}</td>";
            echo "<td>" . ($row['spl_name'] ?? '-') . "</td>";
            echo "<td>{$row['ist_name']}</td>";
            echo "<td>
                <form method='POST' style='margin:0'>
                    <input type='hidden' name='item_id' value='{$row['itm_id']}'>
                    <select name='status_id' onchange='this.form.submit()'>";
                    $statuses = $conn->query("SELECT * FROM item_status");
                    while ($status = $statuses->fetch_assoc()) {
                        $selected = $status['ist_id'] == $row['itm_status_id'] ? "selected" : "";
                        echo "<option value='{$status['ist_id']}' $selected>{$status['ist_name']}</option>";
                    }
            echo "</select>
                    <input type='hidden' name='update_status' value='1'>
                </form>
            </td>";
            echo "</tr>";
        }
        ?>
    </table>
</article>

<?php include "includes/footer.php"; ?>
