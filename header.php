<?php
require 'config.php';
?>

<!DOCTYPE html>
<html lang="ru">


<head>
    <meta charset="UTF-8">
    <title>PHP_Lab_4_Книги</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <header class="header">
        <h1>Система учета книг</h1>
        <div class="header-phone">
            <?php echo $phone; ?>
        </div>
        <nav class="nav">
            <a class="nav-item" href="readers.php">Читатели</a>
            <a class="nav-item" href="books.php">Книги</a>
        </nav>
    </header>