<?php include "db.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>To-Do List</title>
</head>
<body>
    <div class="container">
        <h2>📝 My To-Do List</h2>
        <form action="add.php" method="POST">
            <input type="text" name="task" placeholder="Enter a new task" required>
            <button type="submit">Add</button>
        </form>
        <ul>
            <?php
                $result = $conn->query("SELECT * FROM tasks ORDER BY id DESC");
                while ($row = $result->fetch_assoc()) {
                    $statusClass = $row['status'] == 'completed' ? 'completed' : '';
                    echo "<li class='$statusClass'>" . htmlspecialchars($row['task']) . "
                        <div>
                            <a href='update.php?id={$row['id']}'>✔</a>
                            <a href='delete.php?id={$row['id']}'>🗑️</a>
                        </div>
                    </li>
                    ";
                }
            ?>
        </ul>
    </div>
</body>
</html>