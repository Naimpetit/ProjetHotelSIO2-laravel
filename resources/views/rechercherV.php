<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <?php include("bootstrap.inc.php"); ?>
</head>

<body>
    <?php include("menu.inc.php"); ?>
    <h1>Hôtels</h1>
    <form method="get" action="rechercher">
        <select name="cbohotel" id="cbohotel">
            <option selected>Choisir un hôtel</option>
            <?php
            foreach ($hotels as $hotel) {
                echo ("<option value='" . $hotel->id . "'>" . $hotel->nom . "</option>");
            }
            ?>
        </select>
        <?php

        echo ('<input type="submit" name="btnafficherhotel" value="Afficher" class="btn btn-primary"/>');

        if (isset($_GET['btnafficherhotel']) && isset($_REQUEST['btnafficherhotel'])) {
            if (is_object($hotelToFind)) {
                echo ('<h2>Informations sur l\'hôtel</h2>');
                echo ('<p>Nom : ' . $hotelToFind->nom . '</p>');
                echo ('<p>Adresse : ' . $hotelToFind->rue1 . ' ' . $hotelToFind->rue2 . ' ' . $hotelToFind->cp . '</p>');
                echo ('<p>Ville : ' . $hotelToFind->ville . '</p>');
                echo ('<p>Téléphone : ' . $hotelToFind->telephone . '</p>');
                echo ('Equipements');
                echo ('<ul>');
                foreach ($hotelToFind->equipements as $equipement) {
                    echo ('<li>' . $equipement->libelle . " " . "<img src='../resources/images/" . $equipement->logo . "' width='20' /></li>");
                }
                echo ('</ul>');
                echo ('Photos:');
                echo ('<div class="row">');
                foreach ($hotelToFind->photos as $photo) {
                    echo ('<div class="col-md-4">');
                    echo "<img src='../resources/images/" . $photo->nomfichier . "' width='50' />";
                    echo ('</div>');
                }
                echo ('</div>');
            } else {
                echo ('<p>Aucun hôtel trouvé avec cet ID.</p>');
            }
        }
        ?>
    </form>
</body>

</html>