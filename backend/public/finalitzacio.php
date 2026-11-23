<!-- // finalitzacio.php \\
    Últim pas de la compra.
    Mostra el resum de la comanda i el formulari amb les dades
    de contacte del client per confirmar-la.
-->
<main>

    <!-- // CAPÇALERA DE LA PÀGINA: títol i text d'introducció \\ -->
    <div>
        <h1></h1>
        <p></p>
    </div>

    <p></p>

    <div>

        <!-- // RESUM DE LA COMANDA \\ -->
        <section>
            <!-- // Títol i enllaç per tornar a la compra i modificar la cistella \\ -->
            <div>
                <h2></h2>
                <a></a>
            </div>

            <!-- // TAULA DEL RESUM: una fila per producte i el total al peu \\ -->
            <table>
                <thead>
                    <tr>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <th></th>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </section>
        <!-- // FI RESUM DE LA COMANDA \\ -->

        <!-- // DADES DEL CLIENT: formulari per confirmar la comanda \\ -->
        <section>
            <h2></h2>
            <form>
                <label for="nom"></label>
                <input type="text" id="nom" name="nom" required>

                <label for="telefon"></label>
                <input type="tel" id="telefon" name="telefon" required>

                <label for="correu"></label>
                <input type="email" id="correu" name="correu" required>

                <button type="submit"></button>
            </form>
            <!-- // Enllaç a les condicions de compra \\ -->
            <p><a></a></p>
        </section>
        <!-- // FI DADES DEL CLIENT \\ -->

    </div>

</main>