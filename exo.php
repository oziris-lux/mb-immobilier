<!DOCTYPE html>
<html lang="en">
<?php $title="MB IMMOBILIER";?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title><?php echo $title;?></title>
    <link rel="stylesheet" href="exo.css">
    <link rel="preload" href="fond.jpeg" as="image">
</head>

<body>
    <nav class="navbar" id="navbar">
        <div class="contener">
            <img src="logo (2).png" alt="logo">
            <ul>
                <li><a href="#menu">menu</a></li>
                <li class="dropdown">
                    <a href="#service">
                        service client<span class="dropdown-arrow">▼</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="inscription.php">Enregistrement</a></li>
                        <li><a href="config.php">Voir la liste</a></li>
                    </ul>
                <li><a href="demo.php">immobilier</a></li>
            </ul>
            <button class="bouton">telecharger</button>
        </div>
    </nav>
    <section id="menu">
    </section>
    <div class="copyright">
        <p>&copy; 2025 MB IMMOBILIER. Tous droits réservés.</p>
        <p>développé par <a href="#"><strong>oziris-lux{dev}</strong></a></p>
    </div>
</body>

</html>