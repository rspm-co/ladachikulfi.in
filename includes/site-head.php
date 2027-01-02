<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?> | Ladachi Kulfi</title>
    <meta name="description" content="<?= htmlspecialchars($description) ?>">
    <link rel="icon" href="images/logo/favicon.png">
    <link rel="stylesheet" href="css/home.css?v=collection1">
    <script defer src="js/home.js?v=collection1"></script>
</head>
<body>
<main><div class="intro">
    <header class="wrap">
        <a href="index.php" aria-label="Ladachi Kulfi home"><img class="logo" src="images/logo/logo.png" alt="Ladachi Kulfi"></a>
        <nav id="links" aria-label="Main">
        <?php foreach (['index'=>'Home','product'=>'Our menu','about'=>'Our story','award'=>'Awards','news'=>'News','contact'=>'Contact'] as $path=>$label): ?>
            <a href="<?= $path ?>.php" <?= $page === $path ? 'aria-current="page"' : '' ?>><?= $label ?></a>
        <?php endforeach ?>
        </nav>
        <a class="pill" href="franchise.php">Open a franchise <span>↗</span></a>
        <button id="toggle" aria-controls="links" aria-expanded="false" aria-label="Toggle menu">☰</button>
    </header>
