<?php

$annuaire = ["Maxime"];
$annuaire[] = "Jhon";
$annuaire[] = "Wick";

$motDePasseAdmin = "Tyrolium2026";
$ageMinimum = 18;

function afficherBadge($nom, $statut) {
    $noms = htmlspecialchars($nom);
    $statuts = htmlspecialchars($statut);
    echo "Badge : ". $noms . " statut : ". $statuts . "<br>";
}

if (isset($_POST['prenom'])) {

    $prenom     = $_POST['prenom'];
    $age        = $_POST['age'];
    $code       = $_POST['code'];
    $statutForm = $_POST['statut'];

    if ($age >= $ageMinimum && $code == $motDePasseAdmin) {
        $annuaire[] = $prenom;
        echo "Bienvenue : $prenom ";
    } elseif ($age < $ageMinimum || $statutForm == "stagiaire") {
        echo "Acces Non Autorisé";
    } else {
        echo "MDP incorrect";
    }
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
    <form action="evaluation_finale.php" method="POST">
    <label for="prenom">Prenom</label>
    <input type="text" name="prenom">
    <br>
    <label for="age">Age</label>
    <input type="number" name="age">
    <br>
    <label for="code">MDP</label>
    <input type="password" name="code">
    <br>
    <label for="statut">statut</label>
    <select name="statut" id="statut">
        <option value="stagiaire">Stagiaire</option>
        <option value="employe">Employé</option>
    </select>
    <br>
    <button type="submit">Ajouter au répertoire</button>
    </form>
    <br>
    <br>
    <h3>Annuaire de l'entreprise</h3>
    <?php

    foreach ($annuaire as $annuaires) {
        afficherBadge($annuaires, "Employé");
    }
    echo "<br>";

    for ($i = 0; $i < 3; $i++) {
        echo "Emplacement bureau vide disponible <br>";
    }

    $chargement = 0;
    while ($chargement < 2) {
        echo "Syncro de la bdd <br>";
        $chargement++;
    }
    ?>
</body>
</html>