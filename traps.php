<?php 
    include "database.php";

    $map_id = $_POST['map_id'];

    if (isset($map_id)) {
        $sql = "SELECT map_id, width, height FROM map WHERE map_id = '$map_id'";

        $result = $db->query($sql);

        $row = $result->fetch_assoc();

        $width = intval($row['width']);
        $height = intval($row['height']);

        $ul = intval($_POST['00']);
        $ur = intval($_POST['01']);
        $ll = intval($_POST['10']);
        $lr = intval($_POST['11']);

        $grid = [];

        for ($i = 0; $i < $height; ++$i) {
            $rw = [];

            for ($j = 0; $j < $width; ++$j) {
                $rw[] = random_int(0, 1);   
            }

            $grid[] = $rw;
        }

        $traps = [];

        for ($i = 0; $i < $height - 1; ++$i) {
            for ($j = 0; $j < $width - 1; ++$j) {
                if ($grid[$i][$j] == $ul && $grid[$i][$j + 1] == $ur
                && $grid[$i + 1][$j] == $ll && $grid[$i + 1][$j + 1] == $lr) {
                    $traps[] = "($i, $j)";
                }
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Traps</title>
</head>
<body>
    <h1>Find Traps</h1>

    <form action="traps.php" method="post">
        <label for="map_id">
            Map ID:
            <input type="text" id="map_id" name="map_id">
        </label>

        <br>

        <h2>Trap Pattern</h2>

        <input type="number" name="00" min="0" max="1">
        <input type="number" name="01" min="0" max="1">
        <br>
        <input type="number" name="10" min="0" max="1">
        <input type="number" name="11" min="0" max="1">

        <br>

        <button type="submit">Submit</button>
    </form>
    
    <div>
        <table style="border: 1px solid black">
            <?php 
                for ($i = 0; $i < $height; ++$i) {
            ?>
                <tr style="border: 1px solid black">
                    <?php 
                        for ($j = 0; $j < $width; ++$j) {
                    ?>
                        <td style="border: 1px solid black">
                            <?= $grid[$i][$j] ?>
                        </td>
                    <?php 
                        }
                    ?>
                </tr>
            <?php 
                }
            ?>
        </table>

        <?= json_encode($traps) ?>
    </div>
</body>
</html>