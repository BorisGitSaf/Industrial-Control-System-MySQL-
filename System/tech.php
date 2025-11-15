<?php
session_start();

if (isset($_POST['toggle_theme'])) {
    $_SESSION['dark'] = empty($_SESSION['dark']) ? true : false;
}

$bodyClass = !empty($_SESSION['dark']) ? 'dark' : '';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Техпроцесс</title>
    <link rel="stylesheet" href="src/css/style.css">
</head>
<body class="<?php echo $bodyClass; ?>">

<?php include 'includes/header.php'; ?>
<?php include 'includes/nav.php'; ?>

<article>
    <h2>Раздел: Техпроцесс</h2>
    <p>Здесь отображается информация о технологическом процессе.</p>
</article>

<?php include 'includes/footer.php'; ?>

</body>
</html>
