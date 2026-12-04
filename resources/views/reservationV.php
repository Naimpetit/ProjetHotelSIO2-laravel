<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <?php include("bootstrap.inc.php"); ?>
    </head>
    <body>
        <?php include("menu.inc.php"); ?>

        <h1>Réserver</h1>

        <form method="get" action="reservation">
            <select name="cbohotel" id="cbohotel">
                <option>Choisir un hôtel</option>
                <?php
                    foreach ($hotels as $hotel) {
                        if ($leHotelSelect == $hotel->id) {
                            echo ("<option value='" . $hotel->id . "' selected>" . $hotel->nom . "</option>");
                        } 
                        else {
                        echo ("<option value='" . $hotel->id . "'>" . $hotel->nom . "</option>");
                        }
                    }
                ?>
            </select>
            <br>
            
            Réserver votre séjour du 
            <input type="date" id="datedebut" name="datedebut" value="2026-11-24" min="2026-11-24" max="" class="form-control d-inline-block w-auto"/>
            au
            <input type="date" id="datefin" name="datefin" value="2026-11-25" min="2026-11-25" max="" class="form-control d-inline-block w-auto"/>
            <br>

            
                <button class="btn btn-primary">Rechercher les chambres</button>
                
            </div>
        </form>
        
        <?php
        if(isset($_REQUEST['cbohotel'])){ // si un hôtel a été sélectionné
        ?>
        <br>
        Chambres Disponible 
        <br><br>
        Du <?= $debut ?> au <?= $fin ?>
        <br>
        Sélectionner des chambres :
            <form method="post" action="reservation">
                <input type = "hidden" name = "_token" value = "<?php echo csrf_token() ?>" />

                <input type="hidden" name="hotel_id" id="hotel_id" value="<?= $leHotelSelect ?>" />    
                <input type="hidden" name="datedebut" id="datedebut" value="<?= $debut ?>" />
                <input type="hidden" name="datefin" id="datefin" value="<?= $fin ?>" />

                <?php
                    foreach ($leschambres as $chambre){
                        echo ("<input type='checkbox' name='chambre_ids[]' id='chambre_ids[]' value='$chambre->id'>". $chambre->numero); // affichage des chambres disponibles
                    }
                ?>

                <button class="btn btn-primary">Enregistrer la réservation</button>
            </form>
        <?php
        }
        ?>

    </body>
</html>