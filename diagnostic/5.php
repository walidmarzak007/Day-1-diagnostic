<?php

$pdo = new PDO(
    "mysql:host=localhost;dbname=velo_nador;charset=utf8mb4",
    "root",
    "WALIDwalid0."
);

$stmt = $pdo->query("SELECT model, price FROM bikes");
$bikes = $stmt->fetchAll();
?>

<table border="1">
    <tr>
        <th>Model</th>
        <th>Price</th>
    </tr>

    <?php foreach ($bikes as $bike) { ?>
        <tr>
            <td><?php echo $bike['model']; ?></td>
            <td><?php echo $bike['price']; ?></td>
        </tr>
    <?php } ?>

</table>