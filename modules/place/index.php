<?php 
require_once("../../kernel/kernel.php");

// S'il n'y a aucune session c'est que le joueur n'est pas connecté alors on le redirige vers l'accueil
if (empty($_SESSION['account'])) { header("Location: ../../index.php"); exit(); }
// Si le joueur n'est pas dans un lieu on le redirige vers la carte du monde
if ($characterPlaceId == 0) { header("Location: ../../modules/map/index.php"); exit(); }
// S'il y a actuellement un combat on redirige le joueur vers le module battle
if ($battleRow > 0) { header("Location: ../../modules/battle/index.php"); exit(); }

require_once("../../html/header.php");
?>

<p><img src="<?php echo htmlspecialchars($placePicture)?>" height="100" width="100"></p>

<?php echo htmlspecialchars($placeName)?><br />
<?php echo $placeDescription ?><br /><br />
<a href="../../modules/dungeon/index.php">S'entraîner</a><br>
<a href="../../modules/inn/index.php">Se reposer</a><br>

<?php
if ($shopPlaceRow > 0)
{
    ?>
    <a href="../../modules/shop/index.php">Magasin(s)</a>
    <?php
}
?>

<hr>

<form method="POST" action="leavePlace.php">
    <input type="hidden" name="token" value="<?php echo $_SESSION['token'] ?>">
    <input type="submit" name="leave" class="btn btn-secondary btn-lg" value="Quitter le lieu">
</form>

<?php require_once("../../html/footer.php"); ?>
