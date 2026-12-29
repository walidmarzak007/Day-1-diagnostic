<?php

if (isset($_POST['price'])){
$price = $_POST['price'];

if($price >= 1000 && $price <= 50000){
    echo "valid digits!";
}else {
    echo "error: price must be between 1000 and 50000.";
}}
?>

<form method="POST">
    <input type="text" name="price">
    <button type="submit">send</button>
</form>