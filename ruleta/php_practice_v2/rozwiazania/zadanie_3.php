<?php
$imie = $_POST['imie'];
$urodzenia = $_POST['urodzenia'];
$kolor = $_POST['kolor'];
$zadowolenie = $_POST['zadowolenie'];
$opinia = $_POST['opinia'];

echo "
    <fieldset>
        <h3>Imię: $imie</h3>
        <p>data: $urodzenia</p>
        <hr>
        <p>kolor: $kolor</p>
        zadowolenie:$zadowolenie
        opinia: $opinia
        </fieldset>
    ";

echo "<a href='../index.php'>Powróć na stronę główną</a>";

