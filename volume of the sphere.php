<!Doctype html>
<html>
    <head>
        <title>Volume of a sphere</title>
</head>
<body>
    <h1> Calculation of the volume of a sphere</h1>
    <?php
    $radius= 15;
    $pi=3.14;
    $volume= (4/3) * $pi * pow($radius,3);
    echo "The volume of a sphere is=" .$volume;
    ?>
</body>
</html>