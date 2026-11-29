<?php 
require_once("../../kernel/kernel.php");

// S'il n'y a aucune session c'est que le joueur n'est pas connecté alors on le redirige vers l'accueil
if (empty($_SESSION['account'])) { header("Location: ../../index.php"); exit(); }
// Si le joueur n'a pas les droits administrateurs (Accès 2) on le redirige vers l'accueil
if ($accountAccess < 2) { header("Location: ../../index.php"); exit(); }

require_once("../html/header.php");

// On fait une recherche dans la base de données de tous les comptes et personnages
$accountQuery = $bdd->query("SELECT * FROM car_accounts, car_characters
WHERE accountId = characterAccountId
ORDER by characterName");
?>

<form method="POST" action="manageAccount.php">
    Liste des joueurs <select name="adminAccountId" class="form-control">
        
        <?php
        // On fait une boucle sur le ou les résultats obtenus pour récupérer les informations
        while ($account = $accountQuery->fetch())
        {
            $adminAccountId = $account['accountId'];
            $adminAccountPseudo = $account['accountPseudo'];
            $adminAccountCharacterName =  $account['characterName'];
            ?>
            <option value="<?php echo htmlspecialchars($adminAccountId)?>"><?php echo htmlspecialchars($adminAccountCharacterName) . " (" . htmlspecialchars($adminAccountPseudo) . ")"; ?></option>
            <?php
        }
        $accountQuery->closeCursor();
        ?>
    
    </select>
    <input type="hidden" name="token" value="<?php echo $_SESSION['token'] ?>">
    <input type="submit" class="btn btn-secondary btn-lg" name="manage" value="Gérer le compte">
</form>

<?php require_once("../html/footer.php");
