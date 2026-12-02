<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>exemple post</h1>
    <form action=""method="post">



    <p>
    <label for="prenom">entrez votre prenom</label>
    <input type="text" name="prenom" id="prenom">

    </p>

    <input type="submit" value="Send">
</form>
<?php if (isset($_POST["prenom"])):?>
    <section>
        <h2>affichage des données</h2>

        <p>prenom : <?= htmlspecialchars($_POST["prenom"]) ?></p>        





    </section>
    <?php endif; ?>


</body>
</html>