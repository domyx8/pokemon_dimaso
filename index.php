
<?php
$file = fopen('pokemon.csv', 'r');

fgetcsv($file);

$data = [];

while (($row = fgetcsv($file, 0, ',')) !== false) {
    $data[] = [
        '#'          => (int) $row[0],
        'Name'       => (string) $row[1],
        'Type 1'     => (string) $row[2],
        'Type 2'     => (string) $row[3],
        'Total'      => (int) $row[4],
        'HP'         => (int) $row[5],
        'Attack'     => (int) $row[6],
        'Defense'    => (int) $row[7],
        'Sp. Atk'    => (int) $row[8],
        'Sp. Def'    => (int) $row[9],
        'Speed'      => (int) $row[10],
        'Generation' => (int) $row[11],
        'Legendary'  => filter_var($row[12], FILTER_VALIDATE_BOOLEAN)
    ];
}

fclose($file);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pokemon</title>
</head>
<body>

<table border="1">
    <tr>
        <?php
        foreach ($data[0] as $chiave => $valore) {
            echo "<th>$chiave</th>";
        }
        ?>
    </tr>

    <?php foreach ($data as $pokemon) { ?>
        <tr>
            <?php foreach ($pokemon as $valore) { ?>
                <td><?php echo htmlspecialchars(
                    is_bool($valore) ? ($valore ? 'True' : 'False') : (string) $valore
                ); ?></td>
            <?php } ?>
        </tr>
    <?php } ?>

</table>

</body>
</html>
