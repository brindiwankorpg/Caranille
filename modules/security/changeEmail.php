<?php 
require_once("../../kernel/kernel.php");

// S'il n'y a aucune session c'est que le joueur n'est pas connecté alors on le redirige vers l'accueil
if (empty($_SESSION['account'])) { header("Location: ../../modules/login/index.php"); exit(); }
// S'il y a actuellement un combat on redirige le joueur vers le module battle
if ($battleRow > 0) { header("Location: ../../modules/battle/index.php"); exit(); }

require_once("../../html/header.php");

?>

Changer votre adresse email<br />

<hr>

<form method="POST" action="changeEmailEnd.php">
    Email : <input type="text" class="form-control" name="accountEmail" value="<?php echo htmlspecialchars($accountEmail)?>" maxlength="50" required>
    Mot de passe actuel : <input type="password" class="form-control" name="accountPassword" autocomplete="current-password" required>
    <input type="hidden" name="token" value="<?php echo $_SESSION['token'] ?>">
    <input type="submit" name="edit" class="btn btn-secondary btn-lg" value="Modifier l'adresse email"><br>
</form>

<?php

require_once("../../html/footer.php"); ?>
