<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Сайт с таблицей</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        header {
            background-color: #333;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
        }

        .login-btn {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s;
        }

        .login-btn:hover {
            background-color: #45a049;
        }

        footer {
            background-color: #333;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .container {
            display: flex;
            flex: 1;
        }

        nav {
            background-color: #f4f4f4;
            width: 200px;
            padding: 20px;
        }

        nav ul {
            list-style-type: none;
        }

        nav ul li {
            margin-bottom: 10px;
        }

        nav ul li a {
            text-decoration: none;
            color: #333;
        }

        main {
            flex: 1;
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #ddd;
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <h1>Мой сайт</h1>
            <button class="login-btn">Войти в аккаунт</button>
        </div>
    </header>

    <div class="container">
        <nav>
            <ul>
                <li><a href="#">Раздел 1</a></li>
                <li><a href="#">Раздел 2</a></li>
                <li><a href="#">Раздел 3</a></li>
                <li><a href="#">Раздел 4</a></li>
            </ul>
        </nav>

        <main>
            <h2>Таблица данных</h2>
            <table>
                <thead>
                    <tr>
                        <th>Имя</th>
                        <th>Возраст</th>
                        <th>Город</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Иван Иванов</td>
                        <td>30</td>
                        <td>Москва</td>
                    </tr>
                    <tr>
                        <td>Петр Петров</td>
                        <td>25</td>
                        <td>Санкт-Петербург</td>
                    </tr>
                    <tr>
                        <td>Мария Сидорова</td>
                        <td>28</td>
                        <td>Новосибирск</td>
                    </tr>
                    <tr>
                        <td>Ольга Смирнова</td>
                        <td>35</td>
                        <td>Екатеринбург</td>
                    </tr>
                </tbody>
            </table>
        </main>
    </div>

    <footer>
        <p>© 2024 Мой сайт. Все права защищены.</p>
    </footer>
</body>
</html>