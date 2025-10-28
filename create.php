<?php
    include "database.php";

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $errors = [];

        $width = intval($_POST['width']);
        $height = intval($_POST['height']);

        if ($width < 5 || $width > 25) {
            $errors['width'] = 'Error: Width out of range.';
        }

        if ($height < 5 || $height > 25) {
            $errors['height'] = 'Error: Height out of range.';
        }

        if (!$errors) {
            $sql = "INSERT INTO map (width, height) VALUES ('$width', '$height')";

            $result = $db->query($sql);

            if ($result) {
                header("Location: index.php");
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Map</title>
</head>
<body>
    <a href="index.php">Back to Home</a>

    <h1>Create Map</h1>

    <form action="create.php" method="post">
        <label for="width">
            Width:
            <input type="number" id="width" name="width" value="<?= $width ?>">
        </label>

        <p>
            <?= $errors['width'] ?>
        </p>

        <br>

        <label for="height">
            Height:
            <input type="number" id="height" name="height" value="<?= $height ?>">
        </label>

        <p>
            <?= $errors['height'] ?>
        </p>

        <br>

        <button type="submit">
            Submit
        </button>
    </form>
</body>
</html>