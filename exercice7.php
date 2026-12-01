<?php
function calculateTVA(float $prix, float $tva):float
{
    return ($prix*$tva)/100;

}


function calculateTTC(float $prix, float $tva):float
{

    return $prix + calculateTVA($prix, $tva);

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
        <li>pc portable dell :<?= calculateTTC(1000,20) ?> euros</li>




    </ul>
    
</body>
</html>
