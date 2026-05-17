<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $txt = "php";
    echo "I LOVE ".$txt."<br>"; 
    
    $x = 5;
    $y = 10;

    function addition(){
        global $x, $y;
        echo "The addition of 5 and 10 is: ".$x + $y."<br>";
    }
    addition();

    echo "The addition of 5 and 10 is: ".$x + $y;
    ?>
</body>
</html>