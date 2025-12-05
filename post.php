<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP | POST</title>
</head>
<body>
    <form method="post" action="<?php echo $_SERVER['PHP_SELF'];?>">
        <label for="name">Name</label>
        <input type="text" name="name" id="name" required>
        <label for="age">Age</label>
        <input type="text" name="age" id="age" >
        <input type="submit"> 
    </form>
<?php
 if($_SERVER["REQUEST_METHOD"]== "POST"){
$nm = $_POST['name'];
$age = $_POST['age'];
echo $nm." is $age years old";
 }
?>
</body>
</html>