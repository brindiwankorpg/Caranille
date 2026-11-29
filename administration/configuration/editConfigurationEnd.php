<?php 
require_once("../../kernel/kernel.php");

// S'il n'y a aucune session, c'est que le joueur n'est pas connecté, alors on le redirige vers l'accueil
if (empty($_SESSION['account'])) { header("Location: ../../index.php"); exit(); }
// Si le joueur n'a pas les droits administrateurs (Accès 2) on le redirige vers l'accueil
if ($accountAccess < 2) { header("Location: ../../index.php"); exit(); }

require_once("../html/header.php");

// Si l'utilisateur a cliqué sur le bouton finalEdit
if (isset($_POST['adminGameName'])
&& isset($_POST['adminGamePresentation'])
&& isset($_POST['adminGameMaxLevel'])
&& isset($_POST['adminGameExperience'])
&& isset($_POST['adminGameSkillPoint'])
&& isset($_POST['adminGameExperienceBonus'])
&& isset($_POST['adminGameGoldBonus'])
&& isset($_POST['adminGameDropBonus'])
&& isset($_POST['adminGameAccess'])
&& isset($_POST['token'])
&& isset($_POST['editEnd']))
{
    // Si le token de sécurité est correct
    if ($_POST['token'] == $_SESSION['token'])
    {
        // On supprime le token de l'ancien formulaire
        $_SESSION['token'] = NULL;

        // On vérifie si tous les champs numériques contiennent bien un nombre entier positif
        if (ctype_digit($_POST['adminGameMaxLevel'])
        && ctype_digit($_POST['adminGameExperience'])
        && ctype_digit($_POST['adminGameSkillPoint'])
        && ctype_digit($_POST['adminGameExperienceBonus'])
        && ctype_digit($_POST['adminGameGoldBonus'])
        && ctype_digit($_POST['adminGameDropBonus'])
        // Le niveau maximum et l'expérience par niveau doivent valoir au moins 1 : avec 0 d'expérience par niveau tous les personnages passeraient instantanément au niveau maximum
        && $_POST['adminGameMaxLevel'] >= 1
        && $_POST['adminGameExperience'] >= 1
        && $_POST['adminGameSkillPoint'] >= 0
        && $_POST['adminGameExperienceBonus'] >= 0
        && $_POST['adminGameGoldBonus'] >= 0
        && $_POST['adminGameDropBonus'] >= 0)
        {
            // On récupère les informations du formulaire
            $adminGameName = $_POST['adminGameName'];
            $adminGamePresentation = $_POST['adminGamePresentation'];
            $adminGameMaxLevel = $_POST['adminGameMaxLevel'];
            $adminGameExperience = $_POST['adminGameExperience'];
            $adminGameSkillPoint = $_POST['adminGameSkillPoint'];
            $adminGameExperienceBonus = $_POST['adminGameExperienceBonus'];
            $adminGameGoldBonus = $_POST['adminGameGoldBonus'];
            $adminGameDropBonus = $_POST['adminGameDropBonus'];
            $adminGameAccess = $_POST['adminGameAccess'];

            // On fait une requête dans la base de données pour récupérer les informations du jeu
            $configurationQuery = $bdd->query("SELECT * FROM car_configuration");

            // On fait une boucle sur le ou les résultats obtenus pour récupérer les informations
            while ($configuration = $configurationQuery->fetch())
            {
                // On récupère les informations du jeu
                $adminGameId = $configuration['configurationId'];
                $adminOldGameName = $configuration['configurationGameName'];
                $adminOldGamePresentation = $configuration['configurationPresentation'];   
                $adminOldGameExperience = $configuration['configurationExperience'];
                $adminOldGameSkillPoint = $configuration['configurationSkillPoint'];
                $adminOldGameExperienceBonus = $configuration['configurationExperienceBonus'];
                $adminOldGameGoldBonus = $configuration['configurationGoldBonus'];
                $adminOldGameDropBonus = $configuration['configurationDropBonus'];
                $adminOldGameAccess = $configuration['configurationAccess'];
            }
            $configurationQuery->closeCursor();

            // Si la base d'expérience ou les PC par niveau ont changé (ou les deux)
            if ($adminGameExperience != $adminOldGameExperience 
            || $adminGameSkillPoint != $adminOldGameSkillPoint
            || $adminGameExperience != $adminOldGameExperience && $adminGameSkillPoint != $adminOldGameSkillPoint)
            {
                // On fait une recherche de tous les joueurs dans la base de données
                $characterQuery = $bdd->query("SELECT * FROM car_characters");

                // On fait une boucle sur le ou les résultats obtenus pour récupérer les informations
                while ($character = $characterQuery->fetch())
                {
                    // On récupère les informations du personnage
                    $adminCharacterId = $character['characterId'];
                    $adminCharacterName = $character['characterName'];

                    // On remet les statistiques du joueur à zéro en conservant les bonus des parchemins et de la guilde dans les totaux
                    $updateCharacter = $bdd->prepare("UPDATE car_characters SET
                    characterLevel = 1,
                    characterHpMin = 100 + characterHpBonus + characterHpGuild,
                    characterHpMax = 100,
                    characterHpSkillPoints = 0,
                    characterHpEquipments = 0,
                    characterHpTotal = 100 + characterHpBonus + characterHpGuild,
                    characterMpMin = 10 + characterMpBonus + characterMpGuild,
                    characterMpMax = 10,
                    characterMpSkillPoints = 0,
                    characterMpEquipments = 0,
                    characterMpTotal = 10 + characterMpBonus + characterMpGuild,
                    characterStrength = 1,
                    characterStrengthSkillPoints = 0,
                    characterStrengthEquipments = 0,
                    characterStrengthTotal = 1 + characterStrengthBonus + characterStrengthGuild,
                    characterMagic = 1,
                    characterMagicSkillPoints = 0,
                    characterMagicEquipments = 0,
                    characterMagicTotal = 1 + characterMagicBonus + characterMagicGuild,
                    characterAgility = 0,
                    characterAgilitySkillPoints = 0,
                    characterAgilityEquipments = 0,
                    characterAgilityTotal = 0 + characterAgilityBonus + characterAgilityGuild,
                    characterDefense = 0,
                    characterDefenseSkillPoints = 0,
                    characterDefenseEquipments = 0,
                    characterDefenseTotal = 0 + characterDefenseBonus + characterDefenseGuild,
                    characterDefenseMagic = 0,
                    characterDefenseMagicSkillPoints = 0,
                    characterDefenseMagicEquipments = 0,
                    characterDefenseMagicTotal = 0 + characterDefenseMagicBonus + characterDefenseMagicGuild,
                    characterWisdom = 0,
                    characterWisdomSkillPoints = 0,
                    characterWisdomEquipments = 0,
                    characterWisdomTotal = 0 + characterWisdomBonus + characterWisdomGuild,
                    characterProspecting = 0,
                    characterProspectingSkillPoints = 0,
                    characterProspectingEquipments = 0,
                    characterProspectingTotal = 0 + characterProspectingBonus + characterProspectingGuild,
                    characterSkillPoints = 0,
                    characterExperience = characterExperienceTotal
                    WHERE characterId = :adminCharacterId");
                    $updateCharacter->execute(array(
                    'adminCharacterId' => $adminCharacterId));
                    $updateCharacter->closeCursor();

                    $adminNotificationDate = date('Y-m-d H:i:s');
                    $adminNotificationMessage = "Suite à une mise à jour de la base d'expérience pour monter de niveau ou au changement du nombre de PC obtenus par niveau, votre personnage a été remis au niveau 1. Toute votre expérience accumulée vous a été redistribuée et vous conservez toujours vos objets, équipements (qui sont actuellement non équipés) et votre avancée dans le jeu.";

                    // On envoie une notification au joueur
                    $addNotification = $bdd->prepare("INSERT INTO car_notifications VALUES(
                    NULL,
                    :adminCharacterId,
                    :adminNotificationDate,
                    :adminNotificationMessage,
                    'No')");
                    $addNotification->execute(array(
                    'adminCharacterId' => $adminCharacterId,  
                    'adminNotificationDate' => $adminNotificationDate,
                    'adminNotificationMessage' => $adminNotificationMessage));
                    $addNotification->closeCursor();

                    echo "Remise à zéro du compte " . htmlspecialchars($adminCharacterName) . " <br />";
                }
                $characterQuery->closeCursor();

                // On fait une recherche de tous les équipements qui sont équipés pour les déséquiper
                $inventoryQuery = $bdd->query("SELECT * FROM car_inventory 
                WHERE inventoryEquipped = '1'");

                // On fait une boucle sur le ou les résultats obtenus pour récupérer les informations
                while ($inventory = $inventoryQuery->fetch())
                {
                    // On récupère les informations de l'inventaire
                    $adminInventoryId = $inventory['inventoryId'];

                    // On va rendre l'équipement non équipé
                    $updateInventory = $bdd->prepare("UPDATE car_inventory SET
                    inventoryEquipped = 0
                    WHERE inventoryId = :adminInventoryId");
                    $updateInventory->execute(array(
                    'adminInventoryId' => $adminInventoryId));
                    $updateInventory->closeCursor();
                }
                $inventoryQuery->closeCursor();
            }
            
            // On met à jour la configuration dans la base de données
            $updateConfiguration = $bdd->prepare("UPDATE car_configuration
            SET configurationGameName = :adminGameName,
            configurationPresentation = :adminGamePresentation,
            configurationMaxLevel = :adminGameMaxLevel,
            configurationExperience = :adminGameExperience,
            configurationSkillPoint = :adminGameSkillPoint,
            configurationExperienceBonus = :adminGameExperienceBonus,
            configurationGoldBonus = :adminGameGoldBonus,
            configurationDropBonus = :adminGameDropBonus,
            configurationAccess = :adminGameAccess");
            $updateConfiguration->execute([
            'adminGameName' => $adminGameName,
            'adminGamePresentation' => $adminGamePresentation,
            'adminGameMaxLevel' => $adminGameMaxLevel,
            'adminGameExperience' => $adminGameExperience,
            'adminGameSkillPoint' => $adminGameSkillPoint,
            'adminGameExperienceBonus' => $adminGameExperienceBonus,
            'adminGameGoldBonus' => $adminGameGoldBonus,
            'adminGameDropBonus' => $adminGameDropBonus,
            'adminGameAccess' => $adminGameAccess]);
            $updateConfiguration->closeCursor();
            ?>
            
            <br />La configuration a bien été mise à jour

            <hr>
                
            <form method="POST" action="index.php">
                <input type="submit" class="btn btn-secondary btn-lg" name="back" value="Retour">
            </form>
            
            <?php
        }
        // Si tous les champs numériques ne contiennent pas un nombre
        else
        {
            echo "Erreur : Les champs de type numérique ne peuvent contenir qu'un nombre entier";
        }
    }
    // Si le token de sécurité n'est pas correct
    else
    {
        echo "Erreur : La session a expiré, veuillez réessayer";
    }
}
// Si toutes les variables $_POST n'existent pas
else
{
    echo "Erreur : Tous les champs n'ont pas été remplis";
}

require_once("../html/footer.php");
