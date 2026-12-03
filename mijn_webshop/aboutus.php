<?php
    session_start();
    require __DIR__ . '/includes/db.php';

    $producten = $pdo->query("SELECT * FROM producten")->fetchAll();
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Re:Play Station - Over Ons</title>
    <link rel="icon" type="image/png" href="images/favicon.png">
    <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/css/style.css') ?>">
</head>
<body>
    <div id="container">
        <?php require __DIR__ . '/includes/header.php'; ?>
        <main class="about-us-page">
            <h1>Over Ons</h1>
            <p>Welkom bij Re:PlayStation, uw bestemming voor retro gaming!</p>
            <p>Wij zijn gepassioneerde gamers die zich richten op het leveren van een retro winkelervaring voor liefhebbers van klassieke games en consoles.</p>
            <p>Wij hebben een hele brede assortiment, van zeldzame titels tot populaire favorieten, 
                allemaal zorgvuldig geselecteerd om de nostalgie van het gamen te herbeleven.</p>
        </main>

        <?php require __DIR__ . '/includes/footer.php'; ?>
    </div>
</body>
</html>