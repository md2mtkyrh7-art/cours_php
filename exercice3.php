<?php
$userName= "matthys";
$score= "3000";


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>


<?php
    if ($score <= 100){
        echo "Il faut au moins 100 points pour accédez au niveau bonus.";
    } else {
        echo "Bienvenue dans le niveau bonus, " .$userName;
    }
?>



</body>
</html>
