<?php
    include "database.php";

    $search = $_GET['search'];

    if (isset($search) && !empty($search)) {
        $sql = "SELECT map_id, width, height FROM map WHERE map_id LIKE '%$search%' OR width LIKE '%$search%' OR height LIKE '%$search%'";
    } else {
        $sql = "SELECT map_id, width, height FROM map";
    }

    $result = $db->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List of Maps</title>
</head>
<body>
    <a href="create.php">Create Map</a>
    <a href="traps.php">Find Traps</a>
    <h1>
        Maps List
    </h1>

    <form action="index.php" method="get">
        <label for="search">
            <input type="text" id="search" name="search" >
        </label>

        <button type="submit">Search</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Map ID</th>
                <th>Width</th>
                <th>Height</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                while ($row = $result->fetch_assoc()) {
            ?>
                <tr>
                    <td> <?= $row['map_id'] ?></td>
                    <td> <?= $row['width'] ?></td>
                    <td> <?= $row['height'] ?></td>
                    <td>
                        <a href="edit.php?map_id=<?= $row['map_id'] ?>">Edit</a>
                        <a href="delete.php?map_id=<?= $row['map_id'] ?>">Delete</a>
                    </td>
                </tr>
            <?php
                }
            ?>
        </tbody>
    </table>
</body>
</html>