<?php 
require_once("../../kernel/kernel.php");

// S'il n'y a aucune session c'est que le joueur n'est pas connecté alors on le redirige vers l'accueil
if (empty($_SESSION['account'])) { header("Location: ../../index.php"); exit(); }
// Si le joueur n'a pas les droits administrateurs (Accès 2) on le redirige vers l'accueil
if ($accountAccess < 2) { header("Location: ../../index.php"); exit(); }

require_once("../html/header.php");

// Si les variables $_POST suivantes existent
if (isset($_POST['adminShopId'])
&& isset($_POST['token'])
&& isset($_POST['edit']))
{
    // Si le token de sécurité est correct
    if ($_POST['token'] == $_SESSION['token'])
    {
        // On supprime le token de l'ancien formulaire
        $_SESSION['token'] = NULL;

        // Comme il y a un nouveau formulaire on régénère un nouveau token
        $_SESSION['token'] = bin2hex(random_bytes(32));

        // On vérifie si tous les champs numériques contiennent bien un nombre entier positif
        if (ctype_digit($_POST['adminShopId'])
        && $_POST['adminShopId'] >= 1)
        {
            // On récupère l'id du formulaire précédent
            $adminShopId = $_POST['adminShopId'];

            // On fait une requête pour vérifier si le magasin choisi existe
            $shopQuery = $bdd->prepare("SELECT * FROM car_shops 
            WHERE shopId = ?");
            $shopQuery->execute([$adminShopId]);
            $shopRow = $shopQuery->rowCount();

            // Si le magasin existe
            if ($shopRow == 1) 
            {
                // On fait une boucle sur le ou les résultats obtenus pour récupérer les informations
                while ($shop = $shopQuery->fetch())
                {
                    // On récupère les informations du magasin
                    $adminShopPicture = $shop['shopPicture'];
                    $adminShopName = $shop['shopName'];
                    $adminShopDescription = $shop['shopDescription'];
                }
                ?>

                <p><img src="<?php echo htmlspecialchars($adminShopPicture)?>" height="100" width="100"></p>

                <p>Informations du magasin</p>

                <form method="POST" action="editShopEnd.php">
                    Image : <input type="text" name="adminShopPicture" class="form-control" placeholder="Image" value= "<?php echo htmlspecialchars($adminShopPicture)?>" required>
                    Nom : <input type="text" name="adminShopName" class="form-control" placeholder="Nom" value= "<?php echo htmlspecialchars($adminShopName)?>" required>
                    Description : <br> <textarea class="form-control" name="adminShopDescription" id="adminShopDescription" rows="3" required><?php echo htmlspecialchars($adminShopDescription); ?></textarea>
                    <input type="hidden" name="adminShopId" value="<?php echo htmlspecialchars($adminShopId)?>">
                    <input type="hidden" name="token" value="<?php echo $_SESSION['token'] ?>">
                    <input name="finalEdit" class="btn btn-secondary btn-lg" type="submit" value="Modifier">
                </form>
                
                <hr>
                
                <form method="POST" action="index.php">
                    <input type="submit" class="btn btn-secondary btn-lg" name="back" value="Retour">
                </form>
                
                <?php
            }
            // Si le magasin n'existe pas
            else
            {
                echo "Erreur : Ce magasin n'existe pas";
            }
            $shopQuery->closeCursor();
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
