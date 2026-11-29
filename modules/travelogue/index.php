<?php 
require_once("../../kernel/kernel.php");

// S'il n'y a aucune session c'est que le joueur n'est pas connecté alors on le redirige vers l'accueil
if (empty($_SESSION['account'])) { header("Location: ../../index.php"); exit(); }
// S'il y a actuellement un combat on redirige le joueur vers le module battle
if ($battleRow > 0) { header("Location: ../../modules/battle/index.php"); exit(); }

require_once("../../html/header.php");

// On fait une recherche de tous les chapitres dans le carnet de voyage du joueur
$chapterQuery = $bdd->prepare("SELECT * FROM car_chapters
WHERE chapterId < ?");
$chapterQuery->execute([$characterChapter]);
$chapterRow = $chapterQuery->rowCount();

// Si un ou plusieurs chapitres ont été trouvé
if ($chapterRow > 0)
{
    ?>
    
    <form method="POST" action="viewChapter.php">
        Liste des chapitres : <select name="chapterId" class="form-control">

            <?php
            // on récupère les valeurs de chaque chapitre qu'on va ensuite mettre dans le menu déroulant
            while ($chapter = $chapterQuery->fetch())
            {
                // On récupère les informations du chapitre
                $chapterId = $chapter['chapterId']; 
                $chapterTitle = $chapter['chapterTitle'];
                ?>
                <option value="<?php echo htmlspecialchars($chapterId)?>"><?php echo "Chapitre " . htmlspecialchars($chapterId) . " - " . htmlspecialchars($chapterTitle); ?></option>
                <?php
            }
            ?>

        </select>
        <input type="hidden" name="token" value="<?php echo $_SESSION['token'] ?>">
        <center><input type="submit" name="viewChapter" class="btn btn-secondary btn-lg" value="Voir le chapitre"></center>
    </form>
    
    <?php
}
// Si aucun chapitre n'a été trouvé
else
{
    echo "Il n'y a actuellement aucun chapitre dans votre carnet de voyage";
}
$chapterQuery->closeCursor();

require_once("../../html/footer.php"); ?>
