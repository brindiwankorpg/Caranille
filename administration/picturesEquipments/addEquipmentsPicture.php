<?php 
require_once("../../kernel/kernel.php");

// S'il n'y a aucune session c'est que le joueur n'est pas connecté alors on le redirige vers l'accueil
if (empty($_SESSION['account'])) { header("Location: ../../index.php"); exit(); }
// Si le joueur n'a pas les droits administrateurs (Accès 2) on le redirige vers l'accueil
if ($accountAccess < 2) { header("Location: ../../index.php"); exit(); }

require_once("../html/header.php");

if(isset($_POST['token'])
&& isset($_FILES['picture']))
{
    // Si le token de sécurité est correct
    if ($_POST['token'] == $_SESSION['token'])
    {
        // On supprime le token de l'ancien formulaire
        $_SESSION['token'] = NULL;

        $dossier = '../../img/equipments/';
        $taille_maxi = 1000000;
        $taille = !empty($_FILES['picture']['tmp_name']) ? filesize($_FILES['picture']['tmp_name']) : 0;
        $extensions = array('.png', '.gif', '.jpg', '.jpeg');
        // On récupère l'extension en minuscules (PHOTO.JPG est accepté comme photo.jpg)
        $extension = strtolower((string) strrchr(basename($_FILES['picture']['name']), '.'));

        // Si l'envoi du fichier a échoué (fichier trop gros pour le serveur, envoi interrompu...)
        if ($_FILES['picture']['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($_FILES['picture']['tmp_name']))
        {
            $erreur = "L'envoi de l'image a échoué";
        }
        // Si l'extension du fichier n'est pas celle voulue
        else if (!in_array($extension, $extensions))
        {
            $erreur = "Le fichier doit être une image";
        }
        // Si la taille de l'image est plus grande que la taille maximal
        else if ($taille > $taille_maxi)
        {
            $erreur = "La taille de l'image est trop grosse";
        }
        // On vérifie le contenu réel du fichier (et pas seulement son nom) : ce doit être une image PNG, GIF ou JPEG
        else
        {
            $imageInformations = @getimagesize($_FILES['picture']['tmp_name']);

            if ($imageInformations === false || !in_array($imageInformations[2], array(IMAGETYPE_PNG, IMAGETYPE_GIF, IMAGETYPE_JPEG)))
            {
                $erreur = "Le fichier doit être une image";
            }
        }
        // Si il n'y a pas d'erreur sur l'image
        if(!isset($erreur))
        {
            // On reconstruit le nom du fichier : le nom sans extension, sans accents ni caractères spéciaux (et donc sans point), puis l'extension vérifiée
            // Ainsi un nom à double extension comme "image.php.png" devient "image-php.png" et ne peut jamais être exécuté par le serveur
            $fichier = pathinfo(basename($_FILES['picture']['name']), PATHINFO_FILENAME);
            $fichier = strtr($fichier, array('À' => 'A', 'Á' => 'A', 'Â' => 'A', 'Ã' => 'A', 'Ä' => 'A', 'Å' => 'A', 'Ç' => 'C', 'È' => 'E', 'É' => 'E', 'Ê' => 'E', 'Ë' => 'E', 'Ì' => 'I', 'Í' => 'I', 'Î' => 'I', 'Ï' => 'I', 'Ò' => 'O', 'Ó' => 'O', 'Ô' => 'O', 'Õ' => 'O', 'Ö' => 'O', 'Ù' => 'U', 'Ú' => 'U', 'Û' => 'U', 'Ü' => 'U', 'Ý' => 'Y', 'à' => 'a', 'á' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a', 'å' => 'a', 'ç' => 'c', 'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e', 'ì' => 'i', 'í' => 'i', 'î' => 'i', 'ï' => 'i', 'ð' => 'o', 'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o', 'ù' => 'u', 'ú' => 'u', 'û' => 'u', 'ü' => 'u', 'ý' => 'y', 'ÿ' => 'y'));
            $fichier = trim(preg_replace('/([^a-z0-9]+)/i', '-', $fichier), '-');

            // Si le nom est vide après nettoyage on en génère un
            if ($fichier == "")
            {
                $fichier = "image-" . bin2hex(random_bytes(4));
            }
            $fichier = $fichier . $extension;

            // Si le fichier à bien été déplacé dans le dossier final
            if(move_uploaded_file($_FILES['picture']['tmp_name'], $dossier . $fichier))
            {
                ?>

                Le fichier a bien été envoyé
                
                <hr>

                <form method="POST" action="index.php">
                    <input type="submit" class="btn btn-secondary btn-lg" name="back" value="Retour">
                </form>

                <?php
            }
            // Si le fichier n'a pas été déplacé dans le dossier final
            else
            {
                ?>

                Une erreur s'est produite lors du déplacement de l'image
                
                <hr>

                <form method="POST" action="index.php">
                    <input type="submit" class="btn btn-secondary btn-lg" name="back" value="Retour">
                </form>

                <?php
            }
        }
        // Si il y a une erreur sur l'image
        else
        {
            ?>

            <?php echo htmlspecialchars($erreur)?>
            
            <hr>

            <form method="POST" action="index.php">
                <input type="submit" class="btn btn-secondary btn-lg" name="back" value="Retour">
            </form>

            <?php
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
