<?php
declare(strict_types=1);

require __DIR__ . '/../src/session.php';
require __DIR__ . '/../src/database.php';
require __DIR__ . '/../src/account-photo.php';
$userId = quiz_require_user();

$pseudo = $_SESSION['pseudo'];
$hasPhoto = false;
try {
    $hasPhoto = quiz_photo_for_user(quiz_database(), $userId) !== null;
} catch (PDOException $exception) {
    error_log($exception->getMessage());
}
$activePage = 'accueil.php';
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Accueil · Le Quiz</title>
    <link rel="stylesheet" href="assets/declic.css?v=refonte-10">
</head>
<body class="declic-layout">
    <?php require __DIR__ . '/../src/declic-navigation.php'; ?>

    <main id="contenu">
        <section class="home-hero" aria-labelledby="welcome-title">
            <img class="home-hero-image" src="assets/images/accueil.webp?v=refonte-1" alt="" fetchpriority="high">
            <div class="home-hero-content">
                <p class="home-greeting">Bonjour, <?= quiz_escape($pseudo) ?>.<span class="home-spark" aria-hidden="true"></span></p>
                <h1 id="welcome-title">À toi de jouer.</h1>
                <p class="section-highlight">Choisis un thème et relève le défi.</p>
                <a class="home-play" href="themes.php">Jouer <span aria-hidden="true">→</span></a>
            </div>
        </section>

        <div class="home-body">
            <div class="home-shortcuts">
                <a class="home-card" href="classement.php">
                    <img src="assets/images/accueil-classement.webp?v=refonte-1" alt="">
                    <div>
                        <h2>Classement</h2>
                        <p>Compare tes points cumulés par thème.</p>
                        <span class="home-arrow" aria-hidden="true">→</span>
                    </div>
                </a>
                <a class="home-card" href="profil.php">
                    <img src="assets/images/profil-identite.webp" alt="">
                    <div>
                        <h2>Mon compte</h2>
                        <p>Retrouve ton compte et ton pseudo public.</p>
                        <span class="home-arrow" aria-hidden="true">→</span>
                    </div>
                </a>
            </div>

            <section class="home-about" aria-labelledby="about-title">
                <h2 id="about-title">Pourquoi Le Quiz ?</h2>
                <p>En dix questions, teste ce que tu sais et découvre ce qui t’a échappé.</p>
                <div class="home-features">
                    <div>
                        <span aria-hidden="true">✧</span>
                        <h3>Explore les thèmes</h3>
                        <p>Du sport à l’histoire, choisis parmi six univers selon ton envie du moment.</p>
                    </div>
                    <div>
                        <span aria-hidden="true">◇</span>
                        <h3>Joue à ton niveau</h3>
                        <p>Commence au niveau qui te convient et lis la correction après chaque réponse.</p>
                    </div>
                    <div>
                        <span aria-hidden="true">↗</span>
                        <h3>Cumule tes points</h3>
                        <p>À chaque partie terminée, tes points s’ajoutent au classement du thème.</p>
                    </div>
                </div>
                <a class="home-about-action" href="themes.php">Explorer les thèmes <span aria-hidden="true">→</span></a>
            </section>
        </div>
    </main>
</body>
</html>
