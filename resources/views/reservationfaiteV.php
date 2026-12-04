<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <?php include("bootstrap.inc.php"); ?>
    </head>
    <body>
        <?php include("menu.inc.php"); ?>

        <h1>Enregistrer réservation</h1>
        <br>
        Votre réservation a bien été enregistrée. 
        <br>
        Réservation n° <?= $resa->id ?>
        <br>
        Pour le séjour du <?= $resa->datedebut->format('d/m/Y') ?> au <?= $resa->datefin->format('d/m/Y') ?>
        
    </body>
</html>