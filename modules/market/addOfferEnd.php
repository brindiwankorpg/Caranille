<?php 
require_once("../../kernel/kernel.php");

// S'il n'y a aucune session c'est que le joueur n'est pas connecté alors on le redirige vers l'accueil
if (empty($_SESSION['account'])) { header("Location: ../../index.php"); exit(); }
// S'il y a actuellement un combat on redirige le joueur vers le module battle
if ($battleRow > 0) { header("Location: ../../modules/battle/index.php"); exit(); }

require_once("../../html/header.php");

// Si les variables $_POST suivantes existent
if (isset($_POST['marketItemId'])
&& isset($_POST['marketSalePrice'])
&& isset($_POST['token'])
&& isset($_POST['addOfferEnd']))
{
    // Si le token de sécurité est correct
    if ($_POST['token'] == $_SESSION['token'])
    {
        // On supprime le token de l'ancien formulaire
        $_SESSION['token'] = NULL;

        // On vérifie si tous les champs numériques contiennent bien un nombre entier positif
        if (ctype_digit($_POST['marketItemId'])
        && ctype_digit($_POST['marketSalePrice'])
        && $_POST['marketItemId'] >= 1
        && $_POST['marketSalePrice'] >= 0)
        {
            // On récupère l'id du formulaire précédent
            $marketItemId = $_POST['marketItemId'];
            $marketSalePrice = $_POST['marketSalePrice'];

            // On fait une requête pour vérifier si l'objet ou équipement choisi existe
            $itemQuery = $bdd->prepare("SELECT * FROM car_items 
            WHERE itemId = ?");
            $itemQuery->execute([$marketItemId]);
            $itemRow = $itemQuery->rowCount();

            // Si l'objet ou l'équipement existe
            if ($itemRow == 1) 
            {
                // On fait une boucle sur le ou les résultats obtenus pour récupérer les informations
                while ($item = $itemQuery->fetch())
                {
                    // On récupère les informations de l'équipement
                    $marketItemName = $item['itemName'];
                }

                // On vérifie si le joueur possède bien cet objet ou équipement
                $inventoryQuery = $bdd->prepare("SELECT * FROM car_items, car_inventory 
                WHERE itemId = inventoryItemId
                AND inventoryCharacterId = ?
                AND itemId = ?");
                $inventoryQuery->execute([$characterId, $marketItemId]);
                $inventoryRow = $inventoryQuery->rowCount();

                // Si l'objet ou équipement est bien dans l'inventaire du joueur
                if ($inventoryRow == 1) 
                {
                    // On fait une boucle sur le ou les résultats obtenus pour récupérer les informations
                    while ($inventory = $inventoryQuery->fetch())
                    {
                        // On récupère les informations de l'objet
                        $inventoryId = $inventory['inventoryId'];
                        $itemQuantity = $inventory['inventoryQuantity'];
                        $itemName = $inventory['itemName'];
                        $itemSalePrice = $inventory['itemSalePrice'];
                        $inventoryEquipped = $inventory['inventoryEquipped'];
                    }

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
                        // Si l'équipement est équipé et que c'est le seul exemplaire du joueur
                        if ($inventoryEquipped == 1)
                        {
                            // On va donc rendre l'objet non équipé afin de le mettre en vente
                            $updateInventory = $bdd->prepare("UPDATE car_inventory SET
                            inventoryEquipped = 0
                            WHERE inventoryId = :inventoryId");
                            $updateInventory->execute(array(
                            'inventoryId' => $inventoryId));
                            $updateInventory->closeCursor();

                            // On remet les stats du joueur à zéro pour recalculer ensuite le bonus de tous les équipements équipés
                            $updateCharacter = $bdd->prepare("UPDATE car_characters SET
                            characterHpEquipments = 0,
                            characterMpEquipments = 0, 
                            characterStrengthEquipments = 0, 
                            characterMagicEquipments = 0, 
                            characterAgilityEquipments = 0, 
                            characterDefenseEquipments = 0, 
                            characterDefenseMagicEquipments = 0, 
                            characterWisdomEquipments = 0,
                            characterProspectingEquipments = 0
                            WHERE characterId = :characterId");
                            $updateCharacter->execute(array(
                            'characterId' => $characterId));
                            $updateCharacter->closeCursor();

                            // Initialisation des variables qui vont contenir les bonus de tous les équipements équipés
                            $hpBonus = 0;
                            $mpBonus = 0;
                            $strengthBonus = 0;
                            $magicBonus = 0;
                            $agilityBonus = 0;
                            $defenseBonus = 0;
                            $defenseMagicBonus = 0;
                            $wisdomBonus = 0;
                            $prospectingBonus = 0;

                            // On va maintenant faire une requête sur tous les équipements que possède le joueur pour rajouter les bonus
                            $equipmentEquipedQuery = $bdd->prepare("SELECT * FROM car_items, car_inventory 
                            WHERE itemId = inventoryItemId
                            AND inventoryEquipped = 1
                            AND inventoryCharacterId = ?");
                            $equipmentEquipedQuery->execute([$characterId]);

                            // On fait une boucle sur les résultats et on additionne les bonus de tous les équipements équipés
                            while ($equipment = $equipmentEquipedQuery->fetch())
                            {
                                // On récupère les informations de l'équipement
                                $hpBonus = $hpBonus + $equipment['itemHpEffect'];
                                $mpBonus = $mpBonus + $equipment['itemMpEffect'];
                                $strengthBonus = $strengthBonus + $equipment['itemStrengthEffect'];
                                $magicBonus = $magicBonus + $equipment['itemMagicEffect'];
                                $agilityBonus = $agilityBonus + $equipment['itemAgilityEffect'];
                                $defenseBonus = $defenseBonus + $equipment['itemDefenseEffect'];
                                $defenseMagicBonus = $defenseMagicBonus + $equipment['itemDefenseMagicEffect'];
                                $wisdomBonus = $wisdomBonus + $equipment['itemWisdomEffect'];
                                $prospectingBonus = $prospectingBonus + $equipment['itemProspectingEffect'];
                            }
                            $equipmentEquipedQuery->closeCursor();

                            // On ajoute les bonus des stats au joueur
                            $updateCharacter = $bdd->prepare("UPDATE car_characters SET
                            characterHpEquipments = :hpBonus,
                            characterMpEquipments = :mpBonus, 
                            characterStrengthEquipments = :strengthBonus, 
                            characterMagicEquipments = :magicBonus, 
                            characterAgilityEquipments = :agilityBonus, 
                            characterDefenseEquipments = :defenseBonus, 
                            characterDefenseMagicEquipments = :defenseMagicBonus, 
                            characterWisdomEquipments = :wisdomBonus,
                            characterProspectingEquipments = :prospectingBonus
                            WHERE characterId = :characterId");
                            $updateCharacter->execute(array(
                            'hpBonus' => $hpBonus,
                            'mpBonus' => $mpBonus,
                            'strengthBonus' => $strengthBonus,
                            'magicBonus' => $magicBonus,
                            'agilityBonus' => $agilityBonus,
                            'defenseBonus' => $defenseBonus,
                            'defenseMagicBonus' => $defenseMagicBonus,
                            'wisdomBonus' => $wisdomBonus,
                            'prospectingBonus' => $prospectingBonus,
                            'characterId' => $characterId));
                            $updateCharacter->closeCursor();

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
                        }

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

                    // Si l'objet n'a pas pu être retiré de l'inventaire (retiré entre temps par une autre requête) on redirige le joueur vers le marché
                    if ($inventoryRemovedRow == 0) { $inventoryQuery->closeCursor(); $itemQuery->closeCursor(); header("Location: index.php"); exit(); }

                    // On crée l'offre dans la base de données
                    $addOffer = $bdd->prepare("INSERT INTO car_market VALUES(
                    NULL,
                    :characterId,
                    :marketItemId,
                    :marketSalePrice)");
                    $addOffer->execute(array(
                    'characterId' => $characterId,  
                    'marketItemId' => $marketItemId,
                    'marketSalePrice' => $marketSalePrice));
                    $addOffer->closeCursor();
                    ?>
                    
                    Vous venez de mettre en ligne l'offre concernant l'article <?php echo htmlspecialchars($marketItemName)?> pour <?php echo htmlspecialchars($marketSalePrice)?> Pièce(s) d'or

                    <hr>

                    <form method="POST" action="index.php">
                        <input type="submit" class="btn btn-secondary btn-lg" value="Retour">
                    </form>
                    
                    <?php
                }
                // Si le joueur ne possède pas cet objet ou équipement
                else
                {
                    echo "Erreur : Vous ne pouvez pas mettre en vente un objet ou équipement que vous ne possédez pas";
                }
                $inventoryQuery->closeCursor();
            }
            // Si l'objet ou équipement n'existe pas
            else
            {
                echo "Erreur : Cet objet ou équipement n'existe pas";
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
