<?php
$conn = mysqli_connect("localhost","root","","baza");
$email = $_POST['email'];
$id = $_POST['id'];
$sql = "UPDATE uzytkownicy SET email = '$email' WHERE id = $id";
$result = mysqli_query($conn, $sql);
