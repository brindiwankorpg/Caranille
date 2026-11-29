<?php 
require_once("../../kernel/kernel.php");

// S'il n'y a aucune session c'est que le joueur n'est pas connecté alors on le redirige vers l'accueil
if (empty($_SESSION['account'])) { header("Location: ../../index.php"); exit(); }
// S'il y a actuellement un combat on redirige le joueur vers le module battle
if ($battleRow > 0) { header("Location: ../../modules/battle/index.php"); exit(); }

require_once("../../html/header.php");

// Si les variables $_POST suivantes existent
if (isset($_POST['itemId'])
&& isset($_POST['token'])
&& isset($_POST['useFinal']))
{
    // Si le token de sécurité est correct
    if ($_POST['token'] == $_SESSION['token'])
    {
        // On supprime le token de l'ancien formulaire
		$_SESSION['token'] = NULL;
		
		// Comme il y a un nouveau formulaire on régénère un nouveau token
        $_SESSION['token'] = bin2hex(random_bytes(32));
		
        // On vérifie si tous les champs numériques contiennent bien un nombre entier positif
        if (ctype_digit($_POST['itemId'])
        && $_POST['itemId'] >= 1)
        {
            // On récupère l'id du formulaire précédent
            $itemId = $_POST['itemId'];
    
            // On cherche à savoir si le parchemin qui va être utilisé appartient bien au joueur et qu'il s'agit bien d'un parchemin
            $itemQuery = $bdd->prepare("SELECT * FROM car_items, car_items_types, car_inventory
            WHERE itemItemTypeId = itemTypeId
            AND itemId = inventoryItemId
            AND itemTypeName = 'Parchment'
            AND inventoryCharacterId = ?
            AND itemId = ?");
            $itemQuery->execute([$characterId, $itemId]);
            $itemRow = $itemQuery->rowCount();
    
            // Si la personne possède cet objet
            if ($itemRow == 1) 
            {
                // On fait une boucle sur le ou les résultats obtenus pour récupérer les informations
                while ($item = $itemQuery->fetch())
                {
                    // On récupère les informations du parchemin
                    $inventoryId = $item['inventoryId'];
                    $itemId = $item['itemId'];
                    $itemPicture = $item['itemPicture'];
                    $itemName = $item['itemName'];
                    $itemDescription = $item['itemDescription'];
                    $itemQuantity = $item['inventoryQuantity'];
                    $itemHpEffect = $item['itemHpEffect'];
                    $itemMpEffect = $item['itemMpEffect'];
                    $itemStrengthEffect = $item['itemStrengthEffect'];
                    $itemMagicEffect = $item['itemMagicEffect'];
                    $itemAgilityEffect = $item['itemAgilityEffect'];
                    $itemDefenseEffect = $item['itemDefenseEffect'];
                    $itemDefenseMagicEffect = $item['itemDefenseMagicEffect'];
                    $itemWisdomEffect = $item['itemWisdomEffect'];
                    $itemProspectingEffect = $item['itemProspectingEffect'];
                    $itemSalePrice = $item['itemSalePrice'];
                }
                
                // On applique les ajouts du parchemin sur les stats du joueur
                $characterHpBonus = $characterHpBonus + $itemHpEffect;
                $characterMpBonus = $characterMpBonus + $itemMpEffect;
                $characterStrengthBonus = $characterStrengthBonus + $itemStrengthEffect;
                $characterMagicBonus = $characterMagicBonus + $itemMagicEffect;
                $characterAgilityBonus = $characterAgilityBonus + $itemAgilityEffect;
                $characterDefenseBonus = $characterDefenseBonus + $itemDefenseEffect;
                $characterDefenseMagicBonus = $characterDefenseMagicBonus + $itemDefenseMagicEffect;
                $characterWisdomBonus = $characterWisdomBonus + $itemWisdomEffect;
                $characterProspectingBonus = $characterProspectingBonus + $itemProspectingEffect;
    
                // Si le joueur possède plusieurs exemplaire de cet équipement/objet
                if ($itemQuantity > 1)
                {
                    // On met l'inventaire à jour
                    $updateInventory = $bdd->prepare("UPDATE car_inventory SET
                    inventoryQuantity = inventoryQuantity - 1
                    WHERE inventoryId = :inventoryId
                    AND inventoryQuantity > 1");
                    $updateInventory->execute(array(
                    'inventoryId' => $inventoryId));
                    $inventoryRemovedRow = $updateInventory->rowCount();
                    $updateInventory->closeCursor();
                }
                // Si le joueur ne possède cet équipement/objet que en un seul exemplaire
                else
                {
                    // On supprime l'objet de l'inventaire
                    $updateInventory = $bdd->prepare("DELETE FROM car_inventory
                    WHERE inventoryId = :inventoryId
                    AND inventoryQuantity = :inventoryQuantityExpected");
                    $updateInventory->execute(array(
                    'inventoryQuantityExpected' => $itemQuantity,
                    'inventoryId' => $inventoryId));
                    $inventoryRemovedRow = $updateInventory->rowCount();
                    $updateInventory->closeCursor();
                }

                // Si le parchemin n'a pas pu être retiré de l'inventaire (utilisé entre temps par une autre requête) on redirige le joueur vers l'inventaire
                if ($inventoryRemovedRow == 0) { $itemQuery->closeCursor(); header("Location: index.php"); exit(); }

                // On met le personnage à jour
                $updatecharacter = $bdd->prepare("UPDATE car_characters SET
                characterHpBonus = :characterHpBonus,
                characterMpBonus = :characterMpBonus,
                characterStrengthBonus = :characterStrengthBonus,
                characterMagicBonus = :characterMagicBonus,
                characterAgilityBonus = :characterAgilityBonus,
                characterDefenseBonus = :characterDefenseBonus,
                characterDefenseMagicBonus = :characterDefenseMagicBonus,
                characterWisdomBonus = :characterWisdomBonus,
                characterProspectingBonus = :characterProspectingBonus
                WHERE characterId = :characterId");
                $updatecharacter->execute(array(
                'characterHpBonus' => $characterHpBonus,
                'characterMpBonus' => $characterMpBonus,
                'characterStrengthBonus' => $characterStrengthBonus,
                'characterMagicBonus' => $characterMagicBonus,  
                'characterAgilityBonus' => $characterAgilityBonus,
                'characterDefenseBonus' => $characterDefenseBonus,
                'characterDefenseMagicBonus' => $characterDefenseMagicBonus,
                'characterWisdomBonus' => $characterWisdomBonus,  
                'characterProspectingBonus' => $characterProspectingBonus,
                'characterId' => $characterId));
                $updatecharacter->closeCursor();

                // On va maintenant finir par actualiser tout le personnage
                $updateCharacter = $bdd->prepare("UPDATE car_characters
                SET characterHpTotal = characterHpMax + characterHpSkillPoints + characterHpBonus + characterHpEquipments + characterHpGuild,
                characterMpTotal = characterMpMax + characterMpSkillPoints + characterMpBonus + characterMpEquipments + characterMpGuild,
                characterStrengthTotal = characterStrength + characterStrengthSkillPoints + characterStrengthBonus + characterStrengthEquipments + characterStrengthGuild,
                characterMagicTotal = characterMagic + characterMagicSkillPoints + characterMagicBonus + characterMagicEquipments + characterMagicGuild,
                characterAgilityTotal = characterAgility + characterAgilitySkillPoints + characterAgilityBonus + characterAgilityEquipments + characterAgilityGuild,
                characterDefenseTotal = characterDefense + characterDefenseSkillPoints + characterDefenseBonus + characterDefenseEquipments + characterDefenseGuild,
                characterDefenseMagicTotal = characterDefenseMagic + characterDefenseMagicSkillPoints + characterDefenseMagicBonus + characterDefenseMagicEquipments + characterDefenseMagicGuild,
                characterWisdomTotal = characterWisdom + characterWisdomSkillPoints + characterWisdomBonus + characterWisdomEquipments + characterWisdomGuild,
                characterProspectingTotal = characterProspecting + characterProspectingSkillPoints + characterProspectingBonus + characterProspectingEquipments + characterProspectingGuild
                WHERE characterId = :characterId");
                $updateCharacter->execute(['characterId' => $characterId]);
                $updateCharacter->closeCursor();
                ?>
                
                Vous venez d'utiliser le parchemin <?php echo htmlspecialchars($itemName)?>.
    
                <hr>
    
                <form method="POST" action="index.php">
                    <input type="hidden" name="token" value="<?php echo $_SESSION['token'] ?>">
                    <input type="submit" class="btn btn-secondary btn-lg" value="Retour">
                </form>
                
                <?php
            }
            else
            {
                echo "Erreur : Impossible d'utiliser un parchemin que vous ne possédez pas.";
            }
            $itemQuery->closeCursor(); 
        }
        // Si tous les champs numériques ne contiennent pas un nombre
        else
        {
            echo "Erreur : Les champs de type numérique ne peuvent contenir qu'un nombre entier";
        }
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
