<?php 
require_once("../../kernel/kernel.php");

// S'il n'y a aucune session c'est que le joueur n'est pas connecté alors on le redirige vers l'accueil
if (empty($_SESSION['account'])) { header("Location: ../../index.php"); exit(); }
// S'il y a actuellement un combat on redirige le joueur vers le module battle
if ($battleRow > 0) { header("Location: ../../modules/battle/index.php"); exit(); }

require_once("../../html/header.php");
?>

Que souhaitez-vous consulter ?<br />

<hr>

<form method="POST" action="../../modules/inventoryEquipments/index.php">
    <input type="hidden" name="token" value="<?php echo $_SESSION['token'] ?>">
    <input type="submit" class="btn btn-secondary btn-lg" name="delete" value="Mes équipements">
</form>

<hr>

<form method="POST" action="../../modules/inventoryItems/index.php">
    <input type="hidden" name="token" value="<?php echo $_SESSION['token'] ?>">
    <input type="submit" class="btn btn-secondary btn-lg" name="edit" value="Mes objets">
</form>

<hr>

<form method="POST" action="../../modules/inventoryParchments/index.php">
    <input type="hidden" name="token" value="<?php echo $_SESSION['token'] ?>">
    <input type="submit" class="btn btn-secondary btn-lg" name="edit" value="Mes parchemins">
</form>

<?php require_once("../../html/footer.php"); ?>
