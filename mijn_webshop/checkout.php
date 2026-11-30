<?php session_start();
if(!empty($_SESSION['cart'])) {
        $voornaam = htmlspecialchars($_POST['voornaam'] ?? '', ENT_QUOTES, 'UTF-8');
        $achternaam = htmlspecialchars($_POST['achternaam'] ?? '', ENT_QUOTES, 'UTF-8');
        $email = htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Re:Play Station</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div id="container">
        <?php require __DIR__ . '/includes/header.php'; ?>
        <main>
            <h2>Bedankt voor je bestelling, <?= $voornaam ?>!</h2>
            <p>We hebben een bevestiging gestuurd naar <?= $email ?>.</p>
            <p>Houd je E-mail in de gaten voor updates over je bestelling.</p>
        </main>

        <?php require __DIR__ . '/includes/footer.php'; ?>
    </div>
</body>
</html>