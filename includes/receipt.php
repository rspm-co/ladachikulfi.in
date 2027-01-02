<?php defined('CONTACT_FORM') || exit; ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Enquiry | Ladachi Kulfi</title>
    <link rel="stylesheet" href="../css/home.css?v=collection1">
</head>
<body class="receipt">
<main class="paper">
<img class="logo" src="../images/logo/logo.png" alt="Ladachi Kulfi">
<h1><?= $status===200?'Thank you!':'Please try again' ?></h1>
<p><?= htmlspecialchars($message) ?></p>
<div class="actions"><a class="pill" href="../index.php">Back to home →</a>
<a class="text" href="../<?= CONTACT_FORM?'contact':'franchise' ?>.php">Return to form</a></div>
</main>
</body></html>
