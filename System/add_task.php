<?php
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
        <p><a href="tasks.php">← Назад к задачам</a></p>

        <h2>Добавить новую задачу</h2>

        <form action="insert_task.php" method="post">
            <table>
                <tr>
                    <td><label for="task_name">Задача:</label></td>
                    <td><input type="text" name="task_name" id="task_name" required></td>
                </tr>
                <tr>
                    <td><label for="deadline">Дедлайн:</label></td>
                    <td><input type="date" name="deadline" id="deadline" required></td>
                </tr>
                <tr>
                    <td><label for="status">Статус:</label></td>
                    <td>
                        <select name="status" id="status">
                            <option selected>Не начато</option>
                            <option>В работе</option>
                            <option>Закончено</option>
                            <option>Остановлено</option>
                            <option>Удалено</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td><label for="department">Отдел:</label></td>
                    <td>
                        <select name="department" id="department">
                            <!-- Позже будет подгружаться из БД -->
                            <option>Отдел разработки</option>
                            <option>Производственный отдел</option>
                            <option>Контроль качества</option>
                            <option>Маркетинг</option>
                            <option>Администрация</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td><label for="owner">Ответственный:</label></td>
                    <td><input type="text" name="owner" id="owner"></td>
                </tr>
            </table>

            <br>
            <button type="submit" class="btn">Сохранить</button>
        </form>
    </article>
</section>

<?php
include 'includes/footer.php';
?>
