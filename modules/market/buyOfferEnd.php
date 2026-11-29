<?php
require_once("../../kernel/kernel.php");

// S'il n'y a aucune session c'est que le joueur n'est pas connecté alors on le redirige vers l'accueil
if (empty($_SESSION['account'])) { header("Location: ../../index.php"); exit(); }
// S'il y a actuellement un combat on redirige le joueur vers le module battle
if ($battleRow > 0) { header("Location: ../../modules/battle/index.php"); exit(); }

require_once("../../html/header.php");

// Si les variables $_POST suivantes existent
if (isset($_POST['marketId'])
&& isset($_POST['token'])
&& isset($_POST['finalBuy']))
{
    // Si le token de sécurité est correct
    if ($_POST['token'] == $_SESSION['token'])
    {
        // On supprime le token de l'ancien formulaire
        $_SESSION['token'] = NULL;

        // On vérifie si tous les champs numériques contiennent bien un nombre entier positif
        if (ctype_digit($_POST['marketId'])
        && $_POST['marketId'] >= 1)
        {
            // On récupère l'id du formulaire précédent
            $marketId = $_POST['marketId'];

            // On fait une requête pour vérifier si l'offre choisie existe
            $marketQuery = $bdd->prepare("SELECT * FROM car_market, car_characters, car_items
            WHERE marketCharacterId = characterId
            AND marketItemId = itemId
            AND marketId = ?");
            $marketQuery->execute([$marketId]);
            $marketRow = $marketQuery->rowCount();

            // Si l'offre existe
            if ($marketRow == 1)
            {
                // On fait une boucle sur le ou les résultats obtenus pour récupérer les informations
                while ($market = $marketQuery->fetch())
                {
                    // On récupère toutes les informations de l'offre
                    $marketId = $market['marketId'];
                    $marketCharacterId = $market['characterId'];
                    $marketCharacterName = $market['characterName'];
                    $marketItemId = $market['itemId'];
                    $marketItemName = $market['itemName'];
                    $marketSalePrice = $market['marketSalePrice'];
                    $marketItemclasseId = $market['itemclasseId'];
                    $marketItemLevel = $market['itemLevel'];
                    $marketItemLevelRequired = $market['itemLevelRequired'];
                    $marketItemName = $market['itemName'];
                    $marketItemDescription = $market['itemDescription'];
                    $marketItemHpEffect = $market['itemHpEffect'];
                    $marketItemMpEffect = $market['itemMpEffect'];
                    $marketItemStrengthEffect = $market['itemStrengthEffect'];
                    $marketItemMagicEffect = $market['itemMagicEffect'];
                    $marketItemAgilityEffect = $market['itemAgilityEffect'];
                    $marketItemDefenseEffect = $market['itemDefenseEffect'];
                    $marketItemDefenseMagicEffect = $market['itemDefenseMagicEffect'];
                    $marketItemWisdomEffect = $market['itemWisdomEffect'];
                }
                // On retire l'argent à l'acheteur uniquement s'il en possède suffisamment
                // La vérification est faite par MySQL dans la requête pour que deux achats simultanés ne puissent pas rendre l'or négatif
                $updatecharacter = $bdd->prepare("UPDATE car_characters SET
                characterGold = characterGold - :marketSalePrice
                WHERE characterId = :characterId
                AND characterGold >= :marketSalePriceRequired");
                $updatecharacter->execute(array(
                'marketSalePrice' => $marketSalePrice,
                'characterId' => $characterId,
                'marketSalePriceRequired' => $marketSalePrice));
                $updatecharacterRow = $updatecharacter->rowCount();
                $updatecharacter->closeCursor();

                // Si le joueur avait suffisamment d'argent et qu'il a bien été débité (MySQL ne compte aucune ligne modifiée si l'offre est gratuite)
                if ($updatecharacterRow == 1 || $marketSalePrice <= 0)
                {
                    // On supprime l'offre de vente en premier pour qu'elle ne puisse pas être achetée deux fois
                    $marketDeleteQuery = $bdd->prepare("DELETE FROM car_market
                    WHERE marketId = ?");
                    $marketDeleteQuery->execute([$marketId]);
                    $marketDeleteRow = $marketDeleteQuery->rowCount();
                    $marketDeleteQuery->closeCursor();

                    // Si l'offre a bien été supprimée c'est qu'aucun autre joueur ne l'a achetée entre temps
                    if ($marketDeleteRow == 1)
                    {
                        // On cherche à savoir si l'objet que le joueur va acheter appartient déjà au joueur
                        $itemQuery = $bdd->prepare("SELECT * FROM car_items, car_inventory
                        WHERE itemId = inventoryItemId
                        AND inventoryCharacterId = ?
                        AND itemId = ?");
                        $itemQuery->execute([$characterId, $marketItemId]);
                        $itemRow = $itemQuery->rowCount();

                        // Si la personne possède cet objet
                        if ($itemRow == 1)
                        {
                            // On fait une boucle sur le ou les résultats obtenus pour récupérer les informations
                            while ($item = $itemQuery->fetch())
                            {
                                // On récupère les informations de l'inventaire
                                $inventoryId = $item['inventoryId'];
                                $itemQuantity = $item['inventoryQuantity'];
                                $inventoryEquipped = $item['inventoryEquipped'];
                            }

                            // On met l'inventaire à jour
                            $updateInventory = $bdd->prepare("UPDATE car_inventory SET
                            inventoryQuantity = inventoryQuantity + 1
                            WHERE inventoryId = :inventoryId");
                            $updateInventory->execute(array(
                            'inventoryId' => $inventoryId));
                            $updateInventory->closeCursor();
                        }
                        // Si le joueur ne possède pas encore cet équipement/objet
                        else
                        {
                            $addItem = $bdd->prepare("INSERT INTO car_inventory VALUES(
                            NULL,
                            :characterId,
                            :marketItemId,
                            '1',
                            '0')");
                            $addItem->execute([
                            'characterId' => $characterId,
                            'marketItemId' => $marketItemId]);
                            $addItem->closeCursor();
                        }
                        $itemQuery->closeCursor();

                        // On ajoute l'argent au vendeur
                        $updatecharacter = $bdd->prepare("UPDATE car_characters SET
                        characterGold = characterGold + :marketSalePrice
                        WHERE characterId = :marketCharacterId");
                        $updatecharacter->execute(array(
                        'marketSalePrice' => $marketSalePrice,
                        'marketCharacterId' => $marketCharacterId));
                        $updatecharacter->closeCursor();
                        ?>

                        Vous venez d'acheter l'article <?php echo htmlspecialchars($marketItemName)?> vendu par <em><?php echo htmlspecialchars($marketCharacterName)?></em> pour <em><?php echo htmlspecialchars($marketSalePrice)?> Pièce(s) d'or</em>.<br />

                        <hr>

                        <form method="POST" action="index.php">
                            <input type="submit" class="btn btn-secondary btn-lg" value="Retour">
                        </form>

                        <?php
                    }
                    // Si l'offre a déjà été achetée par un autre joueur entre temps
                    else
                    {
                        // On rend à l'acheteur l'argent qui lui avait été retiré
                        $updatecharacter = $bdd->prepare("UPDATE car_characters SET
                        characterGold = characterGold + :marketSalePrice
                        WHERE characterId = :characterId");
                        $updatecharacter->execute(array(
                        'marketSalePrice' => $marketSalePrice,
                        'characterId' => $characterId));
                        $updatecharacter->closeCursor();

                        echo "Erreur : Cette offre vient d'être achetée par un autre joueur";
                    }
                }
                // Si le joueur n'a pas suffisamment d'argent
                else
                {
                    ?>

                    Vous n'avez pas assez d'argent

                    <hr>

                    <form method="POST" action="index.php">
                        <input type="submit" class="btn btn-secondary btn-lg" name="back" value="Retour">
                    </form>

                    <?php
                }
            }
            // Si l'offre n'existe pas
            else
            {
                echo "Erreur : Cette offre n'existe pas";
            }
            $marketQuery->closeCursor();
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
