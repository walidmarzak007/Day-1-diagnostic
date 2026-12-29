<?php

if (isset($_POST['price'])){
$price = $_POST['price'];

if (ctype_digit($price)) {

if ($price >= 1000 && $price <= 50000) {
    echo "Valid price!";
} else {
    echo "Price must be between 1000 and 50000.";
}
}else {
    echo "Error: enter a whole number.";
}}
?>

<form method="POST">
    <input type="text" name="price">
    <button type="submit">send</button>
</form>