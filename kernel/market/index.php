<?php
require_once("../../kernel/config.php");

// On fait une requête pour savoir combien il y a actuellement d'offre sur le marché
$marketOfferQuantityQuery = $bdd->query("SELECT COUNT(*) FROM car_market");
$marketOfferQuantityRow = $marketOfferQuantityQuery->fetchColumn();
$marketOfferQuantityQuery->closeCursor();
?>
