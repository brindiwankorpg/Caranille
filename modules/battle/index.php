<?php 
require_once("../../kernel/kernel.php");

// S'il n'y a aucune session c'est que le joueur n'est pas connecté alors on le redirige vers l'accueil
if (empty($_SESSION['account'])) { header("Location: ../../index.php"); exit(); }
// S'il n'y a actuellement pas de combat on redirige le joueur vers l'accueil
if ($battleRow == 0) { header("Location: ../../modules/main/index.php"); exit(); }
// Si le combat est terminé (le joueur ou l'adversaire n'a plus de HP) on redirige le joueur vers le résultat du combat
if ($characterHpMin <= 0 || $battleOpponentHpRemaining <= 0) { header("Location: ../../modules/battle/rewards.php"); exit(); }

require_once("../../html/header.php");

// On calcule les MP nécessaires au lancement d'une attaque magique
$mpNeed = round($characterMagicTotal / 10);
?>

<p><img src="<?php echo htmlspecialchars($opponentPicture)?>" height="100" width="100"></p>

Combat de <?php echo htmlspecialchars($characterName)?> contre <?php echo htmlspecialchars($opponentName)?><br />

HP de <?php echo htmlspecialchars($characterName)?> : <?php echo htmlspecialchars($characterHpMin) . "/" . htmlspecialchars($characterHpTotal)?><br />
MP de <?php echo htmlspecialchars($characterName)?> : <?php echo htmlspecialchars($characterMpMin) . "/" . htmlspecialchars($characterMpTotal)?><br /><br />

HP de <?php echo htmlspecialchars($opponentName)?> : <?php echo htmlspecialchars($battleOpponentHpRemaining) . "/" . htmlspecialchars($opponentHp)?><br />
MP de <?php echo htmlspecialchars($opponentName)?> : <?php echo htmlspecialchars($battleOpponentMpRemaining) . "/" . htmlspecialchars($opponentMp)?><br /><br />

<hr>

<form method="POST" action="physicalAttack.php">
    <input type="hidden" name="token" value="<?php echo $_SESSION['token'] ?>">
    <input type="submit" class="btn btn-secondary btn-lg" name="attack" value="Attaque physique"><br>
</form>

<hr>

<form method="POST" action="magicAttack.php">
    <input type="hidden" name="token" value="<?php echo $_SESSION['token'] ?>">
    <input type="submit" class="btn btn-secondary btn-lg" name="magic" value="Attaque magique (<?php echo htmlspecialchars($mpNeed); ?> MP)"><br>
</form>

<hr>

<?php
// On cherche tous les objets que possède le joueur pour les utiliser en combat
$itemQuery = $bdd->prepare("SELECT * FROM  car_items, car_items_types, car_inventory 
WHERE itemItemTypeId = itemTypeId
AND itemId = inventoryItemId
AND itemTypeName = 'Item'
AND inventoryCharacterId = ?");
$itemQuery->execute([$characterId]);
$itemRow = $itemQuery->rowCount();

// Si un ou plusieurs objets ont été trouvé
if ($itemRow > 0)
{
    ?>
    
    <form method="POST" action="useItem.php">
        Objet(s) disponible : <select class="form-control" name="itemId" >
            
            <?php
            // On fait une boucle sur le ou les résultats obtenus pour récupérer les informations
            while ($item = $itemQuery->fetch())
            {
                // On récupère les informations de l'objet
                $itemId = $item['itemId']; 
                $itemName = $item['itemName'];
                $itemQuantity = $item['inventoryQuantity'];
                ?>
                <option value="<?php echo htmlspecialchars($itemId)?>"><?php echo htmlspecialchars($itemName) . " (" . htmlspecialchars($itemQuantity) . " disponible)"; ?></option>
                <?php
            }
            ?>
            
        </select>
        <input type="hidden" name="token" value="<?php echo $_SESSION['token'] ?>">
        <input type="submit" class="btn btn-secondary btn-lg" name="useItem" value="Utiliser">
    </form>
    
    <?php
}
else 
{
    echo "Vous ne possédez aucun objet";
}
$itemQuery->closeCursor();
?>

<hr >

<form method="POST" action="escape.php">
    <input type="hidden" name="token" value="<?php echo $_SESSION['token'] ?>">
    <input type="submit" class="btn btn-secondary btn-lg" name="escape" value="Abandonner"><br />
</form>

<?php require_once("../../html/footer.php"); ?>
