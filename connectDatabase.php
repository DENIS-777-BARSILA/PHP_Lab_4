<?php
$link = mysqli_connect("localhost", "root", "", "php_kropachev" );

    if (!$link){
        print("Ошибка: Невозможно подключиться к MySQL " . mysqli_connect_error());
    }
    

    mysqli_set_charset($link, "utf8");
?>