<?php
$imie = $_POST['imie'];
$login = $_POST['login'];
$haslo = $_POST['haslo'];
$wiek = $_POST['wiek'];
$kraj = $_POST['kraj'];

echo "
    <fieldset>
        <h3>Imię: $imie</h3>
        <p>login: $login</p>
        <hr>
        <p>haslo: $haslo</p>
        wiek:$wiek
        kraj: $kraj
        </fieldset>
    ";

echo "<a href='../index.php'>Powróć na stronę główną</a>";
