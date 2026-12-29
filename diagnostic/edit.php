<?php

$pdo = new PDO(
    "mysql:host=localhost;dbname=velo_nador;charset=utf8mb4",
    "root",
    "WALIDwalid0."
);

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT price FROM bikes WHERE id = ?");

$stmt->execute([$id]);

$bike = $stmt->fetch();

if (isset($_POST['price'])) {

    $price = $_POST['price'];

    $stmt = $pdo->prepare("UPDATE bikes SET price = ? WHERE id = ?");

    $stmt->execute([$price, $id]);

    header("Location: 5.php");

    exit;
}
?>

<form method="POST">

    <label>Price:</label>

    <input type="number" name="price" value="<?php echo $bike['price']; ?>">

    <button type="submit">Update price</button>
    
</form>