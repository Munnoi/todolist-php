<?php
    $server = "localhost";
    $user = "root";
    $password = "";
    $db = "todo_db";

    $conn = new mysqli($server, $user, $password, $db);

    if ($conn->connect_error)
        die("Connection failed: " . $conn->conect_error);
?>