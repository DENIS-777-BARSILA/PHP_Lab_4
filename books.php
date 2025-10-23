<?php
require 'header.php';
?>

<?php
require 'connectDatabase.php';
require 'queries.php';

$sort_type = $_GET['sort'] ?? 'all';

if ($sort_type === 'taken') {
    $books_data = get_Sorted_Books($link);
    $current_sort = 'taken';
} else {
    $books_data = get_Books($link);
    $current_sort = 'all';
}
?>

<main class="main-content">
    <section class="table-section">
        <h3>Книги</h3>
        <table class="table">
            <div class="sort-btn">
                <a href="?sort=all" class="sort-btn-item <?php echo $current_sort === 'all' ? 'active' : ''; ?>">
                    Все книги
                </a>
                <a href="?sort=taken" class="sort-btn-item <?php echo $current_sort === 'taken' ? 'active' : ''; ?>">
                    Только взятые
                </a>
            </div>
            <thead>
                <tr>
                    <th>Название</th>
                    <th>Год публикации</th>
                    <th>Состояние</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($row = mysqli_fetch_assoc($books_data)):
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['pub_year']); ?></td>
                        <td>
                            <?php
                            if (htmlspecialchars($row['reader_name']) == null)
                                echo "нет";
                            else
                                echo htmlspecialchars($row['reader_name']) . ' ' . htmlspecialchars($row['taken_at']);

                            ?>
                        </td>
                    </tr>
                    <?php
                endwhile;
                ?>
            </tbody>
        </table>
    </section>
</main>

<?php
require 'footer.php';
?>