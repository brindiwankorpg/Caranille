<?php 
require_once("../../kernel/kernel.php");

// S'il n'y a aucune session c'est que le joueur n'est pas connecté alors on le redirige vers l'accueil
if (empty($_SESSION['account'])) { header("Location: ../../index.php"); exit(); }
// Si le joueur n'a pas les droits administrateurs (Accès 2) on le redirige vers l'accueil
if ($accountAccess < 2) { header("Location: ../../index.php"); exit(); }

require_once("../html/header.php");

// Si les variables $_POST suivantes existent
if (isset($_POST['adminItemTypeId'])
&& isset($_POST['adminItemTypeNameShow'])
&& isset($_POST['token'])
&& isset($_POST['finalEdit']))
{
    // Si le token de sécurité est correct
    if ($_POST['token'] == $_SESSION['token'])
    {
        // On supprime le token de l'ancien formulaire
        $_SESSION['token'] = NULL;

        // On vérifie si tous les champs numériques contiennent bien un nombre entier positif
        if (ctype_digit($_POST['adminItemTypeId'])
        && $_POST['adminItemTypeId'] >= 1)
        {
            // On récupère les informations du formulaire
            $adminItemTypeId = $_POST['adminItemTypeId'];
            $adminItemTypeNameShow = $_POST['adminItemTypeNameShow'];
            
            // On fait une requête pour vérifier si le type d'objet choisi existe
            $itemTypeQuery = $bdd->prepare("SELECT * FROM car_items_types
            WHERE itemTypeId = ?");
            $itemTypeQuery->execute([$adminItemTypeId]);
            $itemTypeRow = $itemTypeQuery->rowCount();

            // Si le type d'objet existe
            if ($itemTypeRow == 1) 
            {
                // On met à jour le type d'objet dans la base de données
                $updateItemType = $bdd->prepare("UPDATE car_items_types
                SET itemTypeNameShow = :adminItemTypeNameShow
                WHERE itemTypeId = :adminItemTypeId");
                $updateItemType->execute([
                'adminItemTypeNameShow' => $adminItemTypeNameShow,
                'adminItemTypeId' => $adminItemTypeId]);
                $updateItemType->closeCursor();
                ?>

                Le type d'objet a bien été mis à jour

                <hr>
                    
                <form method="POST" action="index.php">
                    <input type="submit" class="btn btn-secondary btn-lg" name="back" value="Retour">
                </form>

                <?php
            }
            // Si le type d'objet n'existe pas
            else
            {
                echo "Erreur : Ce type d'objet n'existe pas";
            }
            $itemTypeQuery->closeCursor();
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
// Si Tous les champs n'ont pas été remplis
else
{
    echo "Erreur : Tous les champs n'ont pas été remplis";
}

require_once("../html/footer.php");
