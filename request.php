<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
       <form method="post" action="<?php echo $_SERVER['PHP_SELF'];?>">
        <label for="name">Name</label>
        <input type="text" name="name" id="name" required>
        <input type="submit"> 
        </form>
    <?php
    if($_SERVER["REQUEST_METHOD"]== "POST") {
       $name = $_REQUEST['name'];
       if (empty($name)) {
        echo "Name is empty";
       } else {
        echo $name;
       }
    }
    ?>
</body>
</html>