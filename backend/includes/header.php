<!-- // header.php \\
    Capçalera comuna de totes les pàgines.
    Obre el document (html, head i body) i mostra el logo,
    el menú de navegació i les accions de tema i carret.
    L'html i el body es tanquen a footer.php.
-->
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cantina</title>
</head>
<body>
<header>
        <!-- // LOGO: imatge i nom de la cantina, enllaç a l'inici \\ -->
    <a>
        <img src="">
        <span>PJZ</span>
    </a>
    <!-- // BOTÓ DE MENÚ: obre i tanca la navegació en mòbil \\ -->
    <button>
        <i></i>
        <span></span>
    </button>
    <!-- // NAVEGACIÓ PRINCIPAL: enllaços a les pàgines de la web \\ -->
    <nav>
        <ul>
            <li><a href="index.php"></a></li>
            <li><a href="compra.php"></a></li>
            <li><a href="finalitzacio.php"></a></li>
            <li><a href="admin.php"></a></li>
            <li><a href="condicions.php"></a></li>
        </ul>
    </nav>

    <!-- // ACCIONS: canvi de tema clar/fosc i accés al carret \\ -->
    <div>
        <button id="theme-toggle">
            <i></i>
            <span></span>
        </button>
        <a href="finalitzacio.php">
            <i></i>
            <span></span>
        </a>
    </div>
</header>