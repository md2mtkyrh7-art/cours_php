<?php
function calculateArea(float $length, float $width):float
{
    return $length*$width;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <ul>
        <li>chambre : <?= calculateArea(3,3) ?>m2</li>
        <li>salon : <?= calculateArea(4,5) ?>m2</li>





    </ul>
    
</body>
</html>