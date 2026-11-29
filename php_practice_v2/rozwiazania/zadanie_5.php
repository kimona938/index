<?php
$conn = mysqli_connect('localhost','root','','baza');
$id = $_POST['id'];
$sql = "SELECT * FROM uczniowie";
$res = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($res)){
    echo "<p> id: "
}