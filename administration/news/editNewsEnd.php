<?php 
require_once("../../kernel/kernel.php");

// S'il n'y a aucune session c'est que le joueur n'est pas connecté alors on le redirige vers l'accueil
if (empty($_SESSION['account'])) { header("Location: ../../index.php"); exit(); }
// Si le joueur n'a pas les droits administrateurs (Accès 2) on le redirige vers l'accueil
if ($accountAccess < 2) { header("Location: ../../index.php"); exit(); }

require_once("../html/header.php");

// Si les variables $_POST suivantes existent
if (isset($_POST['adminNewsId'])
&& isset($_POST['adminNewsPicture'])
&& isset($_POST['adminNewsTitle'])
&& isset($_POST['adminNewsMessage'])
&& isset($_POST['token'])
&& isset($_POST['finalEdit']))
{
    // Si le token de sécurité est correct
    if ($_POST['token'] == $_SESSION['token'])
    {
        // On supprime le token de l'ancien formulaire
        $_SESSION['token'] = NULL;

        // On vérifie si tous les champs numériques contiennent bien un nombre entier positif
        if (ctype_digit($_POST['adminNewsId'])
        && $_POST['adminNewsId'] >= 1)
        {
            // On récupère les informations du formulaire
            $adminNewsId = $_POST['adminNewsId'];
            $adminNewsPicture = $_POST['adminNewsPicture'];
            $adminNewsTitle = $_POST['adminNewsTitle'];
            $adminNewsMessage = $_POST['adminNewsMessage'];

            // On fait une requête pour vérifier si la news choisi existe
            $newsQuery = $bdd->prepare("SELECT * FROM car_news 
            WHERE newsId = ?");
            $newsQuery->execute([$adminNewsId]);
            $newsRow = $newsQuery->rowCount();

            // Si la news existe
            if ($newsRow == 1) 
            {
                // On met à jour la news dans la base de données
                $updateNews = $bdd->prepare("UPDATE car_news
                SET newsPicture = :adminNewsPicture,
                newsTitle = :adminNewsTitle,
                newsMessage = :adminNewsMessage
                WHERE newsId = :adminNewsId");
                $updateNews->execute([
                'adminNewsPicture' => $adminNewsPicture,
                'adminNewsTitle' => $adminNewsTitle,
                'adminNewsMessage' => $adminNewsMessage,
                'adminNewsId' => $adminNewsId]);
                $updateNews->closeCursor();
                ?>

                La news a bien été mise à jour

                <hr>
                    
                <form method="POST" action="index.php">
                    <input type="submit" class="btn btn-secondary btn-lg" name="back" value="Retour">
                </form>
                
                <?php
            }
            // Si la news n'existe pas
            else
            {
                echo "Erreur : Cette news n'existe pas";
            }
            $newsQuery->closeCursor();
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
