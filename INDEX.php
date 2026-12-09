<!DOCTYPE html>
<html lang="fr">
    <head>
        <!-- Identité de la page : adapte ces informations pour les moteurs de recherche et l'onglet du navigateur. -->
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="EXCELOMEGA accompagne les entreprises avec la création de sites web, le design graphique, la retouche photo et la vidéo publicitaire.">
        <meta name="author" content="EXCELOMEGA">
        <link rel="stylesheet" href="bootstrap-5.3.8/dist/css/bootstrap.css">
        <link rel="stylesheet" href="styles.css">
        <!-- Styles propres à cette page pour garantir un contraste lisible avec le thème sombre existant. -->
        <style>
            /* Contraste des titres et textes de présentation sur le fond sombre du site. */
            .site-home {
                color: #e2e8f0;
            }

            .site-home h1 {
                background: none;
                color: #f8fafc;
                -webkit-text-fill-color: #f8fafc;
            }

            .site-home h2 {
                color: #f1f5f9;
            }

            .site-home .excelomega {
                padding: 3rem 1.5rem;
                border-radius: 1rem;
                background: linear-gradient(135deg, #111827, #0b223d);
            }

            .site-home .excelomega .devise {
                color: #67e8f9;
                font-weight: 700;
            }

            .site-home .excelomega > p:not(.devise) {
                color: #e2e8f0;
            }

            /* Cartes claires pour garder les descriptions lisibles sur le fond foncé. */
            .site-home .carte,
            .site-home .carte-horizontal,
            .site-home .carte-filiere {
                background: #f8fafc;
                color: #1e293b;
            }

            .site-home .carte .card-title,
            .site-home .carte-filiere .card-title,
            .site-home .card-content-left h3 {
                color: #0f172a;
            }

            .site-home .carte .card-text,
            .site-home .carte-filiere .card-text,
            .site-home .card-content-left .card-text {
                color: #475569;
            }

            /* Grille de services créatifs : chaque carte partage la même structure et le même gabarit. */
            .creative-services-grid {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                align-items: stretch;
                gap: 1.5rem;
            }

            .creative-service-card {
                display: flex;
                flex-direction: column;
                height: 100%;
                overflow: hidden;
                border: 1px solid #dbeafe;
                border-radius: 1rem;
                background: #f8fafc;
                box-shadow: 0 12px 30px rgba(0, 0, 0, 0.18);
                transition: transform 0.25s ease, box-shadow 0.25s ease;
            }

            .creative-service-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 18px 36px rgba(0, 0, 0, 0.25);
            }

            /* Galerie en mosaïque : une grande image et deux vignettes dans un cadre constant. */
            .creative-service-gallery {
                display: grid;
                grid-template-columns: 1.35fr 1fr;
                grid-template-rows: repeat(2, 115px);
                gap: 4px;
                overflow: hidden;
                padding: 4px;
                background: #0f172a;
            }

            .creative-service-gallery img {
                display: block;
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .creative-service-gallery img:first-child {
                grid-row: 1 / 3;
            }

            .creative-service-body {
                display: flex;
                flex: 1;
                flex-direction: column;
                align-items: flex-start;
                padding: 1.4rem;
            }

            .creative-service-label {
                margin-bottom: 0.5rem;
                color: #0369a1;
                font-size: 0.75rem;
                font-weight: 700;
                letter-spacing: 0.08em;
                text-transform: uppercase;
            }

            .creative-service-body h3 {
                margin-bottom: 0.75rem;
                color: #0f172a;
                font-size: 1.2rem;
            }

            .creative-service-body p {
                flex: 1;
                margin-bottom: 1.25rem;
                color: #475569;
            }

            .creative-service-body .btn {
                margin-top: auto;
            }

            /* Adaptation de la grille des offres créatives aux écrans intermédiaires et mobiles. */
            @media (max-width: 992px) {
                .creative-services-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }
            }

            @media (max-width: 576px) {
                .creative-services-grid {
                    grid-template-columns: 1fr;
                }

                .creative-service-gallery {
                    grid-template-rows: repeat(2, 105px);
                }
            }
        </style>
        <script src="bootstrap-5.3.8/dist/js/bootstrap.bundle.min.js"></script>
        <title>EXCELOMEGA - Création web et services digitaux</title>
    </head>
    <body>
        <!-- Navigation principale : les liens pointent uniquement vers des sections de cette page. -->
        <header>
            <nav class="navbar navbar-expand-lg navbar-dark">
                <div class="container-fluid">
                    <a class="btn navbar-brand" href="#accueil">
                        <img src="images/logo1.jpg" alt="Logo EXCELOMEGA" class="brand-icon">
                        EXCELOMEGA
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Ouvrir le menu">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav">
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="#accueil">Accueil</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#services-web">Création web</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#services-creatifs">Services créatifs</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#contact">Contact</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
        </header>

        <main class="site-home">
            <!-- Présentation de l'agence : modifie le slogan et les boutons selon ton positionnement. -->
            <section id="accueil" class="container mt-5">
                <div class="row">
                    <div class="col-md-12 text-center excelomega">
                        <h1>Bienvenue chez EXCELOMEGA</h1>
                        <p class="devise">LE DIGITAL QUI FAIT GRANDIR VOTRE ENTREPRISE</p>
                        <p>Nous donnons vie à vos idées grâce à des solutions web et créatives pensées pour votre activité.</p>
                        <a href="#services-web" class="btn btn-primary btn-lg">Découvrir nos services</a>
                        <a href="#contact" class="btn btn-outline-primary btn-lg">Parlons de votre projet</a>
                    </div>
                </div>
            </section>

            <!-- Services web : remplace les textes et les images de ces cartes pour présenter tes offres. -->
            <section id="services-web" class="container mt-4">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card carte">
                            <div class="card-body">
                                <h2 class="card-title text-center">CRÉATION DE SITES WEB PROFESSIONNELS</h2>
                                <p class="card-text text-center">
                                    Une présence en ligne claire, moderne et adaptée à vos objectifs : nous concevons des sites faciles à consulter sur ordinateur, tablette et téléphone.
                                </p>

                                <!-- Chaque carte présente un type de projet web ; son bouton mène directement au contact. -->
                                <div class="filieres-row">
                                    <!-- Offre : site vitrine pour présenter une entreprise ou une activité. -->
                                    <div>
                                        <article class="card carte-filiere">
                                            <div class="carte-filiere-image">
                                                <img src="images/site.png" alt="Illustration de développement logiciel pour un site vitrine" class="filiere-image" loading="lazy">
                                                <div class="filiere-overlay">
                                                    <span class="filiere-emoji" aria-hidden="true">🌐</span>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <h3 class="card-title">Site vitrine</h3>
                                                <p class="card-text">Présentez votre entreprise, vos services et vos coordonnées avec un site professionnel et responsive.</p>
                                                <a href="#contact" class="btn btn-sm btn-primary">Demander un devis</a>
                                            </div>
                                        </article>
                                    </div>

                                    <!-- Offre : boutique en ligne pour vendre des produits sur Internet. -->
                                    <div>
                                        <article class="card carte-filiere">
                                            <div class="carte-filiere-image">
                                                <img src="images/boutique .png" alt="Illustration d'une application et d'outils numériques" class="filiere-image" loading="lazy">
                                                <div class="filiere-overlay">
                                                    <span class="filiere-emoji" aria-hidden="true">🛍️</span>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <h3 class="card-title">Boutique en ligne</h3>
                                                <p class="card-text">Mettez vos produits en valeur et facilitez leur découverte et leur commande grâce au commerce en ligne.</p>
                                                <a href="#contact" class="btn btn-sm btn-primary">Demander un devis</a>
                                            </div>
                                        </article>
                                    </div>

                                    <!-- Offre : site dédié aux restaurants, cafés et services de restauration. -->
                                    <div>
                                        <article class="card carte-filiere">
                                            <div class="carte-filiere-image">
                                                <img src="images/restaurant .png" alt="Illustration de conception et de programmation web" class="filiere-image" loading="lazy">
                                                <div class="filiere-overlay">
                                                    <span class="filiere-emoji" aria-hidden="true">🍽️</span>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <h3 class="card-title">Site pour restaurant</h3>
                                                <p class="card-text">Affichez votre menu, vos horaires, votre adresse et les informations utiles à vos futurs clients.</p>
                                                <a href="#contact" class="btn btn-sm btn-primary">Demander un devis</a>
                                            </div>
                                        </article>
                                    </div>

                                    <!-- Offre : portfolio pour indépendants, créatifs et professionnels. -->
                                    <div>
                                        <article class="card carte-filiere">
                                            <div class="carte-filiere-image">
                                                <img src="images/portfolio .png" alt="Illustration de développement d'un portfolio professionnel" class="filiere-image" loading="lazy">
                                                <div class="filiere-overlay">
                                                    <span class="filiere-emoji" aria-hidden="true">🎨</span>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <h3 class="card-title">Portfolio professionnel</h3>
                                                <p class="card-text">Présentez vos réalisations, votre savoir-faire et votre parcours dans un portfolio à votre image.</p>
                                                <a href="#contact" class="btn btn-sm btn-primary">Demander un devis</a>
                                            </div>
                                        </article>
                                    </div>

                                    <!-- Offre : application web adaptée aux besoins métier du client. -->
                                    <div>
                                        <article class="card carte-filiere">
                                            <div class="carte-filiere-image">
                                                <img src="images/application.png" alt="Illustration de programmation d'une application web" class="filiere-image" loading="lazy">
                                                <div class="filiere-overlay">
                                                    <span class="filiere-emoji" aria-hidden="true">⚙️</span>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <h3 class="card-title">Application web</h3>
                                                <p class="card-text">Faites concevoir un outil web pratique pour organiser un service, un processus ou une activité.</p>
                                                <a href="#contact" class="btn btn-sm btn-primary">Demander un devis</a>
                                            </div>
                                        </article>
                                    </div>

                                    <!-- Offre : modernisation d'un site existant sans lien vers une ancienne page. -->
                                    <div>
                                        <article class="card carte-filiere">
                                            <div class="carte-filiere-image">
                                                <img src="images/refonte.jpg" alt="Illustration d'amélioration d'une interface numérique" class="filiere-image" loading="lazy">
                                                <div class="filiere-overlay">
                                                    <span class="filiere-emoji" aria-hidden="true">✨</span>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <h3 class="card-title">Refonte de site</h3>
                                                <p class="card-text">Modernisez l'apparence, l'organisation et l'expérience mobile de votre site existant.</p>
                                                <a href="#contact" class="btn btn-sm btn-primary">Demander un devis</a>
                                            </div>
                                        </article>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Services créatifs complémentaires : visuels photo, vidéo et design graphique. -->
            <section id="services-creatifs" class="container mt-4">
                <div class="row">
                    <div class="col-12 text-center">
                        <h2>DES CONTENUS QUI FONT LA DIFFÉRENCE</h2>
                        <p>Renforcez votre image de marque avec des créations visuelles adaptées à votre communication.</p>
                    </div>
                </div>

                <!-- Cartes créatives homogènes : chaque offre contient trois illustrations et un bouton de contact. -->
                <div class="creative-services-grid mt-4">
                    <!-- Service : retouche et amélioration de photos pour les supports de communication. -->
                    <article class="creative-service-card">
                        <div class="creative-service-gallery" aria-label="Galerie d'illustrations pour la retouche photo">
                            <img src="images/services/retouche-appareil.jpg" alt="Appareil photo numérique pour réaliser des visuels" loading="lazy">
                            <img src="images/services/retouche-photographe.jpg" alt="Photographe préparant une prise de vue" loading="lazy">
                            <img src="images/services/retouche-paysage.jpg" alt="Paysage photographié pouvant être retouché" loading="lazy">
                        </div>
                        <div class="creative-service-body">
                            <span class="creative-service-label">Photo &amp; image</span>
                            <h3>Retouche photographique</h3>
                            <p>Améliorez vos photos pour vos publications, votre site web et vos supports promotionnels avec un rendu soigné et harmonieux.</p>
                            <a href="#contact" class="btn btn-primary">Parler de mon projet</a>
                        </div>
                    </article>

                    <!-- Service : création de vidéos publicitaires pour le web et les réseaux sociaux. -->
                    <article class="creative-service-card">
                        <div class="creative-service-gallery" aria-label="Galerie d'illustrations pour la création vidéo">
                            <img src="images/services/video-equipe.jpg" alt="Équipe en tournage vidéo" loading="lazy">
                            <img src="images/services/video-cinema.jpg" alt="Équipement de cinéma pour produire une vidéo" loading="lazy">
                            <img src="images/services/video-camera.jpg" alt="Caméra utilisée pour un tournage" loading="lazy">
                        </div>
                        <div class="creative-service-body">
                            <span class="creative-service-label">Vidéo &amp; publicité</span>
                            <h3>Vidéos publicitaires</h3>
                            <p>Présentez votre activité avec une vidéo promotionnelle conçue pour capter l'attention sur le web et les réseaux sociaux.</p>
                            <a href="#contact" class="btn btn-primary">Parler de mon projet</a>
                        </div>
                    </article>

                    <!-- Service : création de logos et de flyers pour une identité visuelle cohérente. -->
                    <article class="creative-service-card">
                        <div class="creative-service-gallery" aria-label="Galerie d'illustrations pour le design graphique">
                            <img src="images/services/design-maquette.jpg" alt="Maquette de site sur écran pour un projet graphique" loading="lazy">
                            <img src="images/services/design-graphique.jpg" alt="Création graphique et composition visuelle" loading="lazy">
                            <img src="images/services/design-espace.jpg" alt="Espace de travail pour une création numérique" loading="lazy">
                        </div>
                        <div class="creative-service-body">
                            <span class="creative-service-label">Identité visuelle</span>
                            <h3>Logos et flyers</h3>
                            <p>Créez une identité reconnaissable avec un logo et des supports graphiques conçus pour vos communications numériques ou imprimées.</p>
                            <a href="#contact" class="btn btn-primary">Parler de mon projet</a>
                        </div>
                    </article>
                </div>
            </section>

            <!-- Contact : remplace ce numéro si les coordonnées professionnelles changent. -->
            <section id="contact" class="container mt-4 mb-5">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card carte text-center">
                            <div class="card-body">
                                <h2 class="card-title">UN PROJET EN TÊTE ?</h2>
                                <p class="card-text">Présentez-nous votre besoin et échangeons sur la solution adaptée à votre activité.</p>
                                <a href="tel:+237659015521" class="btn btn-primary btn-lg">Nous appeler : +237 659 01 55 21</a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- Pied de page : seuls les liens utiles à cette vitrine et le contact sont conservés. -->
        <footer class="footer-custom text-center text-lg-start">
            <div class="container p-4">
                <div class="row">
                    <div class="col-lg-6 col-md-12 mb-4 mb-md-0">
                        <h2 class="text-uppercase">EXCELOMEGA</h2>
                        <p><em>LE DIGITAL QUI FAIT GRANDIR VOTRE ENTREPRISE</em></p>
                        <p>Création web, design graphique et contenus numériques pour les professionnels.</p>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
                        <h3 class="text-uppercase">Navigation</h3>
                        <ul class="list-unstyled mb-0">
                            <li><a href="#accueil">Accueil</a></li>
                            <li><a href="#services-web">Création web</a></li>
                            <li><a href="#services-creatifs">Services créatifs</a></li>
                            <li><a href="#contact">Contact</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
                        <h3 class="text-uppercase">Contact</h3>
                        <ul class="list-unstyled">
                            <li><a href="tel:+237659015521" class="footer-link">Téléphone : +237 659 01 55 21</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="text-center p-3">
                © 2026 EXCELOMEGA. Tous droits réservés.
            </div>
        </footer>
    </body>
</html>
