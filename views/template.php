
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<header class="bg-light py-3 mb-4">
    <div class="container">
        <h1 class="mb-0"><?= $title ?></h1>
        <nav>
            <ul class="nav">
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/">Accueil</a>
                </li>
            </ul>
        </nav>
    </div>
</header>

<main class="container">
    <?= $content ?>
</main>

<footer class="bg-light py-3 mt-5">
    <div class="container text-center">
        <p>&copy; <?= date("Y") ?> - Tous droits réservés</p>
    </div>
</footer>

</body>
</html>
