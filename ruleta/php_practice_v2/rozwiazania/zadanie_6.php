<?php
$conn = mysqli_connect('localhost','root','','baza');
$imie = $_POST['imie'];
$nazwisko = $_POST['nazwisko'];
$email = $_POST['email'];
$wiek = $_POST['wiek'];
$id_klasy = $_POST['id_klasy'];
$sql = "INSERT INTO uczniowie (imie, nazwisko, email, wiek, id_klasy) VALUES ('$imie', '$nazwisko', '$email', '$wiek', '$id_klasy')";
mysqli_query($conn, $sql);
echo "<a href='../index.php'>Powróć na stronę główną</a>";
