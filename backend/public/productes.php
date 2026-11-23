<!-- // productes.php \\
    Panell d'administració – pestanya "Productes".
    Permet afegir productes nous i gestionar (editar / esborrar)
    els que ja hi ha al catàleg.
-->
<main>

    <!-- // PESTANYES DEL PANELL: canvien entre Comandes i Productes \\ -->
    <nav>
        <ul>
            <li>
                <a>
                    <i></i>
                    <span></span>
                </a>
            </li>
            <li>
                <a>
                    <i></i>
                    <span></span>
                </a>
            </li>
        </ul>
    </nav>

    <!-- // CAPÇALERA DE LA PESTANYA: títol i descripció \\ -->
    <section>
        <h1></h1>
        <p></p>
    </section>

    <!-- // AFEGIR PRODUCTE: formulari per crear un producte nou \\ -->
    <section>
        <h2></h2>
        <form>
            <!-- // Dades bàsiques del producte \\ -->
            <label for="nom"></label>
            <input type="text" id="nom" name="nom">
            <label for="descripcio"></label>
            <input type="text" id="descripcio" name="descripcio">
            <label for="preu"></label>
            <input type="number" id="preu" name="preu" min="0" step="0.01">
            <label for="url"></label>
            <input type="text" id="url" name="url">

            <!-- // Franges en què es ven el producte (se'n pot marcar més d'una) \\ -->
            <label for="esmorzar"></label>
            <input type="checkbox" id="esmorzar" name="esmorzar">
            <label for="berenar"></label>
            <input type="checkbox" id="berenar" name="berenar">
            <label for="dinar"></label>
            <input type="checkbox" id="dinar" name="dinar">

            <button type="submit"></button>
        </form>
    </section>
    <!-- // FI AFEGIR PRODUCTE \\ -->

    <!-- // LLISTAT DE PRODUCTES: una fila per producte amb les accions d'esborrar i editar \\ -->
    <section>
        <h2></h2>

        <table>
            <thead>
                <tr>
                    <th></th>
                    <th></th>
                    <th></th>
                    <th></th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><i></i></td>
                    <td></td>
                    <td></td>

                    <!-- // ESBORRAR: envia per POST perquè modifica dades \\ -->
                    <td>
                        <form>
                            <button><span></span></button>
                        </form>
                    </td>

                    <!-- // EDITAR: envia l'id per GET per carregar el producte al formulari \\ -->
                    <td>
                        <form>
                            <button><span></span></button>
                            <input>
                        </form>
                    </td>

                </tr>
            </tbody>
        </table>

    </section>
    <!-- // FI LLISTAT DE PRODUCTES \\ -->

</main>