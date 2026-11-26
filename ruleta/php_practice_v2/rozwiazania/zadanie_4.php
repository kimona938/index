<?php
$poziom = $_POST['poziom'];
$zainteresowanie = $_POST['zainteresowanie'];
$miasto = $_POST['miasto'];
$uwagi = $_POST['uwagi'];


echo "
    <fieldset>
        <h3>zaintersowanie: $zainteresowanie</h3>
        <p>poziom : $poziom</p>
        <hr>
        <p>miasto: $miasto</p>
        uwago:$uwagi
     
        </fieldset>
    ";

echo "<a href='../index.php'>Powróć na stronę główną</a>";
