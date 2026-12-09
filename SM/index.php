<?php
$polaczenie = mysqli_connect('localhost','root','','baza2');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="styl.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <header><h1>Zgłoszenia wydarzeń</h1></header>
    <main>
<section id="lewo">
<h3>Personel</h3>
<form method="POST">
    <input type="radio" name="option" value="policjant"> policjant
    <input type="radio" name="option" value="ratownik">ratownik
<button  type="submit">wybierz</button>
</form>
<?php
$polaczenie = mysqli_connect('localhost','root','','baza2');
$option = $_POST["option"] ?? "policjant";
$zapytanie = "SELECT id, imie,nazwisko FROM personel WHERE status='$option'";
$res = mysqli_query($polaczenie,$zapytanie);
?>

<table>
                <tr>
                    <th>id</th>
                    <th>imię</th>
                    <th>nazwisko</th>
                </tr>
                <?php


while ($row = mysqli_fetch_assoc($res)) {
    echo "<tr>";
    echo "<td>$row[id]</td>";
    echo "<td>$row[imie]</td>";
    echo "<td>$row[nazwisko]</td>";
    echo "</tr>";
}

                ?>
               
            </table>
</section>

<section id="prawy">
<h3>Nowe zgłoszenie</h3>

<form action="id"> Wybierz id osoby z listy:
    <input type="number" name="id" id="id">
</form>
</section>

    </main>
    <footer>
        <p>Stronę wykonał: Szymon Michałowski</p>
    </footer>
</body>
</html>