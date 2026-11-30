<!DOCTYPE html>
<html lang="ca">
<!-- // header.php \\
    Capçalera comuna de totes les pàgines.
    Obre el document (html, head i body) i mostra el logo,
    el menú de navegació i les accions de tema i carret.
    L'html i el body es tanquen a footer.php.
--> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script type="module" src="http://localhost:5173/@vite/client"></script>
    <script type="module" src="http://localhost:5173/src/js/main.js"></script>
    <title>Cantina</title>
</head>

<body>
    <header class="cantina-header">

        <!-- // LOGO: imatge i nom de la cantina, enllaç a l'inici \\ -->
        <a class="cantina-header__logo" href="index.php">
            <img class="cantina-header__imatge" src="http://localhost:5173/src/assets/logoPJZ.png" alt="Logo PJZ">
            <span class="cantina-header__nom u-text-amagat">PJZ</span>
        </a>

        <!-- // BOTÓ DE MENÚ: obre i tanca la navegació en mòbil \\ -->
        <button type="button" class="cantina-header__menu">
            <span class="icon-menu"></span>
            <span>Menú</span>
        </button>

        <!-- // NAVEGACIÓ PRINCIPAL: enllaços a les pàgines de la web \\ -->
        <nav class="cantina-header__nav">
            <ul class="cantina-header__llista">
                <li><a class="cantina-header__enllac" href="index.php">Inici</a></li>
                <li><a class="cantina-header__enllac" href="compra.php">Comprar</a></li>
                <li><a class="cantina-header__enllac" href="finalitzacio.php">Finalitzar</a></li>
                <li><a class="cantina-header__enllac" href="admin.php">Admin</a></li>
                <li><a class="cantina-header__enllac" href="condicions.php">Polítiques</a></li>
            </ul>
        </nav>

        <!-- // ACCIONS: canvi de tema clar/fosc i accés al carret \\ -->
        <div class="cantina-header__accions">
            <button type="button" id="theme-toggle" class="cantina-header__tema">
                <span class="icon-contrast"></span>
                <span class="u-text-amagat">Canvi de tema</span>
            </button>

            <a class="cantina-header__carret" href="finalitzacio.php">
                <span class="icon-cart"></span>
                <span class="u-text-amagat">Carret</span>
            </a>
        </div>
    </header>