<?php
$couleur_bulle_classe = "rose";
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>

    <link rel="stylesheet" href="ressources/css/ne-pas-modifier/npm-reset.css">
    <link rel="stylesheet" href="ressources/css/ne-pas-modifier/npm-fonts.css">
    <link rel="stylesheet" href="ressources/css/ne-pas-modifier/npm-global.css">
    <link rel="stylesheet" href="ressources/css/ne-pas-modifier/npm-header.css">

    <!-- Vous n'avez pas besoin de ce fichier sur les autres pages. Ca allège le temps de chargement et diminue la consommation d'électricité -->
    <link rel="stylesheet" href="ressources/css/ne-pas-modifier/npm-accueil.css">
    <link rel="stylesheet" href="ressources/css/notre-css/style.css">
    <link rel="stylesheet" href="ressources/css/notre-css/footer.css">


</head>

<body>
    <section class="conteneur-1280">
        <?php require_once('./ressources/includes/header.php'); ?>

        <!-- Vous allez principalement écrire votre code HTML ci-dessous -->
        <main class="conteneur-principal">
            <h1 class="titre-page">Articles sur le BUT MMI</h1>

            <section class="colonne">

                <section class="liste-articles">

                    <section class="article">
                        <img src="ressources/images/fond.png" alt="image de paysage">

                        <h2>
                            <span class="Gras">Développement web</span>
                        </h2>
                        <p>Initier les étudiants et les étudiantes aux bases de la programmation de pages HTML.
                            On y apprend les langages HTML et CSS, simples mais énormément pratiques. Le web ayant
                            été pensé pour être accessible, le cours enseigne également les normes d'accesibilités
                            comme le contraste des couleurs ou encore la taille des polices d'écritures.</p>


                    </section>

                    <section class="article">

                        <img src="ressources/images/fond.png" alt="image de paysage">

                        <h2>
                            <span class="Gras">Développement web</span>
                        </h2>
                        <p>Initier les étudiants et les étudiantes aux bases de la programmation de pages HTML.
                            On y apprend les langages HTML et CSS, simples mais énormément pratiques. Le web ayant
                            été pensé pour être accessible, le cours enseigne également les normes d'accesibilités
                            comme le contraste des couleurs ou encore la taille des polices d'écritures.</p>

                    </section>
                    <section class="article">
                        <img src="ressources/images/fond.png" alt="image de paysage">

                        <h2>
                            <span class="Gras">Développement web</span>
                        </h2>
                        <p>Initier les étudiants et les étudiantes aux bases de la programmation de pages HTML.
                            On y apprend les langages HTML et CSS, simples mais énormément pratiques. Le web ayant
                            été pensé pour être accessible, le cours enseigne également les normes d'accesibilités
                            comme le contraste des couleurs ou encore la taille des polices d'écritures.</p>


                    </section>
                </section>


                <a class="jpo-banniere" title="Ouverture dans un nouvel onglet"
                    href="https://www.cyu.fr/salons-journee-portes-ouvertes">
                    <img src="ressources/images/logo-cyu-blanc.png" width="200" class="logo" alt="">

                    <section class="textes">
                        <p class="txt-petit">Journée portes ouvertes</p>
                        <p class="txt-grand">
                            27/01/2024, <br />
                            de 10h à 17h
                        </p>
                        <p class="en-savoir-plus">EN SAVOIR PLUS</p>
                    </section>
                </a>

            </section>
            <section class="footer1 divfooter">
                <img class="taille-image" src="ressources/images/logo-cyu-couleur.svg" alt="">
                <div class="barre"></div>
                <div class="conteneurtexte2">
                    <div class="conteneurlien"><span class="textegris">Certains textes sont issus de Wikipédia</span>
                    </div>
                    <div class="conteneurlien">
                        <a href="https://www.facebook.com/CYCergyParisUniversite/?locale=fr_FR"
                            target="blank">Facebook</a>
                        <a href="https://x.com/UniversiteCergy?ref_src=twsrc%5Egoogle%7Ctwcamp%5Eserp%7Ctwgr%5Eauthor"
                            target="blank">Twitter</a>
                        <a href="https://www.cyu.fr/">Université CY Paris Université</a> | <a class="remonter"
                            href="#titre">Remonter</a>
                    </div>
                    <div class="conteneurlien"><span class="textegris">© 2013–2025 - BUT MMI - CY Paris Université - SAE
                            105</span>
                    </div>
                </div>
            </section>
        </main>
</body>

</html>