<?php
$couleur_bulle_classe = "jaune";
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>

    <link rel="stylesheet" href="ressources/css/ne-pas-modifier/npm-reset.css">
    <link rel="stylesheet" href="ressources/css/ne-pas-modifier/npm-fonts.css">
    <link rel="stylesheet" href="ressources/css/ne-pas-modifier/npm-global.css">
    <link rel="stylesheet" href="ressources/css/ne-pas-modifier/npm-header.css">
    <link rel="stylesheet" href="ressources/css/notre-css/contact.css">
    <link rel="stylesheet" href="ressources/css/notre-css/textecontact.css">
    <link rel="stylesheet" href="ressources/css/notre-css/footer.css">
    <link rel="stylesheet" href="ressources/css/notre-css/validation.css">
</head>

<body>
    <section class="conteneur-1280">
        <?php require_once('./ressources/includes/header.php'); ?>

        <!-- Vous allez principalement écrire votre code HTML ci-dessous -->
        <main class="conteneur-principal">
            <h2 class="conteneurtitre">
                <span class="titre-page">Plus d'info sur la formation?</span>
                <span class="titre-page">Contactez-nous!</span>
            </h2>
            <div class="conteneurtexte">
                <p>
                    <span class="gras">La formation s'ouvre à tous les bacheliers</span>,pour rappel. Avoir des
                    connaissances en
                    programmation, design ou encore audiovisuel n'est pas obligatoire mais reste un bon atout, car il
                    faut aimer
                    la curiosité dans cette formation pluridisciplinaire.<span class="gras">Il est également possible de
                        faire la
                        formation après une reprise d'études ou une réorientation.</span>
                </p>
            </div>

            <div class="principale">

                <body>

                    <?php
                    // Définir les variables et les initialiser à des valeurs vides
                    $prenomErr = $nomErr = $emailErr = $messageErr = $statutErr = "";
                    $prenom = $nom = $email = $message = $statut = "";

                    if ($_SERVER["REQUEST_METHOD"] == "POST") {
                        if (empty($_POST["prenom"])) {
                            $prenomErr = "Le prénom est requis";
                        } else {
                            $prenom = test_input($_POST["prenom"]);
                            // Vérifier que le prénom ne contient que des lettres et des espaces
                            if (!preg_match("/^[a-zA-Z-' ]*$/", $prenom)) {
                                $prenomErr = "Seules les lettres et les espaces sont autorisés";
                            }
                        }

                        if (empty($_POST["nom"])) {
                            $nomErr = "Le nom de famille est requis";
                        } else {
                            $nom = test_input($_POST["nom"]);
                            // Vérifier que le nom ne contient que des lettres et des espaces
                            if (!preg_match("/^[a-zA-Z-' ]*$/", $nom)) {
                                $nomErr = "Seules les lettres et les espaces sont autorisés";
                            }
                        }

                        if (empty($_POST["email"])) {
                            $emailErr = "L'adresse e-mail est requise";
                        } else {
                            $email = test_input($_POST["email"]);
                            // Vérifier si l'adresse e-mail est bien formée
                            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                                $emailErr = "Format de l'email invalide";
                            }
                        }

                        if (empty($_POST["message"])) {
                            $messageErr = "Le message est requis";
                        } else {
                            $message = test_input($_POST["message"]);
                        }

                        if (empty($_POST["statut"])) {
                            $statutErr = "Le statut est requis";
                        } else {
                            $statut = test_input($_POST["statut"]);
                        }
                    }

                    function test_input($data)
                    {
                        $data = trim($data);
                        $data = stripslashes($data);
                        $data = htmlspecialchars($data);
                        return $data;
                    }
                    ?>
                    <?php
                    $message_error = "";
                    $message_success = "";

                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        // Récupération des données du formulaire
                        $prenom = trim($_POST['prenom']);
                        $nom = trim($_POST['nom']);
                        $email = trim($_POST['email']);
                        $message = trim($_POST['message']);
                        $statut = trim($_POST['statut']);

                        // Validation de l'adresse e-mail
                        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                            $message_error = "L'adresse e-mail fournie est invalide. Veuillez entrer une adresse e-mail valide.";
                        } else {
                            // Simuler l'envoi d'un email (vous pouvez décommenter pour tester l'envoi réel)
                            $to = "khezzarreda92@gmail.com";
                            $subject = "Nouveau message de contact";
                            $body = "Vous avez reçu un nouveau message :\n\n";
                            $body .= "Prénom : $prenom\n";
                            $body .= "Nom : $nom\n";
                            $body .= "Adresse e-mail : $email\n";
                            $body .= "Je suis : $statut\n";
                            $body .= "Message :\n\n$message\n";

                            $headers = "From: $email\r\n";
                            $headers .= "Reply-To: $email\r\n";
                            if (mail(to: $to, subject: $subject, message: $message, additional_headers: $headers)) {

                                echo "<div class=\"message-success\">Merci ! Votre message a été envoyé !</div>";

                            } else {

                                echo "<div class=\"message-err\"> Votre message possède une erreur !</div>";
                            }
                        }
                    }
                    ?>
                    <h2 class="titre-page" class="conteneurtitre2">Nous contacter en ligne
                        <span class="error">* champ requis</span>
                    </h2>

                    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                        <div class="formulaire">
                            <span class="error">* <?php echo $prenomErr; ?></span>
                            <label for="" class="conteneurlabel">Prénom:</label>
                            <input type="text" name="prenom" value="<?php echo $prenom; ?>" class="prenom">
                        </div>
                        <div class="formulaire">
                            <span class="error">* <?php echo $nomErr; ?></span>
                            <label for="" class="conteneurlabel">Nom de famille:</label>
                            <input type="text" name="nom" value="<?php echo $nom; ?>" class="prenom">
                        </div>
                        <div class="formulaire">
                            <span class="error">* <?php echo $emailErr; ?></span>
                            <label for="" class="conteneurlabel">E-mail:</label>
                            <input type="text" name="email" value="<?php echo $email; ?>" class="prenom">
                        </div>

                        <div class="formulaire">
                            <span class="error">* <?php echo $messageErr; ?></span>
                            <label for="" class="conteneurlabel">Message:</label>
                            <textarea name="message" class="textarea"><?php echo $message; ?></textarea>
                        </div>
                        Je suis :
            </div>
            <div>
                <input type="radio" name="statut" <?php if (isset($statut) && $statut == "non_precise")
                    echo "checked"; ?>
                    value="non_precise">Je ne souhaite pas le préciser
                <input type="radio" name="statut" <?php if (isset($statut) && $statut == "etudiant")
                    echo "checked"; ?>
                    value="etudiant">Étudiant/Étudiante
                <input type="radio" name="statut" <?php if (isset($statut) && $statut == "parent")
                    echo "checked"; ?>
                    value="parent">Parent
                <input type="radio" name="statut" <?php if (isset($statut) && $statut == "autre")
                    echo "checked"; ?>
                    value="autre">Autre
                <span class="error">* <?php echo $statutErr; ?></span>
                <input class="box" type="submit" name="submit" value="ENVOYER">
            </div>

            </form>
            <h2 class="titre-page">Contacter nous par courrier</h2>
            <div class="paragraphe">
                <p>IUT de Cergy-Pontoise,</p>
                <p>Département Métiers du Multimédia et de l’Internet (MMI)</p>
                <p>34 Bis Boulevard Henri Bergson</p>
                <p>95200 Sarcelles</p>
            </div>

        </main>
    </section>
    <?php require_once('./ressources/includes/footer.php'); ?>
</body>

</html>