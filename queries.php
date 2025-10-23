<?php
function get_Readers($link)
{
    $sql = "
    SELECT *
    FROM readers
    ORDER BY id
    ";

    $result = mysqli_query($link, $sql);

    if (!$result) {
        die("Ошибка запроса: " . mysqli_error($link));
    }

    return $result;
}

function get_Books($link)
{
    $sql = "
    SELECT DISTINCT
        b.id,
        b.name,
        b.pub_year,
        r.last_name as reader_name,
        lt.taken_at
    FROM books as b
    LEFT JOIN log_taking as lt ON b.id = lt.book_id AND lt.returned_at IS NULL
    LEFT JOIN readers as r ON r.id = lt.reader_id
    ORDER BY b.id
    ";

    $result = mysqli_query($link, $sql);

    if (!$result) {
        die("Ошибка запроса: " . mysqli_error($link));
    }

    return $result;
}

function get_Sorted_Books($link)
{
    $sql = "
SELECT DISTINCT
    b.id,
    b.name,
    b.pub_year,
    r.last_name as reader_name,
    lt.taken_at
FROM books as b
INNER JOIN log_taking as lt ON b.id = lt.book_id AND lt.returned_at IS NULL
INNER JOIN readers as r ON r.id = lt.reader_id
ORDER BY b.id
";

    $result = mysqli_query($link, $sql);

    if (!$result) {
        die("Ошибка запроса: " . mysqli_error($link));
    }

    return $result;
}

?>