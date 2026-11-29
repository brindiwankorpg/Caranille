<?php 
require_once("../../kernel/kernel.php");

// S'il n'y a aucune session c'est que le joueur n'est pas connecté alors on le redirige vers l'accueil
if (empty($_SESSION['account'])) { header("Location: ../../modules/login/index.php"); exit(); }
// S'il y a actuellement un combat on redirige le joueur vers le module battle
if ($battleRow > 0) { header("Location: ../../modules/battle/index.php"); exit(); }

require_once("../../html/header.php");

// On vérifie si le joueur a jamais créé sa question secrète
if ($accountSecretQuestion != "" && $accountSecretQuestion != "None" && $accountSecretAnswer != "" && $accountSecretAnswer != "None")
{
    ?>

    Afin de pouvoir modifier la question secrète vous devez répondre à votre ancienne question

    <hr>

    Question : <?php echo htmlspecialchars($accountSecretQuestion)?><br />

    <form method="POST" action="changeSecretQuestionVerify.php">
        Réponse : <input type="text" class="form-control" name="secretAnswer" maxlength="100" required>
        <input type="hidden" name="token" value="<?php echo $_SESSION['token'] ?>">
        <input type="submit" name="edit" class="btn btn-secondary btn-lg" value="Modifier la question secrète"><br>
    </form>

    <?php
}
else
{
    ?>

    Vous n'avez actuellement aucune question secrète

    <hr>

    <form method="POST" action="index.php">
        <input type="hidden" name="token" value="<?php echo $_SESSION['token'] ?>">
        <input type="submit" name="back" class="btn btn-secondary btn-lg" value="Retour"><br>
    </form>

    <?php
}

require_once("../../html/footer.php"); ?>
