
<?php

$pdo = new PDO(
    "mysql:host=localhost;dbname=velo_nador;charset=utf8mb4",
    "root",
    "WALIDwalid0."
);
if (isset($_POST['model'])) {

    $model = $_POST['model'];
    $reference = $_POST['reference'];
    $price = $_POST['price'];

    $stmt = $pdo->prepare(
        "INSERT INTO bikes (model, reference, price) VALUES (?, ?, ?)"
    );

    $stmt->execute([$model, $reference, $price]);

    header("Location: 5.php");
    exit;
}
?>
<form method="POST">
    <label>Model:</label>
    <input type="text" name="model">

    <label>Reference:</label>
    <input type="text" name="reference">

    <label>Price:</label>
    <input type="number" name="price">

    <button type="submit">Add bike</button>
</form>