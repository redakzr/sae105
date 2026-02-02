<?php
$couleur_bulle_classe = "bleu";
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À propos</title>

    <link rel="stylesheet" href="ressources/css/ne-pas-modifier/npm-reset.css">
    <link rel="stylesheet" href="ressources/css/ne-pas-modifier/npm-fonts.css">
    <link rel="stylesheet" href="ressources/css/ne-pas-modifier/npm-global.css">
    <link rel="stylesheet" href="ressources/css/ne-pas-modifier/npm-header.css">

    <!--notre css-->
    <link rel="stylesheet" href="ressources/css/notre-css/a-propos.css">
    <link rel="stylesheet" href="ressources/css/notre-css/contenu-a-propos.css">
    <link rel="stylesheet" href="ressources/css/notre-css/footer.css">

    <!-- Vous n'avez pas besoin de ce fichier sur les autres pages. Ca allège le temps de chargement et diminue la consommation d'électricité -->
    <link rel="stylesheet" href="ressources/css/ne-pas-modifier/npm-accueil.css">
</head>

<body>
    <section class="conteneur-1280">
        <?php require_once('./ressources/includes/header.php'); ?>

        <!-- Vous allez principalement écrire votre code HTML ci-dessous -->
        <main class="conteneur-principal">
            <section>
                <div class="sommaire">
                    <ul class="texte-sommaire">
                        <li class="Presentation">
                            <a href="#PRESENTATION">Présentation</a>
                        </li>
                        <li class="Sae">
                            <a href="#SAE">SAÉ</a>
                        </li>
                        <li class="Exemple">
                            <a href="#EXSAE">Exemples de SAÉ</a>
                        </li>
                    </ul>
                </div>
            </section>

            <section>
                <div class="paragraphe1">
                    <p id="PRESENTATION">Le BUT métiers du multimédia et de l'internet (MMI) remplace le DUT MMI à
                        partir de la rentrée 2021, auparavant appelé DUT SRC (services et réseaux de communication)
                        jusqu'en mai 2013, qui était lancé à la rentrée universitaire 1994 par les IUT de Vélizy,
                        Marne-la-Vallée, Saint-Raphaël et Verdun. Ce BUT offre une alternative aux anciens diplômes
                        Bac+3, tels que la licence professionnelle en activités et techniques de communication et la
                        licence professionnelle en systèmes informatiques et logiciels.</p>

                    <p>Lorsque cette formation était proposée sous la forme d'un Diplôme Universitaire Technologique
                        (DUT), elle se déroulait sur deux années (1 800 heures). En théorie, elle est accessible à tous
                        les bacheliers, quelle que soit leur série. En moyenne, il y a de 30 à 35 heures de cours par
                        semaine. Cette formation se divise en trois grands pôles, auxquels il faut ajouter le projet
                        tutoré (300 heures) et les stages (420 heures). Les trois grands axes sont les suivants : </p>

                    <span class="liste">
                        <ul>• La culture contemporaine et langues étrangères (500 heures)</ul>
                        <ul>• La culture scientifique et technique (700 heures)</ul>
                        <ul>• La culture communicationnelle (600 heures)</ul>
                    </span>
                </div>
            </section>

            <div class="photoMaison">
                <img src="ressources/images/IMG_7106.png" alt="Image de la maison">
            </div>

            <div class="paragraphe2">
                <p>A CY Cergy Paris Université, il est donné la possibilité aux étudiants de passer un semestre au
                    Québec à l'Université du Québec à Chicoutimi (UQAC) dans une formation dont le contenu est proche de
                    celui proposé à l'IUT. Il est également possible d'effectuer ce semestre après avoir été diplômé.
                    <span class="Bold">Attention : les cours sont dispensés en langue française.</span>
                </p>
            </div>

            <section>
                <div>
                    <h2 class="Titre" id="SAE">
                        Situation d'Apprentissage et d'Évaluation
                    </h2>
                </div>

                <div class="paragraphe3">
                    <p>Dans l’optique de préparer au mieux les étudiants à leur future vie professionnelle, les
                        étudiants sont regroupés en agences de communication de 3 à 7 personnes dans des projets appelés
                        "SAÉ" ou Situation d'Apprentissage et d'Évaluation. Ces agences ont pour but d’encourager le
                        travail d’équipe dans un cadre reprenant l'environnement du travail en entreprise.</p>

                    <p>La situation d'apprentissage et d'évaluation ou simplement SAÉ est la situation didactique que
                        privilégie, au Québec, le Ministère de l'Éducation, Enseignement supérieur et Recherche (MEESR)
                        par le biais du Programme de formation de l'école québécoise (PFEQ). Une SAÉ se définit comme un
                        ensemble constitué d’une ou plusieurs tâches à réaliser par l’élève en vue d’atteindre le but
                        fixé. Elle permet : à l’élève, de développer et d’exercer une ou plusieurs compétences
                        disciplinaires et transversales; à l’enseignant, d’assurer le suivi du développement des
                        compétences dans une perspective d’aide à l’apprentissage. Elle est donc centrée sur l'élève et
                        préconise une approche constructiviste ou socioconstructiviste à l'école.</p>

                    <p>Les SAÉ sont une nouveauté des diplômes BUT, <span class="Bold">elles visent à remplacer les
                            Devoirs Sur Table et les notes à terme,</span> en proposant une approche plus "ingénieure"
                        de la scolarité avec des étudiants qui apprennent à résoudre des problèmes et non plus apprendre
                        par cœur leurs cours.</p>
                </div>
            </section>

            <section>
                <div>
                    <h2 class="Titre2" id="EXSAE">
                        Exemples de projets réalisés en SAÉ
                    </h2>
                </div>
                <section class="grille">
                    <div class="carre">
                        <img src="ressources/images/fond.png" alt="Image projet">
                        <h3>Auditer une communication numérique • SAÉ 101</h3>
                        <p>Apprendre les bases du reportage vidéo sur un sujet libre</p>
                    </div>

                    <div class="carre">
                        <img src="ressources/images/fond.png" alt="Image projet">
                        <h3>Concevoir une recommandation de communication numérique • SAÉ 102</h3>
                        <p>Apprendre les bases du reportage vidéo sur un sujet libre</p>
                    </div>

                    <div class="carre">
                        <img src="ressources/images/fond.png" alt="Image projet">
                        <h3>Produire les éléments d'une communication visuelle • SAÉ 103</h3>
                        <p>Apprendre les bases du reportage vidéo sur un sujet libre</p>
                    </div>

                    <div class="carre">
                        <img src="ressources/images/fond.png" alt="Image projet">
                        <h3>Produire un contenu audio et vidéo • SAÉ 104</h3>
                        <p>Apprendre les bases du reportage vidéo sur un sujet libre</p>
                    </div>

                    <div class="carre">
                        <img src="ressources/images/fond.png" alt="Image projet">
                        <h3>Produire un site Web • SAÉ 105</h3>
                        <p>Apprendre les bases du reportage vidéo sur un sujet libre</p>
                    </div>

                    <div class="carre">
                        <img src="ressources/images/fond.png" alt="Image projet">
                        <h3>Gérer un projet de communication numérique • SAÉ 106</h3>
                        <p>Apprendre les bases du reportage vidéo sur un sujet libre</p>
                    </div>
                </section>
            </section>

            <?php require_once('./ressources/includes/footer.php'); ?>
        </main>
    </section>
</body>

</html>