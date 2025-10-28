<?php
    include "database.php";

    $map_id = $_GET['map_id'];

    $sql = "DELETE FROM map WHERE map_id = '$map_id' ";

    $result = $db->query($sql);

    if ($result) {
        header("Location: index.php");
    }