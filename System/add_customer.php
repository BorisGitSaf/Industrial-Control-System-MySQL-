<?php
session_start();
include 'includes/header.php';
include 'includes/nav.php';
require_once 'includes/check_role.php';
check_role(['boss', 'dba']);
?>

<article>
    <h2>Добавление нового заказчика</h2>

    <?php
    if (isset($_SESSION['message'])) {
        echo '<p>' . $_SESSION['message'] . '</p>';
        unset($_SESSION['message']);
    }
    ?>

    <form method="post" action="insert_customer.php">
        <label for="name">Имя:</label><br>
        <input type="text" name="name" id="name" required><br><br>

        <label for="phone">Телефон:</label><br>
        <input type="text" name="phone" id="phone" required><br><br>

        <label for="email">Email:</label><br>
        <input type="email" name="email" id="email" required><br><br>

        <button type="submit">Добавить</button>
    </form>

    <h3>Список заказчиков</h3>
    <table id="table" border="1">
        <thead>
            <tr>
                <th>Имя</th>
                <th>Телефон</th>
                <th>Email</th>
                <th>Номера заказов</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Здесь позже подключим Oracle и выведем реальных заказчиков и их заказы
            /*
            $query = "SELECT c.name, c.phone, c.email, 
                             LISTAGG(o.id, ', ') WITHIN GROUP (ORDER BY o.id) AS orders 
                      FROM customers c
                      LEFT JOIN orders o ON o.customer_id = c.id
                      GROUP BY c.name, c.phone, c.email";

            $stmt = oci_parse($conn, $query);
            oci_execute($stmt);

            while ($row = oci_fetch_assoc($stmt)) {
                echo '<tr>';
                echo '<td>' . htmlspecialchars($row['NAME']) . '</td>';
                echo '<td>' . htmlspecialchars($row['PHONE']) . '</td>';
                echo '<td>' . htmlspecialchars($row['EMAIL']) . '</td>';
                echo '<td>' . htmlspecialchars($row['ORDERS']) . '</td>';
                echo '</tr>';
            }
            */

            // Временно — пример строк
            for ($i = 1; $i <= 3; $i++) {
                echo "<tr>
                    <td>Имя $i</td>
                    <td>+7 000 000-00-0$i</td>
                    <td>example$i@mail.ru</td>
                    <td>" . implode(', ', range(1, $i)) . "</td>
                </tr>";
            }
            ?>
        </tbody>
    </table>
</article>

<?php include 'includes/footer.php'; ?>
