<!-- // footer.php \\
    Peu comú de totes les pàgines.
    Mostra el grup de treball, el contacte, els enllaços i el copyright.
    Tanca el body i l'html oberts a header.php.
-->
<footer class="cantina-footer">
    <!-- // GRUP DE TREBALL: membres de l'equip \\ -->
    <section class="cantina-footer__seccio cantina-footer__seccio--grup">
        <h2 class="cantina-footer__titol">Membres del grup</h2>
        <ul class="cantina-footer__llista">
            <li class="cantina-footer__item">Pol Cervera</li>
            <li class="cantina-footer__item">Joel Vega</li>
            <li class="cantina-footer__item">Zaid Mouedden</li>
        </ul>
    </section>

    <!-- // CONTACTE: adreça, telèfon i correu de la cantina \\ -->
    <section class="cantina-footer__seccio cantina-footer__seccio--contacte">
        <h2 class="cantina-footer__titol">Adreça</h2>
        <address class="cantina-footer__adreca">
            <ul class="cantina-footer__llista">
                <li class="cantina-footer__item">
                    <span class="cantina-footer__icona icon-location"></span>
                    <span>Riera de Cirera, 57, 08304 Mataró, Barcelona</span>
                </li>
                <li class="cantina-footer__item">
                    <span class="cantina-footer__icona icon-phone"></span>
                    <a class="cantina-footer__enllac" href="tel:+34631632633">+34 631 632 633</a>
                </li>
                <li class="cantina-footer__item">
                    <span class="cantina-footer__icona icon-drawer2"></span>
                    <a class="cantina-footer__enllac" href="mailto:cantina@exemple.cat">cantina@exemple.cat</a>
                </li>
            </ul>
        </address>
    </section>


    <!-- // ENLLAÇOS: accés ràpid a les pàgines principals \\ -->
    <section class="cantina-footer__seccio cantina-footer__seccio--enllacos">
        <h2 class="cantina-footer__titol">Enllaços</h2>
        <nav class="cantina-footer__nav">
            <ul class="cantina-footer__llista">
                <li class="cantina-footer__item"><a class="cantina-footer__enllac" href="index.php">Inici</a></li>
                <li class="cantina-footer__item"><a class="cantina-footer__enllac" href="compra.php">Comprar</a></li>
                <li class="cantina-footer__item"><a class="cantina-footer__enllac" href="finalitzacio.php">Finalització</a></li>
                <li class="cantina-footer__item"><a class="cantina-footer__enllac" href="condicions.php">Condicions</a></li>
            </ul>
        </nav>
    </section>


    <!-- // COPYRIGHT \\ -->
    <div class="cantina-footer__copyright">
        <p>© 2026 Cantina PJZ. Tots els drets reservats.</p>
    </div>

</footer>
</body>

</html>