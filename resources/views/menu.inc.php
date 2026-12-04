<ul>
<li><a href=<?php echo url('/'); ?>/>accueil</a><br /></li>
<li><a href=<?php echo url('/hotels'); ?>/>user1</a><br /></li> <!-- liste des hôtels -->
<li><a href=<?php echo url('/rechercher'); ?>/>user2</a><br /></li> <!-- recherche d'un hôtel -->


<?php if(session('client')) { ?> 
    <li><a href=<?php echo url('/reservation'); ?>/>user5</a><br /></li>
     <li><a href=<?php echo url('/reservationClient'); ?>/>user6</a><br /></li>
    <li><a href=<?php echo url('/deconnexion'); ?>/>déconnexion</a><br /></li>
<?php } 
else { ?>
    <li><a href=<?php echo url('/client'); ?>/>user3</a><br /></li>  <!-- création compte -->
    <li><a href=<?php echo url('/connexion'); ?>/>connexion</a><br /></li>
<?php } ?>
</ul>
