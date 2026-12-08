<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Location de vélos | <?= htmlspecialchars($title ?? '') ?></title>
    <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/../../Public/css/style.css') ?>">
</head>
<body>
    <header>
        <a href="?url=index">Accueil</a>

        <?php if (isset($_SESSION['user'])
            && in_array($_SESSION['user']['role'] ?? '', ['admin', 'employee'], true)): ?>
            <a href="?url=dashboard">Tableau de bord</a>
        <?php endif; ?>

        <?php if (isset($_SESSION['user'])): ?>
            <a href="?url=logout">Se déconnecter</a>
        <?php else: ?>
            <a href="?url=login">Se connecter</a>
        <?php endif; ?>
        <?php if (!isset($_SESSION['user'])): ?>
            <a href="?url=register">Créer un compte</a>
        <?php endif; ?>
    </header>

    <main class="l-main">
        <?= $content ?>
    </main>

    <footer>
        <p>&copy; <?= date('Y') ?> Location de vélos</p>
    </footer>
</body>
</html>