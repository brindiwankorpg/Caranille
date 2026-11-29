<?php 
require_once("../../kernel/kernel.php");

// S'il n'y a aucune session c'est que le joueur n'est pas connecté alors on le redirige vers l'accueil
if (empty($_SESSION['account'])) { header("Location: ../../index.php"); exit(); }
// Si le joueur n'a pas les droits administrateurs (Accès 2) on le redirige vers l'accueil
if ($accountAccess < 2) { header("Location: ../../index.php"); exit(); }

require_once("../html/header.php");

// Si les variables $_POST suivantes existent
if (isset($_POST['adminCharacterId'])
&& isset($_POST['adminItemId'])
&& isset($_POST['adminItemQuantity'])
&& isset($_POST['token'])
&& isset($_POST['finalAdd']))
{
    // Si le token de sécurité est correct
    if ($_POST['token'] == $_SESSION['token'])
    {
        // On supprime le token de l'ancien formulaire
        $_SESSION['token'] = NULL;

        // On vérifie si tous les champs numériques contiennent bien un nombre entier positif
        if (ctype_digit($_POST['adminCharacterId'])
        && ctype_digit($_POST['adminItemId'])
        && ctype_digit($_POST['adminItemQuantity'])
        && $_POST['adminCharacterId'] >= 0
        && $_POST['adminItemId'] >= 0
        && $_POST['adminItemQuantity'] >= 0)
        {
            // On récupère les informations du formulaire précédent
            $adminCharacterId = $_POST['adminCharacterId'];
            $adminItemId = $_POST['adminItemId'];
            $adminItemQuantity = $_POST['adminItemQuantity'];
            
            // Si l'objet à offrir est pour tous les joueurs
            if ($adminCharacterId == 0)
            {
                // On fait une requête pour vérifier si l'objet choisi existe
                $itemQuery = $bdd->prepare("SELECT * FROM car_items 
                WHERE itemId = ?");
                $itemQuery->execute([$adminItemId]);
                $itemRow = $itemQuery->rowCount();

                // Si l'objet existe
                if ($itemRow == 1) 
                {
                    // On fait une boucle sur le ou les résultats obtenus pour récupérer les informations
                    while ($item = $itemQuery->fetch())
                    {
                        // On récupère les informations de l'objet
                        $adminItemId = $item['itemId'];
                        $adminItemName = $item['itemName'];
                    }

                    // On fait une requête pour récupérer chaque personnage
                    $characterQuery = $bdd->query("SELECT * FROM car_characters
                    ORDER by characterName");
                    
                    // On fait une boucle sur le ou les résultats obtenus pour récupérer les informations
                    while ($character = $characterQuery->fetch())
                    {
                        // On récupère l'id et le nom du personnage
                        $adminCharacterId = $character['characterId'];
                        $adminCharacterName =  $character['characterName'];

                        // On vérifie si le joueur possède déjà cet objet ou équipement
                        $inventoryQuery = $bdd->prepare("SELECT * FROM car_items, car_inventory 
                        WHERE itemId = inventoryItemId
                        AND inventoryCharacterId = ?
                        AND itemId = ?");
                        $inventoryQuery->execute([$adminCharacterId, $adminItemId]);
                        $inventoryRow = $inventoryQuery->rowCount();
        
                        // Si le joueur possède déjà cet objet ou équipement on modifie les quantités de celui-ci
                        if ($inventoryRow > 0)
                        {
                            // On fait une boucle sur le ou les résultats obtenus pour récupérer les informations
                            while ($item = $inventoryQuery->fetch())
                            {
                                // On récupère les informations de l'inventaire
                                $inventoryId = $item['inventoryId'];
                                $itemQuantity = $item['inventoryQuantity'];
                                $inventoryEquipped = $item['inventoryEquipped'];
                            }

                            // On met l'inventaire à jour
                            $updateInventory = $bdd->prepare("UPDATE car_inventory SET
                            inventoryQuantity = inventoryQuantity + :itemQuantity
                            WHERE inventoryId = :inventoryId");
                            $updateInventory->execute(array(
                            'itemQuantity' => $adminItemQuantity,
                            'inventoryId' => $inventoryId));
                            $updateInventory->closeCursor(); 
                        }
                        // Si le joueur ne possède pas cet objet on l'ajoute dans l'inventaire
                        else
                        {
                            $addItem = $bdd->prepare("INSERT INTO car_inventory VALUES(
                            NULL,
                            :adminCharacterId,
                            :adminItemId,
                            :adminItemQuantity,
                            '0')");
                            $addItem->execute([
                            'adminCharacterId' => $adminCharacterId,
                            'adminItemId' => $adminItemId,
                            'adminItemQuantity' => $adminItemQuantity]);
                            $addItem->closeCursor();  
                        }
                        $inventoryQuery->closeCursor();
                    }
                    $characterQuery->closeCursor();
                    ?>

                    Vous venez d'offrir l'objet <em><?php echo htmlspecialchars($adminItemName)?></em> en <?php echo htmlspecialchars($adminItemQuantity)?> quantité(s) à <em>tous les joueurs</em>.<br />
                    
                    <hr>
                        
                    <form method="POST" action="index.php">
                        <input type="submit" class="btn btn-secondary btn-lg" name="back" value="Retour">
                    </form>
                    
                    <?php

                }
                // Si l'objet n'existe pas
                else
                {
                    echo "Erreur : Cet objet n'existe pas";
                }
                $itemQuery->closeCursor();
            }
            // Si l'objet à offrir est pour un seul joueur
            else 
            {
                // On fait une requête pour vérifier si le personnage existe
                $characterQuery = $bdd->prepare("SELECT * FROM car_characters 
                WHERE characterId = ?");
                $characterQuery->execute([$adminCharacterId]);
                $characterRow = $characterQuery->rowCount();
        
                // Si le personnage existe
                if ($characterRow == 1)
                {
                    // On fait une boucle sur le ou les résultats obtenus pour récupérer les informations
                    while ($character = $characterQuery->fetch())
                    {
                        $adminCharacterName = $character['characterName'];
                    }

                    // On fait une requête pour vérifier si l'objet choisi existe
                    $itemQuery = $bdd->prepare("SELECT * FROM car_items 
                    WHERE itemId = ?");
                    $itemQuery->execute([$adminItemId]);
                    $itemRow = $itemQuery->rowCount();

                    // Si l'objet existe
                    if ($itemRow == 1) 
                    {
                        // On fait une boucle sur le ou les résultats obtenus pour récupérer les informations
                        while ($item = $itemQuery->fetch())
                        {
                            // On récupère les informations de l'objet
                            $adminItemId = $item['itemId'];
                            $adminItemName = $item['itemName'];
                        }

                        // On vérifie si le joueur possède déjà cet objet ou équipement
                        $inventoryQuery = $bdd->prepare("SELECT * FROM car_items, car_inventory 
                        WHERE itemId = inventoryItemId
                        AND inventoryCharacterId = ?
                        AND itemId = ?");
                        $inventoryQuery->execute([$adminCharacterId, $adminItemId]);
                        $inventoryRow = $inventoryQuery->rowCount();
        
                        // Si le joueur possède déjà cet objet ou équipement on modifie les quantités de celui-ci
                        if ($inventoryRow > 0)
                        {
                            // On fait une boucle sur le ou les résultats obtenus pour récupérer les informations
                            while ($item = $inventoryQuery->fetch())
                            {
                                // On récupère les informations de l'inventaire
                                $inventoryId = $item['inventoryId'];
                                $itemQuantity = $item['inventoryQuantity'];
                                $inventoryEquipped = $item['inventoryEquipped'];
                            }

                            // On met l'inventaire à jour
                            $updateInventory = $bdd->prepare("UPDATE car_inventory SET
                            inventoryQuantity = inventoryQuantity + :itemQuantity
                            WHERE inventoryId = :inventoryId");
                            $updateInventory->execute(array(
                            'itemQuantity' => $adminItemQuantity,
                            'inventoryId' => $inventoryId));
                            $updateInventory->closeCursor(); 
                        }
                        // Si le joueur ne possède pas cet objet on l'ajoute dans l'inventaire
                        else
                        {
                            $addItem = $bdd->prepare("INSERT INTO car_inventory VALUES(
                            NULL,
                            :adminCharacterId,
                            :adminItemId,
                            :adminItemQuantity,
                            '0')");
                            $addItem->execute([
                            'adminCharacterId' => $adminCharacterId,
                            'adminItemId' => $adminItemId,
                            'adminItemQuantity' => $adminItemQuantity]);
                            $addItem->closeCursor();  
                        }
                        $inventoryQuery->closeCursor();
                        ?>

                        Vous venez d'offrir l'objet <em><?php echo htmlspecialchars($adminItemName)?></em> en <?php echo htmlspecialchars($adminItemQuantity)?> quantité(s) à <em><?php echo htmlspecialchars($adminCharacterName)?></em>.<br />

                        <hr>
                        
                        <form method="POST" action="index.php">
                            <input type="submit" class="btn btn-secondary btn-lg" name="back" value="Retour">
                        </form>

                        <?php

                    }
                    // Si l'objet n'existe pas
                    else
                    {
                        echo "Erreur : Cet objet n'existe pas";
                    }
                    $itemQuery->closeCursor();
                }
                // Si le compte n'existe pas
                else
                {
                    echo "Erreur : Ce compte n'existe pas";
                }
                $characterQuery->closeCursor();
            }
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
    echo "Erreur : Tous les champs n'ont pas été remplis";
}

require_once("../html/footer.php");
