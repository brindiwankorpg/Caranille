<?php 
require_once("../../kernel/kernel.php");

// S'il n'y a aucune session c'est que le joueur n'est pas connecté alors on le redirige vers l'accueil
if (empty($_SESSION['account'])) { header("Location: ../../modules/login/index.php"); exit(); }
// S'il y a actuellement un combat on redirige le joueur vers le module battle
if ($battleRow > 0) { header("Location: ../../modules/battle/index.php"); exit(); }

require_once("../../html/header.php");
?>

<?php echo htmlspecialchars($accountPseudo)?><br />

<hr>

Adresse email : <?php echo htmlspecialchars($accountEmail)?><br />
Dernière connexion : <?php echo (new DateTime($accountLastConnection))->format('d-m-Y H:i')  ?><br />
Dernière action : <?php echo (new DateTime($accountLastAction))->format('d-m-Y H:i')  ?><br />
Accès : <?php echo htmlspecialchars($accountAccess)?><br />

<hr>

<form method="POST" action="changeEmail.php">
    <input type="hidden" name="token" value="<?php echo $_SESSION['token'] ?>">
    <input type="submit" name="changeEmail" class="btn btn-secondary btn-lg" value="Changer l'adresse Email"><br>
</form>

<?php


// On vérifie si le joueur a jamais créé sa question secrète
if (($accountSecretQuestion == "" || $accountSecretQuestion == "None") && ($accountSecretAnswer == "" || $accountSecretAnswer == "None"))
{
    ?>

    <form method="POST" action="addSecretQuestion.php">
        <input type="hidden" name="token" value="<?php echo $_SESSION['token'] ?>">
        <input type="submit" name="addSecretQuestion" class="btn btn-secondary btn-lg" value="Créer une question secrète"><br>
    </form>

    <?php
}
else
{
    ?>

    <form method="POST" action="changeSecretQuestion.php">
        <input type="hidden" name="token" value="<?php echo $_SESSION['token'] ?>">
        <input type="submit" name="changeSecretQuestion" class="btn btn-secondary btn-lg" value="Modifier la question secrète"><br>
    </form>

    <?php
}
?>

<form method="POST" action="../../modules/account/changePassword.php">
    <input type="hidden" name="token" value="<?php echo $_SESSION['token'] ?>">
    <input type="submit" name="changePassword" class="btn btn-secondary btn-lg" value="Changer le mot de passe"><br>
</form>

<?php require_once("../../html/footer.php"); ?>
