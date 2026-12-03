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
    <title>Re:Play Station</title>
    <link rel="icon" type="image/png" href="images/favicon.png">
    <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/css/style.css') ?>">
</head>
<body>
    <div id="container">
        <?php require __DIR__ . '/includes/header.php'; ?>
        <main class="catalog-page">
            <h2>Onze producten</h2>
            <div class="product-grid">
                <?php foreach ($producten as $product) { ?>
                    <?php $voorraad = $product['voorraad']; ?>
                    <article class="product-card">
                        <img src="images/<?php echo $product['afbeelding']; ?>" alt="<?php echo $product['naam']; ?>">
                        <h2><?php echo $product['naam']; ?></h2>
                        <?php if ($voorraad > 0) { ?>
                            <p class="stock-status"><span aria-hidden="true"></span> Op voorraad</p>
                        <?php } else { ?>
                            <p class="stock-status out-of-stock"><span aria-hidden="true"></span> Niet op voorraad</p>
                        <?php } ?>
                        <p class="price">&euro; <?php echo number_format($product['prijs'], 2, ',', '.'); ?></p>
                        <div class="product-actions">
                            <a href="detail.php?id=<?php echo $product['id']; ?>">Bekijk</a>
                            <?php if ($voorraad > 0) { ?>
                                <form action="cart.php" method="post">
                                    <input type="hidden" name="action" value="add">
                                    <input type="hidden" name="product_id" value="<?php echo (int) $product['id']; ?>">
                                    <button type="submit">In Winkelwagen</button>
                                </form>
                            <?php } ?>
                        </div>
                    </article>
                <?php } ?>
            </div>
        </main>

        <?php require __DIR__ . '/includes/footer.php'; ?>
    </div>
</body>
</html>