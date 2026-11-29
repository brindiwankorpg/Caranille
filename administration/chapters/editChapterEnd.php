<?php 
require_once("../../kernel/kernel.php");

// S'il n'y a aucune session c'est que le joueur n'est pas connecté alors on le redirige vers l'accueil
if (empty($_SESSION['account'])) { header("Location: ../../index.php"); exit(); }
// Si le joueur n'a pas les droits administrateurs (Accès 2) on le redirige vers l'accueil
if ($accountAccess < 2) { header("Location: ../../index.php"); exit(); }

require_once("../html/header.php");

// Si les variables $_POST suivantes existent
if (isset($_POST['adminChapterId'])
&& isset($_POST['adminChapterMonsterId'])
&& isset($_POST['adminChapterTitle'])
&& isset($_POST['adminChapterOpening'])
&& isset($_POST['adminChapterEnding'])
&& isset($_POST['token'])
&& isset($_POST['finalEdit']))
{
    // Si le token de sécurité est correct
    if ($_POST['token'] == $_SESSION['token'])
    {
        // On supprime le token de l'ancien formulaire
        $_SESSION['token'] = NULL;

        // Comme il y a un nouveau formulaire on régénère un nouveau token
        $_SESSION['token'] = bin2hex(random_bytes(32));

        // On vérifie si tous les champs numériques contiennent bien un nombre entier positif
        if (ctype_digit($_POST['adminChapterId'])
        && ctype_digit($_POST['adminChapterMonsterId'])
        && $_POST['adminChapterId'] >= 1
        && $_POST['adminChapterMonsterId'] >= 1)
        {
            // On récupère les informations du formulaire
            $adminChapterId = $_POST['adminChapterId'];
            $adminChapterMonsterId = $_POST['adminChapterMonsterId'];
            $adminChapterTitle = $_POST['adminChapterTitle'];
            $adminChapterOpening = $_POST['adminChapterOpening'];
            $adminChapterEnding = $_POST['adminChapterEnding'];

            // On fait une requête pour vérifier si le chapitre choisi existe
            $chapterQuery = $bdd->prepare("SELECT * FROM car_chapters 
            WHERE chapterId = ?");
            $chapterQuery->execute([$adminChapterId]);
            $chapterRow = $chapterQuery->rowCount();

            // Si le chapitre existe
            if ($chapterRow == 1) 
            {
                // On met à jour le chapitre dans la base de données
                $updateChapter = $bdd->prepare("UPDATE car_chapters
                SET chapterMonsterId = :adminChapterMonsterId,
                chapterTitle = :adminChapterTitle,
                chapterOpening = :adminChapterOpening,
                chapterEnding = :adminChapterEnding
                WHERE chapterId = :adminChapterId");
                $updateChapter->execute([
                'adminChapterMonsterId' => $adminChapterMonsterId,
                'adminChapterTitle' => $adminChapterTitle,
                'adminChapterOpening' => $adminChapterOpening,
                'adminChapterEnding' => $adminChapterEnding,
                'adminChapterId' => $adminChapterId]);
                $updateChapter->closeCursor();
                ?>

                Le chapitre a bien été mis à jour

                <hr>
                    
                <form method="POST" action="index.php">
                    <input type="submit" class="btn btn-secondary btn-lg" name="back" value="Retour">
                </form>

                <?php
            }
            // Si le chapitre n'existe pas
            else
            {
                echo "Erreur : Ce chapitre est indisponible";
            }
            $chapterQuery->closeCursor();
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
