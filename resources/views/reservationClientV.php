<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <?php include("bootstrap.inc.php"); ?>
</head>

<body>
    <?php include("menu.inc.php"); ?>

    <h1>Réserver</h1>

    <form method="get" action="reservationClient">
        <?php
        foreach ($reservations as $reservation) {
            echo ('<p>Réservation n° ' . $reservation->id . '</p>');
            echo ('<p>Pour le séjour du ' . $reservation->datedebut->format('d/m/Y') . ' au ' . $reservation->datefin->format('d/m/Y') . '</p>');
            echo ('<p>Hôtel : ' . $reservation->hotel->nom . '</p>');
            echo ('<p>Chambres : </p>');
            echo ('<ul>');
            foreach ($reservation->chambres as $chambre) {
                echo ('<li>' . $chambre->numero . '</li>');              }
            echo ('</ul>');
        }
        ?>
    </form>
</body>

</html>