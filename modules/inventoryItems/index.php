<?php 
require_once("../../kernel/kernel.php");

// S'il n'y a aucune session c'est que le joueur n'est pas connecté alors on le redirige vers l'accueil
if (empty($_SESSION['account'])) { header("Location: ../../index.php"); exit(); }
// S'il y a actuellement un combat on redirige le joueur vers le module battle
if ($battleRow > 0) { header("Location: ../../modules/battle/index.php"); exit(); }

require_once("../../html/header.php");

// Si les variables $_POST suivantes existent
if (isset($_POST['token']))
{
    // Si le token de sécurité est correct
    if ($_POST['token'] == $_SESSION['token'])
    {
        // On supprime le token de l'ancien formulaire
		$_SESSION['token'] = NULL;
		
		// Comme il y a un nouveau formulaire on régénère un nouveau token
        $_SESSION['token'] = bin2hex(random_bytes(32));
		
        // On fait une requête pour vérifier tous les objets qui sont dans l'inventaire du joueur
        $itemQuery = $bdd->prepare("SELECT * FROM  car_items, car_items_types, car_inventory 
        WHERE itemItemTypeId = itemTypeId
        AND itemId = inventoryItemId
        AND itemTypeName = 'Item'
        AND inventoryCharacterId = ?
		ORDER BY itemItemTypeId, itemName");
        $itemQuery->execute([$characterId]);
        $itemRow = $itemQuery->rowCount();
        
        // Si un ou plusieurs objets ont été trouvé
        if ($itemRow > 0)
        {
            ?>
            
            <form method="POST" action="viewItem.php">
                Liste des objets : <select name="itemId" class="form-control">
                        
                    <?php
                    // on récupère les valeurs de chaque joueurs qu'on va ensuite mettre dans le menu déroulant
                    while ($item = $itemQuery->fetch())
                    {
                        // On récupère les informations de l'objet
                        $itemId = $item['itemId']; 
                        $itemName = $item['itemName'];
                        $itemQuantity = $item['inventoryQuantity'];
                        $itemTypeName = $item['itemTypeName'];
                        $itemTypeNameShow = $item['itemTypeNameShow'];
                        ?>
                        <option value="<?php echo htmlspecialchars($itemId)?>"><?php echo "[" . htmlspecialchars($itemTypeNameShow) . "] - " . htmlspecialchars($itemName) . " (Quantité: " . htmlspecialchars($itemQuantity) . ")"?></option>
                        <?php
                    }
                    ?>
                        
                </select>
                <input type="hidden" name="token" value="<?php echo $_SESSION['token'] ?>">
                <input type="submit" name="viewItem" class="btn btn-secondary btn-lg" value="Plus d'informations">
            </form>
            
            <?php
        }
        // Si aucun objet n'a été trouvé
        else
        {
            echo "Vous ne possédez aucun objet.";
        }
        $itemQuery->closeCursor();
    }
    // Si le token de sécurité n'est pas correct
    else
    {
        echo "Erreur : La session a expiré, veuillez réessayer";
    }
}
// Si toutes les variables $_POST n'existent pas
else 
{
    echo "Tous les champs n'ont pas été remplis";
}

require_once("../../html/footer.php"); ?>
