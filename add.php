<?php
    include "db.php";
    if (isset($_POST['task'])) {
        $task = $_POST['task'];
        $sql = "INSERT INTO tasks (task) VALUES ('$task')";
        $conn->query($sql);
    }
    header("Location: index.php");
    exit();
?>