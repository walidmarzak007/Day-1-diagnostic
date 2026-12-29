<?php

if(isset($_POST['name'])){
    echo "hello " .$_POST['name'];
}
?>
<form method='POST'>

<input type="text" name="name" value="<?php echo isset($_POST['name']) ? $_POST['name'] : ''; ?>">

<button type="submit">send</button>

</form>

