<?php
$links = [
    'accueil.php' => 'Accueil',
    'themes.php' => 'Thèmes',
    'classement.php' => 'Classement',
    'profil.php' => 'Mon compte',
];
?>
<a class="declic-skip" href="#contenu">Aller au contenu</a>
<aside class="declic-rail">
    <a class="declic-brand" href="accueil.php">Le Quiz</a>
    <nav aria-label="Navigation principale">
        <?php foreach ($links as $navUrl => $navLabel): ?>
            <a href="<?= $navUrl ?>" <?= $navUrl === $activePage ? 'aria-current="page"' : '' ?>>
                <?= $navLabel ?>
            </a>
        <?php endforeach; ?>
    </nav>
    <div class="declic-user">
        <?php if ($hasPhoto): ?>
            <img class="declic-avatar" src="photo-compte.php" alt="">
        <?php else: ?>
            <span class="declic-initial" aria-hidden="true"><?= quiz_escape(quiz_avatar_initial($pseudo)) ?></span>
        <?php endif; ?>
        <span><?= quiz_escape($pseudo) ?></span>
    </div>
</aside>
