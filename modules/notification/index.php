<?php 
require_once("../../kernel/kernel.php");

// S'il n'y a aucune session c'est que le joueur n'est pas connecté alors on le redirige vers l'accueil
if (empty($_SESSION['account'])) { header("Location: ../../index.php"); exit(); }
// S'il y a actuellement un combat on redirige le joueur vers le module battle
if ($battleRow > 0) { header("Location: ../../modules/battle/index.php"); exit(); }

require_once("../../html/header.php");

$notificationQuery = $bdd->prepare("SELECT * FROM car_notifications
WHERE notificationCharacterId = ?
ORDER BY notificationId DESC
LIMIT 0, 20");
$notificationQuery->execute([$characterId]);
$notificationRow = $notificationQuery->rowCount();

// On marque en une seule requête toutes les notifications du personnage comme lues
// (avant, une requête était faite par notification et celles au-delà des 20 dernières restaient non lues dans le compteur)
$updateNotification = $bdd->prepare("UPDATE car_notifications
SET notificationRead = 'Yes'
WHERE notificationCharacterId = :characterId
AND notificationRead = 'No'");
$updateNotification->execute([
'characterId' => $characterId]);
$updateNotification->closeCursor();

// Si il y a des notifications on les affiche
if ($notificationRow > 0)
{
    ?>
    
    <p>Affichage des 20 dernières notifications</p>
    
    <table class="table">
        
        <tr>
            <td>
                Date/Heure
            </td>
        
            <td>
                Message
            </td>
            
        </tr>
        
        <?php
        // On fait une boucle pour récupérer toutes les informations
        while ($notification = $notificationQuery->fetch())
        {
            // On récupère les informations de la notification
            $notificationId = $notification['notificationId'];
            $notificationDateTime = $notification['notificationDateTime'];
            $notificationMessage = $notification['notificationMessage'];
            $notificationRead = $notification['notificationRead'];
            
            ?>
            
            <tr>
                <td>
                    <?php echo (new DateTime($notificationDateTime))->format('d-m-Y H:i') ?> 
                </td>
                
                <td>
                    <?php echo htmlspecialchars($notificationMessage)?> 
                </td>

            </tr>
            
        <?php
        }
        ?>
        
    </table>
    
    <?php
}
else
{
    echo "Vous n'avez aucune notification";
}
$notificationQuery->closeCursor();
?>
     
<hr>

<form method="POST" action="showNotifications.php">
    <input type="submit" class="btn btn-secondary btn-lg" name="showAllMessages" value="Afficher toutes les notifications">
</form>

<?php require_once("../../html/footer.php"); ?>
