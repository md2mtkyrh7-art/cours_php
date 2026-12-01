
<?php
$films = [
    ["titre" => "titanic", "annee" => "2000", "realisateur" => "james_cameron"],
    ["titre" => "spiderman", "annee" => "2006", "realisateur" => "marc"],
    ["titre" => "fight_club", "annee" => "2002", "realisateur" => "joey"]
];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des films</title>
</head>
<body>

    <ul>
        <?php foreach ($films as $film): ?>
            <li>
                <?= $film["titre"] ?>
            </li>
        <?php endforeach; ?>
    </ul>

</body>
</html>
