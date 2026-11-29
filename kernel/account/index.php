<?php
// On déclare les variables nécessaire pour la requête SQL
$accountId = $_SESSION['account']['id'];

$accountQuery = $bdd->prepare("SELECT * FROM car_accounts 
WHERE accountId = ?");
$accountQuery->execute([$accountId]);
$accountRow = $accountQuery->rowCount();

// Si le compte n'existe plus (supprimé pendant que le joueur était connecté) on détruit la session et on redirige le joueur vers l'accueil
if ($accountRow == 0)
{
    $accountQuery->closeCursor();
    session_destroy();
    header("Location: ../../index.php"); exit();
}

// On fait une boucle pour récupérer les résultats
while ($account = $accountQuery->fetch())
{
    // On récupère les informations du compte
    $accountId = $account['accountId'];
    $accountPseudo = $account['accountPseudo'];
    $accountEmail = $account['accountEmail'];
    $accountSecretQuestion = $account['accountSecretQuestion'];
    $accountSecretAnswer = $account['accountSecretAnswer'];
    $accountAccess = $account['accountAccess'];
    $accountStatus = $account['accountStatus'];
    $accountReason = $account['accountReason'];
    $accountLastAction = $account['accountLastAction'];  
    $accountLastConnection = $account['accountLastConnection'];        
    $accountLastIp = $account['accountLastIp'];
}
$accountQuery->closeCursor();

$accountLastAction = $date = date('Y-m-d H:i:s');

// On met à jour la dernière action du compte dans la base de données
$updateAccount = $bdd->prepare("UPDATE car_accounts SET 
accountLastAction = :accountLastAction
WHERE accountId = :accountId");
$updateAccount->execute(array(
'accountLastAction' => $accountLastAction,   
'accountId' => $accountId));
$updateAccount->closeCursor();

// Si le joueur est banni
if ($accountStatus == 1)
{
    // On détruit la session complète
    session_destroy();

    // On redirige le joueur vers la page d'accueil
    header("Location: ../../index.php"); exit();
}
?>
