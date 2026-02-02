<?php
$couleur_bulle_classe = "bleu-nuit";
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lieux de vie</title>
    <link rel="stylesheet" href="ressources/css/notre-css/styleldv.css">
    <link rel="stylesheet" href="ressources/css/notre-css/footer-ldv.css">
    <link rel="stylesheet" href="ressources/css/ne-pas-modifier/npm-reset.css">
    <link rel="stylesheet" href="ressources/css/ne-pas-modifier/npm-fonts.css">
    <link rel="stylesheet" href="ressources/css/ne-pas-modifier/npm-global.css">
    <link rel="stylesheet" href="ressources/css/ne-pas-modifier/npm-header.css">
</head>

<body>
    <section class="conteneur-1280">
        <?php require_once('./ressources/includes/header.php'); ?>

        <!-- Vous allez principalement écrire votre code HTML ci-dessous -->
        <main class="conteneurtexte">
            <h2 class="titre-page" id="titre">Lieux de vie</h2>
            <p>Entre les cours, l’université et ses IUT proposent de nombreux lieux de convivialité ou d’idéation.
                Divers et variés, ils permettent aux étudiants, de toute formation,
                de découvrir de nouveaux horizons et surtout de rencontrer les étudiants d’autres BUT.</p>
            <section class="spacebetween">
                <div class="box1">
                </div>
                <div class="conteneurtexte">
                    <h2 class="titre-page">Bibliothèque universitaire</h2>
                    <p>La bibliothèque universitaire est un atout indispensable à votre réussite.
                        Elle met à votre disposition des collections (livres, revues, ressources numériques accessibles
                        sur place et à distance)
                        ainsi que des postes informatiques et des espaces de travail. </p>
                </div>
            </section>

            <section class="rowreverse">
                <div class="box1">
                </div>
                <div class="conteneurtexte">
                    <h2 class="titre-page">Se restaurer</h2>
                    <p>Les restaurants du CROUS vous permettent de déjeuner pour un tarif social, fixé au plus à 3,30€.
                        Pour bénéficier de ce tarif, il vous suffit de présenter votre carte d’étudiant multiservices.
                    </p>
                    <p>
                        <span class="gras">
                            Si vous êtes étudiant boursier, vous bénéficiez automatiquement lors de votre passage en
                            caisse du tarif à 1€ pour un repas complet.
                        </span>
                    </p>
                </div>
            </section>

            <section class="spacebetween">
                <div class="box1">
                </div>
                <div class="conteneurtexte">
                    <h2 class="titre-page">Réseau des fablabs de CY Cergy Paris Université</h2>
                    <p>Intégré au Centre d’appui aux enseignements, le réseau des fablabs de CY Cergy Paris Université
                        comprend le fablabs LabBoite de Cergy (Grand centre)
                        et le Faclab de Gennevilliers (site de l’université). Ce réseau permet d’expérimenter, tester et
                        échanger dans des lieux collaboratifs, accueillants,
                        et ouverts à toutes et tous.</p>
                </div>
            </section>
            <?php require_once('./ressources/includes/footer.php'); ?>
        </main>
    </section>
</body>

</html>