<?php
if (isset($_POST['dodaj'])) {
    $id_ucznia = $_POST['id_ucznia'];
    $przedmiot = $_POST['przedmiot'];
    $ocena = $_POST['ocena'];
    $data = date("Y-m-d");

    $sql = "INSERT INTO oceny (id_ucznia, przedmiot, ocena, data_wpisu) VALUES ('$id_ucznia', '$przedmiot', '$ocena', '$data')";
 mysqli_query($conn, "SELECT uczniowie.id, imie, nazwisko, nazwa FROM uczniowie INNER JOIN klasy ON uczniowie.id_klasy = klasy.id");
    }

?>