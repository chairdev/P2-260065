<header>
    <img class="logo" src="images/logo.png" alt="Re:PlayStation Logo">
    <nav aria-label="Hoofdnavigatie">
        <ul>
            <li><a href="index.php">Producten</a></li>
            <li><a href="aboutus.php">Over ons</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="cart.php">Winkelwagen (<?php echo array_sum(array_map('intval', $_SESSION['cart'] ?? [])); ?>)</a></li>
        </ul>
    </nav>
</header>