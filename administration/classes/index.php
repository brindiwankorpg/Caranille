<?php 
require_once("../../kernel/kernel.php");

// S'il n'y a aucune session c'est que le joueur n'est pas connecté alors on le redirige vers l'accueil
if (empty($_SESSION['account'])) { header("Location: ../../index.php"); exit(); }
// Si le joueur n'a pas les droits administrateurs (Accès 2) on le redirige vers l'accueil
if ($accountAccess < 2) { header("Location: ../../index.php"); exit(); }

require_once("../html/header.php");

// On fait une requête dans la base de données pour récupérer toutes les classes
$classeQuery = $bdd->query("SELECT * FROM car_classes");
?>

<form method="POST" action="manageClasse.php">
    Liste des classes : <select name="adminclasseId" class="form-control">

        <?php        
        // On fait une boucle sur le ou les résultats obtenus pour récupérer les informations
        while ($classe = $classeQuery->fetch())
        {
            // On récupère les informations de la classe
            $adminclasseId = $classe['classeId'];
            $adminclasseName = $classe['classeName'];
            ?>
            <option value="<?php echo htmlspecialchars($adminclasseId)?>"><?php echo htmlspecialchars($adminclasseName); ?></option>
            <?php
        }
        $classeQuery->closeCursor();
        ?>
        
    </select>
    <input type="hidden" name="token" value="<?php echo $_SESSION['token'] ?>">
    <input type="submit" name="manage" class="btn btn-secondary btn-lg" value="Gérer la classe">
</form>

<hr>

<form method="POST" action="addClasse.php">
    <input type="hidden" name="token" value="<?php echo $_SESSION['token'] ?>">    
    <input type="submit" class="btn btn-secondary btn-lg" name="add" value="Créer une classe">
</form>

<?php require_once("../html/footer.php");
