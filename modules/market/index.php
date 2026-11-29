<?php 
require_once("../../kernel/kernel.php");

// S'il n'y a aucune session c'est que le joueur n'est pas connecté alors on le redirige vers l'accueil
if (empty($_SESSION['account'])) { header("Location: ../../index.php"); exit(); }
// S'il y a actuellement un combat on redirige le joueur vers le module battle
if ($battleRow > 0) { header("Location: ../../modules/battle/index.php"); exit(); }

require_once("../../html/header.php");

// On fait une requête pour récupérer tous les objets du jeu qui ont une ou plusieurs offres en cours
$marketQuery = $bdd->query("SELECT * FROM car_items, car_items_types
WHERE itemItemTypeId = itemTypeId
AND (SELECT COUNT(*) FROM car_market
WHERE marketItemId = itemId) > 0
ORDER BY itemItemTypeId, itemName");
$marketRow = $marketQuery->rowCount();

// S'il y a au moins une offre disponible
if ($marketRow > 0)
{
    ?>
    <form method="POST" action="viewAllOffers.php">
        Liste des offres : <select name="itemId" class="form-control">

            <?php
            // On fait une boucle sur le ou les résultats obtenus pour récupérer les informations
            while ($market = $marketQuery->fetch())
            {
                // On récupère les valeurs de chaque objet
                $itemId = $market['itemId'];
                $itemTypeName = $market['itemTypeName'];
                $itemTypeNameShow = $market['itemTypeNameShow'];

                // On fait une requête pour savoir combien d'offres il y a sur cet objet
                $marketItemQuantityQuery = $bdd->prepare("SELECT * FROM car_market
                WHERE marketItemId = ?");
                $marketItemQuantityQuery->execute([$itemId]);
                $marketItemQuantityRow = $marketItemQuantityQuery->rowCount();

                // Si plusieurs offres ont été trouvées
                if ($marketItemQuantityRow > 0)
                {
                    // On récupère les informations de l'objet
                    $itemId = $market['itemId'];
                    $itemName = $market['itemName'];
                    ?>
                    <option value="<?php echo htmlspecialchars($itemId)?>"><?php echo "[" . htmlspecialchars($itemTypeNameShow) . "] - " . htmlspecialchars($itemName) . " (" . htmlspecialchars($marketItemQuantityRow) . " offres)"?></option>
                    <?php
                }
                $marketItemQuantityQuery->closeCursor(); 
            }
            ?>

        </select>
        <input type="hidden" name="token" value="<?php echo $_SESSION['token'] ?>">
        <input type="submit" name="viewAllOffers" class="btn btn-secondary btn-lg" value="Afficher les offres">
    </form>

    <?php
}
// S'il n'y a aucune offre disponible on prévient le joueur
else
{
    echo "Il n'y a aucune offre disponible.";
}
$marketQuery->closeCursor();
?>

<hr>

<form method="POST" action="newOffer.php">
    <input type="hidden" name="token" value="<?php echo $_SESSION['token'] ?>">
    <input type="submit" class="btn btn-secondary btn-lg" name="newOffer" value="Nouvelle offre">
</form>

<?php require_once("../../html/footer.php"); ?>
