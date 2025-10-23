<?php
require 'header.php';
?>

    <?php
    require 'connectDatabase.php';
    require 'queries.php';

    $readers_data = get_Readers($link);
    ?>

    <main class="main-content">
        <section class="table-section">
            <h3>Читатели</h3>
            <table class="table">
                <thead>
                    <tr>
                        <th>№</th>
                        <th>Имя</th>
                        <th>Фамилия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    while ($row = mysqli_fetch_assoc($readers_data)): 
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['id']); ?></td>
                            <td><?php echo htmlspecialchars($row['last_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['first_name']); ?></td>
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