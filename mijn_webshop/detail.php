<?php
    session_start();
    require __DIR__ . '/includes/db.php';

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    $product = false;
    if ($id !== false && $id !== null && $id > 0) {
        $statement = $pdo->prepare('SELECT * FROM producten WHERE id = :id');
        $statement->execute(['id' => $id]);
        $product = $statement->fetch();
    }
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Re:Play Station - <?php echo $product ? htmlspecialchars($product['naam'], ENT_QUOTES, 'UTF-8') : 'Product niet gevonden'; ?></title>
    <link rel="icon" type="image/png" href="images/favicon.png">
    <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/css/style.css') ?>">
</head>
<body>
    <div id="container">
        <?php
            include __DIR__ . '/includes/header.php';
        ?>

        <main class="detail-page">
            <a class="back-link" href="index.php">&larr; Terug naar alle producten</a>

            <article class="product-detail">
                <div class="product-image-panel">
                    <?php

                        if ($product) {
                            echo '<img src="images/' . $product['afbeelding'] . '" alt="' . $product['naam'] . '">';
                            echo '<span class="condition-badge">' . $product['conditie'] . '</span>';
                        }
                    ?>
                </div>

                <div class="product-info">
                    <?php
                        if ($product) {
                            echo '<p class="eyebrow">' . $product['platform'] . ' &middot; ' . $product['uitgever'] . '</p>';
                            echo '<h2>' . $product['naam'] . '</h2>';
                            echo '<p class="detail-price">&euro; ' . number_format($product['prijs'], 2, ',', '.') . '</p>';
                            echo '<p class="intro">' . $product['uitgebreide_omschrijving'] . '</p>';
                            
                             echo '<dl class="product-specs">
                                <div>
                                    <dt>Platform</dt>
                                    <dd>' . $product['platform'] . '</dd>
                                </div>
                                <div>
                                    <dt>Uitgever</dt>
                                    <dd>' . $product['uitgever'] . '</dd>
                                </div>
                                <div>
                                    <dt>Regio</dt>
                                    <dd>' . $product['regio'] . '</dd>
                                </div>
                            </dl>';
                            }
                    ?>

                    <div class="purchase-area">
                        <?php
                        // Check if the product exists and display stock status and button accordingly
                            if($product) {
                                $vooraad = $product['voorraad'];
                                if ($vooraad > 0) {
                                    echo '<p class="stock-status"><span aria-hidden="true"></span> Op voorraad (' . $vooraad . ' beschikbaar)</p>';
                                    echo '<form action="cart.php" method="post">
                                        <input type="hidden" name="action" value="add">
                                        <input type="hidden" name="product_id" value="' . (int) $product['id'] . '">
                                        <button type="submit">Toevoegen aan winkelwagen</button>
                                    </form>';
                                } else {
                                    echo '<p class="stock-status out-of-stock"><span aria-hidden="true"></span> Niet op voorraad</p>';
                                }
                            }
                        ?>
                    </div>
                </div>
            </article>

            <section class="description">
                <h2>Over dit product</h2>
                <?php
                    if ($product) {
                        echo '<p>' . $product['omschrijving'] . '</p>';
                    }
                ?>
            </section>
        </main>

        <footer>
            &copy; 2026 Re:Play Station
        </footer>
    </div>
</body>
</html>